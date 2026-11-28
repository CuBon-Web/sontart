@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($item->name) }}
@endsection
@section('description')
    {{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($item->text_primary))), 160) }}
@endsection
@section('image')
    @php
      $cover = $item->images->first(function ($image) {
          return trim((string) $image->image) !== '';
      });
    @endphp
    {{ $cover ? url($cover->image) : '' }}
@endsection
@section('schema')
    @php
        $workName = seo_text($item->name);
        $workText = seo_text($item->text_primary ?? '', 300);
        $images = [];
        foreach ($item->images ?? [] as $image) {
            $href = seo_url($image->image ?? '');
            if ($href) {
                $images[] = $href;
            }
        }
        $artwork = [
            '@type' => 'VisualArtwork',
            '@id' => url()->current() . '#artwork',
            'name' => $workName,
            'description' => $workText,
            'url' => url()->current(),
            'inLanguage' => seo_in_language(),
            'artform' => 'Vietnamese lacquer',
        ];
        if ($images) {
            $artwork['image'] = $images;
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navCollection'), 'url' => route('collectionIndex')],
                ['name' => $workName, 'url' => url()->current()],
            ]),
            seo_page('ItemPage', $workName, $workText),
            $artwork,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/collection.css" rel="stylesheet">
@endsection
@section('content')
@php
  $shots = $item->images->filter(function ($image) {
      return trim((string) $image->image) !== '';
  })->values();
@endphp
  <article class="co-detail">
    <p class="co-detail-kicker"><a href="{{ route('collectionIndex') }}">{{ getLanguage('navCollection') }}</a></p>
    <h1 class="co-detail-h">{{ languageName($item->name) }}</h1>
    @if (trim(languageName($item->text_primary)) !== '')
    <div class="co-detail-lead">
      <p class="co-text">{{ languageName($item->text_primary) }}</p>
    </div>
    @endif
    @if ($shots->count())
    <div class="co-mosaic" data-count="{{ $shots->count() }}">
      @foreach ($shots as $image)
      <div class="co-tile ph" style="--img: url('{{ url($image->image) }}')"></div>
      @endforeach
    </div>
    @endif
    @if ($others->count())
    <section class="co-detail-more" aria-label="{{ getLanguage('uiOtherCollections') }}">
      <h2>{{ getLanguage('uiOtherCollections') }}</h2>
      <div class="co-detail-links">
        @foreach ($others as $other)
        <a href="{{ route('collectionDetail', ['slug' => $other->slug]) }}">{{ languageName($other->name) }}</a>
        @endforeach
      </div>
    </section>
    @endif
  </article>
@endsection
