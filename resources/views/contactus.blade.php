@extends('layouts.main.master')
@section('navClass', 'site-nav-light')
@section('title')
{{ getLanguage('navContact') }}
@endsection
@section('description')
{{ getLanguage('navContact') }} — {{ seo_text($setting->company ?? '') }}
@endsection
@section('schema')
    @php
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => getLanguage('navContact'), 'url' => url()->current()],
            ]),
            seo_page('ContactPage', getLanguage('navContact'), seo_text($setting->address1 ?? '', 160)),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('image')
{{url(''.$setting->logo)}}
@endsection
@section('css')
<link href="/frontend/css/contact.css" rel="stylesheet" type="text/css" />
@endsection
@section('content')
@php
    $contactPhone1 = trim((string) ($setting->phone1 ?? ''));
    $contactPhone2 = trim((string) ($setting->phone2 ?? ''));
    $contactPhone1Digits = preg_replace('/[^0-9+]/', '', $contactPhone1);
    $contactPhone2Digits = preg_replace('/[^0-9+]/', '', $contactPhone2);
    $contactEmail = trim((string) ($setting->email ?? ''));
    $contactAddressMain = trim(languageName($setting->address2 ?? ''));
    $contactAddressOffice = trim(languageName($setting->address1 ?? ''));
    $contactAddress = $contactAddressMain !== '' ? $contactAddressMain : $contactAddressOffice;
@endphp
<section class="ct-head grid-4">
   <h1 class="ct-h1 wow soft-up">{{ getLanguage('navContact') }}</h1>
   <p class="ct-lead wow soft-up" data-wow-delay=".15s">
      @if (!empty($setting->footer_content))
         {{ \Illuminate\Support\Str::limit(trim(strip_tags($setting->footer_content)), 180) }}
      @else
         Gửi lời nhắn, chúng tôi sẽ liên hệ lại sớm nhất.
      @endif
   </p>
</section>

<section class="ct-body grid-4">
   <dl class="ct-info">
      @if ($contactAddress !== '')
      <div>
         <dt>{{ getLanguage('uiAddress') }}</dt>
         <dd>{{ $contactAddress }}</dd>
      </div>
      @endif
      @if ($contactAddressOffice !== '' && $contactAddressOffice !== $contactAddress)
      <div>
         <dt>{{ getLanguage('uiOffice') }}</dt>
         <dd>{{ $contactAddressOffice }}</dd>
      </div>
      @endif
      @if ($contactPhone1 !== '')
      <div>
         <dt>{{ getLanguage('uiPhone') }}</dt>
         <dd><a href="tel:{{ $contactPhone1Digits }}">{{ $contactPhone1 }}</a></dd>
      </div>
      @endif
      @if ($contactPhone2 !== '')
      <div>
         <dt>{{ getLanguage('uiPhoneAlt') }}</dt>
         <dd><a href="tel:{{ $contactPhone2Digits }}">{{ $contactPhone2 }}</a></dd>
      </div>
      @endif
      @if ($contactEmail !== '')
      <div>
         <dt>Email</dt>
         <dd><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></dd>
      </div>
      @endif
   </dl>

   <form class="ct-form" method="post" action="{{ route('postcontact') }}" id="contact" accept-charset="UTF-8">
      @csrf
      <input type="hidden" name="redirect_url" value="{{ route('lienHe') }}">
      @if (session('success'))
      <p class="ct-note">{{ session('success') }}</p>
      @endif
      @if (session('error'))
      <p class="ct-note">{{ session('error') }}</p>
      @endif
      <label class="visually-hidden" for="ct-name">{{ getLanguage('uiFullName') }}</label>
      <input id="ct-name" placeholder="{{ getLanguage('uiFullName') }}" type="text" required name="name" value="{{ old('name') }}">
      <label class="visually-hidden" for="ct-email">Email</label>
      <input id="ct-email" placeholder="Email" type="email" required name="email" value="{{ old('email') }}">
      <label class="visually-hidden" for="ct-phone">{{ getLanguage('uiPhone') }}</label>
      <input id="ct-phone" type="tel" placeholder="{{ getLanguage('uiPhone') }}" name="phone" required value="{{ old('phone') }}">
      <label class="visually-hidden" for="ct-mess">{{ getLanguage('uiMessage') }}</label>
      <textarea id="ct-mess" placeholder="{{ getLanguage('uiMessage') }}" name="mess" rows="5" required>{{ old('mess') }}</textarea>
      <button type="submit">{{ getLanguage('uiSend') }}</button>
   </form>
</section>

<section class="ct-map" aria-label="Bản đồ">
   @if (!empty($setting->iframe_map))
      {!! $setting->iframe_map !!}
   @elseif ($contactAddress !== '')
      <iframe src="https://www.google.com/maps?q={{ urlencode($contactAddress) }}&output=embed" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Bản đồ"></iframe>
   @endif
</section>
@endsection