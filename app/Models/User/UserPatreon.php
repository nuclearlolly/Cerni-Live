<?php

namespace App\Models\User;

use App\Models\Model;
use Carbon\Carbon;

class UserPatreon extends Model {
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'pledge_start', 'membership', 'last_charge_date', 'last_charge_status', 'patron_status', 'avatar_url', 'access_token', 'refresh_token',
        'last_refresh', 'has_claimed', 'data',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'user_patreons';

    /**
     * Whether the model contains timestamps to be saved and updated.
     *
     * @var string
     */
    public $casts = [
        'pledge_start'     => 'datetime',
        'last_charge_date' => 'datetime',
        'last_refresh'     => 'datetime',
        'data'             => 'array',
    ];

    /**
     * The primary key of the model.
     *
     * @var string
     */
    public $primaryKey = 'user_id';

    /**********************************************************************************************

        RELATIONS

    **********************************************************************************************/

    /**
     * Get the user who owns this info.
     */
    public function user() {
        return $this->belongsTo('App\Models\User\User');
    }

    /**********************************************************************************************

        SCOPES

    **********************************************************************************************/

    /**
     * returns all patrons who have paid within this year.
     *
     * @param mixed $query
     */
    public function scopeWithRecentPayments($query) {
        return $query->where('last_charge_status', 'Paid')
            ->where('patron_status', 'active_patron')
            ->whereYear('last_charge_date', Carbon::now()->year);
    }

    /**********************************************************************************************

        ATTRIBUTES

    **********************************************************************************************/

    /**
     * Gets the user's patreon avatar.
     */
    public function getAvatarAttribute() {
        if ($this->avatar_url != null) {
            return '<img src="'.$this->avatar_url.'" style="width:125px; height:125px; float:left; border-radius:50%; margin-right:25px;">';
        } else {
            return null;
        }
    }

    /**
     * Checks if the last payment was made within this month.
     */
    public function getCheckIfDatePaidAttribute() {
        if (isset($this->data['data']['is_monthly']) && !$this->data['data']['is_monthly']) {
            // make sure last charge date was this year and has passed
            return ($this->last_charge_date->year == Carbon::now()->year) && ($this->last_charge_date->lt(Carbon::now())) && $this->last_charge_status == 'Paid';
        }

        if (config('lorekeeper.supporters.patreon.date_check')) {
            return ($this->last_charge_date->diffInDays(Carbon::now()) <= 30) && ($this->last_charge_status == 'Paid')
            // make sure the date is > today, ex if the last charge was on the 15th we want to make sure its < the 15th of the next month
            && ($this->last_charge_date->addMonth()->gt(Carbon::now()));
        }

        return (Carbon::now()->month == $this->last_charge_date->month && Carbon::now()->year == $this->last_charge_date->year) && ($this->last_charge_status == 'Paid');
    }

    /**
     * Returns if the user is an actively supporting member.
     */
    public function getActiveAttribute() {
        return ($this->patron_status == 'active_patron' || (config('lorekeeper.supporters.supporter_rank_reset') ? false : $this->patron_status == 'former_patron'))
        && (config('lorekeeper.supporters.supporter_rank_reset') ? $this->checkIfDatePaid : true);
    }

    /**
     * Returns the patron's membership tier formatted as 0.00 and corrected if yearly.
     */
    public function tier() {
        // technically a user can have mutliple entitled tiers,
        // but here we're going to consider the highest one since
        // functionally patreon does not support multiple tiers (a whole other can of worms)

        // if we don't have the entitled_tiers set, return the membership instead
        if (!isset($this->data['data']['entitled_tiers'])) {
            return number_format($this->membership / 100, 2);
        }

        // find the highest tier in $this->data['entitled_tiers']
        if (count($this->data['data']['entitled_tiers']) > 0) {
            $tier = 0;
            foreach ($this->data['data']['entitled_tiers'] as $entitled_tier) {
                if ($entitled_tier > $tier) {
                    $tier = $entitled_tier;
                }
            }
        } else {
            $tier = $data['data']['entitled_tiers'][0];
        }

        return number_format($tier / 100, 2);
    }
}
