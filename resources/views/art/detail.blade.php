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
@section('ogType', 'profile')
@section('schema')
    @php
        $personName = seo_text($artist->name);
        $personText = seo_text($artist->meta_description ?: ($artist->excerpt ?? ''), 300);
        $person = [
            '@type' => 'Person',
            '@id' => url()->current() . '#person',
            'name' => $personName,
            'description' => $personText,
            'url' => url()->current(),
            'mainEntityOfPage' => ['@id' => url()->current() . '#webpage'],
        ];
        $job = seo_text($artist->role_title ?? '');
        if ($job !== '') {
            $person['jobTitle'] = $job;
        }
        $country = seo_text($artist->country ?? '');
        if ($country !== '') {
            $person['nationality'] = $country;
        }
        $portrait = seo_url($artist->portrait ?? '');
        if ($portrait) {
            $person['image'] = $portrait;
        }
        if (preg_match('/^\d{4}$/', (string) $artist->birth_year)) {
            $person['birthDate'] = (string) $artist->birth_year;
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navArtData'), 'url' => route('artData')],
                ['name' => $personName, 'url' => url()->current()],
            ]),
            seo_page('ProfilePage', $personName, $personText),
            $person,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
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

    @if (count($works))
    <section class="ad-section">
      <h2>{{ getLanguage('uiSelectedWorks') }}</h2>
      <div class="ad-works">
        @foreach ($works as $work)
        @php
          $workMeta = array_values(array_filter([
              $work['year'] ?? '',
              languageName($work['medium'] ?? ''),
          ]));
        @endphp
        <article>
          @if (!empty($work['image']))
          <img class="ad-work-img" src="{{ url($work['image']) }}" alt="{{ languageName($work['title'] ?? '') }}">
          @else
          <div class="ph ad-work-img" role="img" aria-label="{{ languageName($work['title'] ?? '') }}"></div>
          @endif
          <h3>{{ languageName($work['title'] ?? '') }}</h3>
          @if (count($workMeta))
          <p>{{ implode(' · ', $workMeta) }}</p>
          @endif
          @if (languageName($work['note'] ?? ''))
          <p>{{ languageName($work['note'] ?? '') }}</p>
          @endif
        </article>
        @endforeach
      </div>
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

    @if ($related->count())
    <section class="ad-section">
      <h2>{{ getLanguage('uiSameCategory') }}</h2>
      <div class="ad-related">
        @foreach ($related as $person)
        <a href="{{ route('artDataDetail', ['slug' => $person->slug]) }}">
          @if ($person->portrait)
          <img class="ad-related-img" src="{{ url($person->portrait) }}" alt="{{ languageName($person->name) }}">
          @else
          <span class="ph ad-related-img" role="img" aria-label="{{ languageName($person->name) }}"></span>
          @endif
          <span class="ad-related-name">{{ languageName($person->name) }}</span>
          <span class="ad-related-meta">{{ languageName($person->role_title) }}</span>
        </a>
        @endforeach
      </div>
    </section>
    @endif
  </article>
@endsection
