<div class="ad-posts-nav">
  <button type="button" class="ad-posts-prev" aria-label="Bài viết trước"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
  <button type="button" class="ad-posts-next" aria-label="Bài viết sau"><svg viewBox="0 0 24 24" width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
</div>
<div class="swiper ad-posts-swiper">
  <div class="swiper-wrapper">
    @foreach ($posts as $item)
    @php
      $postTitle = languageName($item->title);
      $postExcerpt = languageName($item->excerpt);
      $postUrl = route('artArtistPost', ['slug' => $item->slug]);
    @endphp
    <article class="swiper-slide">
      <a href="{{ $postUrl }}">
        @if ($item->image)
        <img class="ad-post-img" src="{{ url($item->image) }}" alt="{{ $postTitle }}">
        @else
        <div class="ph ad-post-img" role="img" aria-label="{{ $postTitle }}"></div>
        @endif
        <p class="ad-post-date"><time datetime="{{ optional($item->created_at)->toDateString() }}">{{ optional($item->created_at)->format('d/m/Y') }}</time></p>
        <h3>{{ $postTitle }}</h3>
        @if ($postExcerpt)
        <p class="ad-post-excerpt">{{ $postExcerpt }}</p>
        @endif
      </a>
    </article>
    @endforeach
  </div>
</div>
