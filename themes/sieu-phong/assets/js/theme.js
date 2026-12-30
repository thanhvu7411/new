(function () {
  var toggle = document.querySelector('.menu-toggle');
  var nav = document.querySelector('.nav');
  if (!toggle || !nav) {
    return;
  }

  var mobileMenu = window.matchMedia('(max-width: 820px)');

  function parentItems() {
    return nav.querySelectorAll('.menu-item-has-children');
  }

  function setSubmenuOpen(item, open) {
    item.classList.toggle('is-submenu-open', open);
    var link = item.querySelector(':scope > a');
    if (link) {
      link.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
  }

  function closeAllSubmenus() {
    parentItems().forEach(function (item) {
      setSubmenuOpen(item, false);
    });
  }

  parentItems().forEach(function (item) {
    var link = item.querySelector(':scope > a');
    if (!link) {
      return;
    }
    link.setAttribute('aria-expanded', 'false');
    link.addEventListener('click', function (event) {
      if (!mobileMenu.matches) {
        return;
      }
      event.preventDefault();
      var willOpen = !item.classList.contains('is-submenu-open');
      parentItems().forEach(function (other) {
        if (other !== item) {
          setSubmenuOpen(other, false);
        }
      });
      setSubmenuOpen(item, willOpen);
    });
  });

  toggle.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (!open) {
      closeAllSubmenus();
    }
  });

  function syncDesktopSubmenus() {
    if (!mobileMenu.matches) {
      closeAllSubmenus();
    }
  }

  if (typeof mobileMenu.addEventListener === 'function') {
    mobileMenu.addEventListener('change', syncDesktopSubmenus);
  } else if (typeof mobileMenu.addListener === 'function') {
    mobileMenu.addListener(syncDesktopSubmenus);
  }
})();

(function () {
  var nodes = document.querySelectorAll('[data-count]');
  if (!nodes.length) {
    return;
  }

  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function parseCount(text) {
    var match = String(text).trim().match(/^([^0-9]*)(\d+)(.*)$/);
    if (!match) {
      return null;
    }
    return {
      prefix: match[1],
      target: parseInt(match[2], 10),
      suffix: match[3],
      finalText: String(text).trim()
    };
  }

  function render(el, parsed, value) {
    el.textContent = parsed.prefix + String(value) + parsed.suffix;
  }

  function animate(el, parsed) {
    var duration = 1600;
    var start = null;
    function frame(now) {
      if (start === null) {
        start = now;
      }
      var t = Math.min(1, (now - start) / duration);
      var eased = 1 - Math.pow(1 - t, 3);
      var value = Math.round(parsed.target * eased);
      if (t < 1) {
        render(el, parsed, value);
        window.requestAnimationFrame(frame);
      } else {
        el.textContent = parsed.finalText;
      }
    }
    window.requestAnimationFrame(frame);
  }

  var items = [];
  nodes.forEach(function (el) {
    var parsed = parseCount(el.textContent);
    if (!parsed) {
      return;
    }
    el.style.minWidth = el.getBoundingClientRect().width + 'px';
    items.push({ el: el, parsed: parsed, done: false });
    if (!reduce) {
      render(el, parsed, 0);
    }
  });

  if (reduce || !items.length) {
    return;
  }

  function startVisible() {
    items.forEach(function (item) {
      if (item.done) {
        return;
      }
      var rect = item.el.getBoundingClientRect();
      if (rect.top < window.innerHeight * 0.9 && rect.bottom > 0) {
        item.done = true;
        animate(item.el, item.parsed);
      }
    });
  }

  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) {
          return;
        }
        items.forEach(function (item) {
          if (item.el === entry.target && !item.done) {
            item.done = true;
            animate(item.el, item.parsed);
          }
        });
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.4 });
    items.forEach(function (item) {
      observer.observe(item.el);
    });
  } else {
    startVisible();
    window.addEventListener('scroll', startVisible, { passive: true });
  }
})();

