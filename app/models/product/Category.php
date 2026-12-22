<?php

namespace App\models\product;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use File;
use App\models\language\Language;
use App\models\product\Product;
use App\models\product\TypeProduct;
use App\models\tag\TagCate;

class Category extends Model
{
    protected $table = "product_category";
    public function rule()
    {
        return [
            
        ];
    }
    public function typeCate()
    {
        return $this->hasMany(TypeProduct::class,'cate_id','id')->where('status',1);
    }
    public function product()
    {
        return $this->hasMany(Product::class,'category','id')->where('home_status',1)->orderBy('id','DESC');
    }
    public function tagCate()
    {
        return $this->hasMany(TagCate::class,'cate_product_id','id');
    }
    protected function normalizeImagehome($imagehome)
    {
        if (is_array($imagehome)) {
            return json_encode(array_values(array_filter($imagehome)));
        }
        if (is_string($imagehome) && $imagehome !== '') {
            return $imagehome;
        }
        return '[]';
    }

    public function saveCate($request)
    {
        $id = $request->id;
        $imagehome = $this->normalizeImagehome($request->imagehome);
        if($id != "" ){
            $query = Category::where([
                'id' => $id
             ])->first();
            if ($query) {
                if ($query->slug !== 'tranh-son-mai') {
                    $query->name = json_encode($request->name);
                    $query->slug = to_slug($request->name[0]['content']);
                }
                $query->content = $this->storeLang($request->content);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->imagehome = $imagehome;
                $query->save();
            }else{
                $query = new Category();
                $query->quiz_id = 0;
                $query->language = 0;
                $query->name = json_encode($request->name);
                $query->slug = to_slug($request->name[0]['content']);
                $query->content = $this->storeLang($request->content);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->imagehome = $imagehome;
                $query->sort = (int) Category::max('sort') + 1;
                $query->save();
            }
            
        }else{
            $query = new Category();
            $query->quiz_id = 0;
            $query->language = 0;
            $query->name = json_encode($request->name);
            $query->slug = to_slug($request->name[0]['content']);
            $query->content = $this->storeLang($request->content);
            $query->status = $request->status;
            $query->avatar = $request->avatar;
            $query->imagehome = $imagehome;
            $query->sort = (int) Category::max('sort') + 1;
            $query->save();
            
        }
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
