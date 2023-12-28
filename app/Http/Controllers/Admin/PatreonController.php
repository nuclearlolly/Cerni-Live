<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency\Currency;
use App\Models\Item\Item;
use App\Models\Loot\LootTable;
use App\Models\Raffle\Raffle;
use App\Models\User\PatreonReward;
use App\Models\User\UserPatreon;
use App\Models\Rank\Rank;
use App\Services\Patreon\PatreonManager;
use App\Services\Patreon\PatreonService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PatreonController extends Controller {
    /*
    |--------------------------------------------------------------------------
    | Admin / Patreon Controller
    |--------------------------------------------------------------------------
    |
    | Handles creation/editing of rewards.
    |
    */

    public function __construct() {
        // get current month from string aka month name
        $this->months = [
            1  => 'January',
            2  => 'February',
            3  => 'March',
            4  => 'April',
            5  => 'May',
            6  => 'June',
            7  => 'July',
            8  => 'August',
            9  => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December',
        ];
    }

    /**
     * Shows the reward index.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getRewardIndex(Request $request) {
        return view('admin.patreon.reward_index', [
            'rewards'    => PatreonReward::all()->groupBy('month')->sortBy('month')->reverse(),
            'rewardsNow' => PatreonReward::where('month', Carbon::now()->month)->get(),
            'items'      => Item::orderBy('name')->pluck('name', 'id'),
            'currencies' => Currency::where('is_user_owned', 1)->orderBy('name')->pluck('name', 'id'),
            'tables'     => LootTable::orderBy('name')->pluck('name', 'id'),
            'raffles'    => Raffle::where('rolled_at', null)->where('is_active', 1)->orderBy('name')->pluck('name', 'id'),
            'rank'       => Rank::find(config('lorekeeper.supporters.supporter_rank_id')),
        ]);
    }

    /**
     * Shows the create reward page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getCreateReward() {
        return view('admin.patreon.create_reward', [
            'months'     => $this->months,
            'items'      => Item::orderBy('name')->pluck('name', 'id'),
            'currencies' => Currency::where('is_user_owned', 1)->orderBy('name')->pluck('name', 'id'),
            'tables'     => LootTable::orderBy('name')->pluck('name', 'id'),
            'raffles'    => Raffle::where('rolled_at', null)->where('is_active', 1)->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * Shows the edit reward page.
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getEditReward($id) {
        return view('admin.patreon.edit_reward', [
            'rewards'    => $rewards = PatreonReward::where('month', $id)->get(),
            'id'         => $id,
            'items'      => Item::orderBy('name')->pluck('name', 'id'),
            'currencies' => Currency::where('is_user_owned', 1)->orderBy('name')->pluck('name', 'id'),
            'tables'     => LootTable::orderBy('name')->pluck('name', 'id'),
            'raffles'    => Raffle::where('rolled_at', null)->where('is_active', 1)->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    /**
     * Creates a reward.
     *
     * @param App\Services\RewardService $service
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postCreateReward(Request $request, PatreonService $service) {
        $data = $request->only([
            'month', 'rewardable_type', 'rewardable_id', 'quantity', 'tier', 'lock_tier',
        ]);
        if ($service->createMonth($data)) {
            flash('Rewards updated successfully.')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('admin/patreon/rewards');
    }

    /**
     * edits a reward.
     *
     * @param App\Services\RewardService $service
     * @param int|null                   $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postEditReward($id, Request $request, PatreonService $service) {
        $data = $request->only([
            'rewardable_type', 'rewardable_id', 'quantity', 'tier', 'lock_tier',
        ]);
        if ($service->editMonth($id, $data)) {
            flash('Rewards updated successfully.')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->back();
    }
}
