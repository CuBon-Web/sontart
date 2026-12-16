<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class ShippingCountry extends Model
{
    protected $table = 'shipping_countries';

    protected $fillable = [
        'continent_id',
        'code',
        'name',
    ];

    public function continent()
    {
        return $this->belongsTo(ShippingContinent::class, 'continent_id');
    }
}
