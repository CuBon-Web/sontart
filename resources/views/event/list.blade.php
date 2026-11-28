@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ $active ? languageName($active->name) : 'Câu chuyện nghệ thuật' }}
@endsection
@section('description')
    {{ $active ? languageName($active->name) : getLanguage('navEvents') }}
@endsection
@section('schema')
    @php
        $listName = $active ? seo_text($active->name) : getLanguage('navEvents');
        $rows = [];
        foreach ($posts ?? [] as $post) {
            $rows[] = [
                'type' => 'Article',
                'name' => seo_text($post->title),
                'url' => route('eventDetail', ['slug' => $post->slug]),
                'description' => seo_text($post->description ?? '', 160),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navEvents'), 'url' => route('eventIndex')],
                ['name' => $listName, 'url' => url()->current()],
            ]),
            seo_page('CollectionPage', $listName, $listName),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/listnews.css" rel="stylesheet">
@endsection
@section('js')
<script src="/frontend/js/listnews.js"></script>
@endsection
@section('content')
  <section class="ln-head grid-4">
    <h1 class="ln-h1 wow soft-up">{{ $active ? languageName($active->name) : 'Câu chuyện nghệ thuật' }}</h1>
    <p class="ln-lead wow soft-up" data-wow-delay=".15s">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor</p>
  </section>

  <section class="ln-tools grid-4 wow soft-up" data-wow-delay=".1s" aria-label="Tìm kiếm và lọc bài viết">
    <form class="ln-search" role="search" id="lnSearch">
      <label class="visually-hidden" for="lnQ">{{ getLanguage('uiSearch') }}</label>
      <input id="lnQ" type="search" placeholder="{{ getLanguage('uiSearch') }}" autocomplete="off">
      <button type="submit" aria-label="Tìm"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></button>
    </form>
    <div class="ln-filters">
      <div class="dropdown ln-filter" data-filter="cat" data-default="Chủ đề">
        <button class="ln-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Lọc theo chủ đề">
          <span class="ln-filter-label">{{ $active ? languageName($active->name) : 'Chủ đề' }}</span><svg class="ln-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <ul class="dropdown-menu">
          <li><button type="button" class="dropdown-item {{ $active ? '' : 'active' }}" data-value="all">{{ getLanguage('uiAllTopics') }}</button></li>
          @foreach ($categories as $cate)
          <li><button type="button" class="dropdown-item {{ $active && $active->slug === $cate->slug ? 'active' : '' }}" data-value="{{ $cate->slug }}">{{ languageName($cate->name) }}</button></li>
          @endforeach
        </ul>
      </div>
      <div class="dropdown ln-filter" data-filter="year" data-default="Năm">
        <button class="ln-filter-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Lọc theo năm">
          <span class="ln-filter-label">{{ getLanguage('uiYear') }}</span><svg class="ln-chev" viewBox="0 0 24 24" width="9" height="9" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <ul class="dropdown-menu">
          <li><button type="button" class="dropdown-item active" data-value="all">{{ getLanguage('uiAllYears') }}</button></li>
          @foreach ($years as $year)
          <li><button type="button" class="dropdown-item" data-value="{{ $year }}">{{ $year }}</button></li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <section class="ln-list-wrap" aria-label="Danh sách bài viết">
    <div class="ln-list" id="lnList" data-cat="{{ $active ? $active->slug : 'all' }}" data-year="all">
      @foreach ($posts as $post)
      @php
        $postTitle = languageName($post->title);
        $postUrl = route('eventDetail', ['slug' => $post->slug]);
      @endphp
      <article class="ln-card wow soft-up" data-cat="{{ $post->category }}" data-year="{{ optional($post->created_at)->format('Y') }}" data-wow-delay="{{ ($loop->index % 2) * 0.1 }}s">
        <a href="{{ $postUrl }}" class="ln-img {{ $loop->even ? 'ln-img-b' : 'ln-img-a' }} ph" aria-hidden="true" tabindex="-1"@if ($post->image) style="--img: url('{{ url($post->image) }}');"@endif></a>
        <p class="ln-date"><time>{{ optional($post->created_at)->format('d/m/Y') }}</time></p>
        <h2 class="ln-title"><a href="{{ $postUrl }}">{{ $postTitle }}</a></h2>
        <p class="ln-excerpt">{{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($post->description))), 220) }}</p>
      </article>
      @endforeach
    </div>
    <p class="ln-empty" id="lnEmpty" role="status" @if ($posts->count()) hidden @endif>{{ getLanguage('uiNoPosts') }}</p>
  </section>
@endsection
