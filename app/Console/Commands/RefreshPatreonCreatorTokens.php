<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Log;
use Patreon\OAuth;

class RefreshPatreonCreatorTokens extends Command {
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
    public function handle() {
        //
        if (!config('lorekeeper.supporters.patreon.enabled')) {
            return;
        }

        $client_id = config('lorekeeper.supporters.patreon.client_id');
        $client_secret = config('lorekeeper.supporters.patreon.client_secret');
        $redirectUrl = url('patreon/refresh-creator-tokens');

        $oauth = new OAuth($client_id, $client_secret);

        $creatorRefreshToken = env('PATREON_CREATOR_REFRESH_TOKEN');
        if (!$creatorRefreshToken) {
            $this->error('Creator refresh token not set in .env');

            Log::error('Creator refresh token not set in .env');

            return;
        }
        $data = $oauth->refresh_token($creatorRefreshToken, $redirectUrl);
        if (!isset($data['access_token']) || !isset($data['refresh_token'])) {
            $this->error('Failed to refresh creator tokens');

            Log::error('Failed to refresh creator tokens');

            return;
        }

        $tokens = [
            'PATREON_CREATOR_ACCESS_TOKEN'  => $data['access_token'],
            'PATREON_CREATOR_REFRESH_TOKEN' => $data['refresh_token'],
        ];

        Log::info('[PATREON_CREATOR_TOKENS] Creator tokens refreshed: '.json_encode($tokens));

        $this->setEnvVariables($tokens);
    }

    /**
     * Set the environment variables by replacing the existing values in the file.
     */
    private function setEnvVariables(array $variables) {
        $envFile = base_path('.env');
        $envContent = file($envFile, FILE_IGNORE_NEW_LINES);

        foreach ($variables as $key => $value) {
            $found = false;
            foreach ($envContent as $index => $line) {
                if (strpos($line, $key.'=') === 0) {
                    $envContent[$index] = $key.'='.$value;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $envContent[] = $key.'='.$value;
            }
        }

        file_put_contents($envFile, implode(PHP_EOL, $envContent));
    }
}
