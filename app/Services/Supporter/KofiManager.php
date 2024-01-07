<?php

namespace App\Services\Supporter;

use App\Models\Currency\Currency;
use App\Models\Item\Item;
use App\Models\Loot\LootTable;
use App\Models\Raffle\Raffle;
use App\Models\Supporter\KofiLog;
use App\Models\Supporter\SupporterReward;
use App\Models\User\User;
use App\Models\Rank\Rank;
use App\Services\Service;
use Carbon\Carbon;
use DB;
use Auth;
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

            $log = KofiLog::create([
                'type'       => $data['type'],
                'user_id'    => User::where('email', $data['email'])->first() ? User::where('email', $data['email'])->first()->id : null,
                'data'       => json_encode($data),
                'created_at' => Carbon::parse($data['timestamp']),
            ]);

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

            $raw_rewards = SupporterReward::where('month', $month)->where(function ($query) use ($user) {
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
     */
    public function claimKofiShopOrder($kofi) {
        DB::beginTransaction();

        try {
            $codes = [];
            foreach($kofi->data['shop_items'] as $item) {
                $rewards = SupporterReward::where('type', 'Shop Order')->where('direct_link_code', $item['direct_link_code'])->get();

                if (!$rewards->count()) {
                    // no rewards to claim
                    continue;
                }

                $codes[] = $item['direct_link_code'];

                $assets = createAssetsArray(false);
                foreach ($rewards as $reward) {
                    addAsset($assets, $reward->reward, $reward->quantity);
                }
            }

            $logType = 'Ko-Fi Rewards';
            $data = [
                'data' => 'Received rewards for Ko-Fi Shop Order [' . implode(', ', $codes) . ']',
            ];

            if (!$rewards = fillUserAssets($assets, null, $kofi->user, $logType, $data)) {
                throw new \Exception('Failed to distribute rewards to user.');
            }

            $kofi->has_claimed = 1;
            $kofi->save();

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }
}
