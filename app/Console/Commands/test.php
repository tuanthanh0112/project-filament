<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class test extends Command
{
    protected $signature = 'make:repository {name} {--with-actions}';
    protected $description = 'Tạo Repository Eloquent và nhiều Action cho một model';

    public function handle()
    {
        $name = ucfirst($this->argument('name'));
        $repoPath = app_path("Repositories/Eloquent/{$name}Repository.php");

        File::ensureDirectoryExists(app_path('Repositories/Eloquent'));

        $repoContent = <<<PHP
<?php
namespace App\Repositories\Eloquent;

use App\Models\\{$name};

class {$name}Repository
{
    public function all()
    {
        return {$name}::all();
    }

    public function find(int \$id)
    {
        return {$name}::find(\$id);
    }

    public function create(array \$data)
    {
        return {$name}::create(\$data);
    }

    public function update(int \$id, array \$data)
    {
        \$item = {$name}::find(\$id);
        if (!\$item) return null;
        \$item->update(\$data);
        return \$item;
    }

    public function delete(int \$id)
    {
        \$item = {$name}::find(\$id);
        return \$item?->delete() ?? false;
    }
}
PHP;

        if (!File::exists($repoPath)) {
            File::put($repoPath, $repoContent);
            $this->info("✅ Created: {$repoPath}");
        } else {
            $this->warn("⚠️ Repository already exists: {$repoPath}");
        }

        if ($this->option('with-actions')) {
            $actions = ['Create', 'Update', 'Delete', 'Get'];
            $actionBasePath = app_path("Actions/{$name}");
            File::ensureDirectoryExists($actionBasePath);

            foreach ($actions as $action) {
                $className = "{$action}{$name}Action";
                $filePath = "{$actionBasePath}/{$className}.php";

                $content = <<<PHP
<?php
namespace App\Actions\\{$name};

use App\Repositories\Eloquent\\{$name}Repository;

class {$className}
{
    protected \$repo;

    public function __construct({$name}Repository \$repo)
    {
        \$this->repo = \$repo;
    }

    public function execute(array \$data
        {$this->getMethodParams($action)}
    ) {
        return \$this->repo->{$this->getRepoMethod($action)}({$this->getRepoArgs($action)});
    }
}
PHP;

                if (!File::exists($filePath)) {
                    File::put($filePath, $content);
                    $this->info("✅ Created: {$filePath}");
                } else {
                    $this->warn("⚠️ Action already exists: {$filePath}");
                }
            }
        }

        $this->info("🎉  repository and  actions!");
    }

}
