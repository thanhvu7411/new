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
        var active = item === button;
        item.classList.toggle('is-active', active);
        item.setAttribute('aria-selected', active ? 'true' : 'false');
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

  var gallery = document.querySelector('.sps-product-media');
  var lightbox = document.querySelector('[data-sps-lightbox]');
  if (!gallery || !lightbox) {
    return;
  }

  var mainButton = gallery.querySelector('[data-sps-open-lightbox]');
  var mainImage = mainButton ? mainButton.querySelector('img') : null;
  var thumbs = gallery.querySelectorAll('.sps-thumb');
  var track = gallery.querySelector('.sps-thumbs-track');
  var viewport = gallery.querySelector('.sps-thumbs-viewport');
  var current = 0;

  function slides() {
    if (thumbs.length) {
      return Array.prototype.map.call(thumbs, function (thumb) {
        return {
          large: thumb.getAttribute('data-large'),
          full: thumb.getAttribute('data-full')
        };
      });
    }
    if (!mainImage) {
      return [];
    }
    return [{ large: mainImage.getAttribute('src'), full: mainImage.getAttribute('data-full') || mainImage.getAttribute('src') }];
  }

  function show(index) {
    var items = slides();
    if (!items.length || !mainImage) {
      return;
    }
    current = (index + items.length) % items.length;
    mainImage.setAttribute('src', items[current].large);
    mainImage.setAttribute('data-full', items[current].full);
    Array.prototype.forEach.call(thumbs, function (thumb, thumbIndex) {
      thumb.classList.toggle('is-active', thumbIndex === current);
    });
    var active = thumbs[current];
    if (active && viewport) {
      var left = active.offsetLeft - (viewport.clientWidth - active.offsetWidth) / 2;
      viewport.scrollTo({ left: Math.max(0, left), behavior: 'smooth' });
    }
    if (!lightbox.hasAttribute('hidden')) {
      lightbox.querySelector('img').setAttribute('src', items[current].full);
    }
  }

  Array.prototype.forEach.call(thumbs, function (thumb, index) {
    thumb.addEventListener('click', function () {
      show(index);
    });
  });

  var prev = gallery.querySelector('.sps-thumbs-prev');
  var next = gallery.querySelector('.sps-thumbs-next');
  if (prev) {
    prev.addEventListener('click', function () {
      show(current - 1);
    });
  }
  if (next) {
    next.addEventListener('click', function () {
      show(current + 1);
    });
  }

  function openLightbox() {
    var items = slides();
    if (!items.length) {
      return;
    }
    lightbox.querySelector('img').setAttribute('src', items[current].full);
    lightbox.querySelector('img').setAttribute('alt', mainImage ? mainImage.getAttribute('alt') : '');
    lightbox.removeAttribute('hidden');
    document.body.classList.add('sps-lightbox-open');
  }

  function closeLightbox() {
    lightbox.setAttribute('hidden', '');
    document.body.classList.remove('sps-lightbox-open');
  }

  if (mainButton) {
    mainButton.addEventListener('click', openLightbox);
  }
  lightbox.querySelector('.sps-lightbox-close').addEventListener('click', closeLightbox);
  lightbox.querySelector('.sps-lightbox-prev').addEventListener('click', function () {
    show(current - 1);
  });
  lightbox.querySelector('.sps-lightbox-next').addEventListener('click', function () {
    show(current + 1);
  });
  lightbox.addEventListener('click', function (event) {
    if (event.target === lightbox) {
      closeLightbox();
    }
  });
  document.addEventListener('keydown', function (event) {
    if (lightbox.hasAttribute('hidden')) {
      return;
    }
    if (event.key === 'Escape') {
      closeLightbox();
    } else if (event.key === 'ArrowLeft') {
      show(current - 1);
    } else if (event.key === 'ArrowRight') {
      show(current + 1);
    }
  });
})();

