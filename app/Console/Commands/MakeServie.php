<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeServie extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name} {--with-action}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new service class';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = ucfirst($this->argument('name'));

        $servicePath = app_path("Http/Services/{$name}Service.php");

        if (File::exists($servicePath)) {
            $this->error("Service {$name} already exists!");
            return self::FAILURE;
        }

        File::ensureDirectoryExists(dirname($servicePath));

        $serviceContent = <<<PHP
<?php

namespace App\Http\Services;

use App\Models\\{$name};

class {$name}Service
{
}
PHP;

        File::put($servicePath, $serviceContent);
        $this->info("✅ Created: {$servicePath}");

        if ($this->option('with-action')) {
            $actionPath = app_path("Actions/{$name}/Create{$name}Action.php");
            File::ensureDirectoryExists(app_path("Actions/{$name}"));

            $actionContent = <<<PHP
<?php

namespace App\Actions\\{$name};

use App\Http\Repositories\\{$name}Repository;

class Create{$name}Action
{
    protected \$repo;

    public function __construct({$name}Repository \$repo)
    {
        \$this->repo = \$repo;
    }

    public function execute(array \$data)
    {
        return \$this->repo->create(\$data);
    }
}
PHP;

            if (! File::exists($actionPath)) {
                File::put($actionPath, $actionContent);
                $this->info("✅ Created: {$actionPath}");
            } else {
                $this->warn("⚠️ Action already exists: {$actionPath}");
            }
        }

        return self::SUCCESS;
    }
}
