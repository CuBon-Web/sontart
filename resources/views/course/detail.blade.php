@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
{{ languageName($item->name) }}
@endsection
@section('description')
{{ \Illuminate\Support\Str::limit(trim(strip_tags(languageName($item->summary))), 160) }}
@endsection
@section('image')
@php
  $cover = trim((string) $item->image);
  if ($cover !== '' && !preg_match('#^https?://#i', $cover)) {
      $cover = url($cover);
  }
@endphp
{{ $cover }}
@endsection
@section('schema')
    @php
        $courseName = seo_text($item->name);
        $courseText = seo_text($item->summary ?: ($item->content ?? ''), 300);
        $courseNode = [
            '@type' => 'Course',
            '@id' => url()->current() . '#course',
            'name' => $courseName,
            'description' => $courseText,
            'url' => url()->current(),
            'inLanguage' => seo_in_language(),
            'provider' => ['@id' => rtrim(url('/'), '/') . '#organization'],
        ];
        $coverImage = seo_url($item->image ?? '');
        if ($coverImage) {
            $courseNode['image'] = $coverImage;
        }
        $price = (int) $item->is_free === 1 ? 0 : (int) (($item->sale_price !== null && $item->sale_price !== '') ? $item->sale_price : $item->price);
        $courseNode['offers'] = [
            '@type' => 'Offer',
            'url' => url()->current(),
            'priceCurrency' => 'VND',
            'price' => (string) max($price, 0),
            'category' => $price > 0 ? 'Paid' : 'Free',
            'availability' => 'https://schema.org/InStock',
        ];
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navCourses'), 'url' => route('courseIndex')],
                ['name' => $courseName, 'url' => url()->current()],
            ]),
            seo_page('ItemPage', $courseName, $courseText),
            $courseNode,
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/course.css" rel="stylesheet">
@endsection
@section('js')
<script src="/frontend/js/course.js"></script>
@endsection
@section('content')
@php
  $name = languageName($item->name);
  $summary = trim(languageName($item->summary));
  $content = trim(languageName($item->content));
  $image = trim((string) $item->image);
  if ($image !== '' && !preg_match('#^https?://#i', $image)) {
      $image = url($image);
  }
  $free = (int) $item->is_free === 1;
  $price = $item->sale_price !== null && $item->sale_price !== '' ? $item->sale_price : $item->price;
  $onSale = !$free && $item->sale_price !== null && $item->sale_price !== '' && (int) $item->price > (int) $price;
  $money = function ($value) {
      $number = (int) $value;
      return $number > 0 ? formatMoney($number) : getLanguage('uiFree');
  };
  $lessonCount = 0;
  $previewCount = 0;
  $seconds = 0;
  foreach ($item->chapters as $chapter) {
      $lessonCount += $chapter->lessons->count();
      foreach ($chapter->lessons as $lesson) {
          $seconds += (int) $lesson->duration_seconds;
          if ($lesson->is_preview) $previewCount++;
      }
  }
  $hours = intdiv($seconds, 3600);
  $mins = intdiv($seconds % 3600, 60);
  $length = $seconds >= 60 ? ($hours ? $hours . ' giờ ' . $mins . ' phút' : $mins . ' phút') : '';
