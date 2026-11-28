@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($document->seo_title) ?: languageName($document->title) }}
@endsection
@section('description')
    {{ languageName($document->meta_description) ?: languageName($document->excerpt) }}
@endsection
@section('image')
    {{ $document->cover ? url($document->cover) : '' }}
@endsection
@section('ogType', 'article')
@section('schema')
    @php
        $docTitle = seo_text($document->title);
        $docText = seo_text($document->meta_description ?: ($document->excerpt ?? ''), 300);
        $article = [
            '@type' => 'Article',
            '@id' => url()->current() . '#article',
            'headline' => $docTitle,
            'description' => $docText,
            'inLanguage' => seo_in_language(),
            'mainEntityOfPage' => ['@id' => url()->current() . '#webpage'],
            'author' => ['@id' => rtrim(url('/'), '/') . '#organization'],
            'publisher' => ['@id' => rtrim(url('/'), '/') . '#organization'],
        ];
        $cover = seo_url($document->cover ?? '');
        if ($cover) {
            $article['image'] = [$cover];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navArtData'), 'url' => route('artData')],
                ['name' => $docTitle, 'url' => url()->current()],
            ]),
            seo_page('WebPage', $docTitle, $docText),
            $article,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/data.css?v={{ filemtime(public_path('frontend/css/data.css')) }}" rel="stylesheet">
@endsection
@section('content')
  @php $title = languageName($document->title); @endphp
  <article class="doc">
    <a class="doc-back" href="{{ route('artDocuments') }}">{{ getLanguage('uiDocuments') }}</a>
    @if ($document->cover)
    <img class="doc-cover" src="{{ url($document->cover) }}" alt="">
    @endif
    @if ($document->cate)
    <p class="doc-kicker"><a href="{{ route('artDocumentCategory', ['slug' => $document->cate->slug]) }}">{{ languageName($document->cate->name) }}</a></p>
    @endif
    <h1 class="doc-title">{{ $title }}</h1>
    @if (languageName($document->excerpt))
    <p class="doc-excerpt">{{ languageName($document->excerpt) }}</p>
    @endif
    @if (languageName($document->content))
    <div class="doc-body">{!! languageName($document->content) !!}</div>
    @endif
    @if ($document->file_path)
      @if (Auth::guard('customer')->check())
      <a class="doc-down" href="{{ route('artDocumentDownload', ['slug' => $document->slug]) }}">Tải về{{ $document->file_name ? ': ' . $document->file_name : '' }}</a>
      @else
      <a class="doc-down" href="{{ route('artDocumentDownload', ['slug' => $document->slug]) }}">{{ getLanguage('uiLoginToDownload') }}</a>
      <p class="doc-note">{{ getLanguage('uiDownloadNote') }}</p>
      @endif
    @endif
  </article>
@endsection
