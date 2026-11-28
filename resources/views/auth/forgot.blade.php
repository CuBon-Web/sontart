@extends('layouts.main.master')
@section('title', getLanguage('uiForgotPassword'))
@section('description', getLanguage('uiForgotLead'))
@section('css')
<link href="{{ asset('frontend/css/account.css') }}" rel="stylesheet">
@endsection
@section('content')
<main class="auth-page">
   <div class="auth-card">
      <p class="auth-kicker">{{ getLanguage('uiAccount') }}</p>
      <h1>{{ getLanguage('uiForgotPassword') }}</h1>
      <p class="auth-lead">{{ getLanguage('uiForgotLead') }}</p>
      @if (session('error'))
      <p class="auth-alert error">{{ session('error') }}</p>
      @endif
      <form class="auth-form" method="post" action="{{ route('sendOtp') }}">
         @csrf
         <label for="email">Email</label>
         <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
         @error('email') <span class="auth-error">{{ $message }}</span> @enderror
         <button type="submit">{{ getLanguage('uiSendOtp') }}</button>
      </form>
      <p class="auth-switch"><a href="{{ route('login') }}">{{ getLanguage('navLogin') }}</a></p>
   </div>
</main>
@endsection
