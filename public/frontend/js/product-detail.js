(function () {
  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  function formatPrice(value) {
    var amount = Number(value) || 0;
    if (amount <= 0) return 'Liên hệ';
    return window.formatMoney ? window.formatMoney(amount) : (amount.toLocaleString('vi-VN') + '₫');
  }

  ready(function () {
    var page = document.querySelector('.product-detail-page');
    if (!page) return;

    var mainEl = page.querySelector('.product-detail-gallery-main');
    var thumbsEl = page.querySelector('.product-detail-gallery-thumbs');
    if (mainEl && window.Swiper && mainEl.querySelectorAll('.swiper-slide').length) {
      var thumbs = null;
      if (thumbsEl) {
        thumbs = new Swiper(thumbsEl, {
          spaceBetween: 8,
          slidesPerView: 4,
          watchSlidesProgress: true,
          slideToClickedSlide: true,
        });
      }
      new Swiper(mainEl, {
        spaceBetween: 0,
        navigation: {
          nextEl: page.querySelector('.product-detail-gallery-next'),
          prevEl: page.querySelector('.product-detail-gallery-prev'),
        },
        thumbs: thumbs ? { swiper: thumbs } : undefined,
      });
    }

    page.querySelectorAll('.product-detail-tabs__nav button').forEach(function (button) {
      button.addEventListener('click', function () {
        var id = button.getAttribute('data-tab');
        page.querySelectorAll('.product-detail-tabs__nav button').forEach(function (item) {
          item.classList.toggle('active', item === button);
        });
        page.querySelectorAll('.product-detail-tabs__panel').forEach(function (panel) {
          panel.classList.toggle('active', panel.id === id);
        });
      });
    });

    var form = document.getElementById('product-purchase-form');
    if (!form) return;

    var qtyInput = form.querySelector('.pd-quantity-input');
    var priceEl = document.getElementById('pd-price-current');
    var oldPriceEl = document.getElementById('pd-price-old');
    var noteEl = form.querySelector('.pd-cart-note');
    var variants = [];
    try {
      variants = JSON.parse(form.dataset.variants || '[]');
    } catch (error) {
      variants = [];
    }
    var originalPrice = Number(form.dataset.originalPrice || 0);
    var salePrice = Number(form.dataset.salePrice || 0);
    var currentPrice = salePrice > 0 ? salePrice : originalPrice;

    function clampQty() {
      var next = parseInt(qtyInput.value, 10);
      if (!next || next < 1) next = 1;
      if (next > 999) next = 999;
      qtyInput.value = next;
      return next;
    }

    var minus = form.querySelector('.pd-qty-minus');
    var plus = form.querySelector('.pd-qty-plus');
    if (minus) {
      minus.addEventListener('click', function () {
        qtyInput.value = Math.max(1, (parseInt(qtyInput.value, 10) || 1) - 1);
      });
    }
    if (plus) {
      plus.addEventListener('click', function () {
        qtyInput.value = Math.min(999, (parseInt(qtyInput.value, 10) || 1) + 1);
      });
    }
    if (qtyInput) qtyInput.addEventListener('change', clampQty);

    function selectedParts() {
      return Array.from(form.querySelectorAll('.pd-variant-group')).map(function (group) {
        var checked = group.querySelector('input:checked');
        var label = group.querySelector('.pd-variant-selected');
        if (label) label.textContent = checked ? checked.value : '';
        return checked ? checked.value : '';
      }).filter(Boolean);
    }

    function syncVariant() {
      var parts = selectedParts();
      if (!parts.length) return;
      var key = parts.join(' - ');
      var match = variants.find(function (item) {
        return String(item.version || '') === key;
      });
      if (!match) return;
      currentPrice = Number(match.price) || 0;
      if (priceEl) priceEl.textContent = formatPrice(currentPrice);
      if (oldPriceEl) {
        if (originalPrice > 0 && currentPrice > 0 && originalPrice > currentPrice) {
          oldPriceEl.textContent = formatPrice(originalPrice);
          oldPriceEl.style.display = '';
        } else {
          oldPriceEl.style.display = 'none';
        }
      }
    }

    form.querySelectorAll('.pd-variant-option input').forEach(function (input) {
      input.addEventListener('change', syncVariant);
    });
    syncVariant();

    function setNote(text) {
      if (!noteEl) return;
      noteEl.hidden = !text;
      noteEl.textContent = text || '';
    }

    function submitCart(goCheckout) {
      var buttons = form.querySelectorAll('.pd-btn');
      buttons.forEach(function (button) { button.disabled = true; });
      setNote('');
      var token = document.querySelector('meta[name="csrf-token"]');
      var parts = selectedParts();
      fetch(form.dataset.addCartUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': token ? token.getAttribute('content') : '',
        },
        body: JSON.stringify({
          product_id: Number(form.dataset.productId),
          quantity: clampQty(),
          price: currentPrice,
          variant: parts.join(' - '),
        }),
      })
        .then(function (response) {
          return response.json().then(function (data) {
            return { ok: response.ok, data: data };
          });
        })
        .then(function (result) {
          if (!result.ok || !result.data.success) {
            setNote((result.data && result.data.message) || 'Không thêm được vào giỏ hàng.');
            return;
          }
          if (goCheckout && result.data.redirect_checkout) {
            window.location.href = result.data.redirect_checkout;
            return;
          }
          setNote(result.data.message || 'Đã thêm vào giỏ hàng');
        })
        .catch(function () {
          setNote('Không thêm được vào giỏ hàng.');
        })
        .finally(function () {
          buttons.forEach(function (button) { button.disabled = false; });
        });
    }

    var cartBtn = form.querySelector('.pd-btn--cart');
    var buyBtn = form.querySelector('.pd-btn--buy');
    if (cartBtn) cartBtn.addEventListener('click', function () { submitCart(false); });
    if (buyBtn) buyBtn.addEventListener('click', function () { submitCart(true); });
  });
})();
