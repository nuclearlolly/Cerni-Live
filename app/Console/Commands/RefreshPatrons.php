<?php

namespace App\Console\Commands;

use App\Models\User\UserPatreon;
use App\Services\Supporter\PatreonManager;
use Illuminate\Console\Command;

class RefreshPatrons extends Command {
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'refresh-patrons';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refreshes the user patron info.';

    /**
     * Create a new command instance.
     */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle() {
        //
        $service = new PatreonManager;
        $patrons = UserPatreon::where('refresh_token', '!=', null)->get();

        foreach ($patrons as $patron) {
            $service->refresh($patron->user);
        }

        // call the claim rewards command
        $this->call('claim-patreon-rewards');
    }
}
