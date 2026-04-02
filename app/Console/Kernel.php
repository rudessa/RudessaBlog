<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    protected function schedule(Schedule $schedule): void
    {

        $schedule->command('posts:publish-scheduled')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/scheduled-posts.log'));


        $schedule->call(function () {
            \App\Models\Comment::where('status', 'pending')
                ->where('created_at', '<', now()->subDays(30))
                ->delete();
        })->daily()->at('03:00');

        $schedule->command('log:clear')
            ->weekly()
            ->sundays()
            ->at('04:00');

    }
}