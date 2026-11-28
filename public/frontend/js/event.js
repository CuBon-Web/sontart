/* event.js: script riêng của trang Sự kiện (cần jQuery và Slick) */
$(function () {
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Slider ảnh: các slide có chiều rộng cố định, lộ một phần slide kế bên
  var $slider = $('#evSlider');
  if ($slider.length && $slider.children().length) {
    $slider.slick({
      variableWidth: true,
      infinite: true,
      slidesToShow: 1,
      slidesToScroll: 1,
      arrows: false,
      dots: false,
      speed: reduce ? 0 : 800,
      cssEase: 'cubic-bezier(.22, .61, .36, 1)',
      accessibility: true
    });
    $('#evPrev').on('click', function () { $slider.slick('slickPrev'); });
    $('#evNext').on('click', function () { $slider.slick('slickNext'); });
  }

  if (typeof Swiper === 'undefined') {
    return;
  }
  document.querySelectorAll('.ev-post-swiper').forEach(function (el) {
    if (!el.querySelector('.swiper-slide')) {
      return;
    }
    new Swiper(el, {
      slidesPerView: 1.35,
      spaceBetween: 16,
      grabCursor: true,
      watchOverflow: true,
      roundLengths: true,
      breakpoints: {
        576: { slidesPerView: 2, spaceBetween: 16 },
        768: { slidesPerView: 3, spaceBetween: 16 },
        992: { slidesPerView: 4, spaceBetween: 16 }
      }
    });
    $(el).on('mouseenter', '.event', function () {
      $(this).addClass('tall');
    }).on('mouseleave', '.event', function () {
      $(this).removeClass('tall');
    });
  });
});
