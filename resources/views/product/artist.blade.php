@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
    {{ languageName($artist->seo_title) ?: languageName($artist->name) }}
@endsection
@section('description')
    {{ languageName($artist->meta_description) ?: languageName($artist->excerpt) }}
@endsection
@section('image')
    {{ $artist->portrait ? url($artist->portrait) : '' }}
@endsection
@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link href="/frontend/css/data.css?v={{ filemtime(public_path('frontend/css/data.css')) }}" rel="stylesheet">
@endsection
@section('content')
  @php
    $name = languageName($artist->name);
    $role = languageName($artist->role_title);
    $years = trim((string) $artist->birth_year);
    if ($artist->death_year) {
        $years = trim($years . '–' . $artist->death_year);
    }
    $place = array_values(array_filter([languageName($artist->country), languageName($artist->hometown)]));
    $categoryName = $artist->cate ? languageName($artist->cate->name) : '';
    $typeName = $artist->typeCate ? languageName($artist->typeCate->name) : '';
    $kicker = array_values(array_filter([$categoryName, $typeName]));
  @endphp
  <article class="ad">
    <header class="ad-top {{ $artist->cover ? 'has-cover' : '' }} {{ $artist->portrait ? 'has-portrait' : '' }}">
      @if ($artist->cover)
      <div class="ad-cover-wrap">
        <img class="ad-cover" src="{{ url($artist->cover) }}" alt="">
      </div>
      @endif
      <div class="ad-hero">
        @if ($artist->portrait)
        <figure class="ad-portrait">
          <img src="{{ url($artist->portrait) }}" alt="{{ $name }}">
        </figure>
        @endif
        <div class="ad-identity">
          @if (count($kicker))
          <p class="ad-kicker">{{ implode(' · ', $kicker) }}</p>
          @endif
          <h1 class="ad-name">{{ $name }}</h1>
        </div>
        @if ($role || $years || count($place) || languageName($artist->excerpt))
        <div class="ad-lead">
          @if ($role || $years || count($place))
          <dl class="ad-spec">
            @if ($role)
            <div><dt>{{ getLanguage('uiRole') }}</dt><dd>{{ $role }}</dd></div>
            @endif
            @if ($years)
            <div><dt>{{ getLanguage('uiYear') }}</dt><dd>{{ $years }}</dd></div>
            @endif
            @if (count($place))
            <div><dt>{{ getLanguage('uiPlace') }}</dt><dd>{{ implode(', ', $place) }}</dd></div>
            @endif
          </dl>
          @endif
          @if (languageName($artist->excerpt))
          <p class="ad-excerpt">{{ languageName($artist->excerpt) }}</p>
          @endif
        </div>
        @endif
      </div>
    </header>

    <div class="ad-tabs" role="tablist">
      <button type="button" class="is-on" role="tab" aria-selected="true" data-ad-tab="works">{{ getLanguage('uiArtistWorks') }}</button>
      <button type="button" role="tab" aria-selected="false" data-ad-tab="bio">{{ getLanguage('uiArtistBiography') }}</button>
    </div>

    <div data-ad-panel="works">
      @if (count($works))
      <section class="ad-section">
        <h2>{{ getLanguage('uiArtistWorks') }}</h2>
        @include('art.partials.works')
      </section>
      @endif
    </div>

    <div data-ad-panel="bio" hidden>
      @if (languageName($artist->biography) || languageName($artist->techniques))
      <section class="ad-section ad-bio">
        <h2>{{ getLanguage('uiBiography') }}</h2>
        <div>
          @if (languageName($artist->biography))
          <div class="da-article">{!! languageName($artist->biography) !!}</div>
          @endif
          @if (languageName($artist->techniques))
          <p class="ad-tech"><strong>{{ getLanguage('uiTechniqueNote') }}</strong> {{ languageName($artist->techniques) }}</p>
          @endif
        </div>
      </section>
      @endif

      @if (languageName($artist->quote))
      <section class="ad-quote">
        <blockquote>{{ languageName($artist->quote) }}</blockquote>
        <cite>{{ $name }}</cite>
      </section>
      @endif

      @if (count($exhibitions) || count($awards))
      <section class="ad-section">
        <div class="ad-facts">
          @if (count($exhibitions))
          <div>
            <h2>{{ getLanguage('uiExhibitions') }}</h2>
            @foreach ($exhibitions as $item)
            <p class="ad-fact"><strong>{{ $item['year'] ?? '' }}</strong><span>{{ languageName($item['title'] ?? '') }}</span></p>
            @endforeach
          </div>
          @endif
          @if (count($awards))
          <div>
            <h2>{{ getLanguage('uiAwards') }}</h2>
            @foreach ($awards as $item)
            <p class="ad-fact"><strong>{{ $item['year'] ?? '' }}</strong><span>{{ languageName($item['title'] ?? '') }}</span></p>
            @endforeach
          </div>
          @endif
        </div>
      </section>
      @endif
    </div>

    @if (isset($posts) && count($posts))
    <section class="ad-section ad-posts">
      <h2>{{ getLanguage('uiArtistPosts') }}</h2>
      @include('art.partials.posts')
    </section>
    @endif
  </article>
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
@include('art.partials.works-script')
<script>
  (function () {
    var tabs = document.querySelectorAll('[data-ad-tab]');
    var panels = document.querySelectorAll('[data-ad-panel]');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        var name = tab.getAttribute('data-ad-tab');
        tabs.forEach(function (item) {
          var on = item === tab;
          item.classList.toggle('is-on', on);
          item.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach(function (panel) {
          panel.hidden = panel.getAttribute('data-ad-panel') !== name;
        });
      });
    });
  })();
</script>
@endsection
