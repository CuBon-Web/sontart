@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($post->seo_title) ?: languageName($post->title) }}
@endsection
@section('description')
    {{ languageName($post->meta_description) ?: languageName($post->excerpt) }}
@endsection
@section('image')
    {{ $post->image ? url($post->image) : ($artist->portrait ? url($artist->portrait) : '') }}
@endsection
@section('ogType', 'article')
@section('schema')
    @php
        $postTitle = seo_text($post->title);
        $postText = seo_text($post->meta_description ?: ($post->excerpt ?? ''), 300);
        $artistName = seo_text($artist->name);
        $postUrl = url()->current();
        $words = preg_match_all('/[\p{L}\p{N}]+/u', seo_text($post->content ?? ''));
        $article = [
            '@type' => 'BlogPosting',
            '@id' => $postUrl . '#article',
            'headline' => $postTitle,
            'description' => $postText,
            'inLanguage' => seo_in_language(),
            'mainEntityOfPage' => ['@id' => $postUrl . '#webpage'],
            'datePublished' => optional($post->created_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at)->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $artistName,
                'url' => route('artDataDetail', ['slug' => $artist->slug]),
            ],
            'publisher' => ['@id' => rtrim(url('/'), '/') . '#organization'],
            'wordCount' => $words ?: 0,
        ];
        $image = seo_url($post->image ?? '');
        if ($image) {
            $article['image'] = [$image];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navArtData'), 'url' => route('artData')],
                ['name' => $artistName, 'url' => route('artDataDetail', ['slug' => $artist->slug])],
                ['name' => $postTitle, 'url' => $postUrl],
            ]),
            seo_page('WebPage', $postTitle, $postText),
            $article,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/data.css?v={{ filemtime(public_path('frontend/css/data.css')) }}" rel="stylesheet">
@endsection
@section('content')
  @php
    $title = languageName($post->title);
    $artistName = languageName($artist->name);
    $excerpt = languageName($post->excerpt);
  @endphp
  <article class="ap">
    <div class="ap-wrap">
      <nav class="ap-crumb" aria-label="{{ getLanguage('navArtData') }}">
        <a href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('artDataDetail', ['slug' => $artist->slug]) }}">{{ $artistName }}</a>
      </nav>
      <header class="ap-head">
        <p class="ap-kicker">
          @if ($artist->portrait)
          <img class="ap-avatar" src="{{ url($artist->portrait) }}" alt="">
          @endif
          <a href="{{ route('artDataDetail', ['slug' => $artist->slug]) }}">{{ $artistName }}</a>
          <span aria-hidden="true">·</span>
          <time datetime="{{ optional($post->created_at)->toDateString() }}">{{ optional($post->created_at)->format('d/m/Y') }}</time>
        </p>
        <h1 class="ap-title">{{ $title }}</h1>
        @if ($excerpt)
        <p class="ap-deck">{{ $excerpt }}</p>
        @endif
      </header>
      @if ($post->image)
      <figure class="ap-cover">
        <img src="{{ url($post->image) }}" alt="{{ $title }}">
      </figure>
      @endif
      @if (languageName($post->content))
      <div class="ap-body">{!! languageName($post->content) !!}</div>
      @endif
      <p class="ap-back">
        <a href="{{ route('artDataDetail', ['slug' => $artist->slug]) }}">{{ getLanguage('uiBackToArtist') }} {{ $artistName }}</a>
      </p>
      @if ($more->count())
      <section class="ap-more">
        <h2>{{ getLanguage('uiMoreArtistPosts') }}</h2>
        <div class="ap-more-list">
          @foreach ($more as $item)
          @php $itemUrl = route('artArtistPost', ['slug' => $item->slug]); @endphp
          <a href="{{ $itemUrl }}" class="{{ $item->image ? 'has-thumb' : '' }}">
            @if ($item->image)
            <img src="{{ url($item->image) }}" alt="">
            @endif
            <span>
              <span class="ap-more-date">{{ optional($item->created_at)->format('d/m/Y') }}</span>
              <strong>{{ languageName($item->title) }}</strong>
            </span>
          </a>
          @endforeach
        </div>
      </section>
      @endif
    </div>
  </article>
@endsection
