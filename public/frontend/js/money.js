(function () {
  window.formatMoney = function (value) {
    var cfg = window.sontartMoney || { usd: false, rate: 0 };
    var amount = Number(value) || 0;
    if (cfg.usd && Number(cfg.rate) > 0) {
      return (amount / Number(cfg.rate)).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      }) + ' USD';
    }
    return amount.toLocaleString('vi-VN') + '₫';
  };

  window.formatMoneyVnd = function (value) {
    return (Number(value) || 0).toLocaleString('vi-VN') + '₫';
  };
})();
