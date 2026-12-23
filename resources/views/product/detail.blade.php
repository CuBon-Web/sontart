@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($product->seo_title) ?: languageName($product->name) }}
@endsection
@section('description')
    {{ languageName($product->meta_description) ?: languageName($product->description) }}
@endsection
@section('image')
    @php
        $img = json_decode($product->images);
        $ungdung = json_decode($product->preserve);
    @endphp
    {{ url('' . $img[0]) }}
@endsection
@section('ogType', 'product')
@section('schema')
    @php
        $productUrl = url()->current();
        $productName = seo_text($product->name ?? '');
        $productDescription = seo_text($product->meta_description ?: ($product->description ?? ''), 300);
        $categoryName = seo_text(optional($product->cate)->name ?? '');
        $categoryUrl = !empty($product->cate_slug) ? route('allListProCate', ['danhmuc' => $product->cate_slug]) : route('allProduct');
        $images = array_values(array_filter(array_map('seo_url', (array) ($img ?? json_decode($product->images ?? '[]')))));
        $price = (float) ($product->price ?? 0);
        $discount = (float) ($product->discount ?? 0);
        $offerPrice = $discount > 0 && $discount < $price ? $discount : $price;
        $productNode = [
            '@type' => 'Product',
            '@id' => $productUrl . '#product',
            'name' => $productName,
            'description' => $productDescription,
            'url' => $productUrl,
            'inLanguage' => seo_in_language(),
            'brand' => ['@type' => 'Brand', 'name' => seo_text($setting->company ?? '') ?: config('app.name')],
            'mainEntityOfPage' => ['@id' => $productUrl . '#webpage'],
        ];
        if ($images) {
            $productNode['image'] = $images;
        }
        if (seo_text($product->sku ?? '') !== '') {
            $productNode['sku'] = seo_text($product->sku);
        }
        if ($categoryName !== '') {
            $productNode['category'] = $categoryName;
        }
        if ($offerPrice > 0) {
            $productNode['offers'] = [
                '@type' => 'Offer',
                'url' => $productUrl,
                'priceCurrency' => 'VND',
                'price' => number_format($offerPrice, 0, '.', ''),
                'availability' => 'https://schema.org/InStock',
                'itemCondition' => 'https://schema.org/NewCondition',
                'seller' => ['@id' => rtrim(url('/'), '/') . '#organization'],
            ];
        }
        $crumbs = [
            ['name' => getLanguage('navHome'), 'url' => route('home')],
            ['name' => $categoryName !== '' ? $categoryName : $productName, 'url' => $categoryUrl],
            ['name' => $productName, 'url' => $productUrl],
        ];
        $schemaNodes = [
            seo_breadcrumb($crumbs),
            seo_page('ItemPage', $productName, $productDescription),
            $productNode,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link href="{{ asset('frontend/css/shop-list.css') }}" rel="stylesheet" type="text/css" />
<link href="{{ asset('frontend/css/product-detail.css') }}?v={{ filemtime(public_path('frontend/css/product-detail.css')) }}" rel="stylesheet" type="text/css" />
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="{{ asset('frontend/js/product-detail.js') }}" type="text/javascript"></script>
@endsection
@section('content')
@php
    $productImages = array_values(array_filter((array) ($img ?? []), function ($path) {
        return trim((string) $path) !== '';
    }));
    $productTitle = languageName($product->name);
    $originalPrice = (float) ($originalPrice ?? $product->price);
    $salePrice = (float) ($salePrice ?? $product->discount);
    $hasVariants = (int) $product->status_variant === 1 && !empty($variants);
    $displayPrice = ($salePrice > 0 && ($originalPrice <= 0 || $salePrice < $originalPrice)) ? $salePrice : $originalPrice;

    if ($hasVariants && !is_null($variantMinPrice ?? null) && !is_null($variantMaxPrice ?? null)) {
        if ($variantMinPrice > 0 && $variantMaxPrice > 0 && $variantMinPrice != $variantMaxPrice) {
            $priceLabel = formatMoney($variantMinPrice) . ' - ' . formatMoney($variantMaxPrice);
        } elseif ($variantMinPrice > 0) {
            $priceLabel = formatMoney($variantMinPrice);
            $displayPrice = (float) $variantMinPrice;
        } else {
            $priceLabel = 'Liên hệ';
        }
    } else {
        $priceLabel = $displayPrice > 0 ? formatMoney($displayPrice) : 'Liên hệ';
    }
    $discountPercent = 0;
    if ($originalPrice > 0 && $salePrice > 0 && $salePrice < $originalPrice) {
        $discountPercent = 100 - (int) ceil(($salePrice / $originalPrice) * 100);
    }
    $hotline = trim((string) ($setting->phone1 ?? ''));
    $hotlineDigits = preg_replace('/[^0-9]/', '', $hotline);
    $facebookUrl = trim((string) ($setting->facebook ?? ''));
    $zaloSetting = isset($setting->zalo) ? trim((string) $setting->zalo) : '';
    $zaloUrl = $zaloSetting !== ''
        ? $zaloSetting
        : ($hotlineDigits ? 'https://zalo.me/' . $hotlineDigits : '');
    $zaloMessage = rawurlencode('Tư vấn sản phẩm: ' . $productTitle);
    if ($zaloUrl && strpos($zaloUrl, 'zalo.me') !== false) {
        $zaloUrl .= (strpos($zaloUrl, '?') !== false ? '&' : '?') . 'text=' . $zaloMessage;
    }
    $categoryUrl = !empty($product->cate_slug)
        ? route('allListProCate', ['danhmuc' => $product->cate_slug])
        : route('allProduct');
    $cateName = $product->cate ? languageName($product->cate->name) : '';
    $artistName = !empty($artist) ? languageName($artist->name) : '';
    $artistUrl = ($artistName !== '' && !empty($product->cate_slug) && !empty($product->type_slug))
        ? route('allListType', ['danhmuc' => $product->cate_slug, 'loaidanhmuc' => $product->type_slug])
        : '';

    $technicalSpecs = [];
    if (!empty($product->size)) {
        $decodedSpecs = json_decode($product->size, true);
        if (is_array($decodedSpecs)) {
            $technicalSpecs = collect($decodedSpecs)
                ->map(function ($item) {
                    return [
                        'title' => trim((string) data_get($item, 'title', '')),
                        'detail' => trim((string) data_get($item, 'detail', '')),
                    ];
                })
                ->filter(function ($item) {
                    return $item['title'] !== '' || $item['detail'] !== '';
                })
                ->values()
                ->all();
        }
    }
@endphp
<div class="bodywrap product-detail-page">
   <section class="bread-crumb">
      <div class="container">
         <ul class="breadcrumb">
            <li class="home">
               <a href="{{ route('home') }}"><span>{{ getLanguage('navHome') }}</span></a>
               <span class="mr_lr">
                  <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="8" height="8"><path fill="currentColor" d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
               </span>
            </li>
            @if ($product->cate)
            <li>
               <a href="{{ $categoryUrl }}"><span>{{ $cateName }}</span></a>
               <span class="mr_lr">
                  <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" width="8" height="8"><path fill="currentColor" d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg>
               </span>
            </li>
            @endif
            <li><strong><span>{{ $productTitle }}</span></strong></li>
         </ul>
      </div>
   </section>

   <section class="page product-detail-section">
      <div class="container">
         <div class="row product-detail-card">
            <div class="col-lg-6">
               <div class="product-detail-gallery">
                  @if ($discountPercent > 0)
                  <span class="product-detail-badge">-{{ $discountPercent }}%</span>
                  @endif
                  <div class="swiper product-detail-gallery-main">
                     <div class="swiper-wrapper">
                        @forelse ($productImages as $image)
                        <div class="swiper-slide">
                           <figure class="image-box">
                              <img src="{{ url($image) }}" alt="{{ $productTitle }}">
                           </figure>
                        </div>
                        @empty
                        <div class="swiper-slide">
                           <figure class="image-box image-box--empty"></figure>
                        </div>
                        @endforelse
                     </div>
                     @if (count($productImages) > 1)
                     <div class="product-detail-gallery-prev swiper-button-prev" aria-label="{{ getLanguage('uiPhotoPrev') }}"></div>
                     <div class="product-detail-gallery-next swiper-button-next" aria-label="{{ getLanguage('uiPhotoNext') }}"></div>
                     @endif
                  </div>
                  @if (count($productImages) > 1)
                  <div class="swiper product-detail-gallery-thumbs">
                     <div class="swiper-wrapper">
                        @foreach ($productImages as $image)
                        <div class="swiper-slide">
                           <figure><img src="{{ url($image) }}" alt="{{ $productTitle }}"></figure>
                        </div>
                        @endforeach
                     </div>
                  </div>
                  @endif
               </div>
            </div>

            <div class="col-lg-6 product-detail-summary">
               <h1 class="product-detail-summary__title">{{ $productTitle }}</h1>
               @if ($artistName !== '')
               <p class="product-detail-summary__artist">
                  @if ($artistUrl !== '')
                  <a href="{{ $artistUrl }}">Họa sĩ: {{ $artistName }}</a>
                  @else
                  {{ $artistName }}
                  @endif
               </p>
               @endif

               <div class="product-detail-summary__price">
                  <span class="product-detail-summary__price-current" id="pd-price-current">{{ $priceLabel }}</span>
                  @if (!$hasVariants && $salePrice > 0 && $originalPrice > 0 && $salePrice < $originalPrice)
                  <del class="product-detail-summary__price-old" id="pd-price-old">{{ formatMoney($originalPrice) }}</del>
                  @elseif ($hasVariants && $originalPrice > 0 && ($variantMinPrice ?? 0) > 0 && $originalPrice > ($variantMinPrice ?? 0))
                  <del class="product-detail-summary__price-old" id="pd-price-old">{{ formatMoney($originalPrice) }}</del>
                  @else
                  <del class="product-detail-summary__price-old" id="pd-price-old" style="display:none;"></del>
                  @endif
               </div>

               <div class="product-detail-meta">
                  @if ($product->sku)
                  <div class="product-detail-meta__item">
                     <span class="product-detail-meta__label">{{ getLanguage('uiSku') }}</span>
                     <span>{{ $product->sku }}</span>
                  </div>
                  @endif
                  @if ($product->cate)
                  <div class="product-detail-meta__item">
                     <span class="product-detail-meta__label">{{ getLanguage('uiCategoryLabel') }}</span>
                     <a href="{{ $categoryUrl }}">{{ $cateName }}</a>
                  </div>
                  @endif
                  <div class="product-detail-meta__item">
                     <span class="product-detail-meta__label">{{ getLanguage('uiStatusLabel') }}</span>
                     <span class="pd-stock">{{ getLanguage('uiInStock') }}</span>
                  </div>
               </div>

               <form id="product-purchase-form" class="product-detail-purchase"
                  data-product-id="{{ $product->id }}"
                  data-add-cart-url="{{ route('add.to.cart') }}"
                  data-checkout-url="{{ route('checkout') }}"
                  data-status-variant="{{ (int) $product->status_variant }}"
                  data-original-price="{{ $originalPrice }}"
                  data-sale-price="{{ $salePrice }}"
                  data-variants='@json($variants ?? [])'
                  data-variant-options='@json($variantOptions ?? [])'>

                  @if ($hasVariants && !empty($variantOptions))
                     @foreach ($variantOptions as $optIndex => $option)
                     <div class="pd-variant-group" data-option-index="{{ $optIndex }}">
                        <div class="pd-variant-label">
                           {{ $option['name'] }}: <span class="pd-variant-selected"></span>
                        </div>
                        <div class="pd-variant-options">
                           @foreach ($option['values'] as $valIndex => $value)
                           <label class="pd-variant-option">
                              <input type="radio"
                                 name="pd-option-{{ $optIndex }}"
                                 value="{{ $value }}"
                                 {{ $valIndex === 0 ? 'checked' : '' }}>
                              <span>{{ $value }}</span>
                           </label>
                           @endforeach
                        </div>
                     </div>
                     @endforeach
                  @endif

                  @if (!isset($canPurchase) || $canPurchase)
                  <div class="pd-quantity">
                     <span class="pd-quantity__label">{{ getLanguage('uiQuantity') }}</span>
                     <div class="pd-quantity-control">
                        <button type="button" class="pd-qty-minus" aria-label="Giảm số lượng">−</button>
                        <input type="number" class="pd-quantity-input" value="1" min="1" max="999" aria-label="{{ getLanguage('uiQuantityPlain') }}">
                        <button type="button" class="pd-qty-plus" aria-label="Tăng số lượng">+</button>
                     </div>
                  </div>

                  <div class="pd-actions">
                     <button type="button" class="pd-btn pd-btn--cart">{{ getLanguage('uiAddToCart') }}</button>
                     <button type="button" class="pd-btn pd-btn--buy">{{ getLanguage('uiBuyNow') }}</button>
                  </div>
                  @endif
                  <p class="pd-cart-note" hidden></p>
               </form>

               @if ($hotline || $facebookUrl || $zaloUrl)
               <div class="product-detail-actions">
                  @if ($hotline)
                  <a href="tel:{{ $hotline }}" class="product-detail-actions__btn product-detail-actions__btn--phone" title="Gọi {{ $hotline }}">
                     <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24 11.36 11.36 0 003.56.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.56 1 1 0 01-.25 1.01l-2.2 2.22z"/></svg>
                     <span>{{ getLanguage('uiCallNow') }}</span>
                  </a>
                  @endif
                  @if ($facebookUrl)
                  <a href="{{ $facebookUrl }}" class="product-detail-actions__btn product-detail-actions__btn--facebook" target="_blank" rel="noopener noreferrer" title="Facebook">
                     <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 9h3l-1 4h-3v9h-4v-9H7V9h3V6.5C10 4 11.7 2 15 2h3v4h-2c-1.1 0-2 .9-2 2V9z"/></svg>
                     <span>Facebook</span>
                  </a>
                  @endif
                  @if ($zaloUrl)
                  <a href="{{ $zaloUrl }}" class="product-detail-actions__btn product-detail-actions__btn--zalo" target="_blank" rel="noopener noreferrer" title="Zalo">
                     <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2C6.48 2 2 5.82 2 10.5c0 2.69 1.37 5.08 3.5 6.63L4 22l5.28-2.64c.87.12 1.76.19 2.72.19 5.52 0 10-3.82 10-8.5S17.52 2 12 2z"/></svg>
                     <span>Zalo</span>
                  </a>
                  @endif
               </div>
               @endif

               <div class="product-detail-compare">
                  <a href="javascript:void(0)"
                     class="js-compare-product-add"
                     data-compare="{{ $product->slug }}"
                     data-product-id="{{ $product->id }}"
                     data-type="{{ $cateName ?: 'default-type' }}"
                     title="So sánh">{{ getLanguage('uiCompare') }}</a>
               </div>
            </div>
         </div>

         <div class="product-detail-tabs">
            <ul class="product-detail-tabs__nav" role="tablist">
               <li><button type="button" class="active" data-tab="tab-desc" role="tab">{{ getLanguage('uiProductDescription') }}</button></li>
               <li><button type="button" data-tab="tab-specs" role="tab">{{ getLanguage('uiSpecs') }}</button></li>
            </ul>
            <div class="product-detail-tabs__panel active" id="tab-desc" role="tabpanel">
               <div class="content-post">
                  {!! languageName($product->content) !!}
               </div>
            </div>
            <div class="product-detail-tabs__panel" id="tab-specs" role="tabpanel">
               @if (count($technicalSpecs) > 0)
               <table class="product-specs-table">
                  <tbody>
                     @foreach ($technicalSpecs as $spec)
                     <tr>
                        <td>{{ $spec['title'] !== '' ? $spec['title'] : 'Thông số' }}</td>
                        <td>{{ $spec['detail'] !== '' ? $spec['detail'] : '-' }}</td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
               @else
               <p class="product-specs-empty">{{ getLanguage('uiNoSpecs') }}</p>
               @endif
            </div>
         </div>

         @if (count($productlq) > 0)
         <div class="product-detail-related shop-list-page">
            <h2 class="product-detail-related__title">{{ getLanguage('uiRelatedProducts') }}</h2>
            <div class="row row-fix">
               @foreach ($productlq as $item)
               <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6 col-6 col-fix">
                  @include('layouts.product.item', ['pro' => $item])
               </div>
               @endforeach
            </div>
         </div>
         @endif
      </div>
   </section>
</div>
@endsection
