/* listnews.js: script riêng của trang danh sách tin (cần jQuery và Bootstrap) */
$(function () {
  var state = {
    q: '',
    cat: String($('#lnList').attr('data-cat') || 'all'),
    year: String($('#lnList').attr('data-year') || 'all')
  };
  var $cards = $('.ln-card');
  var $empty = $('#lnEmpty');

  // Bỏ dấu tiếng Việt và chữ hoa để tìm kiếm không phân biệt dấu
  function fold(s) {
    return String(s).toLowerCase().replace(/đ/g, 'd').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
  }

  function apply() {
    var q = fold(state.q).trim();
    var shown = 0;
    $cards.each(function () {
      var $c = $(this);
      var ok = (!q || fold($c.text()).indexOf(q) !== -1) &&
               (state.cat === 'all' || String($c.attr('data-cat')) === state.cat) &&
               (state.year === 'all' || String($c.attr('data-year')) === state.year);
      $c.prop('hidden', !ok);
      if (ok) { shown++; }
    });
    $empty.prop('hidden', shown > 0);
  }

  // Tìm kiếm: lọc ngay khi gõ
  $('#lnQ').on('input', function () { state.q = $(this).val(); apply(); });
  $('#lnSearch').on('submit', function (e) { e.preventDefault(); apply(); });

  // Bộ lọc dropdown
  $('.ln-filter').on('click', '.dropdown-item', function () {
    var $item = $(this);
    var $filter = $item.closest('.ln-filter');
    var value = String($item.data('value'));

    $filter.find('.dropdown-item').removeClass('active').removeAttr('aria-current');
    $item.addClass('active').attr('aria-current', 'true');
    $filter.find('.ln-filter-label').text(value === 'all' ? $filter.data('default') : $item.text());

    state[$filter.data('filter')] = value;
    apply();
  });

  apply();
});
