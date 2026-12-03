@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($blog_detail->seo_title) ?: languageName($blog_detail->title) }}
@endsection
@section('description')
    {{ languageName($blog_detail->meta_description) ?: languageName($blog_detail->description) }}
@endsection
@section('image')
    {{ url('' . $blog_detail->image) }}
@endsection
@section('ogType', 'article')
@section('schema')
    @php
        $postTitle = seo_text($blog_detail->title);
        $postDescription = seo_text($blog_detail->meta_description ?: ($blog_detail->description ?? ''), 300);
        $postUrl = url()->current();
        $categoryName = $blog_detail->cate ? seo_text($blog_detail->cate->name) : seo_text($blog_detail->category);
        $categoryUrl = $blog_detail->category ? route('listCateBlog', ['slug' => $blog_detail->category]) : route('allListBlog');
        $words = preg_match_all('/[\p{L}\p{N}]+/u', seo_text($blog_detail->content ?? ''));
        $article = [
            '@type' => 'BlogPosting',
            '@id' => $postUrl . '#article',
            'headline' => $postTitle,
            'description' => $postDescription,
            'inLanguage' => seo_in_language(),
            'mainEntityOfPage' => ['@id' => $postUrl . '#webpage'],
            'datePublished' => optional($blog_detail->created_at)->toIso8601String(),
            'dateModified' => optional($blog_detail->updated_at)->toIso8601String(),
            'author' => ['@type' => 'Person', 'name' => seo_text($blog_detail->author ?: ($setting->company ?? 'Sontart'))],
            'publisher' => ['@id' => rtrim(url('/'), '/') . '#organization'],
            'wordCount' => $words ?: 0,
        ];
        if ($categoryName !== '') {
            $article['articleSection'] = $categoryName;
        }
        if (!empty($blogTags)) {
            $article['keywords'] = implode(', ', $blogTags);
        }
        $image = seo_url($blog_detail->image ?? '');
        if ($image) {
            $article['image'] = [$image];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => $categoryName !== '' ? $categoryName : $postTitle, 'url' => $categoryUrl],
                ['name' => $postTitle, 'url' => $postUrl],
            ]),
            seo_page('WebPage', $postTitle, $postDescription),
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
    $postTitle = languageName($blog_detail->title);
    $categoryName = $blog_detail->cate ? languageName($blog_detail->cate->name) : '';
@endphp
<div class="ln-detail">
  <section class="ln-head">
    <p class="ln-lead wow soft-up">
      <time datetime="{{ optional($blog_detail->created_at)->toDateString() }}">{{ optional($blog_detail->created_at)->format('d/m/Y') }}</time>
      @if ($categoryName !== '')
      <span aria-hidden="true">·</span> <a href="{{ route('listCateBlog', ['slug' => $blog_detail->category]) }}">{{ $categoryName }}</a>
      @endif
    </p>
    <h1 class="ln-h1 wow soft-up" data-wow-delay=".1s">{{ $postTitle }}</h1>
  </section>

  <article class="ln-article">
    @if ($blog_detail->image)
    <img class="ln-article-img" src="{{ url($blog_detail->image) }}" alt="{{ $postTitle }}">
    @endif
    <div class="ln-article-body">
      {!! languageName($blog_detail->content) !!}
    </div>
  </article>

  @php
    $relatedPosts = collect($blognew ?? [])->filter(function ($item) use ($blog_detail) {
        return $item->slug !== $blog_detail->slug;
    })->take(4);
  @endphp
  @if ($relatedPosts->count())
  <section class="ln-related" aria-label="Bài viết liên quan">
    <h2>Bài viết khác</h2>
    <div class="ln-list">
      @foreach ($relatedPosts as $item)
      @php $itemUrl = route('detailBlog', ['slug' => $item->slug]); @endphp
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