(function () {
  var slider = document.querySelector('[data-news-slider]');
  if (!slider) {
    return;
  }
  var track = slider.querySelector('.news-slider-track');
  var cards = track ? track.querySelectorAll('.news-card') : [];
  var prev = slider.querySelector('.news-slider-prev');
  var next = slider.querySelector('.news-slider-next');
  if (!track || !cards.length || !prev || !next) {
    return;
  }
  var page = 0;

  function perView() {
    return window.matchMedia('(max-width: 820px)').matches ? 1 : 3;
  }

  function pageCount() {
    return Math.max(1, Math.ceil(cards.length / perView()));
  }

  function render() {
    var pages = pageCount();
    if (page > pages - 1) {
      page = pages - 1;
    }
    if (page < 0) {
      page = 0;
    }
    var card = cards[0];
    var gap = parseFloat(window.getComputedStyle(track).columnGap || window.getComputedStyle(track).gap || '0') || 0;
    var step = (card.getBoundingClientRect().width + gap) * perView();
    track.style.transform = 'translateX(' + (-page * step) + 'px)';
    prev.disabled = page === 0;
    next.disabled = page >= pages - 1;
  }

  prev.addEventListener('click', function () {
    page -= 1;
    render();
  });
  next.addEventListener('click', function () {
    page += 1;
    render();
  });
  window.addEventListener('resize', render);
  render();
})();

(function () {
  var gallery = document.querySelector('[data-sp-gallery]');
  if (!gallery) {
    return;
  }
  var items = Array.prototype.slice.call(gallery.querySelectorAll('[data-sp-gallery-open]'));
  var lightbox = gallery.querySelector('[data-sp-lightbox]');
  var image = gallery.querySelector('[data-sp-lightbox-image]');
  var closeBtn = gallery.querySelector('[data-sp-lightbox-close]');
  var prevBtn = gallery.querySelector('[data-sp-lightbox-prev]');
  var nextBtn = gallery.querySelector('[data-sp-lightbox-next]');
  if (!items.length || !lightbox || !image || !closeBtn) {
    return;
  }
  var index = 0;
  var lastFocus = null;

  function show(nextIndex) {
    index = (nextIndex + items.length) % items.length;
    var item = items[index];
    image.src = item.getAttribute('data-full') || '';
    image.alt = item.getAttribute('data-alt') || '';
    var many = items.length > 1;
    if (prevBtn) {
      prevBtn.hidden = !many;
    }
    if (nextBtn) {
      nextBtn.hidden = !many;
    }
  }

  function open(nextIndex) {
    lastFocus = document.activeElement;
    show(nextIndex);
    lightbox.hidden = false;
    document.body.style.overflow = 'hidden';
    closeBtn.focus();
  }

  function close() {
    lightbox.hidden = true;
    document.body.style.overflow = '';
    image.src = '';
    if (lastFocus && lastFocus.focus) {
      lastFocus.focus();
    }
  }

  items.forEach(function (item, itemIndex) {
    item.addEventListener('click', function () {
      open(itemIndex);
    });
  });
  closeBtn.addEventListener('click', close);
  if (prevBtn) {
    prevBtn.addEventListener('click', function () {
      show(index - 1);
    });
  }
  if (nextBtn) {
    nextBtn.addEventListener('click', function () {
      show(index + 1);
    });
  }
  lightbox.addEventListener('click', function (event) {
    if (event.target === lightbox) {
      close();
    }
  });
  document.addEventListener('keydown', function (event) {
    if (lightbox.hidden) {
      return;
    }
    if (event.key === 'Escape') {
      close();
    } else if (event.key === 'ArrowLeft') {
      show(index - 1);
    } else if (event.key === 'ArrowRight') {
      show(index + 1);
    }
  });
})();

(function () {
  var margin = 16;

  function clampExpandedToc() {
    var nav = document.querySelector('.lamda-extra-toc--floating.lamda-extra-toc--expanded');
    if (!nav) {
      return;
    }
    var height = nav.offsetHeight;
    var top = parseFloat(nav.style.top);
    if (isNaN(top)) {
      top = nav.getBoundingClientRect().top;
    }
    var maxTop = window.innerHeight - height - margin;
    if (top > maxTop) {
      top = maxTop;
    }
    if (top < margin) {
      top = margin;
    }
    nav.style.top = top + 'px';
  }

  function scheduleClamp() {
    window.requestAnimationFrame(function () {
      clampExpandedToc();
      window.requestAnimationFrame(clampExpandedToc);
    });
  }

  document.addEventListener('click', scheduleClamp);
  document.addEventListener('keydown', scheduleClamp);
  window.addEventListener('scroll', scheduleClamp, { passive: true });
  window.addEventListener('resize', scheduleClamp);
  window.addEventListener('load', scheduleClamp);
})();
