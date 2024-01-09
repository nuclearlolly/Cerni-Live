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
        'last_refresh', 'has_claimed',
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
        return (Carbon::now()->month == $this->last_charge_date->month && Carbon::now()->year == $this->last_charge_date->year);
    }

    /**
     * Returns if the user is an actively supporting member.
     */
    public function getActiveAttribute() {
        return ($this->patron_status == 'active_patron' || (config('lorekeeper.supporters.supporter_rank_reset') ? false : $this->patron_status == 'former_patron'))
        && (config('lorekeeper.supporters.supporter_rank_reset') ? $this->checkIfDatePaid : true);
    }
}
