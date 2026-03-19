<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MigrateWithBackup extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:migrateBackup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $db = env('DB_DATABASE');
        $user = env('DB_USERNAME');
        $pass = env('DB_PASSWORD');
        $host = env('DB_HOST');
        $backupPath = database_path('backup_' . date('Y_m_d_His') . '.sql');

        $backupHandle = fopen($backupPath, 'wb');
        if ($backupHandle === false) {
            $this->error('Unable to create backup file at ' . $backupPath);
            return self::FAILURE;
        }

        $process = proc_open(
            ['mysqldump', '-h', $host, '-u', $user, "-p{$pass}", $db],
            [
                0 => ['pipe', 'r'],
                1 => $backupHandle,
                2 => ['pipe', 'w'],
            ],
            $pipes
        );

        if (! is_resource($process)) {
            fclose($backupHandle);
            $this->error('Failed to start mysqldump process.');
            return self::FAILURE;
        }

        fclose($pipes[0]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);
        fclose($backupHandle);

        if ($exitCode !== 0) {
            $this->error('mysqldump failed: ' . trim((string) $stderr));
            return self::FAILURE;
        }

        $this->info('Database backup created at ' . $backupPath);

        $this->call('migrate');
        return self::SUCCESS;
    }
}
