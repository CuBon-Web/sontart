     <!-- Header -->
     <nav class="navbar navbar-expand-lg site-nav @yield('navClass')">
      <a class="navbar-brand wow animate__fadeIn" href="{{route('home')}}">
         <img width="80" src="{{$setting->logo}}" alt="">
      </a>
      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="offcanvas" data-bs-target="#mainNav" aria-controls="mainNav" aria-label="{{ getLanguage('navOpenMenu') }}">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="offcanvas offcanvas-end site-drawer" tabindex="-1" id="mainNav" aria-labelledby="drawerTitle">
        <div class="offcanvas-header">
          <span class="drawer-brand" id="drawerTitle">Sontart</span>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#mainNav" aria-label="{{ getLanguage('navCloseMenu') }}"></button>
        </div>
        <div class="offcanvas-body justify-content-lg-end">
        <ul class="navbar-nav align-items-lg-center">
         <li class="nav-item"><a class="nav-link" href="{{route('home')}}">{{ getLanguage('navHome') }}</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('aboutUs')}}">{{ getLanguage('navAbout') }}</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('eventIndex') }}">{{ getLanguage('navEvents') }}</a></li>
          @foreach ($categoryhome as $item)
          @if (count($item->typeCate) > 0)
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ languageName($item->name) }}">{{ languageName($item->name) }}</a>
            <ul class="dropdown-menu">
              @foreach ($item->typeCate as $type)
              <li><a class="dropdown-item" href="{{ route('allListType', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug]) }}" title="{{ languageName($type->name) }}">{{ languageName($type->name) }}</a></li>
              @endforeach
            </ul>
          </li>
          @else
          <li class="nav-item">
            <a class="nav-link" href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}" title="{{ languageName($item->name) }}">{{ languageName($item->name) }}</a>
          </li>
          @endif
          @endforeach
          <li class="nav-item"><a class="nav-link" href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('collectionIndex') }}">{{ getLanguage('navCollection') }}</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('courseIndex') }}">{{ getLanguage('navCourses') }}</a></li>
          <li class="nav-item"><a class="nav-link" href="{{route('lienHe')}}">{{ getLanguage('navContact') }}</a></li>
          @php
            $locale = session('locale', 'vi');
            $localeShort = 'VN';
            if (strpos($locale, 'en') === 0) { $localeShort = 'EN'; }
            elseif ($locale !== 'vi') { $localeShort = strtoupper(substr($locale, 0, 2)); }
            $siteLanguages = ($lang ?? collect())->where('status', 1)->sortBy('priority');
          @endphp
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <span class="flag" aria-hidden="true">★</span><span id="langLabel">{{ $localeShort }}</span>
            </a>
            <ul class="dropdown-menu">
              @foreach ($siteLanguages as $language)
              <li>
                <form method="POST" action="{{ route('languages') }}">
                  @csrf
                  <input type="hidden" name="code" value="{{ $language->code }}">
                  <button type="submit" class="dropdown-item lang-switch{{ $language->code === $locale ? ' is-on' : '' }}">{{ $language->name }}</button>
                </form>
              </li>
              @endforeach
            </ul>
          </li>
          @auth('customer')
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ \Illuminate\Support\Str::limit(auth('customer')->user()->name, 16) }}</a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('account') }}">{{ getLanguage('uiMyAccount') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('myCourses') }}">{{ getLanguage('navMyCourses') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('courseOrders') }}">{{ getLanguage('navCourseOrders') }}</a></li>
              <li><a class="dropdown-item" href="{{ route('logout') }}">{{ getLanguage('navLogout') }}</a></li>
            </ul>
          </li>
          @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ getLanguage('navLogin') }}</a></li>
          @endauth
          <li class="nav-item">
            <a class="nav-link" href="{{ route('listCart') }}" aria-label="{{ getLanguage('navCart') }}">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.2 11h10.6L20 7H6"/><circle cx="9" cy="19.5" r="1.2"/><circle cx="17" cy="19.5" r="1.2"/></svg><span class="d-lg-none">{{ getLanguage('navCart') }}</span>
            </a>
          </li>
        </ul>
        </div>
      </div>
    </nav>