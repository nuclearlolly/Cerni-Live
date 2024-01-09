<?php

namespace App\Services\Supporter;

use App\Models\Supporter\SupporterReward;
use App\Models\User\User;
use App\Services\Service;
use DB;

class SupporterService extends Service {
    /**
     * Creates a specific month's rewards.
     *
     * @param array $data
     *
     * @return bool
     */
    public function createMonth($data) {
        DB::beginTransaction();

        try {
            if ($data['month'] == 'all') {
                $data['month'] = null;
            }

            $this->populateRewards($data);

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Updates a specific month's rewards.
     *
     * @param int   $id
     * @param array $data
     *
     * @return bool
     */
    public function editMonth($id, $data) {
        DB::beginTransaction();

        try {
            $data['month'] = ($id == 'all') ? null : $id;

            $this->populateRewards($data);

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**********************************************************************************************
     *
     *   SITE SPECIFIC
     *
    **********************************************************************************************/

    /**
     * Creates or Edits a Ko-Fi shop order association.
     *
     * @param int   $id
     * @param mixed $data
     */
    public function createEditKofiShopOrder($data, $id = null) {
        DB::beginTransaction();

        try {
            // Clear the old rewards...
            $rewards = SupporterReward::where('type', 'Shop Order')->where('direct_link_code', $data['direct_link_code']);
            $rewards->delete();

            if (isset($data['rewardable_type'])) {
                foreach ($data['rewardable_type'] as $key => $type) {
                    SupporterReward::create([
                        'type'             => 'Shop Order',
                        'rewardable_type'  => $type,
                        'rewardable_id'    => $data['rewardable_id'][$key],
                        'quantity'         => $data['quantity'][$key],
                        'direct_link_code' => $data['direct_link_code'],
                    ]);
                }
            }

            return $this->commitReturn(true);
        } catch (\Exception $e) {
            $this->setError('error', $e->getMessage());
        }

        return $this->rollbackReturn(false);
    }

    /**
     * Processes user input for creating/updating rewards.
     *
     * @param array $data
     */
    private function populateRewards($data) {
        // Clear the old rewards...
        if ($data['month'] == null) {
            $rewards = SupporterReward::whereNull('month');
        } else {
            $rewards = SupporterReward::where('month', $data['month']);
        }
        $rewards->delete();

        if (isset($data['rewardable_type'])) {
            foreach ($data['rewardable_type'] as $key => $type) {
                if (!isset($data['lock_tier'][$key])) {
                    $data['lock_tier'][$key] = 0;
                }
                SupporterReward::create([
                    'month'           => $data['month'] ?? null,
                    'rewardable_type' => $type,
                    'rewardable_id'   => $data['rewardable_id'][$key],
                    'quantity'        => $data['quantity'][$key],
                    'tier'            => $data['tier'][$key],
                    'lock_tier'       => $data['tier'][$key] ? $data['lock_tier'][$key] : 0,
                ]);
            }
        }
    }
}
