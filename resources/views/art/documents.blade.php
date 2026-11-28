@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ $current ? languageName($current->name) : 'Tài liệu' }}
@endsection
@section('description')
    {{ $current ? languageName($current->description) : 'Tài liệu về nghệ thuật sơn mài' }}
@endsection
@section('schema')
    @php
        $docListName = $current ? seo_text($current->name) : 'Tài liệu';
        $rows = [];
        foreach ($documents ?? [] as $document) {
            $rows[] = [
                'type' => 'Article',
                'name' => seo_text($document->title),
                'url' => route('artDocument', ['slug' => $document->slug]),
                'description' => seo_text($document->excerpt ?? '', 160),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navArtData'), 'url' => route('artData')],
                ['name' => $docListName, 'url' => url()->current()],
            ]),
            seo_page('CollectionPage', $docListName, seo_text($current->description ?? $docListName, 160)),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/data.css?v={{ filemtime(public_path('frontend/css/data.css')) }}" rel="stylesheet">
@endsection
@section('content')
  <section class="doc-list">
    <a class="doc-back" href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a>
    <h1 class="doc-title">{{ $current ? languageName($current->name) : 'Tài liệu' }}</h1>
    @if ($current && languageName($current->description))
    <p class="doc-excerpt">{{ languageName($current->description) }}</p>
    @elseif (!$current)
    <p class="doc-excerpt">{{ getLanguage('uiDocLead') }}</p>
    @endif
    @if ($categories->count())
    <nav class="da-doc-filters" aria-label="Danh mục tài liệu">
      <a href="{{ route('artDocuments') }}" class="{{ $current ? '' : 'is-on' }}">{{ getLanguage('uiAll') }}</a>
      @foreach ($categories as $category)
      <a href="{{ route('artDocumentCategory', ['slug' => $category->slug]) }}" class="{{ $current && $current->slug === $category->slug ? 'is-on' : '' }}">{{ languageName($category->name) }}</a>
      @endforeach
    </nav>
    @endif
    @if ($documents->count())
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
    @else
    <p class="doc-note">{{ getLanguage('uiNoDocuments') }}</p>
    @endif
  </section>
@endsection
