<?php

namespace App\models\website;

use Illuminate\Database\Eloquent\Model;

class ShippingRate extends Model
{
    protected $table = 'shipping_rates';

    protected $fillable = [
        'zone',
        'label',
        'fee',
    ];
}
