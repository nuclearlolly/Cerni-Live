<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel {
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
     */
    protected function schedule(Schedule $schedule) {
        $schedule->command('check-news')
            ->everyMinute();
        $schedule->command('check-sales')
            ->everyMinute();
        $schedule->command('restock-shops')
            ->daily();
        $schedule->command('update-timed-stock')
            ->everyMinute();
        $schedule->command('check-pet-drops')
            ->everyMinute();
        $schedule->command('roll-raffle')
            ->everyMinute();
        $schedule->exec('rm public/images/avatars/*.tmp')
            ->daily();
        $schedule->command('update-extension-tracker')
            ->daily();
        $schedule->command('update-staff-reward-actions')
            ->daily();
        $schedule->command('restock-shops')
            ->daily();
        $schedule->command('update-timed-stock')
            ->everyMinute();
        $schedule->command('change-feature')
            ->monthly();
        $schedule->command('distribute-birthday-rewards')
            ->monthly();
        $schedule->command('index-search-pages')
            ->daily();
        $schedule->command('clear-week-old-user-ads')
            ->daily();
        $schedule->command('update-timed-daily')
            ->everyMinute();
        $schedule->command('clean-donations')
            ->everyMinute();
        $schedule->command('cycle-site-weather')
            ->daily();
        $schedule->command('change-site-season')
            ->everyMinute();
        $schedule->command('reset-foraging')
            ->daily();
        $schedule->command('reset-game-scores')
            ->daily();

        // Patreon
        $schedule->command('reset-patron-claim')
            ->monthly();
        $schedule->command('refresh-patrons')
            ->daily();
        $schedule->command('refresh-patreon-creator-tokens')
            ->weekly();
        // End Patreon
    }

    /**
     * Register the commands for the application.
     */
    protected function commands() {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
