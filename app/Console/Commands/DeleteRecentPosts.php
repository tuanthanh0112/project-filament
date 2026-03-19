<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class DeleteRecentPosts extends Command
{
    protected $signature = 'posts:delete-recent';
    protected $description = 'Delete posts that are older than 2 days';

    public function handle()
    {
        $deleted = Post::where('created_at', '<', now()->subDays(2))->forceDelete();
        $this->info("Deleted {$deleted} posts older than 2 days.");
    }
}
