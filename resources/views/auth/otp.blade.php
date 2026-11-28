@extends('layouts.main.master')
@section('title', getLanguage('uiResetPassword'))
@section('description', getLanguage('uiOtpLead'))
@section('css')
<link href="{{ asset('frontend/css/account.css') }}" rel="stylesheet">
@endsection
@section('content')
<main class="auth-page">
   <div class="auth-card">
      <p class="auth-kicker">{{ $email }}</p>
      <h1>{{ getLanguage('uiResetPassword') }}</h1>
      <p class="auth-lead">{{ getLanguage('uiOtpLead') }}</p>
      @if (session('error'))
      <p class="auth-alert error">{{ session('error') }}</p>
      @endif
      @if (session('success'))
      <p class="auth-alert success">{{ session('success') }}</p>
      @endif
      <form class="auth-form" method="post" action="{{ route('resetOtp') }}">
         @csrf
         <label for="code">{{ getLanguage('uiOtpCode') }}</label>
         <input id="code" type="text" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="one-time-code">
         @error('code') <span class="auth-error">{{ $message }}</span> @enderror
         <label for="password">{{ getLanguage('uiNewPassword') }}</label>
         <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
         @error('password') <span class="auth-error">{{ $message }}</span> @enderror
         <label for="password_confirmation">{{ getLanguage('uiConfirmPassword') }}</label>
         <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
         <button type="submit">{{ getLanguage('uiResetPassword') }}</button>
      </form>
      <p class="auth-switch"><a href="{{ route('forgot') }}">{{ getLanguage('uiSendOtp') }}</a></p>
   </div>
</main>
@endsection
