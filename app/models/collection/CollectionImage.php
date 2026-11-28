<?php

namespace App\models\collection;

use Illuminate\Database\Eloquent\Model;

class CollectionImage extends Model
{
    protected $table = 'collection_images';

    public function collection()
    {
        return $this->belongsTo(Collection::class, 'collection_id');
    }
}
