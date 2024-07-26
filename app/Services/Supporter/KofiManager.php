<?php

namespace App\Services\Supporter;

use App\Facades\Notifications;
use App\Models\Rank\Rank;
use App\Models\Supporter\KofiLog;
use App\Models\Supporter\SupporterReward;
use App\Models\User\User;
use App\Services\Service;
use Carbon\Carbon;
use DB;
use Log;

class KofiManager extends Service {
    /**
     * Adds a log to the database.
     *
     * @param array $data
     */
    public function addKofiLog($data) {
        DB::beginTransaction();

        try {
            if ($data['verification_token'] != config('lorekeeper.supporters.kofi.verification_token')) {
                throw new \Exception('Verification token does not match.');
            }

            $user = User::where('email', $data['email'])->first() ? User::where('email', $data['email'])->first() : null;

            $log = KofiLog::create([
                'type'       => $data['type'],
                'user_id'    => $user ? $user->id : null,
                'data'       => json_encode($data),
                'created_at' => Carbon::parse($data['timestamp']),
            ]);

            Log::info('Ko-Fi Log: '.$data['type'].' log');

            if ($log->type == 'Subscription') {
                $this->claimKofiSubRewards($log->user);
            } elseif ($log->type == 'Shop Order') {
                $this->claimKofiShopOrder($log);
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Claims rewards for a user from their subscription.
     *
     * @param mixed $user
     */
    public function claimKofiSubRewards($user) {
        DB::beginTransaction();

        try {
            $month = Carbon::now()->month;

            // find the current ko-fi subscription log
            $log = KofiLog::where('user_id', $user->id)->where('type', 'Subscription')->orderBy('created_at', 'desc')->first();
            $date = Carbon::now()->subMonth();
            if (!$log || $log->created_at->lt($date)) {
                throw new \Exception('There is no subscription payment logged for this month. If you have subscribed this month, please wait a few minutes and try again.');
            }

            $raw_rewards = SupporterReward::where('type', 'Subscription')->where(function ($query) use ($month) {
                $query->where('month', $month)
                    ->orwhereNull('month');
            })->where(function ($query) use ($log) {
                $query->where('lock_tier', 0)->where('tier', '<=', $log->data['amount'])
                    ->orWhere('lock_tier', 1)->where('tier', $log->data['amount'])
                    ->orWhereNull('tier');
            })->get();

            if (!count($raw_rewards)) {
                throw new \Exception('There are no rewards you are eligible for.');
            }

            $rewards = createAssetsArray(false);
            foreach ($raw_rewards as $reward) {
                addAsset($rewards, $reward->reward, $reward->quantity);
            }

            $logType = 'Ko-Fi Subscription Rewards';
            $data = [
                'data' => 'Received rewards for subscribing to Ko-Fi',
            ];

            if (!$rewards = fillUserAssets($rewards, null, $user, $logType, $data)) {
                throw new \Exception('Failed to distribute rewards to user.');
            }

            $log->has_claimed = true;
            $log->save();

            Notifications::create('KOFI_REWARD', $kofi->user, []);

            // granting rank
            if (config('lorekeeper.supporters.supporter_rank_id') && Rank::find(config('lorekeeper.supporters.supporter_rank_id'))) {
                $rank = Rank::find(config('lorekeeper.supporters.supporter_rank_id'));
                // first check if user already has rank greater than supporter rank
                if (!$user->rank->sort > $rank->sort) {
                    $user->rank_id = $rank->id;
                    $user->save();
                }
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Claims a Ko-Fi shop order.
     *
     * @param mixed $kofi
     */
    public function claimKofiShopOrder($kofi) {
        DB::beginTransaction();

        try {
            $codes = [];
            $assets = createAssetsArray(false);
            $has_rewards = false;
            foreach ($kofi->data['shop_items'] as $item) {
                $rewards = SupporterReward::where('type', 'Shop Order')->where('direct_link_code', $item['direct_link_code'])->get();

                if (!$rewards->count()) {
                    // no rewards to claim
                    continue;
                } else {
                    $has_rewards = true;
                }

                $codes[] = $item['direct_link_code'];

                foreach ($rewards as $reward) {
                    addAsset($assets, $reward->reward, $reward->quantity * $item['quantity']);
                }
            }

            if (!$has_rewards) {
                return $this->commitReturn(true);
            }

            $logType = 'Ko-Fi Rewards';
            $data = [
                'data' => 'Received rewards for Ko-Fi Shop Order ['.implode(', ', $codes).']',
            ];

            if (!fillUserAssets($assets, null, $kofi->user, $logType, $data)) {
                throw new \Exception('Failed to distribute rewards to user.');
            }

            Notifications::create('KOFI_REWARD', $kofi->user, []);

            $kofi->has_claimed = 1;
            $kofi->save();

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Claims an old subscription that has passed.
     *
     * @param mixed $user
     * @param mixed $id
     */
    public function claimOldKofiRewards($user, $id) {
        DB::beginTransaction();

        try {
            $kofi = KofiLog::where('id', $id)->where('user_id', $user->id)->where('type', 'Subscription')->first();
            if (!$kofi) {
                throw new \Exception('There is no subscription payment logged for that id.');
            }

            $raw_rewards = SupporterReward::where('type', 'Subscription')->where(function ($query) use ($kofi) {
                $query->where('month', $kofi->created_at->month)
                    ->orwhereNull('month');
            })->where(function ($query) use ($kofi) {
                $query->where('lock_tier', 0)->where('tier', '<=', $kofi->data['amount'])
                    ->orWhere('lock_tier', 1)->where('tier', $kofi->data['amount'])
                    ->orWhereNull('tier');
            })->get();

            if (!count($raw_rewards)) {
                throw new \Exception('There are no rewards you are eligible for.');
            }

            $rewards = createAssetsArray(false);
            foreach ($raw_rewards as $reward) {
                addAsset($rewards, $reward->reward, $reward->quantity);
            }

            $logType = 'Ko-Fi Subscription Rewards';
            $data = [
                'data' => 'Received rewards for subscribing to Ko-Fi',
            ];

            if (!fillUserAssets($rewards, null, $kofi->user, $logType, $data)) {
                throw new \Exception('Failed to distribute rewards to user.');
            }

            $kofi->has_claimed = 1;
            $kofi->save();

            flash(createRewardsString($rewards))->success();

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }
}
