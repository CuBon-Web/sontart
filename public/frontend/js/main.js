/* main.js: script dùng chung cho mọi trang (cần jQuery, Bootstrap, WOW.js) */
$(function () {
    // WOW.js: hiện dần khi cuộn tới (bỏ qua nếu người dùng chọn giảm chuyển động)
    if (window.WOW && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      new WOW({ animateClass: 'animate__animated', offset: 60, mobile: true, live: false }).init();
    }

    // Cuộn mượt tới section
    $('a[href^="#"]').not('[href="#"]').on('click', function (e) {
      var $target = $($(this).attr('href'));
      if ($target.length) {
        e.preventDefault();
        $('html, body').animate({ scrollTop: $target.offset().top }, 500);
        var drawer = bootstrap.Offcanvas.getInstance(document.getElementById('mainNav'));
        if (drawer) { drawer.hide(); }
      }
    });

    // Link "#" giữ nguyên vị trí trang
    $('a[href="#"]').on('click', function (e) { e.preventDefault(); });

    // FAQ accordion (footer)
    $(document).on('click', '.faq-list .faq-trigger', function () {
      var $item = $(this).closest('.faq-item');
      var willOpen = !$item.hasClass('is-open');
      $item.siblings('.faq-item.is-open').removeClass('is-open')
        .find('.faq-trigger').attr('aria-expanded', 'false');
      $item.toggleClass('is-open', willOpen);
      $(this).attr('aria-expanded', String(willOpen));
    });
});
