/* collection.js: script riêng của trang Bộ sưu tập (cần jQuery) */
$(function () {
  // Bấm ảnh nhỏ để đổi ảnh lớn bằng hiệu ứng mờ chéo
  var $thumbs = $('.co-thumb');
  var $imgs = $('.co-stage-img');

  $thumbs.on('click', function () {
    var $t = $(this);
    if ($t.hasClass('is-active')) { return; }

    $thumbs.removeClass('is-active').attr('aria-pressed', 'false');
    $t.addClass('is-active').attr('aria-pressed', 'true');
    $imgs.removeClass('is-active').filter('[data-index="' + $t.data('index') + '"]').addClass('is-active');
  });
});