@endphp
<article class="kh-detail">
  @if (session('success'))<p class="kh-note ok">{{ session('success') }}</p>@endif
  @if (session('error'))<p class="kh-note bad">{{ session('error') }}</p>@endif
  <header class="kh-top">
    <div>
      <p class="kh-kicker"><a href="{{ route('courseIndex') }}">{{ getLanguage('navCourses') }}</a>@if ($item->category) <span>/ {{ languageName($item->category->name) }}</span>@endif</p>
      <h1>{{ $name }}</h1>
      @if ($summary !== '')<p class="kh-lead">{{ $summary }}</p>@endif
    </div>
  </header>
  @if ($image !== '')
  <div class="kh-hero-img ph" style="--img: url('{{ $image }}')" role="img" aria-label="{{ $name }}"></div>
  @endif
  <div class="kh-stage">
    <div class="kh-stage-main">
      <ul class="kh-stats">
        <li><b>{{ $item->chapters->count() }}</b><span>{{ getLanguage('uiChapters') }}</span></li>
        <li><b>{{ $lessonCount }}</b><span>{{ getLanguage('uiLessons') }}</span></li>
        <li><b>{{ $length !== '' ? $length : '—' }}</b><span>{{ getLanguage('uiDuration') }}</span></li>
        <li><b>{{ $previewCount }}</b><span>{{ getLanguage('uiPreview') }}</span></li>
      </ul>
      @if ($content !== '')
      <div class="kh-body">{!! nl2br(e($content)) !!}</div>
      @endif
      <section class="kh-syllabus" aria-label="Nội dung khóa học">
        <h2>{{ getLanguage('uiSyllabus') }}</h2>
        @forelse ($item->chapters as $chapter)
        <details class="kh-chapter" {{ $loop->first ? 'open' : '' }}>
          <summary>
            <span class="kh-no">{{ sprintf('%02d', $loop->iteration) }}</span>
            <span class="kh-ch-name">{{ languageName($chapter->name) }}</span>
            <span class="kh-ch-meta">{{ $chapter->lessons->count() }} bài</span>
          </summary>
          <ol>
            @foreach ($chapter->lessons as $lesson)
            @php $canWatch = !empty($owned) || !empty($free) || $lesson->is_preview; @endphp
            <li class="kh-lesson {{ $canWatch ? 'is-preview' : 'is-locked' }}">
              <span class="kh-index">{{ sprintf('%02d', $loop->iteration) }}</span>
              <div>
                <strong>{{ languageName($lesson->name) }}</strong>
                @if (trim(languageName($lesson->description)) !== '')
                <p>{{ languageName($lesson->description) }}</p>
                @endif
                @if (!empty($owned) || !empty($free))
                <a class="kh-play" href="{{ route('courseLearn', ['slug' => $item->slug, 'bai' => $lesson->id]) }}">{{ getLanguage('uiStudy') }}</a>
                @elseif ($lesson->is_preview && $lesson->stream_uid)
                @php
                  $previewToken = '';
                  try {
                      $previewToken = app(\App\Services\CloudflareStreamService::class)->playbackToken($lesson->stream_uid, 7200);
                  } catch (\Throwable $e) {
                      $previewToken = '';
                  }
                @endphp
                @if ($previewToken !== '')
                <button type="button" class="kh-play" data-token="{{ $previewToken }}">{{ getLanguage('uiPreviewBtn') }}</button>
                <div class="kh-frame" hidden></div>
                @endif
                @endif
              </div>
              <em>{{ !empty($owned) || !empty($free) ? getLanguage('uiUnlocked') : ($lesson->is_preview ? getLanguage('uiPreviewBtn') : getLanguage('uiAfterPurchase')) }}</em>
              @if ((int) $lesson->duration_seconds >= 60)
              <time>{{ sprintf('%d:%02d', intdiv((int) $lesson->duration_seconds, 60), (int) $lesson->duration_seconds % 60) }}</time>
              @endif
            </li>
            @endforeach
          </ol>
        </details>
        @empty
        <p class="kh-empty">{{ getLanguage('uiNoLessons') }}</p>
        @endforelse
      </section>
    </div>
    <aside class="kh-buy">
      <p class="kh-buy-kicker">{{ getLanguage('uiTuition') }}</p>
      <p class="kh-buy-price">{{ $free ? getLanguage('uiFree') : $money($price) }}</p>
      @if ($onSale)<p class="kh-buy-was">{{ $money($item->price) }}</p>@endif
      @if (!$free && moneyUsesUsd() && (float) $price > 0)
      <p class="kh-buy-was">{{ getLanguage('uiPayVndNote') }} {{ formatMoneyVnd($price) }}</p>
      @endif
      <ul>
        <li>{{ $item->chapters->count() }} {{ getLanguage('uiChapters') }}, {{ $lessonCount }} {{ getLanguage('uiLessonShort') }}</li>
        @if ($length !== '')<li>{{ $length }} {{ getLanguage('uiContentWord') }}</li>@endif
        <li>{{ $free ? getLanguage('uiAnyoneCanLearn') : (!empty($owned) ? getLanguage('uiAlreadyOwned') : ($previewCount > 0 ? $previewCount . ' ' . getLanguage('uiPreviewOpen') : getLanguage('uiBuyToWatch'))) }}</li>
      </ul>
      @if (!empty($owned) || $free)
      <a href="{{ route('courseLearn', ['slug' => $item->slug]) }}">{{ $free && empty($owned) ? getLanguage('uiLearnFree') : getLanguage('uiEnterCourse') }}</a>
      @else
      <a href="{{ route('courseCheckout', ['slug' => $item->slug]) }}">{{ (int) $price > 0 ? 'Thanh toán' : 'Nhận khóa' }}</a>
      @endif
    </aside>
  </div>
  @if ($others->count())
  <section class="kh-more" aria-label="Khóa học khác">
    <h2>{{ getLanguage('uiOtherCourses') }}</h2>
    <div class="kh-catalog">
      @foreach ($others as $other)
      <a class="kh-row" href="{{ route('courseDetail', ['slug' => $other->slug]) }}">
        <span class="kh-row-main">
          @if ($other->category)<small>{{ languageName($other->category->name) }}</small>@endif
          <strong>{{ languageName($other->name) }}</strong>
        </span>
        <span class="kh-price"><b>{{ (int) $other->is_free === 1 ? 'Miễn phí' : $money($other->sale_price !== null && $other->sale_price !== '' ? $other->sale_price : $other->price) }}</b></span>
      </a>
      @endforeach
    </div>
  </section>
  @endif
</article>
@endsection
