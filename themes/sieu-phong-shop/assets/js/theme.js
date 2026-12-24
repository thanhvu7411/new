(function () {
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  var searchToggle = document.querySelector('.sps-search-toggle');
  var search = document.querySelector('.sps-search');
  if (searchToggle && search) {
    searchToggle.addEventListener('click', function () {
      var open = search.hasAttribute('hidden');
      if (open) {
        search.removeAttribute('hidden');
      } else {
        search.setAttribute('hidden', '');
      }
      searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (open) {
        var field = search.querySelector('input[type="search"]');
        if (field) {
          field.focus();
        }
      }
    });
  }

  var tabs = document.querySelector('[data-sps-tabs]');
  if (tabs) {
    tabs.addEventListener('click', function (event) {
      var button = event.target.closest('button[data-tab]');
      if (!button) {
        return;
      }
      var id = button.getAttribute('data-tab');
      Array.prototype.forEach.call(tabs.querySelectorAll('button[data-tab]'), function (item) {
        item.classList.toggle('is-active', item === button);
      });
      Array.prototype.forEach.call(document.querySelectorAll('.sps-tab-panel'), function (panel) {
        if (panel.getAttribute('data-panel') === id) {
          panel.removeAttribute('hidden');
        } else {
          panel.setAttribute('hidden', '');
        }
      });
    });
  }
})();
