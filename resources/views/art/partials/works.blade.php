<div class="ad-works-nav">
  <button type="button" class="ad-works-prev" aria-label="Tác phẩm trước"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
  <button type="button" class="ad-works-next" aria-label="Tác phẩm sau"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
</div>
<div class="swiper ad-works-swiper">
  <div class="swiper-wrapper">
    @foreach ($works as $work)
    @php
      $workTitle = languageName($work['title'] ?? '');
      $workUrl = $work['url'] ?? '';
      $workMeta = array_values(array_filter([
          $work['year'] ?? '',
          languageName($work['medium'] ?? ''),
      ]));
    @endphp
    <article class="swiper-slide">
      @if ($workUrl !== '')
      <a href="{{ $workUrl }}">
      @endif
        @if (!empty($work['image']))
        <img class="ad-work-img" src="{{ url($work['image']) }}" alt="{{ $workTitle }}">
        @else
        <div class="ph ad-work-img" role="img" aria-label="{{ $workTitle }}"></div>
        @endif
        <h3>{{ $workTitle }}</h3>
        @if ($workUrl === '' && count($workMeta))
        <p>{{ implode(' · ', $workMeta) }}</p>
        @endif
        @if ($workUrl === '' && languageName($work['note'] ?? ''))
        <p>{{ languageName($work['note'] ?? '') }}</p>
        @endif
      @if ($workUrl !== '')
      </a>
      @endif
    </article>
    @endforeach
  </div>
</div>
