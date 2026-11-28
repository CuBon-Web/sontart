@extends('layouts.main.master')
@section('title', getLanguage('navCourses'))
@section('description', getLanguage('navCourses'))
@section('schema')
    @php
        $rows = [];
        foreach ($courses ?? [] as $course) {
            $rows[] = [
                'type' => 'Course',
                'name' => seo_text($course->name),
                'url' => route('courseDetail', ['slug' => $course->slug]),
                'description' => seo_text($course->summary ?? '', 160),
                'image' => seo_url($course->image ?? ''),
            ];
        }
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navCourses'), 'url' => url()->current()],
            ]),
            seo_page('CollectionPage', getLanguage('navCourses'), getLanguage('navCourses')),
            seo_item_list($rows),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/course.css" rel="stylesheet">
@endsection
@section('content')
@php
  $money = function ($value) {
      $number = (int) $value;
      return $number > 0 ? number_format($number, 0, ',', '.') . ' đ' : 'Miễn phí';
  };
  $lengthOf = function ($seconds) {
      $seconds = (int) $seconds;
      if ($seconds < 60) return '';
      $hours = intdiv($seconds, 3600);
      $mins = intdiv($seconds % 3600, 60);
      return $hours ? $hours . ' giờ ' . $mins . ' phút' : $mins . ' phút';
  };
@endphp
<header class="kh-top">
  <div>
    <p class="kh-kicker">{{ getLanguage('uiOnlineLearning') }}</p>
    <h1>{{ getLanguage('navCourses') }}</h1>
  </div>
  <p class="kh-count">{{ $courses->count() }} khóa đang mở</p>
</header>

@if ($categories->count())
<nav class="kh-filters" aria-label="Danh mục khóa học">
  <a href="{{ route('courseIndex') }}" class="{{ $active ? '' : 'on' }}">{{ getLanguage('uiAll') }}</a>
  @foreach ($categories as $category)
  <a href="{{ route('courseIndex', ['danh_muc' => $category->slug]) }}" class="{{ $active && $active->id === $category->id ? 'on' : '' }}">{{ languageName($category->name) }}</a>
  @endforeach
</nav>
@endif

<section class="kh-catalog" aria-label="Danh sách khóa học">
  @if ($courses->count())
  <div class="kh-catalog-head" aria-hidden="true">
    <span>{{ getLanguage('uiCourse') }}</span>
    <span>{{ getLanguage('uiMessage') }}</span>
    <span>{{ getLanguage('uiTuition') }}</span>
  </div>
  @endif
  @forelse ($courses as $course)
  @php
    $name = languageName($course->name);
    $summary = trim(strip_tags(languageName($course->summary)));
    $image = trim((string) $course->image);
    if ($image !== '' && !preg_match('#^https?://#i', $image)) {
        $image = url($image);
    }
    $free = (int) $course->is_free === 1;
    $price = $course->sale_price !== null && $course->sale_price !== '' ? $course->sale_price : $course->price;
    $onSale = !$free && $course->sale_price !== null && $course->sale_price !== '' && (int) $course->price > (int) $price;
    $length = $lengthOf($course->duration_total);
  @endphp
  <a class="kh-row" href="{{ route('courseDetail', ['slug' => $course->slug]) }}">
    <span class="kh-thumb {{ $image !== '' ? 'ph' : 'is-empty' }}" @if ($image !== '') style="--img: url('{{ $image }}')" @else data-mark="{{ mb_substr($name, 0, 1) }}" @endif></span>
    <span class="kh-row-main">
      @if ($course->category)<small>{{ languageName($course->category->name) }}</small>@endif
      <strong>{{ $name }}</strong>
      @if ($summary !== '')<em>{{ \Illuminate\Support\Str::limit($summary, 110) }}</em>@endif
    </span>
    <span class="kh-facts">
      {{ (int) $course->chapters_count }} chương · {{ (int) $course->lessons_count }} bài
      @if ((int) $course->preview_count > 0)<br>{{ (int) $course->preview_count }} bài xem thử @endif
      @if ($length !== '')<br>{{ $length }} @endif
    </span>
    <span class="kh-price">
      <b>{{ $free ? getLanguage('uiFree') : $money($price) }}</b>
      @if ($onSale)<s>{{ $money($course->price) }}</s>@endif
    </span>
  </a>
  @empty
  <p class="kh-empty">{{ getLanguage('uiNoOpenCourses') }}</p>
  @endforelse
</section>
@endsection
