@extends('layouts.main.master')
@section('title')
    {{ $page ? languageName($page->title) : getLanguage('navCollection') }}
@endsection
@section('description')
    {{ $page ? \Illuminate\Support\Str::limit(trim(strip_tags(languageName($page->note))), 160) : getLanguage('navCollection') }}
@endsection
@section('schema')
    @php
        $collectionName = $page ? seo_text($page->title) : getLanguage('navCollection');
        $rows = [];
        foreach ($collections ?? [] as $block) {
            $rows[] = [
                'type' => 'VisualArtwork',
                'name' => seo_text($block->name),
                'url' => route('collectionDetail', ['slug' => $block->slug]),
                'description' => seo_text($block->text_primary ?? '', 160),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => $collectionName, 'url' => url()->current()],
            ]),
            seo_page('CollectionPage', $collectionName, seo_text($page->note ?? '', 160)),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/collection.css" rel="stylesheet">
@endsection
@section('content')
@php
  $heroSlides = ($slides && $slides->count()) ? $slides : collect([(object) ['image' => ''], (object) ['image' => '']]);
  $imageHref = function ($block) {
      return route('collectionDetail', ['slug' => $block->slug]);
  };
  $photosOf = function ($block) {
      return $block->images->filter(function ($image) {
          return trim((string) $image->image) !== '';
      })->values();
  };
  $stageStyle = function ($slide) {
      if (empty($slide->image)) {
          return '';
      }
      return "background-image: url('" . url($slide->image) . "')";
  };
@endphp

  <section class="co-hero grid-4">
    <div class="co-hero-text">
      <p class="co-label wow soft-up">{{ $page ? languageName($page->label) : getLanguage('navCollection') }}</p>
      <h1 class="co-h1 wow soft-up" data-wow-delay=".1s">{{ $page ? languageName($page->title) : '' }}</h1>
    </div>
    <div class="co-stage wow animate__fadeIn" data-wow-duration="1.4s" role="img" aria-label="{{ getLanguage('uiCollectionImage') }}">
      @foreach ($heroSlides as $slide)
      <div class="co-stage-img {{ $loop->index === 0 ? 'c1' : ($loop->index === 1 ? 'c2' : '') }} {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $loop->index }}" @if ($stageStyle($slide)) style="{{ $stageStyle($slide) }}" @endif></div>
      @endforeach
    </div>
    <p class="co-note wow soft-up" data-wow-delay=".3s">{{ $page ? languageName($page->note) : '' }}</p>
    <div class="co-thumbs wow soft-up" data-wow-delay=".2s" role="group" aria-label="{{ getLanguage('uiChooseImage') }}">
      @foreach ($heroSlides as $slide)
      <button type="button" class="co-thumb {{ $loop->index === 0 ? 'c1' : ($loop->index === 1 ? 'c2' : '') }} {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $loop->index }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ getLanguage('uiViewImage') }} {{ $loop->iteration }}" @if ($stageStyle($slide)) style="{{ $stageStyle($slide) }}" @endif></button>
      @endforeach
    </div>
  </section>

  @foreach ($collections as $block)
  @php
    $layout = ['intro_gallery', 'artist_board', 'region_row'][$loop->index % 3];
    $photos = $photosOf($block);
    $isFirst = $loop->first;
    $isLast = $loop->last;
  @endphp
  <section class="co-block {{ $isFirst ? 'co-block-first' : '' }} {{ $isLast ? 'co-block-last' : '' }}" id="{{ $block->slug }}">
    @if ($layout === 'artist_board')
    <div class="grid-4 co-artists co-artists-copy">
      <p class="co-text co-artists-left wow soft-up">{{ languageName($block->text_primary) }}</p>
      <div class="co-artists-mid">
        <h2 class="co-h wow soft-up">{{ languageName($block->name) }}</h2>
        <a href="{{ $imageHref($block) }}" class="co-more wow soft-up" data-wow-delay=".1s">{{ getLanguage('uiLearnMore') }} &gt;</a>
      </div>
    </div>
    @elseif ($layout === 'region_row')
    <div class="grid-4 co-intro co-intro-2">
      <div class="co-intro-left">
        <h2 class="co-h co-h-narrow wow soft-up">{{ languageName($block->name) }}</h2>
        <a href="{{ $imageHref($block) }}" class="co-more wow soft-up" data-wow-delay=".1s">{{ getLanguage('uiLearnMore') }} &gt;</a>
      </div>
      <p class="co-text co-text-span wow soft-up" data-wow-delay=".1s">{{ languageName($block->text_primary) }}</p>
    </div>
    @else
    <div class="grid-4 co-intro">
      <div class="co-intro-left">
        <h2 class="co-h wow soft-up">{{ languageName($block->name) }}</h2>
        <a href="{{ $imageHref($block) }}" class="co-more wow soft-up" data-wow-delay=".1s">{{ getLanguage('uiLearnMore') }} &gt;</a>
      </div>
      <p class="co-text co-text-span wow soft-up" data-wow-delay=".1s">{{ languageName($block->text_primary) }}</p>
    </div>
    @endif
    @if ($photos->count())
    <div class="co-mosaic" data-count="{{ $photos->count() }}">
      @foreach ($photos as $image)
      <a href="{{ $imageHref($block) }}" class="co-tile ph wow animate__fadeIn" data-wow-delay="{{ min($loop->index, 4) * 0.05 }}s" aria-label="{{ languageName($block->name) }}" style="--img: url('{{ url($image->image) }}')"></a>
      @endforeach
    </div>
    @endif
  </section>
  @endforeach
@endsection
@section('js')
<script src="/frontend/js/collection.js"></script>
@endsection
