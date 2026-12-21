<footer class="site-footer" id="lien-he">
   <div class="contact">
     <h2 class="wow soft-up">{{ getLanguage('uiFaq') }}</h2>
     <ul class="contact-list faq-list">
       @forelse (($homeFaqs ?? collect())->take(6) as $faq)
       <li class="faq-item wow soft-up" data-wow-delay="{{ 0.1 + ($loop->index * 0.1) }}s">
         <button type="button" class="faq-trigger" aria-expanded="false">
           <span class="faq-question">{{ languageName($faq->question) }}</span>
           <span class="faq-icon" aria-hidden="true"><svg class="chevron" viewBox="0 0 12 8" width="12" height="8"><path d="M1 1.25L6 6.25 11 1.25" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
         </button>
         <div class="faq-panel">
           <div class="faq-answer">{!! languageName($faq->answer) !!}</div>
         </div>
       </li>
       @empty
       <li class="faq-item"><p class="faq-empty mb-0">{{ getLanguage('uiNoFaq') }}</p></li>
       @endforelse
     </ul>
   </div>

   @php
     $footerBrand = languageName($setting->company ?? '');
     if ($footerBrand === '') {
       $footerBrand = languageName($setting->webname ?? '');
     }
     if ($footerBrand === '') {
       $footerBrand = config('app.name');
     }
     $footerCates = ($categoryhome ?? collect())->take(2)->values();
     $footerPolicies = ($pageContent ?? collect())->whereIn('slug', ['huong-dan-thanh-toan', 'chinh-sach-bao-hanh'])->values();
     $socialUrl = function ($url) {
       $url = trim((string) $url);
       if ($url === '') { return ''; }
       return preg_match('#^https?://#i', $url) ? $url : 'https://' . ltrim($url, '/');
     };
     $footerSocials = array_values(array_filter([
       ['label' => 'Facebook', 'url' => $socialUrl($setting->facebook ?? '')],
       ['label' => 'Instagram', 'url' => $socialUrl($setting->fbPixel ?? '')],
       ['label' => 'TikTok', 'url' => $socialUrl($setting->google ?? '')],
       ['label' => 'Email', 'url' => !empty($setting->email) ? 'mailto:' . $setting->email : ''],
     ], function ($item) {
       return !empty($item['url']);
     }));
   @endphp

   <p class="footer-brand wow soft-up">{{ $footerBrand }}</p>
   <div class="footer-cols">
     <ul class="wow soft-up" data-wow-delay="0s">
       <li><a href="{{ route('aboutUs') }}">{{ getLanguage('navAbout') }}</a></li>
       <li><a href="{{ route('eventIndex') }}">{{ getLanguage('navEvents') }}</a></li>
       
       <li><a href="{{ route('courseIndex') }}">{{ getLanguage('navCourses') }}</a></li>
     
     </ul>
     
     @foreach ($footerCates as $cate)
     <ul class="wow soft-up" data-wow-delay="{{ 0.1 * $loop->iteration }}s">
       <li><a href="{{ route('allListProCate', ['danhmuc' => $cate->slug]) }}" title="{{ languageName($cate->name) }}">{{ languageName($cate->name) }}</a></li>
       @foreach ($cate->typeCate->take(1) as $type)
       <li><a href="{{ route('allListType', ['danhmuc' => $cate->slug, 'loaidanhmuc' => $type->slug]) }}" title="{{ languageName($type->name) }}">{{ languageName($type->name) }}</a></li>
       @endforeach
     </ul>
     @endforeach
     <ul class="wow soft-up" data-wow-delay=".3s">
      <li><a href="{{ route('artData') }}">{{ getLanguage('navArtData') }}</a></li>
      <li><a href="{{ route('collectionIndex') }}">{{ getLanguage('navCollection') }}</a></li>
    </ul>
     <ul class="wow soft-up" data-wow-delay=".3s">
       <li><a href="{{ route('lienHe') }}">{{ getLanguage('navContact') }}</a></li>
       <li><a href="{{ route('fag') }}">{{ getLanguage('uiSupport') }}</a></li>
     </ul>
   </div>

   <div class="footer-bottom wow soft-up" data-wow-delay=".2s">
     <ul>
       <li>&copy; {{ date('Y') }} {{ $footerBrand }}</li>
       @foreach ($footerPolicies as $page)
       <li><a href="{{ route('pagecontent', ['slug' => $page->slug]) }}">{{ languageName($page->title) }}</a></li>
       @endforeach
     </ul>
     @if (count($footerSocials))
     <ul>
       @foreach ($footerSocials as $social)
       <li><a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">{{ $social['label'] }}</a></li>
       @endforeach
     </ul>
     @endif
   </div>
 </footer>