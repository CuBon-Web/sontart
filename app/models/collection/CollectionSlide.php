<?php

namespace App\models\collection;

use Illuminate\Database\Eloquent\Model;

class CollectionSlide extends Model
{
    protected $table = 'collection_slides';

    public function page()
    {
        return $this->belongsTo(CollectionPage::class, 'page_id');
    }
}
