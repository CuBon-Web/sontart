     <!-- Header -->
     <nav class="navbar navbar-expand-lg site-nav @yield('navClass')">
      <a class="navbar-brand wow animate__fadeIn" href="{{route('home')}}">
         <img width="80" src="{{$setting->logo}}" alt="">
      </a>
      <div class="offcanvas offcanvas-end site-drawer" tabindex="-1" id="mainNav" aria-labelledby="drawerTitle">
        <div class="offcanvas-header">
          <span class="drawer-brand" id="drawerTitle">Sontart</span>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#mainNav" aria-label="{{ getLanguage('navCloseMenu') }}"></button>
        </div>
        <div class="offcanvas-body justify-content-lg-end">
        <ul class="navbar-nav align-items-lg-center">
         <li class="nav-item nav-fold"><a class="nav-link" href="{{route('home')}}">{{ getLanguage('navHome') }}</a></li>
          <li class="nav-item nav-fold"><a class="nav-link" href="{{route('aboutUs')}}">{{ getLanguage('navAbout') }}</a></li>
          <li class="nav-item nav-fold"><a class="nav-link" href="{{ route('eventIndex') }}">{{ getLanguage('navEvents') }}</a></li>
          @foreach ($categoryhome as $item)
          @if (count($item->typeCate) > 0)
          <li class="nav-item nav-fold cate-menu">
            <div class="cate-head">
              <a class="nav-link" href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}" title="{{ languageName($item->name) }}">{{ languageName($item->name) }}</a>
              <button type="button" class="cate-toggle" aria-expanded="false" aria-label="{{ languageName($item->name) }}"><svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
            </div>
            <div class="cate-panel">
              @foreach ($item->typeCate as $type)
              <div class="cate-col">
                <a class="cate-type" href="{{ route('allListType', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug]) }}" title="{{ languageName($type->name) }}">{{ languageName($type->name) }}</a>
                @if (count($type->typetwo) > 0)
                <ul class="cate-sub">
                  @foreach ($type->typetwo as $child)
                  <li>
                    <a href="{{ route('allListTypeTwo', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug, 'loai2' => $child->slug]) }}" title="{{ languageName($child->name) }}">{{ languageName($child->name) }}</a>
                    @if (count($child->typethree) > 0)
                    <ul class="cate-sub">
                      @foreach ($child->typethree as $grand)
                      <li><a href="{{ route('allListTypeThree', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug, 'loai2' => $child->slug, 'loai3' => $grand->slug]) }}" title="{{ languageName($grand->name) }}">{{ languageName($grand->name) }}</a></li>
                      @endforeach
                    </ul>
                    @endif
                  </li>
                  @endforeach
                </ul>
                @endif
              </div>
              @endforeach
            </div>
          </li>
          @else
          <li class="nav-item nav-fold">
            <a class="nav-link" href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}" title="{{ languageName($item->name) }}">{{ languageName($item->name) }}</a>
          </li>
          @endif
          @endforeach
          <li class="nav-item nav-fold"><a class="nav-link" href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a></li>
          <li class="nav-item nav-fold"><a class="nav-link" href="{{ route('collectionIndex') }}">{{ getLanguage('navCollection') }}</a></li>
          <li class="nav-item nav-fold"><a class="nav-link" href="{{ route('courseIndex') }}">{{ getLanguage('navCourses') }}</a></li>
          <li class="nav-item nav-fold"><a class="nav-link" href="{{route('lienHe')}}">{{ getLanguage('navContact') }}</a></li>
        </ul>
        </div>
      </div>
      @php
            $locale = session('locale', 'vi');
            $localeShort = 'VN';
            if (strpos($locale, 'en') === 0) { $localeShort = 'EN'; }
            elseif ($locale !== 'vi') { $localeShort = strtoupper(substr($locale, 0, 2)); }
            $siteLanguages = ($lang ?? collect())->where('status', 1)->sortBy('priority');
            $currentLanguage = $siteLanguages->first(function ($language) use ($locale) {
                return $language->code === $locale;
            }) ?: $siteLanguages->first();
            $currentFlag = $currentLanguage->flagIcon ?? '';
          @endphp
      <div class="nav-tools">
        <ul class="navbar-nav">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle lang-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              @if ($currentFlag !== '')
              <img class="flag" src="{{ $currentFlag }}" width="24" height="24" alt="">
              @endif
              <span id="langLabel">{{ $localeShort }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              @foreach ($siteLanguages as $language)
              <li>
                <form method="POST" action="{{ route('languages') }}">
                  @csrf
                  <input type="hidden" name="code" value="{{ $language->code }}">
                  <button type="submit" class="dropdown-item lang-switch{{ $language->code === $locale ? ' is-on' : '' }}">
                    @if (!empty($language->flagIcon))
                    <img class="flag" src="{{ $language->flagIcon }}" width="24" height="24" alt="">
                    @endif
                    {{ $language->name }}
                  </button>
                </form>
              </li>
              @endforeach
            </ul>
          </li>
          @auth('customer')
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ \Illuminate\Support\Str::limit(auth('customer')->user()->name, 16) }}<svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
            <ul class="dropdown-menu dropdown-menu-end">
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
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2.2 11h10.6L20 7H6"/><circle cx="9" cy="19.5" r="1.2"/><circle cx="17" cy="19.5" r="1.2"/></svg>
            </a>
          </li>
          <li class="nav-item nav-desk-toggle">
            <button type="button" class="desk-menu" aria-expanded="false" aria-controls="deskNav" aria-label="{{ getLanguage('navOpenMenu') }}" data-open="{{ getLanguage('navOpenMenu') }}" data-close="{{ getLanguage('navCloseMenu') }}">
              <span class="desk-menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
              <span class="desk-menu-label">{{ getLanguage('navMenu') }}</span>
            </button>
          </li>
          <li class="nav-item nav-mob-toggle">
            <button type="button" class="mob-menu" data-bs-toggle="offcanvas" data-bs-target="#mainNav" aria-controls="mainNav" aria-label="{{ getLanguage('navOpenMenu') }}">
              <span class="desk-menu-icon" aria-hidden="true"><span></span><span></span><span></span></span>
              <span class="desk-menu-label">{{ getLanguage('navMenu') }}</span>
            </button>
          </li>
        </ul>
      </div>
    </nav>
    <div class="desk-nav" id="deskNav" aria-hidden="true">
      <nav aria-label="{{ getLanguage('navOpenMenu') }}">
        @php $deskI = 0; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('home') }}">{{ getLanguage('navHome') }}</a>
        @php $deskI++; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('aboutUs') }}">{{ getLanguage('navAbout') }}</a>
        @php $deskI++; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('eventIndex') }}">{{ getLanguage('navEvents') }}</a>
        @foreach ($categoryhome as $item)
        @php $deskI++; @endphp
        @if (count($item->typeCate) > 0)
        <div class="desk-branch" style="--i:{{ $deskI }}">
          <div class="desk-row">
            <a href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}">{{ languageName($item->name) }}</a>
            <button type="button" class="desk-arrow" aria-expanded="false" aria-label="{{ languageName($item->name) }}"><svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
          </div>
          <div class="desk-sub">
            <div class="desk-sub-clip">
            @foreach ($item->typeCate as $type)
            @if (count($type->typetwo) > 0)
            <div class="desk-branch">
              <div class="desk-row">
                <a href="{{ route('allListType', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug]) }}">{{ languageName($type->name) }}</a>
                <button type="button" class="desk-arrow" aria-expanded="false" aria-label="{{ languageName($type->name) }}"><svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
              </div>
              <div class="desk-sub">
                <div class="desk-sub-clip">
                @foreach ($type->typetwo as $child)
                @if (count($child->typethree) > 0)
                <div class="desk-branch">
                  <div class="desk-row">
                    <a href="{{ route('allListTypeTwo', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug, 'loai2' => $child->slug]) }}">{{ languageName($child->name) }}</a>
                    <button type="button" class="desk-arrow" aria-expanded="false" aria-label="{{ languageName($child->name) }}"><svg class="chevron" viewBox="0 0 12 8" width="12" height="8" aria-hidden="true"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
                  </div>
                  <div class="desk-sub">
                    <div class="desk-sub-clip">
                    @foreach ($child->typethree as $grand)
                    <a href="{{ route('allListTypeThree', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug, 'loai2' => $child->slug, 'loai3' => $grand->slug]) }}">{{ languageName($grand->name) }}</a>
                    @endforeach
                    </div>
                  </div>
                </div>
                @else
                <a href="{{ route('allListTypeTwo', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug, 'loai2' => $child->slug]) }}">{{ languageName($child->name) }}</a>
                @endif
                @endforeach
                </div>
              </div>
            </div>
            @else
            <a href="{{ route('allListType', ['danhmuc' => $item->slug, 'loaidanhmuc' => $type->slug]) }}">{{ languageName($type->name) }}</a>
            @endif
            @endforeach
            </div>
          </div>
        </div>
        @else
        <a style="--i:{{ $deskI }}" href="{{ route('allListProCate', ['danhmuc' => $item->slug]) }}">{{ languageName($item->name) }}</a>
        @endif
        @endforeach
        @php $deskI++; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a>
        @php $deskI++; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('collectionIndex') }}">{{ getLanguage('navCollection') }}</a>
        @php $deskI++; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('courseIndex') }}">{{ getLanguage('navCourses') }}</a>
        @php $deskI++; @endphp
        <a style="--i:{{ $deskI }}" href="{{ route('lienHe') }}">{{ getLanguage('navContact') }}</a>
      </nav>
    </div>
    <script>
      document.querySelectorAll('.cate-toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
          var item = btn.closest('.cate-menu');
          var open = item.classList.toggle('is-open');
          btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
      });
      (function () {
        var btn = document.querySelector('.desk-menu');
        var panel = document.getElementById('deskNav');
        var bar = document.querySelector('.site-nav');
        if (!btn || !panel || !bar) { return; }
        function setOpen(open) {
          panel.classList.toggle('is-open', open);
          bar.classList.toggle('is-menu-open', open);
          document.body.classList.toggle('desk-nav-open', open);
          panel.setAttribute('aria-hidden', open ? 'false' : 'true');
          btn.setAttribute('aria-expanded', open ? 'true' : 'false');
          btn.setAttribute('aria-label', open ? btn.getAttribute('data-close') : btn.getAttribute('data-open'));
          if (!open) {
            panel.querySelectorAll('.desk-branch.is-open').forEach(function (branch) {
              branch.classList.remove('is-open');
              var arrow = branch.querySelector(':scope > .desk-row .desk-arrow');
              if (arrow) { arrow.setAttribute('aria-expanded', 'false'); }
            });
          }
        }
        btn.addEventListener('click', function () {
          setOpen(!panel.classList.contains('is-open'));
        });
        panel.querySelectorAll('.desk-arrow').forEach(function (arrow) {
          arrow.addEventListener('click', function () {
            var branch = arrow.closest('.desk-branch');
            var open = branch.classList.toggle('is-open');
            arrow.setAttribute('aria-expanded', open ? 'true' : 'false');
          });
        });
        panel.addEventListener('click', function (event) {
          if (event.target.closest('a')) { setOpen(false); }
        });
        document.addEventListener('keydown', function (event) {
          if (event.key === 'Escape') { setOpen(false); }
        });
      })();
    </script>