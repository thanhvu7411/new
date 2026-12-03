/**
 * AJAX pagination for WooCommerce product archives.
 */
(function () {
  'use strict';

  var LOOP = '[data-kjs-shop-loop]';
  var loading = false;

  function parseHTML(html) {
    return new DOMParser().parseFromString(html, 'text/html');
  }

  function refreshBehaviors() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }
    if (window.kjs && typeof window.kjs.equalizeProductCardMeta === 'function') {
      window.kjs.equalizeProductCardMeta();
    }
  }

  function setLoading(on) {
    loading = on;
    document.querySelectorAll(LOOP).forEach(function (el) {
      el.classList.toggle('is-loading', on);
      el.setAttribute('aria-busy', on ? 'true' : 'false');
    });
  }

  function replaceLoops(doc) {
    var nextLoops = doc.querySelectorAll(LOOP);
    var currentLoops = document.querySelectorAll(LOOP);
    if (!nextLoops.length || !currentLoops.length) {
      return false;
    }

    // Same archive markup is rendered in desktop + mobile shells.
    var source = nextLoops[0].innerHTML;
    currentLoops.forEach(function (el) {
      el.innerHTML = source;
    });
    return true;
  }

  function loadPage(url, push) {
    if (loading) {
      return;
    }
    setLoading(true);

    fetch(url, {
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
    })
      .then(function (res) {
        if (!res.ok) {
          throw new Error('HTTP ' + res.status);
        }
        return res.text();
      })
      .then(function (html) {
        var doc = parseHTML(html);
        if (!replaceLoops(doc)) {
          window.location.href = url;
          return;
        }
        if (push) {
          window.history.pushState({ kjsShopAjax: true }, '', url);
        }
        refreshBehaviors();

        var target = document.querySelector('.kjs-shop-archive__loop, .kjs-shop-archive');
        if (target && typeof target.scrollIntoView === 'function') {
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      })
      .catch(function () {
        window.location.href = url;
      })
      .finally(function () {
        setLoading(false);
      });
  }

  function onClick(e) {
    var link = e.target.closest('.woocommerce-pagination a.page-numbers, .woocommerce-pagination a');
    if (!link) {
      return;
    }
    if (!document.querySelector(LOOP)) {
      return;
    }
    if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') {
      return;
    }

    var url = link.href;
    if (!url) {
      return;
    }

    e.preventDefault();
    loadPage(url, true);
  }

  function boot() {
    document.addEventListener('click', onClick);
    window.addEventListener('popstate', function () {
      if (!document.querySelector(LOOP)) {
        return;
      }
      loadPage(window.location.href, false);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
