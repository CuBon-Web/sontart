@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
{{$title_page}} 
@endsection
@section('description')
{{$title_page}} 
@endsection
@section('image')
{{ !empty($blog[0]->image) ? url($blog[0]->image) : url($setting->logo ?? '') }}
@endsection
@section('schema')
@php
    $cleanText = function ($value) {
        $text = (string) $value;
        // Remove zero-width chars that usually appear from copy/paste.
        return preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $text);
    };
    $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;
    $currentUrl = url()->current();
    $homeUrl = route('home');
    $siteUrl = url('/');
    $categoryUrl = route('listCateBlog', ['slug' => $cate_name]);
    $pageTitle = $cleanText($title_page);
    $siteName = $cleanText(languageName($setting->webname ?? '') ?: (languageName($setting->company ?? '') ?: $title_page));
    $publisherName = $cleanText(languageName($setting->company ?? '') ?: $siteName);
    $publisherLogo = !empty($setting->logo)
        ? url($setting->logo)
        : (!empty($blog[0]->image) ? url($blog[0]->image) : null);

    $itemListElements = [];
    foreach ($blog as $index => $item) {
        $postUrl = route('detailBlog', ['slug' => $item->slug]);
        $postImage = !empty($item->image) ? url($item->image) : null;
        $itemListElements[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => $postUrl,
            'item' => array_filter([
                '@type' => 'BlogPosting',
                'headline' => $cleanText(languageName($item->title)),
                'description' => $cleanText(strip_tags(languageName($item->description))),
                'datePublished' => optional($item->created_at)->toIso8601String(),
                'image' => $postImage,
                'mainEntityOfPage' => $postUrl,
            ], function ($value) {
                return !is_null($value) && $value !== '';
            }),
        ];
    }

    $schemaGraph = [
        [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '#website',
            'url' => $siteUrl,
            'name' => $siteName,
            'inLanguage' => 'vi-VN',
        ],
        array_filter([
            '@type' => 'Organization',
            '@id' => $siteUrl . '#organization',
            'name' => $publisherName,
            'url' => $siteUrl,
            'logo' => $publisherLogo ? [
                '@type' => 'ImageObject',
                'url' => $publisherLogo,
            ] : null,
        ], function ($value) {
            return !is_null($value) && $value !== '';
        }),
        [
            '@type' => 'BreadcrumbList',
            '@id' => $currentUrl . '#breadcrumb',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Trang chủ',
                    'item' => $homeUrl,
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => $pageTitle,
                    'item' => $categoryUrl,
                ],
            ],
        ],
        [
            '@type' => 'CollectionPage',
            '@id' => $currentUrl . '#collection',
            'url' => $currentUrl,
            'name' => $pageTitle,
            'description' => $pageTitle,
            'inLanguage' => 'vi-VN',
            'isPartOf' => [
                '@type' => 'WebSite',
                '@id' => $siteUrl . '#website',
            ],
        ],
        [
            '@type' => 'ItemList',
            '@id' => $currentUrl . '#itemlist',
            'name' => $pageTitle,
            'numberOfItems' => count($itemListElements),
            'itemListElement' => $itemListElements,
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $schemaGraph], $jsonFlags) !!}</script>
@endsection
@section('css')
<link href="/frontend/css/listnews.css" rel="stylesheet">
@endsection
@section('js')
<script src="/frontend/js/listnews.js"></script>
@endsection
@section('content')
  <section class="ln-head grid-4">
    <h1 class="ln-h1 wow soft-up">{{ $title_page }}</h1>
    <p class="ln-lead wow soft-up" data-wow-delay=".15s">Những bài viết trong chuyên mục {{ $title_page }}.</p>
  </section>

  <section class="ln-tools grid-4 wow soft-up" data-wow-delay=".1s" aria-label="Tìm kiếm và lọc bài viết">
    <form class="ln-search" role="search" id="lnSearch">
      <label class="visually-hidden" for="lnQ">Tìm kiếm</label>
      <input id="lnQ" type="search" placeholder="Tìm kiếm" autocomplete="off">
      <button type="submit" aria-label="Tìm"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></button>
    </form>
    <div class="ln-filters">
      <div class="dropdown ln-filter" data-filter="cat" data-default="Chủ đề">
        <button class="ln-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Lọc theo chủ đề">
          <span class="ln-filter-label">{{ $active ? languageName($active->name) : 'Chủ đề' }}</span><svg class="ln-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <ul class="dropdown-menu">
          <li><button type="button" class="dropdown-item {{ $active ? '' : 'active' }}" data-value="all">Tất cả chủ đề</button></li>
          @foreach ($categories as $cate)
          <li><button type="button" class="dropdown-item {{ $active && $active->slug === $cate->slug ? 'active' : '' }}" data-value="{{ $cate->slug }}">{{ languageName($cate->name) }}</button></li>
          @endforeach
        </ul>
      </div>
      <div class="dropdown ln-filter" data-filter="year" data-default="Năm">
        <button class="ln-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Lọc theo năm">
          <span class="ln-filter-label">Năm</span><svg class="ln-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <ul class="dropdown-menu">
          <li><button type="button" class="dropdown-item active" data-value="all">Tất cả năm</button></li>
          @foreach ($years as $year)
          <li><button type="button" class="dropdown-item" data-value="{{ $year }}">{{ $year }}</button></li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <section class="ln-list-wrap" aria-label="Danh sách bài viết">
    <div class="ln-list" id="lnList" data-cat="{{ $active ? $active->slug : 'all' }}" data-year="all">
      @foreach ($blog as $item)
      @php
        $postTitle = languageName($item->title);
        $postUrl = route('detailBlog', ['slug' => $item->slug]);
      @endphp
      <article class="ln-card wow soft-up" data-cat="{{ $item->category }}" data-year="{{ optional($item->created_at)->format('Y') }}" data-wow-delay="{{ ($loop->index % 2) * 0.1 }}s">
        <a href="{{ $postUrl }}" class="ln-img {{ $loop->even ? 'ln-img-b' : 'ln-img-a' }} ph" aria-hidden="true" tabindex="-1"@if ($item->image) style="--img: url('{{ url($item->image) }}');"@endif></a>
        <p class="ln-date"><time>{{ optional($item->created_at)->format('d/m/Y') }}</time></p>
        <h2 class="ln-title"><a href="{{ $postUrl }}">{{ $postTitle }}</a></h2>
        <p class="ln-excerpt">{{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($item->description))), 220) }}</p>
      </article>
      @endforeach
    </div>
    <p class="ln-empty" id="lnEmpty" role="status" @if ($blog->count()) hidden @endif>Không tìm thấy bài viết phù hợp.</p>
  </section>
@endsection