@extends('layouts.main.master')
@section('title')
    {{ getLanguage('navArtData') }}
@endsection
@section('description')
    {{ getLanguage('navArtData') }}
@endsection
@section('schema')
    @php
        $rows = [];
        foreach ($artists ?? [] as $artist) {
            $rows[] = [
                'type' => 'Person',
                'name' => seo_text($artist->name),
                'url' => route('artDataDetail', ['slug' => $artist->slug]),
                'description' => seo_text($artist->excerpt ?? '', 160),
                'image' => seo_url($artist->portrait ?? ''),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navArtData'), 'url' => url()->current()],
            ]),
            seo_page('CollectionPage', getLanguage('navArtData'), getLanguage('navArtData')),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/data.css?v=latest-natural" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="/frontend/js/data.js?v=latest-works"></script>
@endsection
@section('content')
  @php
    $hero = ($setting && $setting->art_hero) ? url($setting->art_hero) : '';
  @endphp
  <div class="da-hero wow animate__fadeIn" data-wow-duration="1.6s" role="img" aria-label="{{ getLanguage('uiLacquerPainting') }}"@if ($hero) style="--da-hero-img: url('{{ $hero }}'); background-image: url('{{ $hero }}');"@endif></div>

  <section class="da-intro grid-4">
    <div class="da-intro-left">
      <h1 class="da-h1 wow soft-up">{{ getLanguage('uiArtKicker') }}</h1>
      <p class="da-note wow soft-up" data-wow-delay=".2s">{{ getLanguage('uiArtLead') }}</p>
    </div>
    <div class="da-intro-right">
      <div class="da-filters wow soft-up" data-wow-delay=".1s" role="group" aria-label="Bộ lọc dữ liệu">
        <div class="dropdown da-filter" data-filter="cat">
          <button class="da-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Chọn danh mục">
            <span class="da-filter-label">{{ getLanguage('uiCategory') }}</span><svg class="da-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
          </button>
          <ul class="dropdown-menu">
            <li><button type="button" class="dropdown-item active" data-value="all">{{ getLanguage('uiAllCategories') }}</button></li>
            @foreach ($categories as $cate)
            <li><button type="button" class="dropdown-item" data-value="{{ $cate->slug }}">{{ languageName($cate->name) }}</button></li>
            @endforeach
          </ul>
        </div>
        <div class="dropdown da-filter" data-filter="type">
          <button class="da-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Chọn nhóm">
            <span class="da-filter-label">{{ getLanguage('uiGroup') }}</span><svg class="da-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
          </button>
          <ul class="dropdown-menu">
            <li><button type="button" class="dropdown-item active" data-value="all">{{ getLanguage('uiAllGroups') }}</button></li>
            @foreach ($types as $type)
            <li><button type="button" class="dropdown-item" data-value="{{ $type->slug }}" data-parent="{{ $type->category_slug }}">{{ languageName($type->name) }}</button></li>
            @endforeach
          </ul>
        </div>
        <div class="dropdown da-filter" data-filter="country">
          <button class="da-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Chọn quốc gia">
            <span class="da-filter-label">{{ getLanguage('uiCountry') }}</span><svg class="da-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
          </button>
          <ul class="dropdown-menu">
            <li><button type="button" class="dropdown-item active" data-value="all">{{ getLanguage('uiAllCountries') }}</button></li>
            @foreach ($countries as $country)
            <li><button type="button" class="dropdown-item" data-value="{{ $country }}">{{ $country }}</button></li>
            @endforeach
          </ul>
        </div>
      </div>
      <p class="da-lead wow soft-up" data-wow-delay=".25s">{{ $featured ? languageName($featured->excerpt) : '' }}</p>
    </div>
  </section>

  @if ($featuredArtists->count())
  <section class="da-stars">
    <div class="da-head wow soft-up">
      <h2>{{ getLanguage('uiFeaturedArtists') }}</h2>
      <div class="da-star-nav">
        <button type="button" class="da-star-prev" aria-label="Nghệ sĩ trước"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
        <button type="button" class="da-star-next" aria-label="Nghệ sĩ sau"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
      </div>
    </div>
    <div class="swiper da-star-swiper">
      <div class="swiper-wrapper">
        @foreach ($featuredArtists as $person)
        @php
          $photo = $person->portrait ?: $person->cover;
          $years = trim((string) $person->birth_year);
          if ($person->death_year) {
              $years = trim($years . '–' . $person->death_year);
          }
          $meta = array_values(array_filter([languageName($person->role_title), languageName($person->country), $years]));
        @endphp
        <div class="swiper-slide" data-cat="{{ $person->category }}" data-type="{{ $person->type_cate }}" data-country="{{ languageName($person->country) }}">
          <a href="{{ route('artDataDetail', ['slug' => $person->slug]) }}" class="da-star">
            <span class="da-star-img ph" role="img" aria-label="{{ languageName($person->name) }}"@if ($photo) style="--img: url('{{ url($photo) }}');"@endif></span>
            <span class="da-star-name">{{ languageName($person->name) }}</span>
            <span class="da-star-meta">{{ implode(' · ', $meta) }}</span>
            <span class="da-star-excerpt">{{ languageName($person->excerpt) }}</span>
          </a>
        </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if ($documents->count())
  <section class="da-docs">
    <div class="da-head wow soft-up">
      <h2><a href="{{ route('artDocuments') }}">{{ getLanguage('uiDocuments') }}</a></h2>
      <a class="da-doc-all" href="{{ route('artDocuments') }}">{{ getLanguage('uiAllDocuments') }}</a>
    </div>
    <div class="da-doc-grid">
      @foreach ($documents as $document)
      <a class="da-doc" href="{{ route('artDocument', ['slug' => $document->slug]) }}">
        <span class="ph da-doc-img" role="img" aria-label="{{ languageName($document->title) }}"@if ($document->cover) style="--img: url('{{ url($document->cover) }}');"@endif></span>
        @if ($document->cate)
        <span class="da-doc-cat">{{ languageName($document->cate->name) }}</span>
        @endif
        <span class="da-doc-name">{{ languageName($document->title) }}</span>
        @if (languageName($document->excerpt))
        <span class="da-doc-excerpt">{{ languageName($document->excerpt) }}</span>
        @endif
      </a>
      @endforeach
    </div>
  </section>
  @endif

  @foreach ($categories as $cate)
  @php
    $countriesOfCate = $cate->artists->map(function ($artist) {
        return languageName($artist->country);
    })->filter()->unique()->implode('|');
  @endphp

  <section class="da-block {{ $loop->last ? 'da-block-tight' : '' }}" id="{{ $cate->slug }}" data-cat="{{ $cate->slug }}" data-country="{{ $countriesOfCate }}">
    <div class="grid-4 da-split">
      <div class="da-split-img ph wow animate__fadeIn" role="img" aria-label="{{ languageName($cate->name) }}"@if ($cate->image) style="--img: url('{{ url($cate->image) }}');"@endif></div>
      <div class="da-split-body">
        <div>
          <h2 class="da-h2 wow soft-up">{{ languageName($cate->name) }}</h2>
          <ul class="da-list">
            @foreach ($cate->types as $type)
            @php $typeCountries = $type->artists->map(function ($artist) { return languageName($artist->country); })->filter()->unique()->implode('|'); @endphp
            <li class="da-row wow soft-up" data-type="{{ $type->slug }}" data-cat="{{ $cate->slug }}" data-country="{{ $typeCountries }}">
              <a href="{{ $type->artists->first() ? route('artDataDetail', ['slug' => $type->artists->first()->slug]) : '#' }}" class="da-row-text">
                <strong>{{ languageName($type->name) }}</strong>
                @if ($type->artists->count())
                <span class="da-sub">
                  @foreach ($type->artists->take(3) as $person)
                  <span>{{ languageName($person->name) }}</span>
                  @endforeach
                </span>
                @endif
              </a>
              <a href="{{ $type->artists->first() ? route('artDataDetail', ['slug' => $type->artists->first()->slug]) : '#' }}" class="da-row-img ph" aria-label="{{ languageName($type->name) }}"@if ($type->image) style="--img: url('{{ url($type->image) }}');"@endif></a>
            </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </section>
  @endforeach

  @if (!empty($latestWorks) && $latestWorks->count())
  <section class="da-latest">
    <div class="da-head wow soft-up">
      <h2>{{ getLanguage('uiLatestWorks') }}</h2>
      <div class="da-latest-tools">
        <a href="{{ route('allListProCate', ['danhmuc' => 'tranh-son-mai']) }}">{{ getLanguage('uiAllWorks') }}</a>
        <div class="da-star-nav da-latest-nav">
          <button type="button" class="da-latest-prev" aria-label="Tác phẩm trước"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
          <button type="button" class="da-latest-next" aria-label="Tác phẩm sau"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
        </div>
      </div>
    </div>
    <div class="swiper da-latest-swiper">
      <div class="swiper-wrapper">
        @foreach ($latestWorks as $work)
        @php
          $workTitle = languageName($work->name);
          $workArtist = languageName($work->artist_name);
        @endphp
        <article class="swiper-slide">
          <a href="{{ $work->detail_url }}" class="da-latest-card">
            @if ($work->thumb)
            <img class="da-latest-img" src="{{ url($work->thumb) }}" alt="{{ $workTitle }}" loading="lazy">
            @else
            <span class="ph da-latest-img" role="img" aria-label="{{ $workTitle }}"></span>
            @endif
            <span class="da-latest-name">{{ $workTitle }}</span>
            @if ($workArtist)
            <span class="da-latest-artist">{{ $workArtist }}</span>
            @endif
          </a>
        </article>
        @endforeach
      </div>
    </div>
  </section>
  @endif
@endsection
