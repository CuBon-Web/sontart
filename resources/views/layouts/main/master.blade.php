{{-- https://bean-tools.mysapo.net/ --}}
<!DOCTYPE html>
<html lang="{{ seo_in_language() }}">
   <head>
      @php
      $seoCanonical = trim($__env->yieldContent('canonical')) ?: seo_canonical_url();
      $seoRobots = trim($__env->yieldContent('robots')) ?: seo_robots_directive();
      $seoTitle = trim($__env->yieldContent('title'));
      $seoDescription = trim($__env->yieldContent('description'));
      $seoImage = trim($__env->yieldContent('image'));
      $seoSiteName = languageName($setting->webname ?? '');
      if ($seoSiteName === '') {
        $seoSiteName = languageName($setting->company ?? '');
      }
      if ($seoSiteName === '') {
        $seoSiteName = config('app.name');
      }
      @endphp
      <meta charset="UTF-8" />
      <meta name="theme-color" content="#0A3A82">
      <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>{{ $seoTitle }}</title>
      <meta name="SKYPE_TOOLBAR" content="SKYPE_TOOLBAR_PARSER_COMPATIBLE" />
      <meta http-equiv="Content-Language" content="{{ seo_in_language() }}" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="vi" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="en" />
      <link rel="alternate" href="{{ $seoCanonical }}" hreflang="x-default" />
      <meta name="description" content="{{ $seoDescription }}">
      <meta name="robots" content="{{ $seoRobots }}" />
      <meta name="googlebot" content="{{ $seoRobots }}">
      <meta name="revisit-after" content="3 days" />
      <meta name="rating" content="General">
      <meta name="application-name" content="{{ $seoSiteName }}" />
      <meta name="theme-color" content="#0A3A82" />
      <meta name="msapplication-TileColor" content="#0A3A82" />
      <meta name="apple-mobile-web-app-capable" content="yes" />
      <meta name="apple-mobile-web-app-title" content="{{ $seoSiteName }}" />
      @if ($seoImage)
      <link rel="apple-touch-icon-precomposed" href="{{ $seoImage }}" sizes="700x700">
      @endif
      <meta property="og:url" content="{{ $seoCanonical }}">
      <meta property="og:title" content="{{ $seoTitle }}">
      <meta property="og:description" content="{{ $seoDescription }}">
      <meta property="og:image" content="{{ $seoImage }}">
      <meta property="og:site_name" content="{{ $seoSiteName }}">
      <meta property="og:image:alt" content="{{ $seoTitle }}">
      <meta property="og:type" content="@yield('ogType', 'website')" />
      <meta property="og:locale" content="{{ seo_og_locale() }}" />
      <meta property="og:locale:alternate" content="{{ seo_og_locale() === 'en_US' ? 'vi_VN' : 'en_US' }}" />
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:title" content="{{ $seoTitle }}" />
      <meta name="twitter:description" content="{{ $seoDescription }}" />
      <meta name="twitter:image" content="{{ $seoImage }}" />
      <meta name="twitter:url" content="{{ $seoCanonical }}" />
      <meta itemprop="name" content="{{ $seoTitle }}">
      <meta itemprop="description" content="{{ $seoDescription }}">
      <meta itemprop="image" content="{{ $seoImage }}">
      <meta itemprop="url" content="{{ $seoCanonical }}">
      <link rel="canonical" href="{{ $seoCanonical }}">
      @if ($seoImage)
      <link rel="image_src" href="{{ $seoImage }}" />
      @endif
      <link rel="shortcut icon" href="{{ url('' . $setting->favicon) }}" type="image/x-icon">
      <link rel="icon" href="{{ url('' . $setting->favicon) }}" type="image/x-icon">
      <meta name="csrf-token" content="{{ csrf_token() }}" />
      <script>
        window.sontartMoney = { usd: {{ moneyUsesUsd() ? 'true' : 'false' }}, rate: {{ (float) usdRate() }} };
      </script>
      <script src="/frontend/js/money.js"></script>
      @include('partials.seo-organization')
      @yield('schema')
      <!-- Styles Include -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
   <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" rel="stylesheet">
   <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
   <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
   <link href="/frontend/css/base.css" rel="stylesheet">
   <link href="/frontend/css/components.css" rel="stylesheet">
   <link href="/frontend/css/home.css" rel="stylesheet">
      @yield('css')
   </head>
   <body>
 @include('layouts.header.index')
 @yield('content')

 <!-- Footer -->
 @include('layouts.footer.index')
 <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.3/wow.min.js"></script>
 <script src="/frontend/js/main.js"></script>
 <script src="/frontend/js/home.js"></script>
      @yield('js')
   </body>
</html>