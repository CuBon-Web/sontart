<?php

namespace App\models\product;

use Illuminate\Database\Eloquent\Model;
use App\models\language\Language;
use Image,Auth;
use App\Customer;
use App\models\product\Category;
use App\models\product\TypeProduct;
use  App\models\product\TypeProductTwo;
use App\models\product\TypeProductThree;
use App\models\artist\Artist;
use App\models\VariantSkuValue;
use DB;
class Product extends Model
{
    protected $table = "products";
    public function rule()
    {
        return [
            // 'name'  =>   'unique:products,name'
        ];
    }
    public function customer()
    {
        return $this->hasOne(Customer::class,'id','author');
    }
    public function cate()
    {
        return $this->hasOne(Category::class,'id','category');
    }
    public function typecate()
    {
        return $this->hasOne(TypeProduct::class,'id','type_cate');
    }
    public function typecatetwo()
    {
        return $this->hasOne(TypeProductTwo::class,'id','type_two');
    }
    public function VariantSkuValue()
    {
        return $this->hasMany(VariantSkuValue::class,'id','product_id');
    }
    public function createOrEdit($request)
    {
        $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
        $cat = Category::where('id',$request->category)->first('slug');
        $typecat = TypeProduct::where('id',$request->type_cate)->first('slug');
        $typetwo = TypeProductTwo::where('id',$request->type_two)->first('slug');
        $typethree = TypeProductThree::where('id',$request->type_three)->first('slug');
        $id = $request->id;
        $primaryName = is_array($request->name) ? ($request->name[0]['content'] ?? '') : $request->name;
        $storedName = is_array($request->name) ? json_encode($request->name, $jsonFlags) : $request->name;
        $seoTitle = $this->storeLang($request->seo_title);
        $metaDescription = $this->storeLang($request->meta_description);
        $focusKeyword = $request->focus_keyword ?: null;
        $seoSlug = $request->slug ?: to_slug($primaryName);
        DB::beginTransaction();
        try {
            if ($id) {
                $query = Product::find($id);
                if($query){
                    $query->name = $storedName;
                    $query->slug = $seoSlug;
                    $query->seo_title = $seoTitle;
                    $query->meta_description = $metaDescription;
                    $query->focus_keyword = $focusKeyword;
                    $query->price = $request->price != null ? $request->price : 0;
                    $query->discount = $request->discount != null ? $request->discount : 0;
                    $query->images = json_encode($request->images, $jsonFlags);
                    $query->description = json_encode($request->description, $jsonFlags);
                    $query->content = json_encode($request->content, $jsonFlags);
                    $query->size = json_encode($request->size, $jsonFlags);
                    $query->variant = json_encode($request->variant, $jsonFlags);
                    $query->category = $request->category;
                    $query->type_two = $request->type_two ?: 0;
                    $query->type_three = $request->type_three ?: 0;
                    $query->preserve = json_encode($request->preserve, $jsonFlags);
                    $query->tags = json_encode($request->tags, $jsonFlags);
                    $query->cate_slug = $cat ? $cat->slug : '';
                    $query->type_slug = $typecat ? $typecat->slug : '';
                    $query->type_two_slug = $typetwo ? $typetwo->slug : '';
                    $query->type_three_slug = $typethree ? $typethree->slug : '';
                    $query->ingredient = $request->ingredient;
                    $query->type_cate = $request->type_cate;
                    $query->artist_id = $this->selectedArtistId($request->artist_id);
                    $this->applyArtistShopType($query, $cat);
                    $query->qty = $request->qty;
                    // $query->species = json_encode($request->species);
                    $query->origin = $request->origin;
                    $query->thickness = $request->thickness;
                    $query->status_variant = $request->status_variant;
                    $query->hang_muc = $request->hang_muc;
                    $query->status = $request->status;
                    $query->discountStatus = $request->discountStatus;
                    $query->home_status = $request->home_status;
                    $query->cate_build_pc = $request->cate_build_pc;
                    $query->service_id = $request->service_id;
                    $query->save();
                    if($request->status_variant == 1){
                        // dd($request->lungtung);
                        VariantSkuValue::where('product_id',$query->id)->delete();
                        foreach ($request->lungtung as $key => $val) {
                            $data = new VariantSkuValue();
                            $data->product_id = $query->id;
                            $data->version = $val['version'];
                            $data->price = $val['price'];
                            $data->qty = $val['qty'];
                            $data->sku = $query->slug.rand();
                            $data->save();
                        }
                    }
                    
                }
            }else{
                $query = new Product();
                $query->name = $storedName;
                $query->slug = $seoSlug;
                $query->seo_title = $seoTitle;
                $query->meta_description = $metaDescription;
                $query->focus_keyword = $focusKeyword;
                $query->price = $request->price != null ? $request->price : 0;
                $query->discount = $request->discount != null ? $request->discount : 0;
                $query->images = json_encode($request->images, $jsonFlags);
                $query->description = json_encode($request->description, $jsonFlags);
                $query->content = json_encode($request->content, $jsonFlags);
                $query->size = json_encode($request->size, $jsonFlags);
                $query->category = $request->category;
                $query->tags = json_encode($request->tags, $jsonFlags);
                $query->type_two = $request->type_two ?: 0;
                $query->type_three = $request->type_three ?: 0;
                $query->preserve = json_encode($request->preserve, $jsonFlags);
                $query->variant = json_encode($request->variant, $jsonFlags);
                $query->cate_slug = $cat ? $cat->slug : '';
                $query->type_slug = $typecat ? $typecat->slug : '';
                $query->type_two_slug = $typetwo ? $typetwo->slug : '';
                $query->type_three_slug = $typethree ? $typethree->slug : '';
                $query->ingredient = $request->ingredient;
                $query->type_cate = $request->type_cate;
                $query->artist_id = $this->selectedArtistId($request->artist_id);
                $this->applyArtistShopType($query, $cat);
                $query->species = json_encode($request->species, $jsonFlags);
                $query->origin = $request->origin;
                $query->thickness = $request->thickness;
                $query->status_variant = $request->status_variant;
                $query->hang_muc = $request->hang_muc;
                $query->qty = $request->qty;
                $query->status = $request->status;
                $query->discountStatus = $request->discountStatus;
                $query->home_status = $request->home_status;
                $query->service_id = $request->service_id;
                $query->save();
                if($request->status_variant == 1){
                foreach ($request->lungtung as $key => $val) {
                    $data = new VariantSkuValue();
                    $data->product_id = $query->id;
                    $data->version = $val['version'];
                    $data->price = $val['price'];
                    $data->qty = $val['qty'];
                    $data->sku = $query->slug.rand();
                    $data->save();
                }
                }
            }
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
        return $query;
    }

    private function selectedArtistId($artistId)
    {
        $artistId = (int) $artistId;
        if ($artistId < 1) {
            return null;
        }

        return Artist::where('id', $artistId)->exists() ? $artistId : null;
    }

    private function applyArtistShopType($product, $category)
    {
        if (!$category || $category->slug !== 'tranh-son-mai' || empty($product->artist_id)) {
            return;
        }

        $artist = Artist::where('id', $product->artist_id)
            ->where('status', 1)
            ->where('shop_visible', 1)
            ->first();
        if (!$artist) {
            return;
        }

        $type = $artist->syncShopCategory();
        if (!$type) {
            return;
        }

        if ((int) $product->type_cate !== (int) $type->id) {
            $product->type_two = 0;
            $product->type_three = 0;
            $product->type_two_slug = '';
            $product->type_three_slug = '';
        }

        $product->type_cate = $type->id;
        $product->type_slug = $type->slug;
        $product->cate_slug = $category->slug;
    }

    public function createClient($request)
    {
        $images = $request->file('images');
        $images_data = [];
        $query = new Product();
        $query->name = toArrayLanguage($request->name);
        $query->slug = to_slug($request->name[0]['content']);

        $query->description = toArrayLanguage($request->description);
        $query->uses = toArrayLanguage($request->uses);
        $query->relationship = $request->relationship;
        $query->category = $request->category;
        $query->type_cate = $request->type_cate;
        $query->management_costs = $request->management_costs;
        $query->address = $request->address; 
        $query->district = $request->district;
        $query->author = Auth::guard('customer')->user()->id;
        $query->content = toArrayLanguage($request->content); 
        
        $query->status = $request->status; //0-Sẵn sàng giao dịch 1-Ngừng giao dịch
        $query->acreage = $request->acreage;
        
        
       
        $query->percent_yourself = $request->percent_yourself; 
        $query->cost_investment = $request->cost_investment; 
        $query->video = $request->video;
        if($request->hasFile('images')){
            foreach($images as $image){
                $name=time().$image->getClientOriginalName();
                $destinationPath = 'uploads/real_estate/' . $name;
                $img = Image::make($image->getRealPath());
                $img->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                });
                $img->save('uploads/real_estate/'.$name);
                $images_data[] = $name;
            }
        }
        $query->images=json_encode($images_data);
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
