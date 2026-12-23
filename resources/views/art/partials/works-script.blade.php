<script>
  (function () {
    document.querySelectorAll('.ad-works-swiper').forEach(function (el) {
      if (typeof Swiper === 'undefined' || !el.querySelector('.swiper-slide')) return;
      var root = el.parentElement;
      new Swiper(el, {
        slidesPerView: 1.15,
        spaceBetween: 16,
        watchOverflow: true,
        navigation: {
          prevEl: root.querySelector('.ad-works-prev'),
          nextEl: root.querySelector('.ad-works-next'),
        },
        breakpoints: {
          576: { slidesPerView: 2, spaceBetween: 18 },
          768: { slidesPerView: 3, spaceBetween: 20 },
          992: { slidesPerView: 4, spaceBetween: 24 },
        },
      });
    });
    document.querySelectorAll('.ad-posts-swiper').forEach(function (el) {
      if (typeof Swiper === 'undefined' || !el.querySelector('.swiper-slide')) return;
      var root = el.parentElement;
      new Swiper(el, {
        slidesPerView: 1.15,
        spaceBetween: 16,
        watchOverflow: true,
        navigation: {
          prevEl: root.querySelector('.ad-posts-prev'),
          nextEl: root.querySelector('.ad-posts-next'),
        },
        breakpoints: {
          576: { slidesPerView: 2, spaceBetween: 18 },
          768: { slidesPerView: 2, spaceBetween: 20 },
          992: { slidesPerView: 3, spaceBetween: 24 },
        },
      });
    });
  })();
</script>
