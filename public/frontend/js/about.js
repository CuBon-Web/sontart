/* about.js: trang Về chúng tôi (jQuery + Swiper) */
$(function () {
  var panelEl = document.querySelector('.about-panel-swiper');
  if (panelEl && typeof Swiper !== 'undefined' && panelEl.querySelector('.swiper-slide')) {
    var panelCount = panelEl.querySelectorAll('.swiper-slide').length;
    new Swiper(panelEl, {
      slidesPerView: 1,
      loop: panelCount > 1,
      grabCursor: panelCount > 1,
      autoplay: panelCount > 1 ? { delay: 4000, disableOnInteraction: false } : false,
      pagination: panelCount > 1 ? {
        el: panelEl.querySelector('.swiper-pagination'),
        clickable: true,
      } : false,
    });
  }

  // Gallery mục tiêu/tầm nhìn
  var galleryEl = document.querySelector('.mission-gallery-swiper');
  if (galleryEl && typeof Swiper !== 'undefined' && galleryEl.querySelector('.swiper-slide')) {
    new Swiper(galleryEl, {
      slidesPerView: 1.2,
      spaceBetween: 14,
      grabCursor: true,
      watchOverflow: true,
      pagination: {
        el: galleryEl.querySelector('.swiper-pagination'),
        clickable: true,
      },
      breakpoints: {
        576: { slidesPerView: 2, spaceBetween: 16 },
        992: { slidesPerView: 3, spaceBetween: 18 },
      },
    });
  }

  // Tác phẩm tiêu biểu: bấm ảnh nhỏ để đổi ảnh lớn và chú thích
  var $thumbs = $('.piece-thumb');
  var $imgs = $('.piece-img');
  var $caption = $('.piece-caption');

  $thumbs.on('click', function () {
    var $t = $(this);
    if ($t.hasClass('is-active')) { return; }

    $thumbs.removeClass('is-active').attr('aria-pressed', 'false');
    $t.addClass('is-active').attr('aria-pressed', 'true');

    $imgs.removeClass('is-active').filter('[data-index="' + $t.data('index') + '"]').addClass('is-active');

    $caption.stop(true).fadeTo(200, 0, function () {
      $('#pieceTitle').text($t.data('title'));
      $('#pieceYear').text($t.data('year'));
      $('#pieceNote').text($t.data('note'));
      $caption.fadeTo(350, 1);
    });
  });
});
