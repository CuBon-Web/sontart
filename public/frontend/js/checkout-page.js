(function () {
  function ready(fn) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
    else fn();
  }

  function money(value) {
    return window.formatMoney ? window.formatMoney(value) : ((Number(value) || 0).toLocaleString('vi-VN') + '₫');
  }

  function csrf() {
    var token = document.querySelector('meta[name="csrf-token"]');
    return token ? token.getAttribute('content') : '';
  }

  function post(url, body) {
    return fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf(),
      },
      body: JSON.stringify(body || {}),
    }).then(function (response) { return response.json(); });
  }

  ready(function () {
    var root = document.getElementById('checkout-page');
    if (!root || !root.dataset.updateUrl) return;
    var countrySelect = document.getElementById('billingCountry');

    function shippingFee() {
      if (countrySelect && countrySelect.value) {
        var selected = countrySelect.options[countrySelect.selectedIndex];
        if (selected && selected.dataset.fee !== undefined) return Number(selected.dataset.fee) || 0;
      }
      return Number(root.dataset.shippingFee) || 0;
    }

    function shippingZone() {
      if (countrySelect && countrySelect.value) {
        var selected = countrySelect.options[countrySelect.selectedIndex];
        if (selected && selected.dataset.zone) return selected.dataset.zone;
      }
      return root.dataset.shippingZone || '';
    }

    function paint() {
      var subtotal = 0;
      root.querySelectorAll('.single-product').forEach(function (item) {
        var qty = Number(item.querySelector('.js-qty-input').value) || 1;
        var line = (Number(item.dataset.price) || 0) * qty;
        subtotal += line;
        var lineNode = item.querySelector('.js-line-total');
        if (lineNode) lineNode.textContent = money(line);
      });
      var ship = root.querySelector('.single-product') ? shippingFee() : 0;
      var total = subtotal + ship;
      var sub = document.getElementById('checkout-subtotal-display');
      var shipNode = document.getElementById('checkout-shipping-display');
      var zoneNode = document.getElementById('checkout-ship-zone');
      var grand = document.getElementById('checkout-total-display');
      var hidden = document.getElementById('checkout-total-money');
      var shipHidden = document.getElementById('checkout-shipping-method');
      if (sub) sub.textContent = money(subtotal);
      if (shipNode) shipNode.textContent = money(ship);
      if (zoneNode) zoneNode.textContent = shippingZone();
      if (grand) grand.textContent = money(total);
      var vndNote = document.getElementById('checkout-vnd-charge');
      if (vndNote) vndNote.textContent = (vndNote.dataset.label || '') + (window.formatMoneyVnd ? window.formatMoneyVnd(total) : money(total));
      if (hidden) hidden.value = total;
      if (shipHidden) shipHidden.value = ship;
      if (!root.querySelector('.single-product')) window.location.href = root.dataset.cartUrl;
    }

    function setQty(id, next) {
      next = Math.max(1, next);
      var input = root.querySelector('.js-qty-input[data-id="' + id + '"]');
      if (input) input.value = next;
      paint();
      post(root.dataset.updateUrl, { id: id, quantity: next });
    }

    root.addEventListener('click', function (event) {
      var minus = event.target.closest('.js-qty-minus');
      var plus = event.target.closest('.js-qty-plus');
      var remove = event.target.closest('.js-remove-item');
      if (minus) setQty(minus.dataset.id, (Number(root.querySelector('.js-qty-input[data-id="' + minus.dataset.id + '"]').value) || 1) - 1);
      if (plus) setQty(plus.dataset.id, (Number(root.querySelector('.js-qty-input[data-id="' + plus.dataset.id + '"]').value) || 1) + 1);
      if (remove) {
        post(root.dataset.removeUrl, { id: remove.dataset.id }).then(function () {
          var row = document.getElementById('checkout-item-' + remove.dataset.id);
          if (row) row.remove();
          paint();
        });
      }
    });

    if (countrySelect) countrySelect.addEventListener('change', paint);

    root.querySelectorAll('.js-payment-choice').forEach(function (input) {
      input.addEventListener('change', function () {
        var hidden = document.getElementById('checkout-payment-method');
        var button = root.querySelector('.checkout-submit-btn');
        if (hidden) hidden.value = input.value;
        if (button) button.textContent = input.value === 'online' ? 'Thanh toán online' : 'Đặt hàng';
      });
    });
  });
})();
