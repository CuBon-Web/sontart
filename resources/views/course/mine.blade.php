@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title', 'Khóa của tôi')
@section('css')
<link href="/frontend/css/course.css" rel="stylesheet">
@endsection
@section('content')
@php
  $length = function ($seconds) {
      $seconds = (int) $seconds;
      if ($seconds < 60) {
          return '';
      }
      $hours = intdiv($seconds, 3600);
      $mins = intdiv($seconds % 3600, 60);
      return $hours ? $hours . ' giờ ' . ($mins ? $mins . ' phút' : '') : $mins . ' phút';
  };
  $mark = function ($seconds) {
      $seconds = max(0, (int) $seconds);
      return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
  };
  $states = ['new' => 'Chưa học', 'learning' => 'Đang học', 'done' => 'Đã xong'];
  $actions = ['new' => 'Vào học', 'learning' => 'Tiếp tục', 'done' => 'Xem lại'];
@endphp
<header class="kh-top mine-top">
  <div>
    <p class="kh-kicker">{{ getLanguage('uiAccount') }}</p>
    <h1>{{ getLanguage('navMyCourses') }}</h1>
    <p class="kh-lead">{{ $summary['courses'] }} khóa · {{ $summary['done'] }}/{{ $summary['total'] }} bài
      @if ($summary['learning'])
      · {{ $summary['learning'] }} đang dở
      @endif
    </p>
  </div>
  <a class="mine-catalog" href="{{ route('courseIndex') }}">{{ getLanguage('uiOtherCourses') }}</a>
</header>
<section class="mine-list">
  @forelse ($enrollments as $row)
  @if ($row->course)
  @php
    $course = $row->course;
    $study = $row->study;
    $name = languageName($course->name);
    $image = trim((string) $course->image);
    if ($image !== '' && !preg_match('#^https?://#i', $image)) {
        $image = url($image);
    }
    $totalLength = $length($study['seconds']);
    $resume = $study['resume'];
    $meta = array_filter([
        $course->category ? languageName($course->category->name) : '',
        $study['chapters'] . ' chương',
        $totalLength,
        $row->source === 'free' ? 'Miễn phí' : ($row->source === 'manual' ? 'Quản trị mở' : 'Đã mua'),
        $study['last_at'] ? 'Học ' . $study['last_at']->format('d/m H:i') : 'Mở ' . optional($row->created_at)->format('d/m/Y'),
    ]);
  @endphp
  <article class="mine-row">
    <a class="mine-cover {{ $image === '' ? 'is-empty' : '' }}" href="{{ route('courseLearn', ['slug' => $course->slug]) }}" @if ($image !== '') style="background-image: url('{{ $image }}')" @endif data-mark="{{ mb_substr($name, 0, 1) }}" aria-label="{{ $name }}"></a>
    <div class="mine-main">
      <div class="mine-line">
        <h2><a href="{{ route('courseLearn', ['slug' => $course->slug]) }}">{{ $name }}</a></h2>
        <span class="mine-state is-{{ $study['state'] }}">{{ $states[$study['state']] }}</span>
      </div>
      <p class="mine-meta">{{ implode(' · ', $meta) }}</p>
      @if ($resume)
      <p class="mine-now">
        @if ($study['state'] === 'done')
        Đã học hết · {{ $resume['title'] }}
        @elseif ($study['state'] === 'learning')
        {{ $resume['chapter'] }} · {{ $resume['title'] }}
        @if ($resume['position'] > 0)<time> {{ $mark($resume['position']) }}</time>@endif
        @else
        Bắt đầu · {{ $resume['title'] }}
        @endif
      </p>
      @endif
      <div class="mine-track">
        <i aria-hidden="true"><b style="width: {{ $study['percent'] }}%"></b></i>
        <span>{{ $study['done'] }}/{{ $study['lessons'] }} · {{ $study['percent'] }}%</span>
      </div>
    </div>
    <div class="mine-side">
      <a class="mine-go" href="{{ route('courseLearn', ['slug' => $course->slug]) }}">{{ $actions[$study['state']] }}</a>
      <a class="mine-more" href="{{ route('courseDetail', ['slug' => $course->slug]) }}">{{ getLanguage('uiIntro') }}</a>
    </div>
  </article>
  @endif
  @empty
  <p class="kh-empty">Bạn chưa có khóa học. <a href="{{ route('courseIndex') }}">{{ getLanguage('uiViewList') }}</a></p>
  @endforelse
</section>
@endsection
