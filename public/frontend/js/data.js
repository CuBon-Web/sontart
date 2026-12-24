/* data.js: lọc danh mục, nhóm và quốc gia trên trang dữ liệu nghệ thuật */
$(function () {
  var state = { cat: 'all', type: 'all', country: 'all' };
  var starSwiper = null;
  var starRoot = document.querySelector('.da-star-swiper');
  if (starRoot && typeof Swiper !== 'undefined' && starRoot.querySelector('.swiper-slide')) {
    starSwiper = new Swiper(starRoot, {
      slidesPerView: 1.15,
      spaceBetween: 16,
      watchOverflow: true,
      a11y: {
        prevSlideMessage: 'Nghệ sĩ trước',
        nextSlideMessage: 'Nghệ sĩ sau',
      },
      navigation: {
        nextEl: '.da-star-next',
        prevEl: '.da-star-prev',
      },
      breakpoints: {
        768: { slidesPerView: 2.25, spaceBetween: 20 },
        1100: { slidesPerView: 3.35, spaceBetween: 24 },
      },
    });
  }

  var latestRoot = document.querySelector('.da-latest-swiper');
  if (latestRoot && typeof Swiper !== 'undefined' && latestRoot.querySelector('.swiper-slide')) {
    new Swiper(latestRoot, {
      slidesPerView: 1.15,
      spaceBetween: 16,
      watchOverflow: true,
      a11y: {
        prevSlideMessage: 'Tác phẩm trước',
        nextSlideMessage: 'Tác phẩm sau',
      },
      navigation: {
        nextEl: '.da-latest-next',
        prevEl: '.da-latest-prev',
      },
      breakpoints: {
        576: { slidesPerView: 2, spaceBetween: 18 },
        768: { slidesPerView: 3, spaceBetween: 20 },
        992: { slidesPerView: 4, spaceBetween: 24 },
      },
    });
  }

  function hasToken(raw, value) {
    if (value === 'all') return true;
    return String(raw || '').split('|').indexOf(value) !== -1;
  }

  function apply() {
    $('.da-block, .da-dark').each(function () {
      var $el = $(this);
      var catOk = state.cat === 'all' || $el.attr('data-cat') === state.cat;
      var countryOk = hasToken($el.attr('data-country'), state.country);
      $el.prop('hidden', !(catOk && countryOk));
    });
    $('.da-row').each(function () {
      var $el = $(this);
      var catOk = state.cat === 'all' || $el.attr('data-cat') === state.cat;
      var typeOk = state.type === 'all' || $el.attr('data-type') === state.type;
      var countryOk = hasToken($el.attr('data-country'), state.country);
      $el.prop('hidden', !(catOk && typeOk && countryOk));
    });
    $('.da-star-swiper .swiper-slide').each(function () {
      var $el = $(this);
      var catOk = state.cat === 'all' || $el.attr('data-cat') === state.cat;
      var typeOk = state.type === 'all' || $el.attr('data-type') === state.type;
      var countryOk = hasToken($el.attr('data-country'), state.country);
      $el.toggleClass('da-star-off', !(catOk && typeOk && countryOk));
    });
    $('.da-stars').each(function () {
      var visible = $(this).find('.swiper-slide').not('.da-star-off').length;
      $(this).prop('hidden', visible === 0);
    });
    if (starSwiper) {
      starSwiper.update();
      starSwiper.slideTo(0, 0);
    }
    $('.da-filter[data-filter="type"] .dropdown-item').each(function () {
      var parent = $(this).attr('data-parent');
      var hide = state.cat !== 'all' && parent && parent !== state.cat;
      $(this).closest('li').prop('hidden', hide);
    });
  }

  $('.da-filter').on('click', '.dropdown-item', function () {
    var $item = $(this);
    var $filter = $item.closest('.da-filter');
    var value = String($item.data('value'));

    $filter.find('.dropdown-item').removeClass('active').removeAttr('aria-current');
    $item.addClass('active').attr('aria-current', 'true');
    $filter.find('.da-filter-label').text($item.text());
    state[$filter.data('filter')] = value;
    if ($filter.data('filter') === 'cat') {
      state.type = 'all';
      var $type = $('.da-filter[data-filter="type"]');
      $type.find('.dropdown-item').removeClass('active');
      $type.find('[data-value="all"]').addClass('active');
      $type.find('.da-filter-label').text('Nhóm');
    }
    apply();
  });
});
