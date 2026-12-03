/**
 * AJAX pagination for post archives.
 */
(function () {
  'use strict';

  var LOOP = '[data-kjs-post-loop]';
  var loading = false;

  function parseHTML(html) {
    return new DOMParser().parseFromString(html, 'text/html');
  }

  function refreshBehaviors() {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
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
          window.history.pushState({ kjsPostAjax: true }, '', url);
        }
        refreshBehaviors();

        var target = document.querySelector('.kjs-post-archive__loop, .kjs-post-archive');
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
    var link = e.target.closest('.kjs-post-pagination a.page-numbers, .kjs-post-pagination a, nav.pagination a.page-numbers');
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
