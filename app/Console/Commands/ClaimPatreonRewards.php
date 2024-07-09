<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Facades\Notifications;
use App\Models\User\UserPatreon;
use App\Services\Supporter\PatreonManager;

class ClaimPatreonRewards extends Command
{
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
    public function handle()
    {
        // make sure last charge date is within this month and also has passed
        $patrons = UserPatreon::where('last_charge_date', '>=', Carbon::now()->startOfMonth())
            ->where('last_charge_date', '<=', Carbon::now()->endOfMonth())
            ->where('last_charge_date', '<=', Carbon::now())
            ->where('last_charge_status', 'Paid')
            ->where('has_claimed', false)
            ->get();

        $service = new PatreonManager;
        foreach ($patrons as $patron) {
            if (!$service->claimPatreonRewards($patron->user)) {
                $this->error('Failed to claim rewards for ' . $patron->user->username);
                Log::error('Failed to claim rewards for ' . $patron->user->username);
            }

            Notifications::create('PATREON_REWARD', $patron->user, []);
        }

        $this->info('Claimed rewards for ' . count($patrons) . ' patrons.');
    }
}
