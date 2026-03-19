<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\DeleteRecentPosts;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Schedule::command(DeleteRecentPosts::class)->dailyAt('14:22');

Artisan::command('delete:posts', function () {
    DB::table('posts')->where('created_at', '<', now()->subDays(2))->delete();
})->purpose('Delete posts that are older than 2 days')->dailyAt('14:22');


