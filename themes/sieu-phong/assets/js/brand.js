(function () {
  var search = document.querySelector('[data-sp-brand-search]');
  var voltage = document.querySelector('[data-sp-brand-voltage]');
  var power = document.querySelector('[data-sp-brand-power]');
  var flow = document.querySelector('[data-sp-brand-flow]');
  var rows = Array.prototype.slice.call(document.querySelectorAll('[data-sp-brand-row]'));
  var count = document.querySelector('[data-sp-brand-count]');
  var empty = document.querySelector('[data-sp-brand-empty]');

  function rowMatchesFlow(row, flowValue) {
    if (!flowValue) {
      return true;
    }
    if (flowValue.indexOf('m3:') === 0) {
      return (row.getAttribute('data-flow-m3') || '') === flowValue.slice(3);
    }
    if (flowValue.indexOf('lpm:') === 0) {
      return (row.getAttribute('data-flow-lpm') || '') === flowValue.slice(4);
    }
    return true;
  }

  function applyFilter() {
    var query = search ? search.value.trim().toLowerCase() : '';
    var volt = voltage ? voltage.value : '';
    var powerValue = power ? power.value : '';
    var flowValue = flow ? flow.value : '';
    var shown = 0;
    rows.forEach(function (row) {
      var haystack = row.getAttribute('data-search') || '';
      var rowVolt = row.getAttribute('data-voltage') || '';
      var rowPower = row.getAttribute('data-power') || '';
      var match = (!query || haystack.indexOf(query) !== -1) && (!volt || rowVolt === volt) && (!powerValue || rowPower === powerValue) && rowMatchesFlow(row, flowValue);
      row.hidden = !match;
      if (match) {
        shown += 1;
      }
    });
    if (count) {
      count.textContent = shown + ' / ' + rows.length + ' model';
    }
    if (empty) {
      empty.hidden = shown !== 0;
    }
  }

  if (search) {
    search.addEventListener('input', applyFilter);
  }
  if (voltage) {
    voltage.addEventListener('change', applyFilter);
  }
  if (power) {
    power.addEventListener('change', applyFilter);
  }
  if (flow) {
    flow.addEventListener('change', applyFilter);
  }

  var quote = document.getElementById('yeu-cau-bao-gia');
  var brandInput = document.querySelector('.brand-quote-card input[name="thuonghieu"]');
  if (quote && brandInput) {
    brandInput.value = quote.getAttribute('data-sp-brand-name') || '';
  }

  function fillModel(model) {
    var input = document.querySelector('.brand-quote-card input[name="model"]');
    if (!input) {
      return;
    }
    input.value = model;
    input.dispatchEvent(new Event('input', { bubbles: true }));
    input.dispatchEvent(new Event('change', { bubbles: true }));
  }

  document.querySelectorAll('[data-sp-quote-model]').forEach(function (button) {
    button.addEventListener('click', function () {
      var model = button.getAttribute('data-sp-quote-model') || '';
      fillModel(model);
      var section = document.getElementById('yeu-cau-bao-gia');
      if (section) {
        section.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
      var input = document.querySelector('.brand-quote-card input[name="model"]');
      if (input) {
        window.setTimeout(function () {
          input.focus({ preventScroll: true });
        }, 350);
      }
    });
  });

  var toolbar = document.querySelector('.brand-price-toolbar');
  if (toolbar) {
    var syncPriceStick = function () {
      var top = parseFloat(window.getComputedStyle(toolbar).top) || 0;
      document.documentElement.style.setProperty('--sp-price-stick', (top + toolbar.offsetHeight) + 'px');
    };
    syncPriceStick();
    window.addEventListener('resize', syncPriceStick);
  }
})();
