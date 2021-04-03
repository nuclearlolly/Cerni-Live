<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Stringable;
class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('check-news')
                ->everyMinute();
        $schedule->exec('rm public/images/avatars/*.tmp')
                ->daily();
        $schedule->command('check-sales')
                ->everyMinute();
        $schedule->command('reset-patron-claim')
                ->monthly()
                ->onSuccess(function (Stringable $output) {
                    $this->line('The task succeeded...');
                });
        $schedule->command('refresh-patrons')
                ->everyMinute()
                ->onSuccess(function (Stringable $output) {
                    $this->line('The task succeeded...');
                });
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