(function () {
  var slider = document.querySelector('[data-sps-review-slider]');
  if (slider) {
    var slides = slider.querySelectorAll('.review-slide');
    var dots = slider.querySelectorAll('[data-slide]');
    var current = 0;
    function show(index) {
      if (!slides.length) {
        return;
      }
      current = (index + slides.length) % slides.length;
      Array.prototype.forEach.call(slides, function (slide, slideIndex) {
        slide.classList.toggle('is-active', slideIndex === current);
      });
      Array.prototype.forEach.call(dots, function (dot, dotIndex) {
        dot.classList.toggle('on', dotIndex === current);
      });
    }
    Array.prototype.forEach.call(dots, function (dot) {
      dot.addEventListener('click', function () {
        show(parseInt(dot.getAttribute('data-slide'), 10) || 0);
      });
    });
    if (slides.length > 1) {
      setInterval(function () {
        show(current + 1);
      }, 6000);
    }
  }

  var list = document.querySelector('[data-sps-review-list]');
  if (!list || typeof spsReviews === 'undefined') {
    return;
  }
  document.addEventListener('click', function (event) {
    var button = event.target.closest('[data-sps-review-pages] [data-page]');
    if (!button) {
      return;
    }
    var page = button.getAttribute('data-page');
    var body = new FormData();
    body.append('action', 'sps_reviews');
    body.append('nonce', spsReviews.nonce);
    body.append('page', page);
    fetch(spsReviews.ajax, { method: 'POST', body: body, credentials: 'same-origin' })
      .then(function (response) {
        return response.json();
      })
      .then(function (payload) {
        if (!payload || !payload.success) {
          return;
        }
        list.innerHTML = payload.data.html;
        var pager = document.querySelector('[data-sps-review-pages]');
        if (pager) {
          pager.outerHTML = payload.data.pager;
        } else if (payload.data.pager) {
          list.insertAdjacentHTML('afterend', payload.data.pager);
        }
        list.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
  });
})();

(function () {
  var catalog = document.querySelector('[data-sps-catalog]');
  if (!catalog || typeof spsCatalog === 'undefined') {
    return;
  }
  var form = catalog.querySelector('[data-sps-filter]');
  var results = catalog.querySelector('[data-sps-catalog-results]');
  var current = catalog.querySelector('[data-sps-catalog-pages] .current');
  var page = current ? parseInt(current.getAttribute('data-page'), 10) || 1 : 1;

  function selected(name) {
    return Array.prototype.map.call(form.querySelectorAll('input[name="' + name + '"]:checked'), function (input) {
      return input.value;
    });
  }

  function load(nextPage, fallback) {
    page = nextPage || 1;
    var body = new FormData();
    body.append('action', 'sps_catalog');
    body.append('nonce', spsCatalog.nonce);
    body.append('paged', String(page));
    body.append('context', catalog.getAttribute('data-context') || 'shop');
    body.append('term', catalog.getAttribute('data-term') || '');
    body.append('filtered', '1');
    selected('brand[]').forEach(function (slug) {
      body.append('brand[]', slug);
    });
    Array.prototype.forEach.call(form.querySelectorAll('fieldset'), function (fieldset) {
      var input = fieldset.querySelector('input[name^="attr["]');
      if (!input) {
        return;
      }
      var match = input.name.match(/^attr\[([^\]]+)\]/);
      if (!match) {
        return;
      }
      Array.prototype.forEach.call(fieldset.querySelectorAll('input:checked'), function (checked) {
        body.append('attr[' + match[1] + '][]', checked.value);
      });
    });
    var minPrice = form.querySelector('input[name="min_price"]');
    var maxPrice = form.querySelector('input[name="max_price"]');
    if (minPrice && minPrice.value) {
      body.append('min_price', minPrice.value);
    }
    if (maxPrice && maxPrice.value) {
      body.append('max_price', maxPrice.value);
    }
    results.classList.add('is-loading');
    fetch(spsCatalog.ajax, { method: 'POST', body: body, credentials: 'same-origin' })
      .then(function (response) {
        return response.json();
      })
      .then(function (payload) {
        results.classList.remove('is-loading');
        if (!payload || !payload.success) {
          if (fallback) {
            window.location.href = fallback;
          }
          return;
        }
        results.innerHTML = payload.data.html;
        var params = new URLSearchParams();
        selected('brand[]').forEach(function (slug) {
          params.append('brand[]', slug);
        });
        Array.prototype.forEach.call(form.querySelectorAll('input[name^="attr["]:checked'), function (input) {
          params.append(input.name, input.value);
        });
        if (minPrice && minPrice.value) {
          params.set('min_price', minPrice.value);
        }
        if (maxPrice && maxPrice.value) {
          params.set('max_price', maxPrice.value);
        }
        if (page > 1) {
          params.set('paged', String(page));
        }
        var query = params.toString();
        var path = window.location.pathname.replace(/\/page\/\d+\/?$/, '/');
        var next = path + (query ? '?' + query : '');
        window.history.replaceState({}, '', next);
      })
      .catch(function () {
        results.classList.remove('is-loading');
        if (fallback) {
          window.location.href = fallback;
        }
      });
  }

  form.addEventListener('change', function () {
    load(1);
  });
  form.addEventListener('click', function (event) {
    var more = event.target.closest('[data-sps-filter-more]');
    if (!more) {
      return;
    }
    var group = more.closest('[data-sps-filter-choices]');
    if (!group) {
      return;
    }
    var collapsed = group.classList.toggle('is-collapsed');
    Array.prototype.forEach.call(group.querySelectorAll('label'), function (label, index) {
      if (index >= 5) {
        if (collapsed) {
          label.setAttribute('hidden', '');
        } else {
          label.removeAttribute('hidden');
        }
      }
    });
    more.textContent = collapsed ? 'Xem thêm' : 'Thu gọn';
  });
  form.querySelector('[data-sps-filter-reset]').addEventListener('click', function () {
    Array.prototype.forEach.call(form.querySelectorAll('input[type="checkbox"]'), function (input) {
      input.checked = false;
    });
    Array.prototype.forEach.call(form.querySelectorAll('input[name="min_price"], input[name="max_price"]'), function (input) {
      input.value = '';
    });
    load(1);
  });
  catalog.addEventListener('click', function (event) {
    var button = event.target.closest('[data-sps-catalog-pages] [data-page]');
    if (!button) {
      return;
    }
    event.preventDefault();
    load(parseInt(button.getAttribute('data-page'), 10) || 1, button.getAttribute('href') || '');
    results.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
})();

(function () {
  function setupSlider(slider) {
    var viewport = slider.querySelector('.sps-product-slider-viewport');
    var track = slider.querySelector('.sps-product-slider-track');
    var prev = slider.querySelector('.sps-slider-prev');
    var next = slider.querySelector('.sps-slider-next');
    if (!viewport || !track || !prev || !next) {
      return;
    }
    var index = 0;
    function step() {
      var card = track.querySelector('.product');
      if (!card) {
        return 0;
      }
      var styles = window.getComputedStyle(track);
      var gap = parseFloat(styles.columnGap || styles.gap) || 0;
      return card.getBoundingClientRect().width + gap;
    }
    function maxIndex() {
      var distance = step();
      if (!distance) {
        return 0;
      }
      var visible = Math.max(1, Math.round(viewport.getBoundingClientRect().width / distance));
      return Math.max(0, track.querySelectorAll('.product').length - visible);
    }
    function render() {
      var limit = maxIndex();
      if (index > limit) {
        index = limit;
      }
      track.style.transform = 'translateX(' + (-index * step()) + 'px)';
      prev.hidden = limit < 1;
      next.hidden = limit < 1;
      prev.disabled = index <= 0;
      next.disabled = index >= limit;
    }
    prev.addEventListener('click', function () {
      index = Math.max(0, index - 1);
      render();
    });
    next.addEventListener('click', function () {
      index = Math.min(maxIndex(), index + 1);
      render();
    });
    slider.spsRender = render;
    render();
    window.addEventListener('resize', render);
  }

  Array.prototype.forEach.call(document.querySelectorAll('[data-sps-product-slider]'), setupSlider);

  (function () {
    var nodes = document.querySelectorAll('[data-sps-count]');
    if (!nodes.length) {
      return;
    }
    function parseStat(text) {
      var raw = String(text || '').trim();
      var match = raw.match(/^([^0-9]*)([0-9][0-9.,]*)(.*)$/);
      if (!match) {
        return null;
      }
      var numeric = match[2];
      var separator = '';
      if (/\.\d{3}(?:\D|$)/.test(numeric) || /^\d{1,3}(?:\.\d{3})+$/.test(numeric)) {
        separator = '.';
      } else if (/,\d{3}(?:\D|$)/.test(numeric) || /^\d{1,3}(?:,\d{3})+$/.test(numeric)) {
        separator = ',';
      }
      var value = parseInt(numeric.replace(/[.,]/g, ''), 10);
      if (!isFinite(value)) {
        return null;
      }
      return { prefix: match[1], suffix: match[3], value: value, separator: separator, finalText: raw };
    }
    function formatStat(stat, value) {
      var digits = String(value);
      if (stat.separator) {
        digits = digits.replace(/\B(?=(\d{3})+(?!\d))/g, stat.separator);
      }
      return stat.prefix + digits + stat.suffix;
    }
    function run(node) {
      var stat = parseStat(node.getAttribute('data-sps-count-final') || node.textContent);
      if (!stat || node.getAttribute('data-sps-count-done') === '1') {
        return;
      }
      node.setAttribute('data-sps-count-done', '1');
      node.setAttribute('data-sps-count-final', stat.finalText);
      if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        node.textContent = stat.finalText;
        return;
      }
      var start = null;
      var duration = 1400;
      function frame(now) {
        if (start === null) {
          start = now;
        }
        var progress = Math.min(1, (now - start) / duration);
        var eased = 1 - Math.pow(1 - progress, 3);
        node.textContent = progress < 1 ? formatStat(stat, Math.round(stat.value * eased)) : stat.finalText;
        if (progress < 1) {
          window.requestAnimationFrame(frame);
        }
      }
      node.textContent = formatStat(stat, 0);
      window.requestAnimationFrame(frame);
    }
    if (!('IntersectionObserver' in window)) {
      Array.prototype.forEach.call(nodes, run);
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          run(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.4 });
    Array.prototype.forEach.call(nodes, function (node) {
      observer.observe(node);
    });
  })();

  var topBtn = document.querySelector('[data-sps-top]');
  if (topBtn) {
    topBtn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  var catDesc = document.querySelector('[data-sps-cat-desc]');
  if (catDesc) {
    var catBody = catDesc.querySelector('.sps-cat-desc-body');
    var catMore = catDesc.querySelector('[data-sps-cat-desc-more]');
    var fitCatDesc = function () {
      if (!catBody || !catMore || catDesc.classList.contains('is-open')) {
        return;
      }
      var tall = catBody.scrollHeight > 200;
      catDesc.classList.toggle('is-collapsed', tall);
      catMore.hidden = !tall;
      if (!tall) {
        catMore.textContent = 'Xem thêm';
      }
    };
    fitCatDesc();
    window.addEventListener('load', fitCatDesc);
    Array.prototype.forEach.call(catBody ? catBody.querySelectorAll('img') : [], function (img) {
      if (!img.complete) {
        img.addEventListener('load', fitCatDesc);
      }
    });
    if (catMore) {
      catMore.addEventListener('click', function () {
        var open = catDesc.classList.toggle('is-open');
        catDesc.classList.toggle('is-collapsed', !open);
        catMore.textContent = open ? 'Thu gọn' : 'Xem thêm';
      });
    }
  }

  var tabs = document.querySelector('[data-sps-tabs]');
  if (tabs) {
    tabs.addEventListener('click', function () {
      window.setTimeout(function () {
        Array.prototype.forEach.call(document.querySelectorAll('.sps-tab-panel:not([hidden]) [data-sps-product-slider]'), function (slider) {
          if (slider.spsRender) {
            slider.spsRender();
          }
        });
      }, 30);
    });
  }
})();
