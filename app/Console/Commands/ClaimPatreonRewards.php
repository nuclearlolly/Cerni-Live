<?php

namespace App\Console\Commands;

use App\Facades\Notifications;
use App\Models\User\UserPatreon;
use App\Services\Supporter\PatreonManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ClaimPatreonRewards extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'claim-patreon-rewards';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically claims patreon rewards AFTER a user has been charged.';

    /**
     * Execute the console command.
     */
    public function handle() {
        $patrons = UserPatreon::withRecentPayments()->get();

        $patrons = $patrons->filter(function ($patron) {
            return $patron->checkIfDatePaid && !$patreon->allow_login;
        });

        $service = new PatreonManager;
        foreach ($patrons as $patron) {
            if (!$service->claimPatreonRewards($patron->user)) {
                $this->error('Failed to claim rewards for '.$patron->user->username);
                Log::error('Failed to claim rewards for '.$patron->user->username);
            }

            Notifications::create('PATREON_REWARD', $patron->user, []);
        }

        // if this is called from scheduler run the following
        if (app()->runningInConsole()) {
            $this->info('Claimed rewards for '.count($patrons).' patrons.');
        }
    }
}
