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
            $data = $this->getInfo($patron_info);

            $user->patreon()->update([
                'pledge_start'       => Carbon::parse($data['pledge_start']),
                'last_charge_date'   => $data['last_paid'] ? Carbon::parse($data['last_paid']) : null,
                'patron_status'      => $data['status'],
                'last_charge_status' => $data['last_status'],
                'membership'         => $data['membership_type'],
                'avatar_url'         => $data['avatar'],
                'allow_login'        => 0,
                'data'               => [
                    'raw_info' => $patron_info,
                    'data'     => $data,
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
                    $data = $this->getInfo($patron);

                    $patron_info->update([
                        'pledge_start'       => Carbon::parse($data['pledge_start']),
                        'last_charge_date'   => $data['last_paid'] ? Carbon::parse($data['last_paid']) : null,
                        'patron_status'      => $data['status'],
                        'last_charge_status' => $data['last_status'],
                        'membership'         => $data['membership_type'],
                        'avatar_url'         => $data['avatar'],
                        'last_refresh'       => Carbon::now(),
                        'data'               => [
                            'raw_info' => $patron_info,
                            'data'     => $data,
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
                                $data = $this->getInfo($new_patron_info);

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
                                        'raw_info' => $new_patron_info,
                                        'data'     => $data,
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
     */
    private function getInfo($patron_info) {
        $data = [];
        // getting info
        $data['pledge_start'] = $patron_info['included'][0]['attributes']['pledge_relationship_start'];
        $data['status'] = $patron_info['included'][0]['attributes']['patron_status'];
        $data['last_paid'] = $patron_info['included'][0]['attributes']['last_charge_date'];
        $data['last_status'] = $patron_info['included'][0]['attributes']['last_charge_status'];
        $data['avatar'] = $patron_info['data']['attributes']['image_url'];
        $data['membership_type'] = $patron_info['included'][0]['attributes']['currently_entitled_amount_cents'];

        $data['is_monthly'] = true;
        // is_monthly is a weird one since its not directly supplied by the api.
        // Instead, we'll gather the existing monthly tiers from the rewards table and calculate if the user is on a yearly tier.
        $tiers = SupporterReward::where('type', 'Subscription')->pluck('tier')->toArray();
        if ($data['membership_type'] && in_array(number_format($data['membership_type'] / 100, 2), $tiers)) {
            return $data;
        }

        // we'll still convert the yearly to monthly equivalent and check if it matches.
        // this is to be sure that we're not instead on a tier without any rewards.
        $membership = $data['membership_type'];
        $membership = ceil((($membership / 12) / 100) * 1.1);
        $membership = number_format($membership, 2);
        foreach ($tiers as $tier) {
            if ($membership == $tier) {
                $data['is_monthly'] = false;
                break;
            }
        }

        return $data;
    }
}
