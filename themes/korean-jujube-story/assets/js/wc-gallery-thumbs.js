/**
 * Product gallery thumbs: 5 square per row, prev/next when more than 5.
 */
(function () {
  'use strict';

  var VISIBLE = 5;
  var GAP = 8;

  function enhance(ol) {
    if (!ol || ol.dataset.kjsThumbs === '1') {
      return;
    }
    var items = Array.prototype.slice.call(ol.querySelectorAll(':scope > li'));
    if (!items.length) {
      return;
    }

    ol.dataset.kjsThumbs = '1';

    var carousel = document.createElement('div');
    carousel.className = 'kjs-thumb-carousel';

    var viewport = document.createElement('div');
    viewport.className = 'kjs-thumb-carousel__viewport';

    var prev = document.createElement('button');
    prev.type = 'button';
    prev.className = 'kjs-thumb-carousel__btn kjs-thumb-carousel__btn--prev';
    prev.setAttribute('aria-label', 'Ảnh trước');
    prev.innerHTML = '<span aria-hidden="true">‹</span>';

    var next = document.createElement('button');
    next.type = 'button';
    next.className = 'kjs-thumb-carousel__btn kjs-thumb-carousel__btn--next';
    next.setAttribute('aria-label', 'Ảnh sau');
    next.innerHTML = '<span aria-hidden="true">›</span>';

    var parent = ol.parentNode;
    parent.insertBefore(carousel, ol);
    carousel.appendChild(prev);
    carousel.appendChild(viewport);
    carousel.appendChild(next);
    viewport.appendChild(ol);

    var start = 0;

    function maxStart() {
      return Math.max(0, items.length - VISIBLE);
    }

    function layout() {
      var vw = viewport.clientWidth;
      if (vw <= 0) {
        return;
      }
      var itemW = (vw - GAP * (VISIBLE - 1)) / VISIBLE;
      items.forEach(function (li) {
        li.style.flex = '0 0 ' + itemW + 'px';
        li.style.width = itemW + 'px';
        li.style.maxWidth = itemW + 'px';
        li.style.margin = '0';
      });

      start = Math.min(start, maxStart());
      ol.style.gap = GAP + 'px';
      ol.style.transform = 'translateX(-' + start * (itemW + GAP) + 'px)';

      var scrollable = items.length > VISIBLE;
      carousel.classList.toggle('is-scrollable', scrollable);
      prev.disabled = !scrollable || start <= 0;
      next.disabled = !scrollable || start >= maxStart();
      prev.setAttribute('aria-hidden', scrollable ? 'false' : 'true');
      next.setAttribute('aria-hidden', scrollable ? 'false' : 'true');
    }

    prev.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (start > 0) {
        start -= 1;
        layout();
      }
    });

    next.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (start < maxStart()) {
        start += 1;
        layout();
      }
    });

    // Keep active thumb in view when FlexSlider changes slides.
    ol.addEventListener('click', function () {
      window.setTimeout(function () {
        var active = ol.querySelector('li img.flex-active, li .flex-active');
        if (!active) {
          return;
        }
        var li = active.closest('li');
        var idx = items.indexOf(li);
        if (idx < 0) {
          return;
        }
        if (idx < start) {
          start = idx;
        } else if (idx >= start + VISIBLE) {
          start = idx - VISIBLE + 1;
        }
        layout();
      }, 0);
    });

    layout();
    window.addEventListener('resize', layout);

    // FlexSlider may reflow after images load.
    items.forEach(function (li) {
      var img = li.querySelector('img');
      if (img && !img.complete) {
        img.addEventListener('load', layout, { once: true });
      }
    });
  }

  function scan(root) {
    var scope = root && root.querySelectorAll ? root : document;
    scope.querySelectorAll('ol.flex-control-thumbs').forEach(enhance);
  }

  function boot() {
    scan(document);

    // WooCommerce builds thumbs after FlexSlider init.
    document.querySelectorAll('.woocommerce-product-gallery').forEach(function (gallery) {
      if (window.jQuery) {
        window.jQuery(gallery).on('wc-product-gallery-after-init', function () {
          scan(gallery);
        });
      }
    });

    var observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (m) {
        m.addedNodes.forEach(function (node) {
          if (!(node instanceof Element)) {
            return;
          }
          if (node.matches && node.matches('ol.flex-control-thumbs')) {
            enhance(node);
          } else if (node.querySelectorAll) {
            node.querySelectorAll('ol.flex-control-thumbs').forEach(enhance);
          }
        });
      });
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
