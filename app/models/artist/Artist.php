<?php

namespace App\models\artist;

use App\models\product\Category;
use App\models\product\Product;
use App\models\product\TypeProduct;
use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $table = 'artists';

    public function cate()
    {
        return $this->hasOne(ArtistCategory::class, 'slug', 'category');
    }

    public function typeCate()
    {
        return $this->hasOne(ArtistType::class, 'slug', 'type_cate');
    }

    public function posts()
    {
        return $this->hasMany(ArtistPost::class, 'artist_id');
    }

    public function saveArtist($request)
    {
        $row = $request->id ? Artist::find($request->id) : null;
        if (!$row) {
            $row = new Artist();
        }
        $name = $request->name[0]['content'] ?? 'nghe-si';
        $row->name = json_encode($request->name, JSON_UNESCAPED_UNICODE);
        $row->slug = to_slug($request->slug ?: $name);
        $row->portrait = $request->portrait;
        $row->cover = $request->cover;
        $row->category = $request->category;
        $row->type_cate = $request->type_cate;
        $row->country = $this->encodeText($request->country);
        $row->birth_year = $request->birth_year;
        $row->death_year = $request->death_year;
        $row->hometown = json_encode($request->hometown, JSON_UNESCAPED_UNICODE);
        $row->role_title = json_encode($request->role_title, JSON_UNESCAPED_UNICODE);
        $row->excerpt = json_encode($request->excerpt, JSON_UNESCAPED_UNICODE);
        $row->biography = json_encode($request->biography, JSON_UNESCAPED_UNICODE);
        $row->techniques = json_encode($request->techniques, JSON_UNESCAPED_UNICODE);
        $row->works = json_encode($request->works ?: [], JSON_UNESCAPED_UNICODE);
        $row->exhibitions = json_encode($request->exhibitions ?: [], JSON_UNESCAPED_UNICODE);
        $row->awards = json_encode($request->awards ?: [], JSON_UNESCAPED_UNICODE);
        $row->quote = json_encode($request->quote, JSON_UNESCAPED_UNICODE);
        $row->seo_title = $this->encodeText($this->hasText($request->seo_title) ? $request->seo_title : $request->name);
        $row->meta_description = $this->encodeText($this->hasText($request->meta_description) ? $request->meta_description : $request->excerpt);
        $row->featured = (int) $request->featured;
        $row->status = $request->status;
        $row->shop_visible = (int) $request->shop_visible;
        $row->save();
        $row->syncShopCategory();

        return $row;
    }

    public function syncShopCategory()
    {
        $category = Category::where('slug', 'tranh-son-mai')->first();
        if (!$category) {
            return null;
        }

        $type = TypeProduct::where('artist_id', $this->id)->first();
        $visible = (int) $this->shop_visible === 1 && (int) $this->status === 1;
        if (!$type && !$visible) {
            return null;
        }

        if (!$type) {
            $type = new TypeProduct();
            $type->quiz_id = 0;
            $type->language = 0;
            $type->artist_id = $this->id;
        }

        $oldSlug = $type->slug;
        $type->name = $this->name;
        $type->slug = $this->uniqueShopSlug($this->slug ?: 'nghe-si', $type->id);
        $type->content = $this->excerpt;
        $type->cate_id = $category->id;
        $type->cate_slug = $category->slug;
        $type->avatar = $this->portrait;
        $type->status = $visible ? 1 : 0;
        $type->artist_id = $this->id;
        $type->save();

        if ($oldSlug && $oldSlug !== $type->slug) {
            Product::where('type_cate', $type->id)->update(['type_slug' => $type->slug]);
        }

        return $type;
    }

    public function hideShopCategory()
    {
        TypeProduct::where('artist_id', $this->id)->update(['status' => 0]);
    }

    public function profileWorks()
    {
        $groups = $this->profileWorkGroups();
        $works = [];
        foreach ($groups as $group) {
            foreach ($group['works'] as $work) {
                $works[] = $work;
            }
        }

        return $works;
    }

    public function profileWorkGroups($fallbackTitle = '')
    {
        $products = Product::where('artist_id', $this->id)
            ->orderBy('id', 'DESC')
            ->get();

        if ($products->count()) {
            $categories = Category::orderBy('sort')->orderBy('id')->get(['id', 'name', 'slug', 'sort']);
            $grouped = $products->groupBy('cate_slug');
            $groups = [];

            foreach ($categories as $category) {
                $items = $grouped->get($category->slug);
                if (!$items || !$items->count()) {
                    continue;
                }
                $groups[] = [
                    'title' => $this->featuredCategoryTitle($category->name),
                    'works' => $this->mapProductWorks($items),
                ];
                $grouped->forget($category->slug);
            }

            foreach ($grouped as $slug => $items) {
                if (!$items->count()) {
                    continue;
                }
                $groups[] = [
                    'title' => $this->featuredCategoryTitle($slug),
                    'works' => $this->mapProductWorks($items),
                ];
            }

            return $groups;
        }

        if ((int) $this->shop_visible !== 1) {
            $manual = json_decode($this->works ?: '[]', true) ?: [];
            if (count($manual)) {
                return [[
                    'title' => $fallbackTitle !== '' ? $fallbackTitle : languageName($this->name),
                    'works' => $manual,
                ]];
            }
        }

        return [];
    }

    private function mapProductWorks($products)
    {
        return $products->map(function ($product) {
            $images = json_decode($product->images ?: '[]', true) ?: [];

            return [
                'title' => $product->name,
                'image' => $images[0] ?? '',
                'url' => route('detailProduct', [
                    'cate' => $product->cate_slug,
                    'type' => $product->type_slug ?: 'loai',
                    'id' => $product->slug,
                ]),
            ];
        })->values()->all();
    }

    private function featuredCategoryTitle($name)
    {
        $label = languageName($name);
        $locale = session('locale') ?: 'vi';
        if ($locale !== 'vi') {
            return 'Featured ' . $label;
        }

        return $label . ' nổi bật';
    }

    private function uniqueShopSlug($slug, $ignoreId = null)
    {
        $base = $slug ?: 'nghe-si';
        $candidate = $base;
        $index = 1;
        while (true) {
            $query = TypeProduct::where('slug', $candidate);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
            if (!$query->exists()) {
                return $candidate;
            }
            $candidate = $base . '-' . $index;
            $index++;
        }
    }

    private function encodeText($value)
    {
        if (is_array($value)) {
            return json_encode(array_values($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return $value;
    }

    private function hasText($value)
    {
        if (is_array($value)) {
            foreach ($value as $item) {
                if (trim((string) ($item['content'] ?? '')) !== '') {
                    return true;
                }
            }
            return false;
        }

        return trim((string) $value) !== '';
    }
}
