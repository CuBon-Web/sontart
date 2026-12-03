@extends('layouts.main.master')
@section('title')
    {{ getLanguage('navEvents') }}
@endsection
@section('description')
    {{ getLanguage('navEvents') }}
@endsection
@section('schema')
    @php
        $rows = [];
        foreach ($featured ?? [] as $post) {
            $rows[] = [
                'type' => 'Article',
                'name' => seo_text($post->title),
                'url' => route('eventDetail', ['slug' => $post->slug]),
                'description' => seo_text($post->description ?? '', 160),
                'image' => seo_url($post->image ?? ''),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navEvents'), 'url' => url()->current()],
            ]),
            seo_page('CollectionPage', getLanguage('navEvents'), getLanguage('navEvents')),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/event.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="/frontend/js/event.js"></script>
@endsection
@section('content')
  <section class="ev-top">
    <div class="ev-hero grid-4">
      <p class="ev-hero-note wow soft-up" data-wow-delay=".2s">Lorem ipsum dolor sit amet, consectetur</p>
      <h1 class="ev-h1 wow soft-up">{{ getLanguage('uiLacquerTraditionLong') }}</h1>
    </div>

    @if ($featured->count())
    <div class="ev-slider wow animate__fadeIn" data-wow-duration="1.4s" id="evSlider" aria-label="Hình ảnh sự kiện">
      @foreach ($featured as $item)
      @php
        $slideTitle = languageName($item->title);
        $slideImg = $item->image ? url($item->image) : '';
      @endphp
      <div class="ev-slide">
        <a href="{{ route('eventDetail', ['slug' => $item->slug]) }}" class="ev-slide-img s{{ ($loop->index % 5) + 1 }}" role="img" aria-label="{{ $slideTitle }}"@if ($slideImg) style="--ev{{ ($loop->index % 5) + 1 }}-img: url('{{ $slideImg }}'); background-image: url('{{ $slideImg }}');"@endif></a>
      </div>
      @endforeach
    </div>
    @endif

    <div class="ev-news grid-4" id="tin-tuc">
      <h2 class="ev-news-title wow soft-up">{{ getLanguage('uiLatestNews') }}</h2>
      <div class="ev-news-text wow soft-up" data-wow-delay=".15s">
        @php
          $leadPost = $featured->first();
          $leadText = $leadPost ? trim(strip_tags(languageName($leadPost->description))) : '';
        @endphp
        @if ($leadText !== '')
        <p>{{ $leadText }}</p>
        @if ($leadPost)
        <p><a href="{{ route('eventDetail', ['slug' => $leadPost->slug]) }}">{{ languageName($leadPost->title) }}</a></p>
        @endif
        @endif
      </div>
      @if ($featured->count() > 1)
      <div class="ev-arrows">
        <button type="button" class="ev-arrow" id="evPrev" aria-label="{{ getLanguage('uiPhotoPrev') }}"><svg class="chevron chevron-left" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
        <button type="button" class="ev-arrow" id="evNext" aria-label="Ảnh sau"><svg class="chevron chevron-right" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
      </div>
      @endif
    </div>
  </section>

  @foreach ($categories as $cate)
  @php
    $cateName = languageName($cate->name);
    $isExpo = $loop->first;
  @endphp
  <section class="ev-block" id="{{ $cate->slug }}">
    <div class="ev-head wow soft-up">
      <h2>{{ $cateName }}</h2>
      <a href="{{ route('eventListCate', ['slug' => $cate->slug]) }}">{{ getLanguage('uiLearnMore') }} &gt;</a>
    </div>
    @if ($isExpo)
    @php $expo = $cate->posts->first(); @endphp
    <div class="grid-4 ev-expo">
      <article class="ev-expo-card wow soft-up" data-wow-delay=".1s">
        <p class="ev-date">{{ optional($expo->created_at)->format('d/m/Y') }}</p>
        <h3 class="ev-ct"><a href="{{ route('eventDetail', ['slug' => $expo->slug]) }}">{{ languageName($expo->title) }}</a></h3>
        <p class="ev-text">{{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($expo->description))), 280) }}</p>
      </article>
      <figure class="ev-expo-media wow soft-up" data-wow-delay=".2s">
        <a href="{{ route('eventDetail', ['slug' => $expo->slug]) }}" class="ev-expo-img ph" aria-label="{{ languageName($expo->title) }}"@if ($expo->image) style="--img: url('{{ url($expo->image) }}');"@endif></a>
        <figcaption class="ev-text">{{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($expo->description))), 140) }}</figcaption>
      </figure>
    </div>
    @else
    <div class="swiper event-swiper ev-post-swiper">
      <div class="swiper-wrapper">
        @foreach ($cate->posts as $post)
        @php
          $postTitle = languageName($post->title);
          $postDesc = \Illuminate\Support\Str::limit(trim(strip_tags(languageName($post->description))), 90);
          $postUrl = route('eventDetail', ['slug' => $post->slug]);
        @endphp
        <div class="swiper-slide">
          <article class="event">
            <h3 class="wow soft-up" data-wow-delay="{{ ($loop->index * 0.1) }}s">
              <a href="{{ $postUrl }}" title="{{ $postTitle }}">{{ $postTitle }}</a>
            </h3>
            @if ($postDesc !== '')
            <p class="wow soft-up" data-wow-delay="{{ ($loop->index * 0.1 + 0.1) }}s">{{ $postDesc }}</p>
            @endif
            <a href="{{ $postUrl }}" class="event-img wow animate__fadeIn" data-wow-delay="{{ ($loop->index * 0.1 + 0.2) }}s" aria-label="{{ $postTitle }}"@if ($post->image) style="background-image: url('{{ url($post->image) }}');"@endif></a>
          </article>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </section>
  @endforeach

  <section class="ev-block" id="khoa-hoc">
    <div class="ev-head wow soft-up"><h2>{{ getLanguage('uiLacquerCourses') }}</h2><a href="#">{{ getLanguage('uiLearnMore') }} &gt;</a></div>
    <div class="ev-courses">
      <div class="ev-course grid-4 wow soft-up" data-wow-delay="0s">
        <p class="ev-level">{{ getLanguage('uiLevelName') }}</p>
        <div class="ev-course-body">
          <p class="ev-date">23/07/2026</p>
          <h3 class="ev-ct">{{ getLanguage('uiLacquerPainting') }}</h3>
          <p class="ev-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna</p>
        </div>
        <a href="#" class="ev-course-img ph" aria-label="Khóa học 1"></a>
      </div>
      <div class="ev-course grid-4 wow soft-up" data-wow-delay=".1s">
        <p class="ev-level">{{ getLanguage('uiLevelName') }}</p>
        <div class="ev-course-body">
          <p class="ev-date">23/07/2026</p>
          <h3 class="ev-ct">{{ getLanguage('uiLacquerPainting') }}</h3>
          <p class="ev-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna</p>
        </div>
        <a href="#" class="ev-course-img ph" aria-label="Khóa học 2"></a>
      </div>
      <div class="ev-course grid-4 wow soft-up" data-wow-delay=".2s">
        <p class="ev-level">{{ getLanguage('uiLevelName') }}</p>
        <div class="ev-course-body">
          <p class="ev-date">23/07/2026</p>
          <h3 class="ev-ct">{{ getLanguage('uiLacquerPainting') }}</h3>
          <p class="ev-text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna</p>
        </div>
        <a href="#" class="ev-course-img ph" aria-label="Khóa học 3"></a>
      </div>
    </div>
  </section>

  @if ($notes->count())
  <section class="ev-block ev-block-last" id="ghi-chu">
    <div class="grid-4 ev-notes">
      <div class="ev-notes-fig ph wow animate__fadeIn" role="img" aria-label="Hình ghi chú"@if ($notes->first()->image) style="--img: url('{{ url($notes->first()->image) }}');"@endif></div>
      <div class="ev-notes-body">
        <h2 class="ev-notes-title wow soft-up">{{ getLanguage('uiNote') }}</h2>
        <ul class="ev-note-list">
          @foreach ($notes as $note)
          <li class="ev-note wow soft-up" data-wow-delay="{{ ($loop->index * 0.1) }}s">
            <p class="ev-date">{{ optional($note->created_at)->format('d/m/Y') }}</p>
            <h3 class="ev-ct"><a href="{{ route('eventDetail', ['slug' => $note->slug]) }}">{{ languageName($note->title) }}</a></h3>
            <p class="ev-text">{{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($note->description))), 180) }}</p>
          </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>
  @endif
@endsection
