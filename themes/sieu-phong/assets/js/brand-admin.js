(function () {
  var button = document.querySelector('[data-sp-brand-import]');
  if (!button || !window.spBrandAdmin) {
    return;
  }
  button.addEventListener('click', function () {
    var wrap = button.closest('[data-sp-brand-meta]');
    var input = document.querySelector('[data-sp-brand-xlsx]');
    var status = document.querySelector('[data-sp-brand-import-status]');
    if (!wrap || !input || !input.files || !input.files[0]) {
      if (status) {
        status.textContent = 'Chọn file Excel .xlsx trước khi nhập.';
      }
      return;
    }
    var data = new FormData();
    data.append('action', 'sp_import_brand_prices');
    data.append('nonce', window.spBrandAdmin.nonce);
    data.append('post_id', wrap.getAttribute('data-post-id') || '');
    data.append('file', input.files[0]);
    button.disabled = true;
    if (status) {
      status.textContent = 'Đang nhập...';
    }
    fetch(window.spBrandAdmin.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (response) { return response.json(); })
      .then(function (payload) {
        var message = payload && payload.data && payload.data.message ? payload.data.message : 'Không nhập được file.';
        if (status) {
          status.textContent = message;
        }
        if (payload && payload.success) {
          window.location.reload();
        }
      })
      .catch(function () {
        if (status) {
          status.textContent = 'Không nhập được file.';
        }
      })
      .finally(function () {
        button.disabled = false;
      });
  });
})();
