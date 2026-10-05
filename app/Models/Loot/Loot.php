<?php

namespace App\Models\Loot;

use App\Models\Award\Award;
use App\Models\Currency\Currency;
use App\Models\Item\Item;
use App\Models\Item\ItemCategory;
use App\Models\Model;
use App\Models\Pet\Pet;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Loot extends Model {
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'loot_table_id', 'rewardable_type', 'rewardable_id',
        'quantity', 'weight', 'data',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'loots';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'data' => 'array',
    ];

    /**
     * Validation rules for creation.
     *
     * @var array
     */
    public static $createRules = [
        'rewardable_type' => 'nullable',
        'rewardable_id'   => 'nullable',
        'quantity'        => 'required|integer|min:1',
        'weight'          => 'required|integer|min:1',
    ];

    /**
     * Validation rules for updating.
     *
     * @var array
     */
    public static $updateRules = [
        'rewardable_type' => 'nullable',
        'rewardable_id'   => 'nullable',
        'quantity'        => 'required|integer|min:1',
        'weight'          => 'required|integer|min:1',
    ];

    /**********************************************************************************************

        RELATIONS

    **********************************************************************************************/

    /**
     * Get the reward attached to the loot entry.
     */
    public function reward() {
        return $this->morphTo('reward', 'rewardable_type', 'rewardable_id');
        // 'None' is implicitly handled by morphTo.
    }

    /**********************************************************************************************

        ACCESSORS

    **********************************************************************************************/

    /**
     * Get the data attribute as an associative array.
     *
     * @return array
     */
    public function getDataAttribute()
    {
        if (!$this->attributes['data']) return null;
        return json_decode($this->attributes['data'], true);
    }

    /**
     * Display the loot item and link to it's encylopedia entry.
     *
     * @return string
     */
    public function getDisplayNameAttribute()
    {
        // Adds spaces to the rewardable_type between capital letters
        $displayType = preg_replace('/(?<!\ )[A-Z]/', ' $0', $this->rewardable_type);

        if($this->rewardable_type == 'None')
            return 'No Loot Drop';
        else
            return $displayType.' : <a href="'.$this->reward->url.'">'.$this->reward->name.'</a>';
    }

    /**
     * Displays the drop rate of a loot.
     *
     * @return string
     */
    public function getDropRateAttribute()
    {
        $totalWeight = Loot::where('loot_table_id', $this->loot_table_id)->sum('weight');
        $dropRate = $this->weight / $totalWeight * 100;
        return number_format((float)$dropRate, 2, '.', '').'%';
    }
    /**
     * Override the rewardable type value
     * we get None for site functions, but null for database relationship.
     */
    protected function rewardableType(): Attribute {
        return Attribute::make(
            get: fn (?string $value) => $value ? $value : 'None',
            set: fn (?string $value) => $value,
        );
    }
}
