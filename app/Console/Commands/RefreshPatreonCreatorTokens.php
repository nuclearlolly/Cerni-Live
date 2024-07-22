<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Patreon\API;
use Patreon\OAuth;

class RefreshPatreonCreatorTokens extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'refresh-patreon-creator-tokens';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refreshes the creator tokens for the patreon API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $client_id = config('lorekeeper.supporters.patreon.client_id');
        $client_secret = config('lorekeeper.supporters.patreon.client_secret');
        $redirectUrl = url('patreon/refresh-creator-tokens');

        $oauth = new OAuth($this->client_id, $this->client_secret);

        $creatorRefreshToken = env('PATREON_CREATOR_REFRESH_TOKEN');
        $data = $oauth->refresh_token($creatorRefreshToken, $redirectUrl);
    }
}
