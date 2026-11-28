/* home.js: script riêng của Trang chủ (banner slider, cần jQuery và Slick) */
$(function () {
    // Banner slider (Slick): chuyển mờ chéo, zoom nền chậm, chữ trượt lên, thanh tiến trình
    var $track = $('#heroTrack');
    if (!$track.length || !$track.children('.slide').length) { return; }

    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var slideCount = $track.children('.slide').length;
    var playing = !reduce && slideCount > 1;
    var $bar = $('#sliderBar'), $cur = $('#sliderCur'), $toggle = $('#heroToggle');
    function restartBar() {
      if (!$bar.length) { return; }
      $bar.removeClass('run');
      void $bar[0].offsetWidth;
      if (playing) { $bar.addClass('run'); }
    }
    function syncToggle() {
      if (!$toggle.length) { return; }
      $toggle.toggleClass('is-paused', !playing)
             .attr('aria-pressed', String(!playing))
             .attr('aria-label', playing ? 'Tạm dừng slide' : 'Phát slide');
    }
    $track
      .on('init', function () { restartBar(); syncToggle(); })
      .on('beforeChange', function (e, slick, cur, next) {
        if ($cur.length) { $cur.text(('0' + (next + 1)).slice(-2)); }
        restartBar();
      })
      .slick({
        fade: true, speed: 1400, cssEase: 'cubic-bezier(.4, 0, .2, 1)',
        autoplay: playing, autoplaySpeed: 6500, pauseOnHover: false, pauseOnFocus: false,
        arrows: false, dots: false, accessibility: true,
        draggable: slideCount > 1, swipe: slideCount > 1
      });
    $('#heroPrev').on('click', function () { $track.slick('slickPrev'); });
    $('#heroNext').on('click', function () { $track.slick('slickNext'); });
    $toggle.on('click', function () {
      playing = !playing;
      $track.slick(playing ? 'slickPlay' : 'slickPause');
      syncToggle();
      restartBar();
    });
});
