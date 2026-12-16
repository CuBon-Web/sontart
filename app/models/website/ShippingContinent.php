<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class ShippingContinent extends Model
{
    protected $table = 'shipping_continents';

    protected $fillable = [
        'name',
        'fee',
        'is_fallback',
        'sort',
    ];

    public function countries()
    {
        return $this->hasMany(ShippingCountry::class, 'continent_id');
    }
}
