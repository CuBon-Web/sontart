(function () {
  function ready(fn) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
    else fn();
  }

  function money(value) {
    return (Number(value) || 0).toLocaleString('vi-VN') + '₫';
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
    var shipping = Number(root.dataset.shippingFee) || 0;

    function paint() {
      var subtotal = 0;
      root.querySelectorAll('.single-product').forEach(function (item) {
        var qty = Number(item.querySelector('.js-qty-input').value) || 1;
        var line = (Number(item.dataset.price) || 0) * qty;
        subtotal += line;
        var lineNode = item.querySelector('.js-line-total');
        if (lineNode) lineNode.textContent = money(line);
      });
      var total = subtotal + (root.querySelector('.single-product') ? shipping : 0);
      var sub = document.getElementById('checkout-subtotal-display');
      var grand = document.getElementById('checkout-total-display');
      var hidden = document.getElementById('checkout-total-money');
      if (sub) sub.textContent = money(subtotal);
      if (grand) grand.textContent = money(total);
      if (hidden) hidden.value = total;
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
