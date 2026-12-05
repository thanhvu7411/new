(function ($) {
  'use strict';

  if (!window.kjsCart) {
    return;
  }

  function applyFragments(fragments) {
    if (!fragments) {
      return;
    }
    Object.keys(fragments).forEach(function (selector) {
      var $target = $(selector);
      if ($target.length) {
        $target.replaceWith(fragments[selector]);
      }
    });
    if (window.lucide && typeof lucide.createIcons === 'function') {
      lucide.createIcons();
    }
  }

  function refreshFragments() {
    if (!kjsCart.wcAjaxUrl) {
      return $.Deferred().resolve().promise();
    }
    var url = kjsCart.wcAjaxUrl.toString().replace('%%endpoint%%', 'get_refreshed_fragments');
    return $.post(url).then(function (data) {
      if (data && data.fragments) {
        applyFragments(data.fragments);
      }
    });
  }

  function updateItem(cartKey, payload) {
    var data = $.extend(
      {
        action: 'kjs_update_cart_item',
        nonce: kjsCart.nonce,
        cart_key: cartKey
      },
      payload || {}
    );
    return $.post(kjsCart.ajaxUrl, data).then(function (res) {
      if (res && res.success && res.data && res.data.fragments) {
        applyFragments(res.data.fragments);
      } else {
        return refreshFragments();
      }
    });
  }

  window.toggleCart = function (open) {
    var drawer = document.getElementById('cart-drawer');
    if (!drawer) {
      return;
    }
    if (open) {
      drawer.classList.remove('hidden');
      document.documentElement.classList.add('kjs-cart-open');
      document.body.classList.add('kjs-modal-open');
      refreshFragments();
    } else {
      drawer.classList.add('hidden');
      document.documentElement.classList.remove('kjs-cart-open');
      document.body.classList.remove('kjs-modal-open');
    }
  };

  window.checkoutOrder = function () {
    window.location.href = kjsCart.checkoutUrl;
  };

  window.completeMobileOrder = function () {
    window.location.href = kjsCart.checkoutUrl;
  };

  // Prevent prototype home.js cart from fighting Woo fragments.
  window.kjsUseWooCart = true;

  // Refresh Woo cart when opening the mobile bottom sheet.
  var _openSheet = window.openSheet;
  window.openSheet = function (id) {
    if (id === 'cart-sheet') {
      refreshFragments();
    }
    if (typeof _openSheet === 'function') {
      return _openSheet(id);
    }
  };

  $(document).on('click', '.kjs-cart-qty', function (e) {
    e.preventDefault();
    var $line = $(this).closest('.kjs-cart-line');
    var key = $line.data('cart-key');
    var delta = parseInt($(this).data('delta'), 10) || 0;
    if (!key || !delta) {
      return;
    }
    $line.addClass('is-loading');
    updateItem(key, { delta: delta }).always(function () {
      $line.removeClass('is-loading');
    });
  });

  $(document).on('click', '.kjs-cart-remove', function (e) {
    e.preventDefault();
    var $line = $(this).closest('.kjs-cart-line');
    var key = $line.data('cart-key');
    if (!key) {
      return;
    }
    $line.addClass('is-loading');
    updateItem(key, { qty: 0 }).always(function () {
      $line.removeClass('is-loading');
    });
  });

  // After Woo AJAX add-to-cart, open the matching panel.
  $(document.body).on('added_to_cart', function (event, fragments) {
    applyFragments(fragments);
    if (window.matchMedia('(max-width: 1023px)').matches) {
      if (typeof window.openSheet === 'function') {
        window.openSheet('cart-sheet');
      }
    } else {
      window.toggleCart(true);
    }
  });

  $(function () {
    // Initial sync in case of cached HTML.
    refreshFragments();
  });
})(jQuery);
