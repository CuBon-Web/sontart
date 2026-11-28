@extends('layouts.main.master')
@section('title', getLanguage('uiMyAccount'))
@section('description', getLanguage('uiAccountLead'))
@section('css')
<link href="{{ asset('frontend/css/account.css') }}" rel="stylesheet">
@endsection
@section('content')
<main class="auth-page">
   <div class="account-wrap">
      <p class="auth-kicker">{{ getLanguage('uiAccount') }}</p>
      <h1>{{ getLanguage('uiMyAccount') }}</h1>
      <p class="auth-lead">{{ getLanguage('uiAccountLead') }}</p>
      @if (session('error'))
      <p class="auth-alert error">{{ session('error') }}</p>
      @endif
      @if (session('success'))
      <p class="auth-alert success">{{ session('success') }}</p>
      @endif
      <div class="account-grid">
         <form class="auth-form" method="post" action="{{ route('updateAccount') }}">
            @csrf
            <h2>{{ getLanguage('uiAccountInfo') }}</h2>
            <label for="name">{{ getLanguage('uiFullName') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name', $customer->name) }}" required>
            @error('name') <span class="auth-error">{{ $message }}</span> @enderror
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $customer->email) }}" required>
            @error('email') <span class="auth-error">{{ $message }}</span> @enderror
            <label for="phone">{{ getLanguage('uiPhonePlain') }}</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone', $customer->phone) }}">
            @error('phone') <span class="auth-error">{{ $message }}</span> @enderror
            <label for="address">{{ getLanguage('uiAddress') }}</label>
            <input id="address" type="text" name="address" value="{{ old('address', $customer->address) }}">
            @error('address') <span class="auth-error">{{ $message }}</span> @enderror
            <button type="submit">{{ getLanguage('uiSave') }}</button>
         </form>
         <form class="auth-form" method="post" action="{{ route('updatePassword') }}">
            @csrf
            <h2>{{ getLanguage('uiChangePassword') }}</h2>
            <label for="current_password">{{ getLanguage('uiCurrentPassword') }}</label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
            <label for="password">{{ getLanguage('uiNewPassword') }}</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
            @error('password') <span class="auth-error">{{ $message }}</span> @enderror
            <label for="password_confirmation">{{ getLanguage('uiConfirmPassword') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            <button type="submit">{{ getLanguage('uiChangePassword') }}</button>
         </form>
      </div>
      <p class="auth-switch">
         <a href="{{ route('myCourses') }}">{{ getLanguage('navMyCourses') }}</a>
         · <a href="{{ route('courseOrders') }}">{{ getLanguage('navCourseOrders') }}</a>
         · <a href="{{ route('accoungOrder') }}">{{ getLanguage('uiOrders') }}</a>
      </p>
   </div>
</main>
@endsection
