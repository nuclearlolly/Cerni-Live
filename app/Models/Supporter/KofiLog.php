<?php

namespace App\Models\Supporter;

use App\Models\Model;
use App\Models\User\User;

class KofiLog extends Model {

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'data', 'has_claimed', 'type'
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kofi_logs';

    /**
     * Timestamps.
     */
    public $timestamps = true;

    /**
     * casts
     */
    public $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**********************************************************************************************

        RELATIONS

    **********************************************************************************************/

    /**
     * Get the user that made this contribution.
     */
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**********************************************************************************************

        ATTRIBUTES

    **********************************************************************************************/

    /**
     * Get the data attribute as an associative array.
     *
     * @return array
     */
    public function getDataAttribute() {
        if (!$this->id) {
            return null;
        }

        return json_decode($this->attributes['data'], true);
    }

    /**********************************************************************************************

        OTHER FUNCTIONS

    **********************************************************************************************/

    /**
     * Displays the Ko-fi log data in a meaningful way.
     */
    public function displayData() {
        if($this->type == 'Shop Order') {
            // display shop items
            $items = [];
            foreach ($this->data['shop_items'] as $item) {
                // currently does not display an associated item name
                $items[] = '<a href="https://ko-fi.com/s/'.$item['direct_link_code'].'">' . $item['direct_link_code'] . ' (' . $item['variation_name'] . ') x' . $item['quantity'] . '</a>';
            }
            return implode(', ', $items);
        } else {
            return ($this->data['amount'] . ' ' . $this->data['currency']) .
            ($this->type == 'Subscription' && $this->data['is_first_subscription_payment'] ? '<span class="badge badge-success btn-sm ml-2">First Subscription</span>' : null);
        }
    }
}
