<?php

namespace App\Console;

use App\Http\Controllers\Admin\TranscriptController;

use App\Models\Fu\Term;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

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
        // $schedule->command("attendance:auto-attendance-online")->daily();
        $schedule->command("transcript:update")->dailyAt('00:00');
        // $schedule->command("update-data-warning-sms")->dailyAt('5:00');
        $schedule->command('cleanup:old-files')->daily();
        $schedule->command('telescope:prune --hours=1140')->daily();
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
