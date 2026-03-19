<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MakeRepository extends Command
{
    protected $signature = 'make:repository  {name} {--with-action}';

    public function handle()
    {
        $name = ucfirst($this->argument('name'));

        $snakeName = Str::snake($name);
        $repoPath = app_path("Repositories/{$name}Repository.php");

        File::ensureDirectoryExists(app_path('Repositories/'));

        $repoContent = <<<PHP
<?php

namespace App\Repositories;

use App\Models\\{$name};

class {$name}Repository
{

}
PHP;

    if (!File::exists($repoPath)) {
        File::put($repoPath, $repoContent);
        $this->info("✅ Created: {$repoPath}");
    } else {
        $this->warn("⚠️ Repository already exists: {$repoPath}");
    }

    if ($this->option('with-action')) {
        $actionPath = app_path("Actions/{$name}/Create{$name}Action.php");

        File::ensureDirectoryExists(app_path("Actions/{$name}"));

        $actionContent = <<<PHP

<?php

namespace App\Actions\\{$name};

use App\Repositories\\{$name}Repository;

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

            if (!File::exists($actionPath)) {
                File::put($actionPath, $actionContent);
                $this->info("✅ Created: {$actionPath}");
            } else {
                $this->warn("⚠️ Action already exists: {$actionPath}");
            }
        }

    }
}
