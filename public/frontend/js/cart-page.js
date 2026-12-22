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
    }).then(function (response) {
      return response.json().then(function (data) {
        return { ok: response.ok, data: data };
      });
    });
  }

  ready(function () {
    var page = document.querySelector('.cart-page');
    var routes = window.cartPageRoutes || {};
    if (!page || !routes.update) return;

    function paintTotals(total) {
      page.querySelectorAll('.js-cart-total').forEach(function (node) {
        node.textContent = money(total);
      });
      var qty = 0;
      page.querySelectorAll('.cart-item').forEach(function (item) {
        qty += Number(item.querySelector('.js-quantity').value) || 0;
      });
      page.querySelectorAll('.js-cart-count-label').forEach(function (node) {
        node.textContent = node.closest('.cart-page-title') ? '(' + qty + ' sản phẩm)' : qty + ' sản phẩm';
      });
    }

    function changeQty(item, next) {
      next = Math.max(1, next);
      var input = item.querySelector('.js-quantity');
      input.value = next;
      var unit = Number(item.dataset.unit) || 0;
      var line = item.querySelector('.js-line-total');
      if (line) line.textContent = money(unit * next);
      var localTotal = 0;
      page.querySelectorAll('.cart-item').forEach(function (row) {
        localTotal += (Number(row.dataset.unit) || 0) * (Number(row.querySelector('.js-quantity').value) || 0);
      });
      paintTotals(localTotal);
      post(routes.update, { id: item.dataset.cartKey, quantity: next }).then(function (result) {
        if (result.ok && result.data.success) paintTotals(result.data.total);
      });
    }

    page.addEventListener('click', function (event) {
      var item = event.target.closest('.cart-item');
      if (event.target.closest('.cart-qty__btn--minus') && item) {
        changeQty(item, (Number(item.querySelector('.js-quantity').value) || 1) - 1);
      }
      if (event.target.closest('.cart-qty__btn--plus') && item) {
        changeQty(item, (Number(item.querySelector('.js-quantity').value) || 1) + 1);
      }
      if (event.target.closest('.cart-item__remove') && item) {
        post(routes.remove, { id: item.dataset.cartKey }).then(function (result) {
          item.remove();
          if (!page.querySelector('.cart-item')) window.location.reload();
          else if (result.ok && result.data.success) paintTotals(result.data.total);
        });
      }
      if (event.target.closest('.js-clearcart')) {
        post(routes.clear, {}).then(function () { window.location.reload(); });
      }
    });
  });
})();
