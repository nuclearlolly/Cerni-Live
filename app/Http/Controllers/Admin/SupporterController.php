<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency\Currency;
use App\Models\Item\Item;
use App\Models\Loot\LootTable;
use App\Models\Raffle\Raffle;
use App\Models\Rank\Rank;
use App\Models\Supporter\SupporterReward;
use App\Services\Supporter\SupporterService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SupporterController extends Controller {
    /*
    |--------------------------------------------------------------------------
    | Admin / Supporter Controller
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
        // groupBy month, and set all rewards that have no month to "All"
        $rewards = SupporterReward::where('type', 'Subscription')->orderBy('month')->get()->groupBy('month')->reverse()->mapWithKeys(function ($item, $key) {
            // If the key is null, set it to 'all'.
            if ($key == null) {
                $key = 'all';
            }

            // Return the item with the new key.
            return [$key => $item];
        });

        return view('admin.supporter.reward_index', [
            'rewards'    => $rewards,
            'rewardsNow' => SupporterReward::where('month', Carbon::now()->month)->get(),
            'items'      => Item::orderBy('name')->pluck('name', 'id'),
            'currencies' => Currency::where('is_user_owned', 1)->orderBy('name')->pluck('name', 'id'),
            'tables'     => LootTable::orderBy('name')->pluck('name', 'id'),
            'raffles'    => Raffle::where('rolled_at', null)->where('is_active', 1)->orderBy('name')->pluck('name', 'id'),
            'rank'       => Rank::find(config('lorekeeper.supporters.supporter_rank_id')),
            'shopOrders' => SupporterReward::where('type', 'Shop Order')->get()->groupBy('direct_link_code'),
        ]);
    }

    /**
     * Shows the create reward page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getCreateReward() {
        return view('admin.supporter.create_reward', [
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
        if ($id == 'all') {
            $rewards = SupporterReward::whereNull('month')->get();
        } else {
            $rewards = SupporterReward::where('month', $id)->get();
        }

        return view('admin.supporter.edit_reward', [
            'rewards'    => $rewards,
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
    public function postCreateReward(Request $request, SupporterService $service) {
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

        return redirect()->to('admin/supporter/rewards');
    }

    /**
     * Edits a reward.
     *
     * @param App\Services\RewardService $service
     * @param int|null                   $id
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function postEditReward(Request $request, SupporterService $service, $id) {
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

    /**************************************************************************************************
     *
     * SITE SPECIFIC
     *
    **************************************************************************************************/

    /**
     * Creates or Edits a Ko-Fi shop order association.
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function getCreateEditKofiShopOrder($id = null) {
        if ($id) {
            $order = SupporterReward::findOrFail($id);

            $loots = SupporterReward::where('type', 'Shop Order')->where('direct_link_code', $order->direct_link_code)->get();
        }

        return view('admin.supporter.kofi.create_edit_shop_order', [
            'order' => $order ?? new SupporterReward,
            'loots' => $loots ?? null,
        ]);
    }

    /**
     * Creates or Edits a Ko-Fi shop order association.
     *
     * @param int $id
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function postCreateEditKofiShopOrder(Request $request, SupporterService $service, $id = null) {
        $data = $request->only([
            'rewardable_type', 'rewardable_id', 'quantity', 'direct_link_code',
        ]);

        if ($service->createEditKofiShopOrder($data, $id)) {
            flash('Shop Order '.($id ? 'updated' : 'created').' successfully.')->success();
        } else {
            foreach ($service->errors()->getMessages()['error'] as $error) {
                flash($error)->error();
            }
        }

        return redirect()->to('admin/supporter/rewards');
    }
}
