<?php

namespace App\Services\Supporter;

use App\Models\Rank\Rank;
use App\Models\Supporter\SupporterReward;
use App\Models\User\User;
use App\Services\Service;
use Auth;
use Carbon\Carbon;
use DB;
use Patreon\API;
use Patreon\OAuth;

class PatreonManager extends Service {
    /**
     *  Links a user's patreon.
     *
     * @param User  $user
     * @param mixed $patron_info
     * @param mixed $access_token
     * @param mixed $refresh_token
     */
    public function linkPatreon($user, $patron_info, $access_token, $refresh_token) {
        DB::beginTransaction();

        try {
            if (!is_array($patron_info)) {
                throw new \Exception('No data found.');
            }
            if (!array_key_exists('included', $patron_info)) {
                throw new \Exception('You are not a patron.');
            }
            // we can get access and token from patron info but whatever
            if (!Auth::user()->patreon) {
                Auth::user()->patreon()->create([
                    'user_id'       => Auth::user()->id,
                    'access_token'  => $access_token,
                    'refresh_token' => $refresh_token,
                ]);
            } else {
                Auth::user()->patreon()->update([
                    'access_token'  => $access_token,
                    'refresh_token' => $refresh_token,
                ]);
            }
            // getting info
            $data = $this->getInfo($access_token, $patron_info);

            $user->patreon()->update([
                'pledge_start'       => Carbon::parse($data['pledge_start']),
                'last_charge_date'   => $data['last_paid'] ? Carbon::parse($data['last_paid']) : null,
                'patron_status'      => $data['status'],
                'last_charge_status' => $data['last_status'],
                'membership'         => $data['membership_type'],
                'avatar_url'         => $data['avatar'],
                'allow_login'        => 0,
                'data'               => [
                    'is_monthly'     => $data['data']['is_monthly'],
                    'entitled_tiers' => $data['data']['entitled_tiers'],
                    'raw_info'       => $patron_info,
                    'data'           => $data,
                ],
            ]);

            // granting rank
            if (config('lorekeeper.supporters.supporter_rank_id') && Rank::find(config('lorekeeper.supporters.supporter_rank_id'))) {
                $rank = Rank::find(config('lorekeeper.supporters.supporter_rank_id'));
                // first check if user already has rank greater than supporter rank
                if (!Auth::user()->rank->sort > $rank->sort && Auth::user()->patreon->active) {
                    Auth::user()->rank_id = $rank->id;
                    Auth::user()->save();
                }
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Refreshes a user's patreon info.
     *
     * @param mixed $user
     */
    public function refresh($user) {
        DB::beginTransaction();

        try {
            $patron_info = $user->patreon;

            if ($patron_info->access_token) {
                $client = new API($patron_info->access_token);
                $patron = $client->fetch_user();
                // if $patron is a string and includes 'errors'
                if (is_string($patron) && strpos($patron, 'errors')) {
                    flash('Your access token has expired, please login again.')->warning();

                    $user->patreon()->update([
                        'allow_login' => 1,
                    ]);

                    return $this->commitReturn(true);
                }
                if (is_string($patron) || !array_key_exists('included', $patron)) {
                    throw new \Exception('You are not a patron.');
                }

                if (is_array($patron)) {
                    $data = $this->getInfo($patron_info->access_token, $patron);

                    $patron_info->update([
                        'pledge_start'       => Carbon::parse($data['pledge_start']),
                        'last_charge_date'   => $data['last_paid'] ? Carbon::parse($data['last_paid']) : null,
                        'patron_status'      => $data['status'],
                        'last_charge_status' => $data['last_status'],
                        'membership'         => $data['membership_type'],
                        'avatar_url'         => $data['avatar'],
                        'last_refresh'       => Carbon::now(),
                        'data'               => [
                            'is_monthly'     => $data['data']['is_monthly'],
                            'entitled_tiers' => $data['data']['entitled_tiers'],
                            'raw_info'       => $patron_info,
                            'data'           => $data,
                        ],
                    ]);

                    // granting rank
                    if (config('lorekeeper.supporters.supporter_rank_id') && Rank::find(config('lorekeeper.supporters.supporter_rank_id'))) {
                        $rank = Rank::find(config('lorekeeper.supporters.supporter_rank_id'));
                        // first check if user already has rank greater than supporter rank
                        if (!Auth::user()->rank->sort > $rank->sort && Auth::user()->patreon->active) {
                            Auth::user()->rank_id = $rank->id;
                            Auth::user()->save();
                        }
                    }

                    return $this->commitReturn(true);
                }
                // if patron could not be found / access token is expired
                else {
                    if (!$patron_info->refresh_token) {
                        flash('Could not use refresh token. Please login again.')->warning();
                    } else {
                        $oAuth = new OAuth();
                        $refresh = $oAuth->refresh_token($patron_info->refresh_token, url('supporter/patreon/link'));

                        $new_access_token = $refresh['access_token'] ?? null;
                        $new_refresh_token = $refresh['refresh_token'] ?? null;

                        //  getting new tokens
                        if (!is_array($refresh) || !isset($refresh['access_token']) || !isset($refresh['refresh_token'])) {
                            flash('Could not use refresh token. Please login again.')->warning();

                            $user->patreon()->update([
                                'allow_login' => 1,
                            ]);

                            return $this->commitReturn(true);
                        } else {
                            // connecting again
                            $refresh_client = new API($new_access_token);
                            $new_patron_info = $refresh_client->fetch_user();

                            if (!in_array('included', $new_patron_info)) {
                                throw new \Exception('You are not a patron.');
                            }

                            if (is_array($patron)) {
                                $data = $this->getInfo($new_access_token, $new_patron_info);

                                $user->patreon()->update([
                                    'pledge_start'       => Carbon::parse($data['pledge_start']),
                                    'last_charge_date'   => $data['last_paid'] ? Carbon::parse($data['last_paid']) : null,
                                    'patron_status'      => $data['status'],
                                    'last_charge_status' => $data['last_status'],
                                    'membership'         => $data['membership_type'],
                                    'avatar_url'         => $data['avatar'],
                                    'access_token'       => $new_access_token,
                                    'refresh_token'      => $new_refresh_token,
                                    'last_refresh'       => Carbon::now(),
                                    'data'               => [
                                        'is_monthly'     => $data['data']['is_monthly'],
                                        'entitled_tiers' => $data['data']['entitled_tiers'],
                                        'raw_info'       => $new_patron_info,
                                        'data'           => $data,
                                    ],
                                ]);

                                // granting rank
                                if (config('lorekeeper.supporters.supporter_rank_id') && Rank::find(config('lorekeeper.supporters.supporter_rank_id'))) {
                                    $rank = Rank::find(config('lorekeeper.supporters.supporter_rank_id'));
                                    // first check if user already has rank greater than supporter rank
                                    if (!Auth::user()->rank->sort > $rank->sort && Auth::user()->patreon->active) {
                                        Auth::user()->rank_id = $rank->id;
                                        Auth::user()->save();
                                    }
                                }

                                return $this->commitReturn(true);
                            }
                        }
                    }
                }
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Claims rewards for a user.
     *
     * @param mixed $user
     */
    public function claimPatreonRewards($user) {
        DB::beginTransaction();

        try {
            $month = Carbon::now()->month;
            $raw_rewards = SupporterReward::where('type', 'Subscription')->where(function ($query) use ($month) {
                $query->where('month', $month)
                    ->orwhereNull('month');
            })->where(function ($query) use ($user) {
                $query->where('lock_tier', 0)->where('tier', '<=', $user->patreon->tier())
                    ->orWhere('lock_tier', 1)->where('tier', $user->patreon->tier())
                    ->orWhereNull('tier');
            })->get();

            if (!count($raw_rewards)) {
                throw new \Exception('There are no rewards you are eligible for.');
            }

            $rewards = createAssetsArray(false);
            foreach ($raw_rewards as $reward) {
                addAsset($rewards, $reward->reward, $reward->quantity);
            }

            $logType = 'Patreon Rewards';
            $data = [
                'data' => 'Received rewards for pledging',
            ];

            if (!$rewards = fillUserAssets($rewards, null, $user, $logType, $data)) {
                throw new \Exception('Failed to distribute rewards to user.');
            }

            $user->patreon->has_claimed = 1;
            $user->patreon->save();

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Gets info - extra code reduction.
     *
     * @param mixed $patron_info
     * @param mixed $user_access_token
     */
    private function getInfo($user_access_token, $patron_info) {
        $patronData = [];
        // getting info
        $patronData['pledge_start'] = $patron_info['included'][0]['attributes']['pledge_relationship_start'];
        $patronData['status'] = $patron_info['included'][0]['attributes']['patron_status'];
        $patronData['last_paid'] = $patron_info['included'][0]['attributes']['last_charge_date'];
        $patronData['last_status'] = $patron_info['included'][0]['attributes']['last_charge_status'];
        $patronData['avatar'] = $patron_info['data']['attributes']['image_url'];
        $patronData['membership_type'] = $patron_info['included'][0]['attributes']['currently_entitled_amount_cents'];

        // now we need to get:
        // 1. the pledge_cadence, this determines if we're monthly or yearly
        // 2. the currently_entitled_tiers, this determines what tiers we're entitled to
        $data = [];
        $userClient = new API($user_access_token);
        $creatorClient = new API(env('PATREON_CREATOR_ACCESS_TOKEN'));

        $pledge_cadence = $userClient->get_data('identity?include=memberships&fields'.urlencode('[member]').'=pledge_cadence');
        $pledge_cadence = $pledge_cadence['included'][0]['attributes']['pledge_cadence'];

        $entitled_tiers = $creatorClient->fetch_member_details($patron_info['included'][0]['id']);
        $campaign_tiers = $creatorClient->get_data('campaigns/'.$entitled_tiers['data']['relationships']['campaign']['data']['id'].'?include=tiers&fields'.urlencode('[tiers]').'=amount_cents');
        $tiers = $entitled_tiers['data']['relationships']['currently_entitled_tiers']['data'];

        $entitled_tiers = [];
        $campaign_tiers = json_decode($campaign_tiers, true);
        foreach ($tiers as $tier) {
            $entitled_tiers[] = $campaign_tiers['included'][array_search($tier['id'], array_column($campaign_tiers['included'], 'id'))]['attributes']['amount_cents'];
        }

        $patreonData['data'] = [
            'is_monthly'     => $pledge_cadence == 1 ? true : false,
            'entitled_tiers' => $entitled_tiers,
        ];

        return $patronData;
    }
}
