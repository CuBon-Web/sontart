@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title', 'Đơn khóa học')
@section('css')
<link href="/frontend/css/course.css" rel="stylesheet">
@endsection
@section('content')
@php
  $states = [0 => 'Chờ thanh toán', 1 => 'Đã thanh toán', 2 => 'Đã hủy'];
@endphp
<header class="kh-top mine-top">
  <div>
    <p class="kh-kicker"><a href="{{ route('myCourses') }}">{{ getLanguage('navMyCourses') }}</a></p>
    <h1>{{ getLanguage('navCourseOrders') }}</h1>
  </div>
</header>
<section class="mine-list">
  @forelse ($orders as $order)
  <article class="mine-row is-plain">
    <div class="mine-main">
      <div class="mine-line">
        <h2>{{ $order->course ? languageName($order->course->name) : 'Khóa đã xóa' }}</h2>
        <span class="mine-state is-{{ (int) $order->status === 1 ? 'done' : 'learning' }}">{{ $states[(int) $order->status] ?? 'Chờ thanh toán' }}</span>
      </div>
      <p class="mine-meta">{{ $order->order_code }} · {{ number_format((int) $order->amount, 0, ',', '.') }} đ · {{ $order->method === 'manual' ? 'Thủ công' : 'Online' }} · {{ optional($order->created_at)->format('d/m/Y H:i') }}</p>
      @if ($order->paid_at)
      <p class="mine-now">Đã ghi nhận {{ optional($order->paid_at)->format('d/m/Y H:i') }}</p>
      @endif
    </div>
    <div class="mine-side">
      @if ((int) $order->status === 1 && $order->course)
      <a class="mine-go" href="{{ route('courseLearn', ['slug' => $order->course->slug]) }}">{{ getLanguage('uiEnterCourse') }}</a>
      @endif
    </div>
  </article>
  @empty
  <p class="kh-empty">{{ getLanguage('uiNoCourseOrders') }}</p>
  @endforelse
</section>
@endsection
