@extends('layouts.main.master')
@section('title')
    {{ getLanguage('navAbout') }}
@endsection
@section('description')
    {{ seo_text($gioithieu->description ?? ($setting->company ?? ''), 160) }}
@endsection
@section('schema')
    @php
        $aboutName = getLanguage('navAbout');
        $aboutText = seo_text($gioithieu->description ?? '', 300);
        $schemaNodes = [
            seo_breadcrumb([
                ['name' => getLanguage('navHome'), 'url' => route('home')],
                ['name' => $aboutName, 'url' => url()->current()],
            ]),
            seo_page('AboutPage', $aboutName, $aboutText),
        ];
    @endphp
    @include('partials.seo-page')
@endsection
@section('css')
<link href="/frontend/css/about.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
@endsection
@section('js')
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="/frontend/js/about.js"></script>
@endsection
@section('content')
   <!-- Giới thiệu đầu trang -->
   <section class="about-intro" id="gioi-thieu">
    <div class="about-grid about-top">
      <h1 class="about-title wow soft-up">{{ getLanguage('uiLacquerTradition') }}</h1>
      <div class="about-lead wow soft-up" data-wow-delay=".2s">{!! languageName($gioithieu->description) !!}</div>
    </div>

    <nav class="about-tabs" aria-label="Nội dung trang">
      <ul class="about-grid">
        <li class="wow soft-up" data-wow-delay=".05s"><a href="#tam-nhin">{{ getLanguage('uiAboutVision') }}</a></li>
        <li class="wow soft-up" data-wow-delay=".1s"><a href="#su-menh">{{ getLanguage('uiAboutMission') }}</a></li>
        <li class="wow soft-up" data-wow-delay=".15s"><a href="#muc-tieu">{{ getLanguage('uiAboutGoal') }}</a></li>
        <li class="wow soft-up" data-wow-delay=".2s"><a href="#cong-viec">{{ getLanguage('uiAboutWork') }}</a></li>
        <li class="wow soft-up" data-wow-delay=".25s"><a href="#muc-2">{{ getLanguage('uiAboutFounder') }}</a></li>
        <li class="wow soft-up" data-wow-delay=".3s"><a href="#muc-4">{{ getLanguage('uiAboutTeam') }} <span aria-hidden="true">&gt;</span></a></li>
      </ul>
    </nav>
  </section>

  <!-- Ảnh nền lớn + khung trắng -->
  @php
    $featureBg = trim((string) optional($aboutPage)->feature_bg_image);
  @endphp
  <section class="about-feature" aria-label="Giới thiệu nghệ thuật sơn mài">
    <div class="about-feature-bg wow animate__fadeIn" data-wow-duration="1.6s" aria-hidden="true"@if ($featureBg !== '') style="--about-img: url('{{ url($featureBg) }}');"@endif></div>
    <div class="about-grid">
      @php
        $aboutRawImg = optional($gioithieu)->image ?? '';
        $aboutImages = json_decode($aboutRawImg ?: '[]', true);
        if (!is_array($aboutImages)) { $aboutImages = []; }
        if (!count($aboutImages) && $aboutRawImg !== '' && strpos(trim($aboutRawImg), '[') !== 0) {
          $aboutImages = [$aboutRawImg];
        }
        $aboutContentHtml = languageName(optional($gioithieu)->content ?? '');
        if ($aboutContentHtml !== '' && preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $aboutContentHtml, $aboutContentImgs)) {
          $aboutImages = array_merge($aboutImages, $aboutContentImgs[1]);
        }
        $aboutImages = array_values(array_unique(array_filter(array_map(function ($img) {
          return is_string($img) ? trim($img) : '';
        }, $aboutImages))));
        $aboutPanelAlt = languageName(optional($gioithieu)->title ?? 'Giới thiệu');
      @endphp
      <div class="about-panel wow soft-up" data-wow-delay=".3s">
        @if (count($aboutImages))
        <div class="swiper about-panel-swiper">
          <div class="swiper-wrapper">
            @foreach ($aboutImages as $aboutPanelImg)
            <div class="swiper-slide">
              <img src="{{ $aboutPanelImg }}" alt="{{ $aboutPanelAlt }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
            </div>
            @endforeach
          </div>
          @if (count($aboutImages) > 1)
          <div class="swiper-pagination"></div>
          @endif
        </div>
        @endif
      </div>
    </div>
  </section>

  @php
    $about = $aboutPage ?? null;
    $galleryImgs = $about ? $about->gallery_images_array : [];
    $founderList = $about ? $about->founder_list_array : [];
    $pieces = $about ? collect($about->pieces_array)->map(function ($p) {
      return [
        'title' => languageName($p['title'] ?? ''),
        'year' => languageName($p['year'] ?? ''),
        'note' => languageName($p['note'] ?? ''),
        'image' => $p['image'] ?? '',
      ];
    })->filter(function ($p) {
      return $p['image'] !== '' || $p['title'] !== '';
    })->values() : collect();
    $teamMembers = isset($founders) ? $founders : collect();
    $missionText = languageName(optional($about)->mission_statement ?? '');
    $missionParts = preg_split('/\s+/u', trim($missionText), -1, PREG_SPLIT_NO_EMPTY);
    $missionMid = max(1, (int) floor(count($missionParts) / 2));
    $missionBefore = implode(' ', array_slice($missionParts, 0, $missionMid));
    $missionAfter = implode(' ', array_slice($missionParts, $missionMid));
  @endphp

  <!-- Mục tiêu và tầm nhìn -->
  <section class="mission" id="muc-1">
    <p class="mission-statement wow soft-up">
      {{ $missionBefore }}
      {{ $missionAfter }}
    </p>

    @php
      $purposeLabel = languageName(optional($about)->purpose_label);
      $purposeText1 = languageName(optional($about)->purpose_text_1);
      $purposeText2 = languageName(optional($about)->purpose_text_2);
    @endphp
    <div class="mission-rows">
      <div class="m-grid m-row wow soft-up" id="tam-nhin">
        <h2 class="m-label c1">{{ languageName(optional($about)->vision_label) ?: 'Tầm nhìn' }}</h2>
        <p class="m-text c2">{{ languageName(optional($about)->vision_text_1) }}</p>
        <p class="m-text c3">{{ languageName(optional($about)->vision_text_2) }}</p>
      </div>
      <div class="m-grid m-row wow soft-up" id="su-menh">
        <h2 class="m-label c1">{{ $purposeLabel !== '' ? $purposeLabel : 'Sứ mệnh' }}</h2>
        <p class="m-text c2">{{ $purposeText1 }}</p>
        <p class="m-text c3">{{ $purposeText2 }}</p>
      </div>
      <div class="m-grid m-row m-row-center wow soft-up" id="muc-tieu">
        <h2 class="m-label c1">{{ languageName(optional($about)->goal_label) ?: 'Mục tiêu' }}</h2>
        <p class="m-text c2">{{ languageName(optional($about)->goal_big) }}</p>
        <p class="m-text c3">{{ languageName(optional($about)->goal_text) }}</p>
      </div>
    </div>

    @if (count($galleryImgs))
    <div class="swiper mission-gallery-swiper wow animate__fadeIn">
      <div class="swiper-wrapper">
        @foreach ($galleryImgs as $gImg)
        <div class="swiper-slide">
          <figure class="fig fig-slide" role="img" aria-label="Hình {{ $loop->iteration }}" style="background-image: url('{{ $gImg }}');"></figure>
        </div>
        @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
    @endif
  </section>
  @php
    $aboutContent = languageName(optional($gioithieu)->content);
  @endphp
  @if (trim(strip_tags($aboutContent)) !== '')
  <section class="about-body" id="cong-viec">
    <div class="about-body-inner wow soft-up">
      {!! $aboutContent !!}
    </div>
  </section>
  @endif
  <!-- Người sáng lập -->
  <section class="founder" id="muc-2">
    @if (!empty(optional($about)->founder_image))
    <img class="founder-photo wow animate__fadeIn" src="{{ $about->founder_image }}" alt="Chân dung người sáng lập">
    @endif
    <div class="about-grid f-head wow soft-up">
      <p class="f-name">{{ languageName(optional($about)->founder_name) }}</p>
      <h2 class="f-title">{{ languageName(optional($about)->founder_title) ?: 'Người sáng lập' }}</h2>
    </div>
    <div class="about-grid f-info wow soft-up" data-wow-delay=".1s">
      <div class="f-meta">
        <span>{{ languageName(optional($about)->founder_meta_1) }}</span>
        <span>{{ languageName(optional($about)->founder_meta_2) }}</span>
      </div>
      @if (count($founderList))
      <ul class="f-list">
        @foreach ($founderList as $line)
        @php $lineText = languageName($line); @endphp
        @if ($lineText !== '')
        <li>{{ $lineText }}</li>
        @endif
        @endforeach
      </ul>
      @endif
    </div>
  </section>

  <!-- Tác phẩm tiêu biểu -->
  @if ($pieces->count())
  <section class="piece" id="muc-3" aria-label="{{ getLanguage('uiSelectedWorks') }}">
    <div class="piece-text">
      <p class="piece-quote wow soft-up">{{ languageName(optional($about)->piece_quote) }}</p>
      <div class="piece-info wow soft-up" data-wow-delay=".2s">
        @php $firstPiece = $pieces->first(); @endphp
        <p class="piece-caption" aria-live="polite">
          <span id="pieceTitle">{{ $firstPiece['title'] ?? '' }}</span>
          <span id="pieceYear">{{ $firstPiece['year'] ?? '' }}</span>
          <span id="pieceNote">{{ $firstPiece['note'] ?? '' }}</span>
        </p>
        <div class="piece-thumbs" role="group" aria-label="Chọn tác phẩm">
          @foreach ($pieces as $piece)
          <button type="button"
            class="piece-thumb {{ $loop->first ? 'is-active' : '' }}"
            data-index="{{ $loop->index }}"
            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
            aria-label="Xem tác phẩm {{ $loop->iteration }}"
            data-title="{{ $piece['title'] ?? '' }}"
            data-year="{{ $piece['year'] ?? '' }}"
            data-note="{{ $piece['note'] ?? '' }}"
            @if (!empty($piece['image'])) style="background-image: url('{{ $piece['image'] }}');"@endif></button>
          @endforeach
        </div>
      </div>
    </div>
    <div class="piece-stage wow animate__fadeIn" data-wow-duration="1.4s" role="img" aria-label="Hình tác phẩm tiêu biểu">
      @foreach ($pieces as $piece)
      <div class="piece-img {{ $loop->first ? 'is-active' : '' }}" data-index="{{ $loop->index }}"@if (!empty($piece['image'])) style="background-image: url('{{ $piece['image'] }}');"@endif></div>
      @endforeach
    </div>
  </section>
  @endif

  <!-- Đội ngũ -->
  <section class="team" id="muc-4">
    <div class="team-head wow soft-up">
      <h2>{{ languageName(optional($about)->team_title) ?: 'Đội ngũ' }}</h2>
      @if (!empty(optional($about)->team_link))
      <a href="{{ $about->team_link }}">{{ getLanguage('uiLearnMore') }} &gt;</a>
      @endif
    </div>
    @if ($teamMembers->count())
    <div class="about-grid team-grid">
      @foreach ($teamMembers as $member)
      <article class="member wow soft-up" data-wow-delay="{{ ($loop->index % 4) * 0.1 }}s">
        <div class="member-photo" role="img" aria-label="{{ languageName($member->name) ?: ('Thành viên ' . $loop->iteration) }}"@if (!empty($member->image)) style="--img: url('{{ $member->image }}');"@endif></div>
        <h3 class="member-name">{{ languageName($member->name) }}</h3>
        <p class="member-role">{{ languageName($member->position) }}</p>
      </article>
      @endforeach
    </div>
    @endif
  </section>
@endsection
