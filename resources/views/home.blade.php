@extends('layouts.main.master')
@section('title')
    {{ languageName($setting->company ?? '') }}
@endsection
@section('description')
    {{ languageName($setting->webname ?? '') }}
@endsection
@section('image')
    @php
        $ogBanner = $banner->first();
        $ogImage = $ogBanner && $ogBanner->image ? url($ogBanner->image) : url($setting->logo ?? '');
    @endphp
    {{ $ogImage }}
@endsection
@section('schema')
    @php
        $homeName = seo_text($setting->company ?? '') ?: config('app.name');
        $homeDescription = seo_text($setting->webname ?? '', 160);
        $rows = [];
        foreach ($homePro ?? [] as $product) {
            if (empty($product->cate_slug) || empty($product->type_slug) || empty($product->slug)) {
                continue;
            }
            $rows[] = [
                'type' => 'Product',
                'name' => seo_text($product->name),
                'url' => route('detailProduct', ['cate' => $product->cate_slug, 'type' => $product->type_slug, 'id' => $product->slug]),
                'description' => seo_text($product->description ?? '', 160),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([['name' => getLanguage('navHome'), 'url' => route('home')]]),
            seo_page('WebPage', $homeName, $homeDescription),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
    <link href="{{ asset('frontend/css/project-page.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
@endsection
@section('js')
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
      $(function () {
        var el = document.querySelector('.event-swiper');
        if (el && typeof Swiper !== 'undefined' && el.querySelector('.swiper-slide')) {
          var gapProbe = document.createElement('div');
          gapProbe.style.cssText = 'position:absolute;visibility:hidden;width:var(--item-gap)';
          document.body.appendChild(gapProbe);
          var itemGap = gapProbe.getBoundingClientRect().width;
          gapProbe.remove();
          new Swiper(el, {
            slidesPerView: 1.35,
            spaceBetween: itemGap,
            grabCursor: true,
            watchOverflow: true,
            roundLengths: true,
            breakpoints: {
              576: { slidesPerView: 2, spaceBetween: itemGap },
              768: { slidesPerView: 3, spaceBetween: itemGap },
              992: { slidesPerView: 4, spaceBetween: itemGap }
            }
          });

          $(el).on('mouseenter', '.event', function () {
            $(this).addClass('tall');
          }).on('mouseleave', '.event', function () {
            $(this).removeClass('tall');
          });
        }

        var partnerEl = document.querySelector('.partner-swiper');
        if (partnerEl && typeof Swiper !== 'undefined' && partnerEl.querySelector('.swiper-slide')) {
          var partnerCount = partnerEl.querySelectorAll('.swiper-slide').length;
          if (partnerCount <= 6) {
            partnerEl.classList.add('is-few');
          }
          new Swiper(partnerEl, {
            slidesPerView: 2.2,
            spaceBetween: 32,
            loop: partnerCount > 4,
            speed: partnerCount > 4 ? 4500 : 600,
            autoplay: partnerCount > 1 ? { delay: partnerCount > 4 ? 0 : 2800, disableOnInteraction: false } : false,
            grabCursor: true,
            watchOverflow: true,
            breakpoints: {
              576: { slidesPerView: 3.2 },
              768: { slidesPerView: 4.4 },
              992: { slidesPerView: 6 }
            }
          });
        }

        // Gallery lightbox
        var lightbox = document.getElementById('homeGalleryLightbox');
        if (!lightbox) { return; }
        var imageEl = lightbox.querySelector('img');
        var triggers = Array.from(document.querySelectorAll('[data-home-gallery]'));
        var images = triggers.map(function (btn) { return btn.getAttribute('data-src'); }).filter(Boolean);
        var current = 0;

        function openAt(index) {
          if (!images.length) { return; }
          current = (index + images.length) % images.length;
          imageEl.src = images[current];
          lightbox.hidden = false;
          lightbox.classList.add('is-open');
          document.body.style.overflow = 'hidden';
        }
        function closeBox() {
          lightbox.classList.remove('is-open');
          lightbox.hidden = true;
          document.body.style.overflow = '';
        }

        triggers.forEach(function (btn, index) {
          btn.addEventListener('click', function () { openAt(index); });
        });
        lightbox.querySelector('.home-lightbox__close').addEventListener('click', closeBox);
        lightbox.querySelector('.home-lightbox__nav.prev').addEventListener('click', function () { openAt(current - 1); });
        lightbox.querySelector('.home-lightbox__nav.next').addEventListener('click', function () { openAt(current + 1); });
        lightbox.addEventListener('click', function (event) {
          if (event.target === lightbox) { closeBox(); }
        });
        document.addEventListener('keydown', function (event) {
          if (!lightbox.classList.contains('is-open')) { return; }
          if (event.key === 'Escape') { closeBox(); }
          if (event.key === 'ArrowLeft') { openAt(current - 1); }
          if (event.key === 'ArrowRight') { openAt(current + 1); }
        });
      });
    </script>
@endsection
@section('content')
 <!-- Hero -->
 @if ($banner->count())
 @php $bannerTotal = $banner->count(); @endphp
 <header class="hero-slider" id="heroSlider" role="region" aria-roledescription="carousel" aria-label="Banner">
   <div class="hero-track" id="heroTrack">
     @foreach ($banner as $item)
     @php
       $slideNo = $loop->iteration;
       $title = trim(languageName($item->title ?? ''));
       $desc = trim(strip_tags(languageName($item->description ?? '')));
       $link = trim($item->link ?? '');
       $img = $item->image ?? '';
       $titleLines = $title !== '' ? preg_split("/\r\n|\n|\r/", $title) : [];
       if (count($titleLines) === 1) {
         $words = preg_split('/\s+/u', $title, -1, PREG_SPLIT_NO_EMPTY);
         if (count($words) > 2) {
           $mid = (int) ceil(count($words) / 2);
           $titleLines = [
             implode(' ', array_slice($words, 0, $mid)),
             implode(' ', array_slice($words, $mid)),
           ];
         }
       }
     @endphp
     <div class="slide slide-{{ min($slideNo, 3) }}" role="group" aria-roledescription="slide" aria-label="{{ $slideNo }} / {{ $bannerTotal }}">
       <div class="slide-bg" aria-hidden="true"@if ($img) style="background-image: url('{{ $img }}');"@endif></div>
       <div class="slide-inner">
         @if ($title !== '')
         @if ($loop->first)
         <h1 class="hero-title">
           @foreach ($titleLines as $line)
           <span class="line" style="--i:{{ $loop->index }}"><span>{{ $line }}</span></span>
           @endforeach
         </h1>
         @else
         <h2 class="hero-title">
           @foreach ($titleLines as $line)
           <span class="line" style="--i:{{ $loop->index }}"><span>{{ $line }}</span></span>
           @endforeach
         </h2>
         @endif
         @endif
         @if ($desc !== '' || $link !== '')
         <div class="hero-foot">
           @if ($desc !== '')
           <p class="reveal" style="--d:1.05s">{!! $desc !!}</p>
           @endif
           @if ($link !== '')
           <a href="{{ $link }}" class="reveal hero-more" style="--d:1.2s">{{ getLanguage('uiLearnMore') }} <svg class="chevron chevron-right" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
           @endif
         </div>
         @endif
       </div>
     </div>
     @endforeach
   </div>
   @if ($bannerTotal > 1)
   <div class="slider-ui">
     <div class="slider-count" aria-hidden="true"><span id="sliderCur">01</span><i></i><span>{{ str_pad($bannerTotal, 2, '0', STR_PAD_LEFT) }}</span></div>
     <button type="button" class="slider-btn" id="heroPrev" aria-label="{{ getLanguage('uiSlidePrev') }}"><svg class="chevron chevron-left" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
     <button type="button" class="slider-btn" id="heroToggle" aria-label="{{ getLanguage('uiSlidePause') }}" aria-pressed="false">
       <svg class="i-pause" viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M7 5h3v14H7zM14 5h3v14h-3z"/></svg>
       <svg class="i-play" viewBox="0 0 24 24" width="12" height="12" fill="currentColor" aria-hidden="true"><path d="M8 5l11 7-11 7z"/></svg>
     </button>
     <button type="button" class="slider-btn" id="heroNext" aria-label="{{ getLanguage('uiSlideNext') }}"><svg class="chevron chevron-right" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
   </div>
   <div class="slider-progress" aria-hidden="true"><span id="sliderBar"></span></div>
   @endif
 </header>
 @endif

 <!-- Giới thiệu -->
 <section class="intro" id="gioi-thieu">
   <div class="row g-4">
     <div class="col-md-5"><h2 class="wow soft-up">{{ getLanguage('uiIntro') }}</h2></div>
     <div class="col-md-7">
       <p class="wow soft-up" data-wow-delay=".15s">{!! languageName($gioithieu->description) !!}</p>
     </div>
   </div>
 </section>

 <!-- Danh mục -->
 <section class="categories" id="danh-muc">
   <div class="row g-3 g-lg-4 row-cols-2 row-cols-lg-4">
      @foreach ($categoryhome as $item)
      <div class="col wow soft-up" data-wow-delay=".1s">
        <a href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}" class="cat-thumb" aria-hidden="true" tabindex="-1">
          <img src="{{ $item->avatar }}" alt="{{ languageName($item->name) }}">
        </a>
        <a class="cat-label" href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}">{{ languageName($item->name) }}</a>
      </div>
      @endforeach
    <div class="col wow soft-up" data-wow-delay=".3s">
      <a href="{{ route('artData') }}" class="cat-thumb" aria-hidden="true" tabindex="-1">
        <img src="{{ !empty(optional($setting)->art_data_image) ? $setting->art_data_image : asset('frontend/images/dulieusonmai.jfif') }}" alt="{{ getLanguage('navArtData') }}">
      </a>
      <a class="cat-label" href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a></div>
   </div>
 </section>

 <!-- Tác phẩm nổi bật -->
 @if (!empty($homePro) && $homePro->count())
 <section class="works" id="tac-pham">
   @foreach ($homePro->take(4) as $pro)
   @php
     $imgs = json_decode($pro->images, true) ?? [];
     $workImg = $imgs[0] ?? '';
     $workTitle = languageName($pro->name);
     $workUrl = route('detailProduct', [
       'cate' => $pro->cate_slug,
       'type' => $pro->type_slug ?: 'loai',
       'id' => $pro->slug,
     ]);
     $workCate = $pro->cate ? languageName($pro->cate->name) : '';
     $originalPrice = (float) $pro->price;
     $salePrice = (float) $pro->discount;
     if (isset($pro->variant_min_price) && !is_null($pro->variant_min_price)) {
       $salePrice = (float) $pro->variant_min_price;
     }
     $priceText = $salePrice > 0
       ? number_format($salePrice) . '₫'
       : ($originalPrice > 0 ? number_format($originalPrice) . '₫' : 'Liên hệ');
     $delay = $loop->even ? '.15s' : '0s';
     $thumbDelay = $loop->even ? '.35s' : '.2s';
     $titleDelay = $loop->even ? '.5s' : '.35s';
     $metaDelay = $loop->even ? '.65s' : '.5s';
   @endphp
   <article class="work wow animate__fadeIn" data-wow-delay="{{ $delay }}"@if ($workImg) style="background-image: url('{{ $workImg }}');"@endif>
     <div class="work-card">
       <a href="{{ $workUrl }}" title="{{ $workTitle }}">
         <img class="work-thumb wow animate__fadeIn" data-wow-delay="{{ $thumbDelay }}" src="{{ $workImg ?: 'data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%273%27 height=%272%27%3E%3C/svg%3E' }}" alt="{{ $workTitle }}">
       </a>
       <h3 class="work-title wow soft-up" data-wow-delay="{{ $titleDelay }}">
         <a href="{{ $workUrl }}" title="{{ $workTitle }}">{{ $workTitle }}</a>
       </h3>
       <dl class="work-meta wow soft-up" data-wow-delay="{{ $metaDelay }}">
         <div><dt>{{ getLanguage('uiCategory') }}</dt><dt class="mt-2">{{ getLanguage('uiPrice') }}</dt></div>
         <div class="vals">
           <dd>{{ $workCate !== '' ? $workCate : '—' }}</dd>
           <dd>{{ $priceText }}</dd>
         </div>
       </dl>
     </div>
   </article>
   @endforeach
 </section>
 @endif

 <!-- Sự kiện -->
 @if (!empty($eventPosts) && $eventPosts->count())
 <section class="events" id="su-kien">
   <h2 class="wow soft-up">{{ getLanguage('navEvents') }}</h2>
   <div class="swiper event-swiper">
     <div class="swiper-wrapper">
       @foreach ($eventPosts as $item)
       @php
         $eventTitle = languageName($item->title);
         $eventDesc = \Illuminate\Support\Str::limit(trim(strip_tags(languageName($item->description))), 90);
         $eventUrl = route('eventDetail', ['slug' => $item->slug]);
         $eventImg = $item->image ?: '';
         $dTitle = ($loop->index * 0.1) . 's';
         $dDesc = (($loop->index * 0.1) + 0.1) . 's';
         $dImg = (($loop->index * 0.1) + 0.2) . 's';
       @endphp
       <div class="swiper-slide">
         <article class="event">
           <h3 class="wow soft-up" data-wow-delay="{{ $dTitle }}">
             <a href="{{ $eventUrl }}" title="{{ $eventTitle }}">{{ $eventTitle }}</a>
           </h3>
           @if ($eventDesc !== '')
           <p class="wow soft-up" data-wow-delay="{{ $dDesc }}">{{ $eventDesc }}</p>
           @endif
           <a href="{{ $eventUrl }}" class="event-img wow animate__fadeIn" data-wow-delay="{{ $dImg }}" aria-label="{{ $eventTitle }}"@if ($eventImg) style="background-image: url('{{ $eventImg }}');"@endif></a>
         </article>
       </div>
       @endforeach
     </div>
   </div>
 </section>
 @endif

 <!-- Khối nổi bật / Gallery -->
 <section class="feature">
   <div class="row g-3 g-lg-4 mb-3 mb-lg-4">
     <div class="col-md-8">
       <h2 class="wow soft-up">{{ getLanguage('uiGalleryTitle') }}</h2>
     </div>
     <div class="col-md-4">
       <p class="feature-text wow soft-up" data-wow-delay=".2s">{{ getLanguage('uiGalleryLead') }}</p>
     </div>
   </div>
   @if (!empty($gallery) && $gallery->count())
   <div class="row g-3 g-lg-4 feature-gallery">
     @foreach ($gallery->take(6) as $item)
     @php
       $galleryImg = $item->after ?: ($item->before ?: ($item->image ?? ''));
       $galleryTitle = trim($item->title ?: ($item->name ?? '')) ?: ('Hình ' . $loop->iteration);
       $galleryDelay = (($loop->index % 3) * 0.1) . 's';
     @endphp
     @if ($galleryImg)
     <div class="col-6 col-md-3">
       <button type="button"
         class="feature-img wow animate__fadeIn"
         data-wow-delay="{{ $galleryDelay }}"
         data-home-gallery
         data-src="{{ url($galleryImg) }}"
         aria-label="{{ $galleryTitle }}"
         style="background-image: url('{{ url($galleryImg) }}');"></button>
     </div>
     @endif
     @endforeach
   </div>
   @endif
 </section>

 <div class="home-lightbox" id="homeGalleryLightbox" role="dialog" aria-modal="true" aria-label="{{ getLanguage('uiViewPhoto') }}" hidden>
   <button type="button" class="home-lightbox__close" aria-label="{{ getLanguage('uiClose') }}">×</button>
   <button type="button" class="home-lightbox__nav prev" aria-label="{{ getLanguage('uiPhotoPrev') }}">‹</button>
   <img src="" alt="">
   <button type="button" class="home-lightbox__nav next" aria-label="{{ getLanguage('uiPhotoNext') }}">›</button>
 </div>

 @if (!empty($Partner) && $Partner->count())
 <section class="partners" id="doi-tac" aria-label="{{ getLanguage('uiPartners') }}">
   <h2 class="wow soft-up">{{ getLanguage('uiPartners') }}</h2>
   <div class="swiper partner-swiper">
     <div class="swiper-wrapper">
       @foreach ($Partner as $item)
       @php
         $partnerName = languageName($item->name);
         $partnerImg = $item->image ?? '';
         if ($partnerImg !== '' && !preg_match('#^https?://#', $partnerImg)) {
           $partnerImg = url($partnerImg);
         }
       @endphp
       @if ($partnerImg !== '')
       <div class="swiper-slide">
         @if (!empty($item->link))
         <a class="partner-logo" href="{{ $item->link }}" target="_blank" rel="noopener noreferrer" title="{{ $partnerName }}">
           <img src="{{ $partnerImg }}" alt="{{ $partnerName }}">
         </a>
         @else
         <div class="partner-logo" title="{{ $partnerName }}">
           <img src="{{ $partnerImg }}" alt="{{ $partnerName }}">
         </div>
         @endif
       </div>
       @endif
       @endforeach
     </div>
   </div>
 </section>
 @endif

 <!-- Bản đồ -->
 @if (!empty($setting->iframe_map))
 <section class="map-section wow animate__fadeIn" data-wow-duration="1.6s" id="ban-do" aria-label="{{ getLanguage('uiMap') }}">
   <div class="map-embed">
     {!! $setting->iframe_map !!}
   </div>
 </section>
 @endif
@endsection
