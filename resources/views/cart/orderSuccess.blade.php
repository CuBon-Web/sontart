@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
Đặt hàng thành công
@endsection
@section('description')
Đơn hàng đã được ghi nhận
@endsection
@section('css')
<link href="{{ asset('frontend/css/cart-page.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
<div class="bodywrap order-success-page">
    <section>
        <div class="container">
            <div class="os-body">
                <p class="os-kicker">{{ getLanguage('uiOrder') }}</p>
                <h1>{{ getLanguage('uiOrderSuccess') }}</h1>
                @if (!empty($orderCode))
                <p class="os-text">Mã đơn hàng: <strong>{{ $orderCode }}</strong></p>
                @endif
                @if (($paymentMethod ?? 'cod') === 'online')
                <p class="os-text">{{ getLanguage('uiPaidNote') }}</p>
                @else
                <p class="os-text">{{ getLanguage('uiCodSuccess') }}</p>
                @endif
                <div class="os-actions">
                    <a href="{{ route('allProduct') }}" class="os-btn os-btn--solid">{{ getLanguage('uiKeepShopping') }}</a>
                    <a href="{{ route('home') }}" class="os-btn">{{ getLanguage('uiBackHome') }}</a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
