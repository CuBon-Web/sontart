<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Session,View;
use App\models\website\Setting;
use App\models\website\Banner;
use Cart,Auth;
use App\models\PageContent;
use Laravel\Dusk\DuskServiceProvider;
use App\models\product\Category;
use App\models\product\Product;
use App\models\language\Language;
use App\models\blog\BlogCategory;
use App\models\ServiceCate;
use App\models\ProjectCate;
use App\models\website\AlbumAffter;
use App\models\website\Faq;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Schema::defaultStringLength(191);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (config('app.env') === 'production' && strpos((string) config('app.url'), 'https://') === 0) {
            \URL::forceScheme('https');
        }

        view()->composer('*', function ($view)
        {
            if(Auth::guard('customer')->user() != null){
                $profile = Auth::guard('customer')->user();
            }else{
                $profile = "";
            }
            $language_current = Session::get('language');

            $setting = Setting::first();
            $lang = Language::get();
            $contentLocale = Session::get('locale') ?: 'vi';
            $pageContent = PageContent::where('status', 1)->get()
                ->groupBy('quiz_id')
                ->map(function ($rows) use ($contentLocale) {
                    return PageContent::pick($rows, $contentLocale);
                })
                ->filter()
                ->values();
            $projectCate = ProjectCate::where('status',1)->get();
            $categories = Category::with([
                'tagCate'=> function ($query) {
                    $query->with(['tags'])->where('status',1)->orderBy('id','DESC');
                },
                'typeCate' => function ($query) {
                    $query->with(['typetwo.typethree'])->where('status',1)->orderBy('id','ASC')->select('cate_id','id', 'name','avatar','slug','cate_slug');
                },
            ])->where('status',1)->orderBy('sort','ASC')->orderBy('id','ASC')->get(['id','name','imagehome','avatar','slug','content']);

            $productHomeColumns = [
                'id',
                'category',
                'name',
                'discount',
                'price',
                'images',
                'slug',
                'cate_slug',
                'type_slug',
                'status_variant',
                'discountStatus',
                'home_status',
            ];
            $typeProducts = collect();
            foreach ($categories as $category) {
                $category->setRelation(
                    'product',
                    Product::query()
                        ->select($productHomeColumns)
                        ->where('category', $category->id)
                        ->where('status', 1)
                        ->where('home_status', 1)
                        ->with(['cate:id,slug,name'])
                        ->orderBy('id', 'DESC')
                        ->take(10)
                        ->get()
                );

                foreach ($category->typeCate as $type) {
                    $productsByType = Product::query()
                        ->select($productHomeColumns)
                        ->where('category', $category->id)
                        ->where('type_slug', $type->slug)
                        ->where('status', 1)
                        ->where('home_status', 1)
                        ->with(['cate:id,slug,name'])
                        ->orderBy('id', 'DESC')
                        ->take(8)
                        ->get();
                    $type->setRelation('product', $productsByType);
                    $typeProducts = $typeProducts->merge($productsByType);
                }
            }

            $products = $categories->pluck('product')->flatten()->merge($typeProducts);
            $this->attachVariantPriceRange($products);
            $categoryhome = $categories;

            $banner = Banner::where(['status'=>1])->get([
                'id',
                'image',
                'type',
                'video_url',
                'link',
                'title',
                'description',
            ]);
            $cartcontent = session()->get('cart', []);
            $viewold = session()->get('viewoldpro', []);
            $compare = session()->get('compareProduct', []);
            $servicehome = ServiceCate::where('status',1)->get();
            $blogCate = BlogCategory::with([
                'typeCate' => function ($query){
                    $query->select('id','slug','name','avatar','category_slug');
                }
            ])
            ->where('status',1)
            ->orderBy('id','DESC')
            ->get(['id','name','slug','avatar'])->map(function ($query) {
                $query->setRelation('listBlog', $query->listBlog->take(6));
                return $query;
            });
            $album = AlbumAffter::where('status',1)->limit(9)->get();
            $homeFaqs = Faq::where('status', 1)->orderBy('sort')->orderBy('id')->get();
            $view->with([
                
                'setting' => $setting,
                'pageContent' => $pageContent,
                'lang' => $lang,
                'banner'=>$banner,
                'profile' =>$profile,
                'categoryhome'=> $categoryhome,
                'cartcontent'=>$cartcontent,
                'viewold'=>$viewold,
                'compare'=>$compare,
                'blogCate'=>$blogCate,
                'servicehome'=> $servicehome,
                'projectCate'=> $projectCate,
                'album'=> $album,
                'homeFaqs'=> $homeFaqs,
                ]);    
        });  
    }

    private function attachVariantPriceRange($products): void
    {
        $products = collect($products);
        if ($products->isEmpty()) {
            return;
        }

        $variantProductIds = $products
            ->where('status_variant', 1)
            ->pluck('id')
            ->filter()
            ->values()
            ->all();

        if (empty($variantProductIds)) {
            return;
        }

        $ranges = \App\models\VariantSkuValue::query()
            ->selectRaw('product_id, MIN(price) as min_price, MAX(price) as max_price')
            ->whereIn('product_id', $variantProductIds)
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        foreach ($products as $product) {
            $range = $ranges->get($product->id);
            $product->variant_min_price = $range ? (float) $range->min_price : null;
            $product->variant_max_price = $range ? (float) $range->max_price : null;
        }
    }
}
