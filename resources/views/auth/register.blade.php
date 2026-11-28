@extends('layouts.main.master')
@section('title', 'Đăng ký')
@section('description', 'Đăng ký tài khoản Sontart bằng Gmail')
@section('css')
<link href="{{ asset('frontend/css/account.css') }}" rel="stylesheet">
@endsection
@section('content')
<main class="auth-page">
   <div class="auth-card">
      <p class="auth-kicker">{{ getLanguage('uiAccount') }}</p>
      <h1>{{ getLanguage('uiRegister') }}</h1>
      <p class="auth-lead">{{ getLanguage('uiRegisterLead') }}</p>
      @if (session('error'))
      <p class="auth-alert error">{{ session('error') }}</p>
      @endif
      <a class="gmail-btn" href="{{ route('loginGoogle') }}">
         <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.3 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3.1l5.7-5.7C34.2 6.1 29.4 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.2-.1-2.3-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 16 19 12 24 12c3.1 0 5.8 1.2 8 3.1l5.7-5.7C34.2 6.1 29.4 4 24 4 16.3 4 9.6 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 10-2 13.6-5.2l-6.3-5.3C29.2 35.1 26.7 36 24 36c-5.3 0-9.7-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-1.1 3.2-3.5 5.7-6.6 7.1l6.3 5.3C37.4 38.3 44 33 44 24c0-1.2-.1-2.3-.4-3.5z"/></svg>
         Đăng ký bằng Gmail
      </a>
      <div class="auth-or">{{ getLanguage('uiOrFill') }}</div>
      <form class="auth-form" method="post" action="{{ route('postRegister') }}">
         @csrf
         <label for="lastName">{{ getLanguage('uiFullName') }}</label>
         <input id="lastName" type="text" name="name" value="{{ old('name') }}" required>
         @error('name') <span class="auth-error">{{ $message }}</span> @enderror
         <label for="phone">{{ getLanguage('uiPhonePlain') }}</label>
         <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required>
         @error('phone') <span class="auth-error">{{ $message }}</span> @enderror
         <label for="email">Email</label>
         <input id="email" type="email" name="email" value="{{ old('email') }}" required>
         @error('email') <span class="auth-error">{{ $message }}</span> @enderror
         <label for="password">{{ getLanguage('uiPassword') }}</label>
         <input id="password" type="password" name="password" required minlength="8">
         @error('password') <span class="auth-error">{{ $message }}</span> @enderror
         <button type="submit">{{ getLanguage('uiCreateAccount') }}</button>
      </form>
      <p class="auth-switch">Đã có tài khoản? <a href="{{ route('login') }}">{{ getLanguage('navLogin') }}</a></p>
   </div>
</main>
@endsection
