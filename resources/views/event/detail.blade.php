@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($post->seo_title) ?: languageName($post->title) }}
@endsection
@section('description')
    {{ languageName($post->meta_description) ?: \Illuminate\Support\Str::limit(trim(strip_tags(languageName($post->description))), 160) }}
@endsection
@section('image')
    {{ $post->image ? url($post->image) : '' }}
@endsection
@section('ogType', 'article')
@section('schema')
    @php
        $eventTitle = seo_text($post->title);
        $eventText = seo_text($post->meta_description ?: ($post->description ?? ''), 300);
        $article = [
            '@type' => 'Article',
            '@id' => url()->current() . '#article',
            'headline' => $eventTitle,
            'description' => $eventText,
            'inLanguage' => seo_in_language(),
            'datePublished' => optional($post->created_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at)->toIso8601String(),
            'mainEntityOfPage' => ['@id' => url()->current() . '#webpage'],
            'author' => ['@id' => rtrim(url('/'), '/') . '#organization'],
            'publisher' => ['@id' => rtrim(url('/'), '/') . '#organization'],
        ];
        $image = seo_url($post->image ?? '');
        if ($image) {
            $article['image'] = [$image];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navEvents'), 'url' => route('eventIndex')],
                ['name' => $eventTitle, 'url' => url()->current()],
            ]),
            seo_page('WebPage', $eventTitle, $eventText),
            $article,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/listnews.css" rel="stylesheet">
@endsection
@section('content')
@php
    $eventTitle = languageName($post->title);
    $categoryName = $post->cate ? languageName($post->cate->name) : '';
    $deck = trim(preg_replace('/\s+/u', ' ', strip_tags(languageName($post->description))));
    $contentPlain = trim(preg_replace('/\s+/u', ' ', strip_tags(languageName($post->content))));
    if ($deck !== '' && $contentPlain !== '' && mb_strpos($contentPlain, $deck) !== false) {
        $deck = '';
    }
@endphp
<div class="ln-detail ln-wide">
  <section class="ln-head">
    <p class="ln-lead wow soft-up">
      <time datetime="{{ optional($post->created_at)->toDateString() }}">{{ optional($post->created_at)->format('d/m/Y') }}</time>
      @if ($categoryName !== '')
      <span aria-hidden="true">·</span> <a href="{{ route('eventListCate', ['slug' => $post->category]) }}">{{ $categoryName }}</a>
      @endif
    </p>
    <h1 class="ln-h1 wow soft-up" data-wow-delay=".1s">{{ $eventTitle }}</h1>
    @if ($deck !== '')
    <p class="ln-deck wow soft-up" data-wow-delay=".15s">{{ $deck }}</p>
    @endif
  </section>

  <article class="ln-article">
    @if ($post->image)
    <img class="ln-article-img" src="{{ url($post->image) }}" alt="{{ $eventTitle }}">
    @endif
    <div class="ln-article-body">
      {!! languageName($post->content) !!}
    </div>
  </article>

  @if ($related->count())
  <section class="ln-related" aria-label="{{ getLanguage('uiOtherPosts') }}">
    <h2>{{ getLanguage('uiOtherPosts') }}</h2>
    <div class="ln-list">
      @foreach ($related as $item)
      @php $itemUrl = route('eventDetail', ['slug' => $item->slug]); @endphp
      <article class="ln-card">
        <a href="{{ $itemUrl }}" class="ln-img {{ $loop->even ? 'ln-img-b' : 'ln-img-a' }} ph" aria-hidden="true" tabindex="-1"@if ($item->image) style="--img: url('{{ url($item->image) }}');"@endif></a>
        <p class="ln-date"><time>{{ optional($item->created_at)->format('d/m/Y') }}</time></p>
        <h2 class="ln-title"><a href="{{ $itemUrl }}">{{ languageName($item->title) }}</a></h2>
      </article>
      @endforeach
    </div>
  </section>
  @endif
</div>
@endsection
