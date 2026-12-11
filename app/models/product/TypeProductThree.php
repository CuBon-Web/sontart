<?php

namespace App\models\product;

use Illuminate\Database\Eloquent\Model;

class TypeProductThree extends Model
{
    protected $table = "product_type_three";

    public function cate()
    {
        return $this->hasOne(Category::class, 'id', 'cate_id');
    }

    public function typecate()
    {
        return $this->hasOne(TypeProduct::class, 'id', 'type_id');
    }

    public function typetwo()
    {
        return $this->hasOne(TypeProductTwo::class, 'id', 'type_two_id');
    }

    public function saveTypeThree($request)
    {
        $cat = Category::where('id', $request->cate_id)->first('slug');
        $type = TypeProduct::where('id', $request->type_id)->first('slug');
        $typeTwo = TypeProductTwo::where('id', $request->type_two_id)->first('slug');
        $id = $request->id;
        $query = ($id != "") ? TypeProductThree::where('id', $id)->first() : null;
        if (!$query) {
            $query = new TypeProductThree();
        }
        $query->name = json_encode($request->name);
        $query->slug = to_slug($request->name[0]['content']);
        $query->content = $this->storeLang($request->content);
        $query->cate_id = $request->cate_id;
        $query->cate_slug = $cat ? $cat->slug : '';
        $query->type_id = $request->type_id;
        $query->type_slug = $type ? $type->slug : '';
        $query->type_two_id = $request->type_two_id;
        $query->type_two_slug = $typeTwo ? $typeTwo->slug : '';
        $query->status = $request->status;
        $query->avatar = $request->avatar;
        $query->save();
        return $query;
    }

    private function storeLang($value)
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $value;
    }
}
