/* Quick buy popup — product, quantity, checkout fields, WooCommerce order. */
(function () {
  'use strict';

  if (!window.kjsQuickBuy) {
    return;
  }

  var cfg = window.kjsQuickBuy;
  var root = null;
  var state = {
    productId: 0,
    variationId: 0,
    qty: 1,
    min: 1,
    max: 99,
    unitPrice: 0,
    unitHtml: '',
    wards: [],
    placing: false
  };

  function showThanks() {
    var thanks = $('[data-kjs-quick-buy-thanks]');
    var form = $('[data-kjs-quick-buy-form]');
    var product = $('[data-kjs-quick-buy-product]');
    if (form) {
      form.hidden = true;
    }
    if (product) {
      product.hidden = true;
    }
    if (thanks) {
      thanks.hidden = false;
      thanks.textContent = cfg.i18n.thanks;
    }
    showStatus('');
  }

  function hideThanks() {
    var thanks = $('[data-kjs-quick-buy-thanks]');
    if (thanks) {
      thanks.hidden = true;
    }
  }

  function $(sel, scope) {
    return (scope || root || document).querySelector(sel);
  }

  function post(action, data) {
    var body = new URLSearchParams();
    body.set('action', action);
    body.set('nonce', cfg.nonce);
    Object.keys(data || {}).forEach(function (key) {
      if (data[key] !== undefined && data[key] !== null) {
        body.set(key, String(data[key]));
      }
    });
    return fetch(cfg.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: body.toString()
    }).then(function (res) {
      return res.json().then(function (json) {
        return { ok: res.ok, json: json };
      });
    });
  }

  function setOpen(open) {
    if (!root) {
      return;
    }
    root.hidden = !open;
    document.body.classList.toggle('kjs-modal-open', open);
    document.querySelectorAll('.kjs-float-nav').forEach(function (nav) {
      nav.classList.toggle('is-covered', open);
    });
  }

  function showStatus(message) {
    var el = $('[data-kjs-quick-buy-status]');
    if (!el) {
      return;
    }
    el.hidden = !message;
    el.textContent = message || '';
  }

  function clearErrors() {
    root.querySelectorAll('[data-error-for]').forEach(function (el) {
      el.textContent = '';
    });
    var formError = $('[data-kjs-quick-buy-form-error]');
    if (formError) {
      formError.hidden = true;
      formError.textContent = '';
    }
  }

  function showFieldErrors(fields) {
    Object.keys(fields || {}).forEach(function (key) {
      var el = root.querySelector('[data-error-for="' + key + '"]');
      if (el) {
        el.textContent = fields[key];
      }
    });
  }

  function fillProvinces() {
    var select = root.querySelector('select[name="province"]');
    if (!select || select.options.length > 1) {
      return;
    }
    (cfg.provinces || []).forEach(function (province) {
      var opt = document.createElement('option');
      opt.value = province.code;
      opt.textContent = province.label;
      select.appendChild(opt);
    });
    if (!(cfg.provinces || []).length) {
      select.required = false;
      var ward = root.querySelector('select[name="ward_code"]');
      if (ward) {
        ward.required = false;
      }
    }
  }

  function fillChoices() {
    var shipWrap = $('[data-kjs-quick-buy-shipping-wrap]');
    var shipBox = $('[data-kjs-quick-buy-shipping]');
    var payBox = $('[data-kjs-quick-buy-gateways]');
    if (shipBox && !(shipBox.dataset.ready === '1')) {
      shipBox.innerHTML = '';
      (cfg.shipping || []).forEach(function (method, index) {
        shipBox.appendChild(choice('shipping_method', method.id, method.label, '', index === 0));
      });
      shipBox.dataset.ready = '1';
      if (shipWrap) {
        shipWrap.hidden = !(cfg.shipping || []).length;
      }
    }
    if (payBox && payBox.dataset.ready !== '1') {
      payBox.innerHTML = '';
      (cfg.gateways || []).forEach(function (gateway, index) {
        payBox.appendChild(choice('payment_method', gateway.id, gateway.title, gateway.description, index === 0));
      });
      payBox.dataset.ready = '1';
    }
    var terms = $('[data-kjs-quick-buy-terms]');
    if (terms && cfg.terms && cfg.terms.required) {
      terms.hidden = false;
      var text = $('[data-kjs-quick-buy-terms-text]');
      if (text) {
        text.textContent = cfg.terms.text || '';
      }
    }
  }

  function choice(name, value, title, description, checked) {
    var label = document.createElement('label');
    label.className = 'kjs-quick-buy__choice';
    var input = document.createElement('input');
    input.type = 'radio';
    input.name = name;
    input.value = value;
    input.checked = !!checked;
    var copy = document.createElement('span');
    var strong = document.createElement('strong');
    strong.textContent = title || value;
    copy.appendChild(strong);
    if (description) {
      var desc = document.createElement('span');
      desc.textContent = description;
      copy.appendChild(desc);
    }
    label.appendChild(input);
    label.appendChild(copy);
    return label;
  }

  function clampQty(value) {
    var qty = parseInt(value, 10);
    if (isNaN(qty)) {
      qty = state.min;
    }
    return Math.min(state.max, Math.max(state.min, qty));
  }

  function renderQty() {
    var input = $('[data-kjs-quick-buy-qty-input]');
    if (input) {
      input.value = String(state.qty);
      input.min = String(state.min);
      input.max = String(state.max);
    }
    var line = $('[data-kjs-quick-buy-line]');
    if (line) {
      var total = state.unitPrice * state.qty;
      line.textContent = cfg.i18n.qty + ': ' + state.qty + ' · ' + formatMoney(total);
    }
  }

  function formatMoney(amount) {
    try {
      return new Intl.NumberFormat('vi-VN').format(Math.round(amount)) + 'đ';
    } catch (e) {
      return String(Math.round(amount)) + 'đ';
    }
  }

  function loadWards(province) {
    var select = root.querySelector('select[name="ward_code"]');
    if (!select) {
      return Promise.resolve();
    }
    select.innerHTML = '';
    var placeholder = document.createElement('option');
    placeholder.value = '';
    placeholder.textContent = cfg.i18n.selectWard;
    select.appendChild(placeholder);
    select.disabled = true;
    if (!province) {
      return Promise.resolve();
    }
    return post('kjs_quick_buy_wards', { province: province }).then(function (res) {
      var wards = res.json && res.json.success && res.json.data ? res.json.data.wards || [] : [];
      state.wards = wards;
      wards.forEach(function (ward) {
        var opt = document.createElement('option');
        opt.value = ward.code;
        opt.textContent = (ward.type ? ward.type + ' ' : '') + ward.name;
        opt.dataset.name = ward.name;
        select.appendChild(opt);
      });
      select.disabled = wards.length === 0;
    });
  }

  function openPopup(productId, variationId, qty) {
    root = document.getElementById('kjs-quick-buy');
    if (!root) {
      return;
    }
    fillProvinces();
    fillChoices();
    clearErrors();
    hideThanks();
    state.placing = false;
    showStatus(cfg.i18n.loading);
    $('[data-kjs-quick-buy-product]').hidden = true;
    $('[data-kjs-quick-buy-form]').hidden = true;
    setOpen(true);
    if (window.lucide && typeof lucide.createIcons === 'function') {
      lucide.createIcons();
    }

    post('kjs_quick_buy_product', {
      product_id: productId,
      variation_id: variationId || 0
    }).then(function (res) {
      if (!res.json || !res.json.success) {
        showStatus((res.json && res.json.data && res.json.data.message) || cfg.i18n.loadError);
        return;
      }
      var data = res.json.data;
      state.productId = data.id;
      state.variationId = data.variation_id || 0;
      state.min = data.min || 1;
      state.max = data.max || 99;
      state.qty = clampQty(qty || state.min);
      state.unitPrice = Number(data.price) || 0;
      state.unitHtml = data.price_html || '';
      if (data.gateways && data.gateways.length) {
        cfg.gateways = data.gateways;
        var payBox = $('[data-kjs-quick-buy-gateways]');
        if (payBox) {
          payBox.dataset.ready = '';
        }
        fillChoices();
      }

      var img = $('[data-kjs-quick-buy-image]');
      if (img) {
        img.src = data.image || '';
        img.alt = data.name || '';
      }
      var name = $('[data-kjs-quick-buy-name]');
      if (name) {
        name.textContent = data.name || '';
      }
      var price = $('[data-kjs-quick-buy-price]');
      if (price) {
        price.innerHTML = data.price_html || '';
      }
      showStatus('');
      $('[data-kjs-quick-buy-product]').hidden = false;
      $('[data-kjs-quick-buy-form]').hidden = false;
      renderQty();
      var first = root.querySelector('input[name="last_name"]');
      if (first) {
        first.focus();
      }
    }).catch(function () {
      showStatus(cfg.i18n.loadError);
    });
  }

  function closePopup() {
    setOpen(false);
  }

  function variationFromButton(btn) {
    var form = btn.closest('form.cart, form.variations_form');
    if (!form) {
      return { variationId: 0, qty: 1, blocked: false };
    }
    var qtyInput = form.querySelector('input.qty');
    var qty = qtyInput ? qtyInput.value : 1;
    var variationInput = form.querySelector('input[name="variation_id"]');
    if (form.classList.contains('variations_form')) {
      var variationId = variationInput ? parseInt(variationInput.value, 10) || 0 : 0;
      if (!variationId) {
        return { variationId: 0, qty: qty, blocked: true };
      }
      return { variationId: variationId, qty: qty, blocked: false };
    }
    return { variationId: 0, qty: qty, blocked: false };
  }

  document.addEventListener('click', function (event) {
    var closeBtn = event.target.closest('[data-kjs-quick-buy-close]');
    if (closeBtn) {
      event.preventDefault();
      closePopup();
      return;
    }

    var qtyBtn = event.target.closest('[data-kjs-quick-buy-qty]');
    if (qtyBtn && root && !root.hidden) {
      event.preventDefault();
      var delta = parseInt(qtyBtn.getAttribute('data-kjs-quick-buy-qty'), 10) || 0;
      state.qty = clampQty(state.qty + delta);
      renderQty();
      return;
    }

    var btn = event.target.closest('.kjs-buy-now, .kjs-buy-now-card');
    if (!btn) {
      return;
    }
    event.preventDefault();
    var productId = parseInt(btn.getAttribute('data-product_id'), 10) || 0;
    var picked = variationFromButton(btn);
    if (!productId) {
      var form = btn.closest('form.cart');
      var hidden = form ? form.querySelector('[name="add-to-cart"], [name="product_id"]') : null;
      productId = hidden ? parseInt(hidden.value, 10) || 0 : 0;
    }
    if (picked.blocked) {
      window.alert(cfg.i18n.needVariation);
      return;
    }
    if (!productId) {
      return;
    }
    openPopup(productId, picked.variationId, picked.qty);
  });

  document.addEventListener('change', function (event) {
    if (!root || root.hidden) {
      return;
    }
    if (event.target.matches('select[name="province"]')) {
      loadWards(event.target.value);
    }
    if (event.target.matches('[data-kjs-quick-buy-qty-input]')) {
      state.qty = clampQty(event.target.value);
      renderQty();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && root && !root.hidden) {
      closePopup();
    }
  });

  document.addEventListener('submit', function (event) {
    var form = event.target.closest('[data-kjs-quick-buy-form]');
    if (!form) {
      return;
    }
    event.preventDefault();
    if (state.placing) {
      return;
    }
    clearErrors();

    var wardSelect = form.querySelector('select[name="ward_code"]');
    var wardOption = wardSelect && wardSelect.selectedOptions ? wardSelect.selectedOptions[0] : null;
    var shipping = form.querySelector('input[name="shipping_method"]:checked');
    var payment = form.querySelector('input[name="payment_method"]:checked');
    var terms = form.querySelector('input[name="terms"]');
    var submit = form.querySelector('.kjs-quick-buy__submit');
    state.placing = true;
    if (submit) {
      submit.disabled = true;
      submit.textContent = cfg.i18n.submitting;
    }

    post('kjs_quick_buy_order', {
      product_id: state.productId,
      variation_id: state.variationId,
      quantity: state.qty,
      last_name: form.last_name.value,
      first_name: form.first_name.value,
      phone: form.phone.value,
      email: form.email.value,
      address_1: form.address_1.value,
      address_2: form.address_2.value,
      province: form.province ? form.province.value : '',
      ward_code: wardSelect ? wardSelect.value : '',
      ward_name: wardOption && wardOption.dataset.name ? wardOption.dataset.name : '',
      shipping_method: shipping ? shipping.value : '',
      payment_method: payment ? payment.value : '',
      terms: terms && terms.checked ? '1' : ''
    }).then(function (res) {
      if (res.json && res.json.success && res.json.data && res.json.data.redirect) {
        showThanks();
        window.requestAnimationFrame(function () {
          window.requestAnimationFrame(function () {
            window.location.replace(res.json.data.redirect);
          });
        });
        return;
      }
      var data = res.json && res.json.data ? res.json.data : {};
      if (data.fields) {
        showFieldErrors(data.fields);
      }
      var formError = $('[data-kjs-quick-buy-form-error]');
      if (formError) {
        formError.hidden = false;
        formError.textContent = data.message || cfg.i18n.orderError;
      }
    }).catch(function () {
      var formError = $('[data-kjs-quick-buy-form-error]');
      if (formError) {
        formError.hidden = false;
        formError.textContent = cfg.i18n.orderError;
      }
    }).then(function () {
      if (state.placing && root && $('[data-kjs-quick-buy-thanks]') && !$('[data-kjs-quick-buy-thanks]').hidden) {
        return;
      }
      state.placing = false;
      if (submit) {
        submit.disabled = false;
        submit.textContent = cfg.i18n.submit;
      }
    });
  });
})();
