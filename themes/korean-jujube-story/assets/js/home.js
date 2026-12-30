/* Korean Jujube Story — homepage + shared chrome */

(function () {
  'use strict';

  var CAT_ACTIVE_DESKTOP = 'kjs-home-cat-btn cat-btn px-4 py-2 rounded-full text-sm font-semibold bg-burgundy text-white shadow-sm transition-all';
  var CAT_IDLE_DESKTOP = 'kjs-home-cat-btn cat-btn px-4 py-2 rounded-full text-sm font-medium bg-cream text-stone-700 hover:bg-cream-dark border border-champagne/30 transition-all';
  var CAT_ACTIVE_MOBILE = 'kjs-home-cat-btn mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-burgundy text-white';
  var CAT_IDLE_MOBILE = 'kjs-home-cat-btn mcat-btn shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium bg-cream text-stone-700 border border-champagne/30';
  var MODAL_IDS = ['doc-modal', 'b2b-modal', 'video-modal', 'cart-drawer', 'doc-sheet', 'b2b-sheet', 'cart-sheet', 'video-sheet', 'mobile-drawer'];

  function syncModalOpenClass() {
    var open = MODAL_IDS.some(function (id) {
      var el = document.getElementById(id);
      return el && !el.classList.contains('hidden');
    });
    document.body.classList.toggle('kjs-modal-open', open);
  }

  function productMatchesCat(el, category) {
    if (!category || category === 'all') {
      return true;
    }
    if (el.classList.contains('product_cat-' + category)) {
      return true;
    }
    var cats = (el.getAttribute('data-cats') || '').split(/\s+/);
    return cats.indexOf(category) !== -1;
  }

  function filterHomeProducts(category, scopeSelector) {
    var scopes = scopeSelector
      ? [document.querySelector(scopeSelector)].filter(Boolean)
      : Array.prototype.slice.call(document.querySelectorAll('[data-kjs-home-products]'));

    scopes.forEach(function (root) {
      if (!root) return;
      var items = root.querySelectorAll('.kjs-home-product, .kjs-home-product-wrap, li.product');
      if (!items.length) {
        items = root.children;
      }
      Array.prototype.forEach.call(items, function (el) {
        el.style.display = productMatchesCat(el, category) ? '' : 'none';
      });
    });

    if (window.kjs && typeof window.kjs.equalizeProductCardMeta === 'function') {
      window.kjs.equalizeProductCardMeta();
    }
  }

  function setCatButtonStyles(container, category, isMobile) {
    if (!container) return;
    container.querySelectorAll('.kjs-home-cat-btn, .cat-btn, .mcat-btn').forEach(function (btn) {
      var active = btn.getAttribute('data-cat') === category || btn.getAttribute('data-mcat') === category;
      if (isMobile || btn.classList.contains('mcat-btn')) {
        btn.className = active ? CAT_ACTIVE_MOBILE : CAT_IDLE_MOBILE;
      } else {
        btn.className = active ? CAT_ACTIVE_DESKTOP : CAT_IDLE_DESKTOP;
      }
    });
  }

  window.filterProducts = function (category) {
    setCatButtonStyles(document.getElementById('category-tabs') || document.querySelector('[data-kjs-home-filters]'), category, false);
    filterHomeProducts(category, '#product-grid');
  };

  window.filterMobileProducts = function (category) {
    var bar = document.querySelector('#sec-products [data-kjs-home-filters]') || document.querySelector('#sec-products');
    setCatButtonStyles(bar, category, true);
    filterHomeProducts(category, '#mobile-product-list');
    refreshHomeProductSlider('#mobile-product-list');
  };

  function initProductSliders() {
    document.querySelectorAll('[data-kjs-product-slider]').forEach(function (root) {
      var track = root.querySelector('.kjs-product-slider__track, [data-kjs-home-products]');
      if (!track) return;
      var prev = root.querySelector('[data-kjs-slider-prev]');
      var next = root.querySelector('[data-kjs-slider-next]');

      function step() {
        var first = Array.prototype.find.call(track.querySelectorAll('li.product, li.kjs-home-product'), function (el) {
          return el.style.display !== 'none' && el.getBoundingClientRect().width > 0;
        });
        if (!first) return Math.max(240, Math.floor(track.clientWidth * 0.8));
        var style = window.getComputedStyle(track);
        var gap = parseFloat(style.columnGap || style.gap || '16') || 16;
        return first.getBoundingClientRect().width + gap;
      }

      function updateNav() {
        if (!prev && !next) return;
        var max = track.scrollWidth - track.clientWidth - 2;
        if (prev) prev.disabled = track.scrollLeft <= 2;
        if (next) next.disabled = track.scrollLeft >= max;
      }

      if (prev) {
        prev.addEventListener('click', function () {
          track.scrollBy({ left: -step(), behavior: 'smooth' });
        });
      }
      if (next) {
        next.addEventListener('click', function () {
          track.scrollBy({ left: step(), behavior: 'smooth' });
        });
      }
      track.addEventListener('scroll', updateNav, { passive: true });
      window.addEventListener('resize', updateNav);
      root.kjsRefreshSlider = function () {
        track.scrollLeft = 0;
        updateNav();
      };
      updateNav();
    });
  }

  function refreshHomeProductSlider(selector) {
    var track = document.querySelector(selector);
    var root = track ? track.closest('[data-kjs-product-slider]') : null;
    if (root && typeof root.kjsRefreshSlider === 'function') {
      root.kjsRefreshSlider();
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initProductSliders);
  } else {
    initProductSliders();
  }

  window.filterProductsBySearch = function () {};
  window.handleMobileSearch = function (val) {
    var q = String(val || '').toLowerCase().trim();
    var root = document.getElementById('mobile-product-list');
    if (!root) return;
    Array.prototype.forEach.call(root.querySelectorAll('li.product, .kjs-home-product'), function (el) {
      var name = (el.textContent || '').toLowerCase();
      el.style.display = !q || name.indexOf(q) !== -1 ? '' : 'none';
    });
    refreshHomeProductSlider('#mobile-product-list');
    scrollToSection('sec-products');
  };

  // Legacy stubs kept for any inline handlers still referencing mock cart.
  window.addToCart = function () {};
  window.changeQty = function () {};
  window.addMobileCart = function () {};
  window.changeMobileQty = function () {};
  window.updateCartUI = function () {};
  window.updateMobileCart = function () {};

  window.toggleCart = function (open) {
    if (window.kjsUseWooCart && window.kjsCart) {
      return;
    }
    var drawer = document.getElementById('cart-drawer');
    if (!drawer) return;
    drawer.classList.toggle('hidden', !open);
    syncModalOpenClass();
  };

  window.checkoutOrder = function () {
    if (window.kjsCart && window.kjsCart.checkoutUrl) {
      window.location.href = window.kjsCart.checkoutUrl;
    }
  };

  window.completeMobileOrder = function () {
    if (window.kjsCart && window.kjsCart.checkoutUrl) {
      window.location.href = window.kjsCart.checkoutUrl;
      return;
    }
    closeSheet('cart-sheet');
  };

  var docDetails = {
    import: {
      title: 'Hồ Sơ Nhập Khẩu Chính Ngạch (C/O & Tờ Khai Hải Quan)',
      issuer: 'Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI) & Cục Hải quan TP.HCM',
      code: 'CO-KR-2026-88412 / TK-10672948120',
      date: '28/10/2026 — Thông quan ngày 04/11/2026',
      summary: 'Xác nhận lô hàng Táo đỏ sấy khô nguyên trái được trồng, thu hoạch và chế biến 100% tại Hàn Quốc, nhập khẩu trực tiếp bởi Công ty TNHH TM DV 2N VINA theo đường chính ngạch.',
      items: [
        'Nhà xuất khẩu: Boeun Jujube Agricultural Cooperative (Hàn Quốc)',
        'Nhà nhập khẩu: CÔNG TY TNHH TM DV 2N VINA (MST: 0317274151)',
        'Mã HS Code: 0813.40.90 — Trái cây sấy khô chính ngạch',
        'Trạng thái: Đã thông quan & hoàn tất nghĩa vụ thuế nhập khẩu'
      ]
    },
    orchard: {
      title: 'Chứng Nhận Vùng Trồng Boeun & Kiểm Dịch Thực Vật',
      issuer: 'Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA)',
      code: 'PHYTO-KR-26-094821',
      date: '26/10/2026',
      summary: 'Chứng nhận lô nguyên liệu thu hoạch tại vùng trồng Boeun, tỉnh Chungcheongbuk-do đã qua kiểm dịch thực vật nghiêm ngặt, không nhiễm sâu bệnh hại kiểm dịch.',
      items: [
        'Vùng nguyên liệu: Boeun-gun, Chungcheongbuk-do, Republic of Korea',
        'Mùa vụ thu hoạch: Vụ thu năm 2026 (Tháng 10/2026)',
        'Phương pháp bảo quản: Sấy khô tiêu chuẩn xuất khẩu, độ ẩm < 18%',
        'Kiểm dịch cửa khẩu Việt Nam: Đạt yêu cầu nhập khẩu'
      ]
    },
    quality: {
      title: 'Phiếu Kết Quả Kiểm Nghiệm Chất Lượng Sản Phẩm',
      issuer: 'Trung tâm Kỹ thuật Tiêu chuẩn Đo lường Chất lượng (QUATEST 3)',
      code: 'QT26-11092-ATTP',
      date: '06/11/2026',
      summary: 'Kết quả phân tích mẫu ngẫu nhiên từ lô hàng KJS-KR26-09B đáp ứng đầy đủ Quy chuẩn kỹ thuật quốc gia về an toàn thực phẩm đối với nông sản sấy khô.',
      items: [
        'Chỉ tiêu vi sinh vật (Tổng số vi khuẩn hiếu khí, E.coli, Salmonella): Đạt / Không phát hiện',
        'Độc tố vi nấm (Aflatoxin B1, B2, G1, G2): Không phát hiện',
        'Kim loại nặng (Chì, Cadimi, Thủy ngân): Nằm dưới ngưỡng cho phép',
        'Chất bảo quản & đường hóa học: Không sử dụng'
      ]
    },
    traceability: {
      title: 'Chứng nhận GAP',
      issuer: 'Kumgang Certification Co., Ltd. – Công ty TNHH/Cổ phần chứng nhận Kumgang.',
      code: '1000094',
      date: 'Hiệu lực theo mùa vụ thu hoạch 2026',
      summary: 'Chứng nhận Thực hành nông nghiệp tốt (GAP) xác nhận vùng trồng táo đỏ Boeun đáp ứng quy trình canh tác, thu hoạch và bảo quản an toàn.',
      items: [
        'Phạm vi: Vùng nguyên liệu Boeun-gun, Chungcheongbuk-do',
        'Tiêu chuẩn: GAP — quản lý đất, nước, phân bón và nhật ký canh tác',
        'Số chứng nhận: 1000094',
        'Đối chiếu bản gốc tại hồ sơ nhập khẩu 2N VINA'
      ]
    }
  };

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function renderCertDocIssuerBlock(doc) {
    var issuer = (doc && doc.issuer) || '';
    var code = (doc && doc.code) || '';
    if (!issuer && !code) {
      return '';
    }
    var parts = '';
    if (issuer) {
      parts +=
        '<div><div class="text-[11px] uppercase font-bold text-stone-400">Cơ quan / Đơn vị cấp</div>' +
        '<div class="text-sm font-bold text-stone-800">' +
        escapeHtml(issuer) +
        '</div></div>';
    }
    if (code) {
      parts +=
        '<div><div class="text-[11px] uppercase font-bold text-stone-400">Mã hồ sơ</div>' +
        '<div class="text-sm font-mono font-bold text-burgundy">' +
        escapeHtml(code) +
        '</div></div>';
    }
    return (
      '<div class="kjs-cert-doc-head grid grid-cols-1 sm:grid-cols-2 gap-3 pb-3 border-b border-cream-dark text-left">' +
      parts +
      '</div>'
    );
  }

  function renderCertDocImageGallery(doc, images) {
    var html = '';
    if (images.length) {
      html += '<div class="kjs-doc-modal-images">';
      images.forEach(function (img) {
        var src = escapeHtml(img.src || '');
        var alt = escapeHtml(img.alt || doc.title || '');
        html +=
          '<a class="kjs-doc-modal-images__item" href="' +
          src +
          '" target="_blank" rel="noopener noreferrer">' +
          '<img src="' +
          src +
          '" alt="' +
          alt +
          '" loading="eager" decoding="async">' +
          '</a>';
      });
      html += '</div>';
    } else {
      html +=
        '<div class="bg-cream rounded-xl p-4 text-sm text-stone-600 border border-dashed border-champagne">' +
        'Chưa có ảnh chứng nhận. Thêm ảnh trong page editor (Trang chủ / Sản phẩm).' +
        '</div>';
    }
    return html;
  }

  function renderCertDocMetaFooter(doc) {
    var meta = doc && doc.meta ? String(doc.meta) : '';
    var verified =
      '<span class="inline-flex items-center gap-1 text-forest font-bold text-xs shrink-0">' +
      '<i data-lucide="badge-check" class="w-4 h-4"></i> Đã đối chiếu bản gốc tại 2N VINA</span>';
    var metaHtml = meta
      ? '<span class="text-xs text-stone-500 font-medium min-w-0">' + escapeHtml(meta) + '</span>'
      : '<span></span>';
    return (
      '<div class="kjs-cert-doc-footer flex flex-wrap items-center justify-between gap-x-4 gap-y-2">' +
      metaHtml +
      verified +
      '</div>'
    );
  }

  function renderCertDocImages(doc) {
    var images = (doc && doc.images) || [];
    var issuerBlock = renderCertDocIssuerBlock(doc);
    var gallery = renderCertDocImageGallery(doc, images);

    if (issuerBlock) {
      var html =
        '<div class="kjs-cert-doc-card bg-white rounded-2xl p-4 sm:p-5 border-2 border-dashed border-champagne shadow-inner space-y-4">' +
        issuerBlock;
      if (doc.text) {
        html +=
          '<p class="text-sm text-stone-700 leading-relaxed m-0">' + escapeHtml(doc.text) + '</p>';
      }
      html += renderCertDocMetaFooter(doc) + gallery + '</div>';
      return html;
    }

    var html = '';
    if (doc.text) {
      html += '<p class="text-sm text-stone-700 leading-relaxed m-0">' + escapeHtml(doc.text) + '</p>';
    }
    if (doc.meta) {
      html +=
        '<p class="text-xs text-stone-500 m-0"><span class="font-semibold text-burgundy">' +
        escapeHtml(doc.meta) +
        '</span></p>';
    }
    html += gallery;
    return html;
  }

  function renderLegacyDoc(doc) {
    return (
      '<div class="bg-white rounded-2xl p-5 border-2 border-dashed border-champagne space-y-4 shadow-inner">' +
      '<div class="kjs-cert-doc-head grid grid-cols-1 sm:grid-cols-2 gap-3 pb-3 border-b border-cream-dark text-left">' +
      '<div><div class="text-[11px] uppercase font-bold text-stone-400">Cơ quan / Đơn vị cấp</div><div class="text-sm font-bold text-stone-800">' +
      escapeHtml(doc.issuer) +
      '</div></div>' +
      '<div><div class="text-[11px] uppercase font-bold text-stone-400">Mã hồ sơ</div><div class="text-sm font-mono font-bold text-burgundy">' +
      escapeHtml(doc.code) +
      '</div></div></div>' +
      '<p class="text-sm text-stone-700 leading-relaxed">' +
      escapeHtml(doc.summary) +
      '</p>' +
      '<div class="bg-cream rounded-xl p-4 space-y-2"><div class="text-xs font-bold uppercase tracking-wider text-forest">Chi tiết xác minh:</div><ul class="space-y-1.5 text-xs text-stone-700">' +
      (doc.items || [])
        .map(function (i) {
          return (
            '<li class="flex items-start gap-2"><span class="text-burgundy font-bold">✓</span><span>' +
            escapeHtml(i) +
            '</span></li>'
          );
        })
        .join('') +
      '</ul></div>' +
      '<div class="flex items-center justify-between pt-2 text-xs text-stone-500"><span>Ngày hiệu lực: <strong>' +
      escapeHtml(doc.date) +
      '</strong></span><span class="inline-flex items-center gap-1 text-forest font-bold"><i data-lucide="badge-check" class="w-4 h-4"></i> Đã đối chiếu bản gốc tại 2N VINA</span></div></div>'
    );
  }

  window.openDocModal = function (type) {
    var titleEl = document.getElementById('doc-modal-title');
    var bodyEl = document.getElementById('doc-modal-body');
    var modal = document.getElementById('doc-modal');
    // The desktop modal is hidden on mobile; use the mobile certificate sheet there.
    var desktopWrapper = modal && modal.closest('.kjs-desktop');
    if (
      (!modal || (desktopWrapper && window.getComputedStyle(desktopWrapper).display === 'none')) &&
      document.getElementById('doc-sheet')
    ) {
      window.openDocBottomSheet(type);
      return;
    }
    if (!titleEl || !bodyEl || !modal) return;

    var certDocs = window.kjsCertDocs || null;
    if (certDocs && certDocs[type]) {
      var cert = certDocs[type];
      titleEl.textContent = cert.title || 'Hồ sơ chứng nhận';
      bodyEl.innerHTML = renderCertDocImages(cert);
      modal.classList.remove('hidden');
      syncModalOpenClass();
      if (window.lucide && lucide.createIcons) lucide.createIcons();
      return;
    }

    var doc = docDetails[type];
    if (!doc) return;
    titleEl.textContent = doc.title;
    bodyEl.innerHTML = renderLegacyDoc(doc);
    modal.classList.remove('hidden');
    syncModalOpenClass();
    if (window.lucide && lucide.createIcons) lucide.createIcons();
  };

  window.closeDocModal = function () {
    var modal = document.getElementById('doc-modal');
    if (modal) modal.classList.add('hidden');
    syncModalOpenClass();
  };

  function kjsSetB2bCooperationType(title) {
    var val = title || '';
    document.querySelectorAll('input[name="loai_hop_tac"]').forEach(function (el) {
      el.value = val;
    });
  }

  function kjsB2bFormMountEl() {
    return document.querySelector('#b2b-modal .kjs-lamda-form');
  }

  function kjsB2bSheetFormMountEl() {
    return document.getElementById('b2b-sheet-form');
  }

  function kjsCacheB2bDefaultFormHtml() {
    if (window.kjsB2bDefaultFormHtml) {
      return;
    }
    var mount = kjsB2bFormMountEl();
    if (mount) {
      window.kjsB2bDefaultFormHtml = mount.innerHTML;
    }
  }

  function kjsSwapB2bForm(formId) {
    kjsCacheB2bDefaultFormHtml();
    var id = parseInt(formId, 10) || 0;
    var html = '';
    var tplRoot = document.getElementById('kjs-b2b-form-templates');
    if (tplRoot && id > 0) {
      var tpl = tplRoot.querySelector('[data-b2b-form-id="' + id + '"]');
      if (tpl) {
        html = tpl.innerHTML;
      }
    }
    if (!html) {
      html = window.kjsB2bDefaultFormHtml || '';
    }
    var mounts = [kjsB2bFormMountEl(), kjsB2bSheetFormMountEl()];
    mounts.forEach(function (el) {
      if (el) {
        el.innerHTML = html;
      }
    });
  }

  window.kjsOpenB2BContact = function (title, formId) {
    var t = title || '';
    kjsSwapB2bForm(formId);
    var mobileShell = document.querySelector('.kjs-mobile');
    var useSheet = mobileShell && !mobileShell.classList.contains('hidden') && window.matchMedia('(max-width: 1023px)').matches;
    if (useSheet && typeof openB2BSheet === 'function') {
      openB2BSheet(t, formId);
    } else if (typeof openB2BModal === 'function') {
      openB2BModal(t, formId);
    }
  };

  window.openB2BModal = function (title, formId) {
    if (formId) {
      kjsSwapB2bForm(formId);
    }
    var titleEl = document.getElementById('b2b-modal-title');
    var modal = document.getElementById('b2b-modal');
    if (titleEl) titleEl.textContent = title || '';
    kjsSetB2bCooperationType(title);
    if (modal) modal.classList.remove('hidden');
    syncModalOpenClass();
    if (window.lucide && lucide.createIcons) lucide.createIcons();
  };

  window.closeB2BModal = function () {
    var modal = document.getElementById('b2b-modal');
    if (modal) modal.classList.add('hidden');
    syncModalOpenClass();
  };

  window.submitB2BForm = function () {};

  function setVideoPlaceholderVisible(placeholder, visible) {
    if (!placeholder) return;
    placeholder.hidden = !visible;
    placeholder.classList.toggle('hidden', !visible);
  }

  function setVideoFrameVisible(frame, visible) {
    if (!frame) return;
    frame.hidden = !visible;
    frame.classList.toggle('hidden', !visible);
  }

  function normalizeVideoEmbedUrl(embedUrl, frame) {
    var url = (embedUrl || '').trim().replace(/&amp;/g, '&').trim();
    if (!url && frame && frame.getAttribute('data-default-src')) {
      url = (frame.getAttribute('data-default-src') || '').replace(/&amp;/g, '&').trim();
    }
    return url;
  }

  function applyVideoEmbed(frame, placeholder, url) {
    if (!frame) return;
    if (url) {
      frame.src = url;
      setVideoFrameVisible(frame, true);
      setVideoPlaceholderVisible(placeholder, false);
    } else {
      frame.removeAttribute('src');
      setVideoFrameVisible(frame, false);
      setVideoPlaceholderVisible(placeholder, true);
    }
  }

  window.openVideoModal = function (embedUrl) {
    var sheet = document.getElementById('video-sheet');
    var preferSheet =
      sheet &&
      typeof window.matchMedia === 'function' &&
      window.matchMedia('(max-width: 1023px)').matches;

    if (preferSheet) {
      var sheetFrame = document.getElementById('video-sheet-frame');
      var sheetTitle = document.getElementById('video-sheet-title');
      var sheetPlaceholder = document.getElementById('video-sheet-placeholder');
      if (sheetTitle && window.kjsVideoTitle) {
        sheetTitle.textContent = window.kjsVideoTitle;
      }
      applyVideoEmbed(sheetFrame, sheetPlaceholder, normalizeVideoEmbedUrl(embedUrl, sheetFrame));
      openSheet('video-sheet');
      if (window.lucide && lucide.createIcons) lucide.createIcons();
      return;
    }

    var modal = document.getElementById('video-modal');
    var frame = document.getElementById('video-modal-frame');
    var titleEl = document.getElementById('video-modal-title');
    var placeholder = document.getElementById('video-modal-placeholder');
    if (!modal) return;

    if (titleEl && window.kjsVideoTitle) {
      titleEl.textContent = window.kjsVideoTitle;
    }

    applyVideoEmbed(frame, placeholder, normalizeVideoEmbedUrl(embedUrl, frame));
    modal.classList.remove('hidden');
    syncModalOpenClass();
  };

  window.closeVideoModal = function () {
    var modal = document.getElementById('video-modal');
    var frame = document.getElementById('video-modal-frame');
    if (frame) {
      frame.removeAttribute('src');
      setVideoFrameVisible(frame, false);
    }
    setVideoPlaceholderVisible(document.getElementById('video-modal-placeholder'), true);
    if (modal) modal.classList.add('hidden');
    syncModalOpenClass();
  };

  window.openPolicyModal = function (policyName) {
    var titleEl = document.getElementById('doc-modal-title');
    var bodyEl = document.getElementById('doc-modal-body');
    var modal = document.getElementById('doc-modal');
    if (!titleEl || !bodyEl || !modal) return;
    titleEl.textContent = policyName;
    bodyEl.innerHTML =
      '<div class="bg-white rounded-2xl p-5 border border-champagne/40 space-y-3 text-sm text-stone-700 leading-relaxed">' +
      '<p><strong>CÔNG TY TNHH TM DV 2N VINA</strong> cam kết bảo vệ quyền lợi khách hàng khi mua sắm các sản phẩm thương hiệu <strong>Korean Jujube Story</strong>:</p>' +
      '<ul class="list-disc pl-5 space-y-1.5 text-xs sm:text-sm">' +
      '<li>100% sản phẩm giao đến tay khách hàng đều nguyên tem nhãn, đúng mã lô công bố và còn hạn sử dụng dài.</li>' +
      '<li>Hỗ trợ đổi trả miễn phí trong vòng 07 ngày nếu phát hiện lỗi bao bì hoặc chất lượng từ nhà sản xuất.</li>' +
      '<li>Bảo mật tuyệt đối thông tin cá nhân và thông tin đối tác B2B theo quy định pháp luật Việt Nam.</li>' +
      '</ul></div>';
    modal.classList.remove('hidden');
    syncModalOpenClass();
  };

  window.toggleMobileMenu = function () {
    var menu = document.getElementById('mobile-menu');
    if (menu) menu.classList.toggle('hidden');
  };

  function initMobileSubmenus() {
    document.querySelectorAll('.kjs-mobile-nav > li.menu-item-has-children > a').forEach(function (link) {
      if (link.getAttribute('data-kjs-submenu-bound') === '1') return;
      link.setAttribute('data-kjs-submenu-bound', '1');
      link.setAttribute('aria-expanded', 'false');
      link.addEventListener('click', function (e) {
        e.preventDefault();
        var item = link.parentElement;
        if (!item) return;
        var open = !item.classList.contains('is-open');
        item.parentElement.querySelectorAll(':scope > li.is-open').forEach(function (sib) {
          if (sib !== item) {
            sib.classList.remove('is-open');
            var sibLink = sib.querySelector(':scope > a');
            if (sibLink) sibLink.setAttribute('aria-expanded', 'false');
          }
        });
        item.classList.toggle('is-open', open);
        link.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileSubmenus);
  } else {
    initMobileSubmenus();
  }

  window.showToast = function (message) {
    var container = document.getElementById('toast-container');
    if (!container) return;
    var toast = document.createElement('div');
    toast.className =
      'bg-burgundy text-white px-4 py-3 rounded-2xl shadow-xl border border-champagne/50 text-xs sm:text-sm font-medium flex items-center gap-2.5 transform transition-all duration-300 translate-y-2 opacity-0 pointer-events-auto';
    toast.innerHTML =
      '<i data-lucide="check-circle" class="w-4 h-4 text-champagne-light shrink-0"></i><span>' + message + '</span>';
    container.appendChild(toast);
    if (window.lucide && lucide.createIcons) lucide.createIcons();
    requestAnimationFrame(function () {
      toast.classList.remove('translate-y-2', 'opacity-0');
    });
    setTimeout(function () {
      toast.classList.add('opacity-0', 'translate-y-2');
      setTimeout(function () {
        toast.remove();
      }, 300);
    }, 3500);
  };

  var mobileDocs = {
    import: {
      title: 'Giấy CO',
      code: 'CO-KR-2026-88412 / TK-10672948120',
      issuer: 'Phòng Thương mại & Công nghiệp Hàn Quốc (KCCI) & Cục Hải quan TP.HCM',
      desc: 'Chứng nhận xuất xứ C/O Form AK xác nhận 100% táo đỏ trồng & chế biến tại Hàn Quốc, nhập khẩu chính ngạch bởi Công ty TNHH TM DV 2N VINA.'
    },
    orchard: {
      title: 'Giấy Phyto',
      code: 'PHYTO-KR-26-094821',
      issuer: 'Cơ quan Kiểm dịch Động thực vật Hàn Quốc (APQA)',
      desc: 'Giấy chứng nhận kiểm dịch thực vật cho vùng nguyên liệu Boeun, Chungcheongbuk-do, đảm bảo quy chuẩn xuất khẩu quốc tế.'
    },
    quality: {
      title: 'Phiếu Kết Quả Kiểm Nghiệm Chất Lượng Sản Phẩm',
      code: 'QT26-11092-ATTP',
      issuer: 'Trung tâm Kỹ thuật Tiêu chuẩn Đo lường Chất lượng (QUATEST 3)',
      desc: 'Đạt 100% chỉ tiêu vi sinh, không phát hiện độc tố vi nấm Aflatoxin, không dư lượng thuốc BVTV và không chất bảo quản.'
    },
    traceability: {
      title: 'Chứng nhận GAP',
      code: '1000094',
      issuer: 'Kumgang Certification Co., Ltd. – Công ty TNHH/Cổ phần chứng nhận Kumgang.',
      desc: 'Chứng nhận Thực hành nông nghiệp tốt (GAP) cho vùng trồng và quy trình canh tác táo đỏ Boeun.'
    }
  };

  window.openDocBottomSheet = function (key) {
    var titleEl = document.getElementById('doc-sheet-title');
    var contentEl = document.getElementById('doc-sheet-content');
    if (!titleEl || !contentEl) return;

    var certDocs = window.kjsCertDocs || null;
    if (certDocs && certDocs[key]) {
      var cert = certDocs[key];
      titleEl.textContent = cert.title || 'Hồ sơ chứng nhận';
      contentEl.innerHTML = renderCertDocImages(cert);
      openSheet('doc-sheet');
      if (window.lucide && lucide.createIcons) lucide.createIcons();
      return;
    }

    var d = mobileDocs[key];
    if (!d) return;
    titleEl.textContent = d.title;
    contentEl.innerHTML =
      '<div class="bg-white p-4 rounded-2xl border-2 border-dashed border-champagne space-y-2.5">' +
      '<div><span class="text-stone-400 block text-[10px] uppercase font-bold">Mã hồ sơ</span><strong class="text-burgundy font-mono">' +
      escapeHtml(d.code) +
      '</strong></div>' +
      '<div><span class="text-stone-400 block text-[10px] uppercase font-bold">Đơn vị cấp</span><strong class="text-stone-800">' +
      escapeHtml(d.issuer) +
      '</strong></div>' +
      '<p class="text-stone-600 leading-relaxed pt-1 border-t border-cream-dark">' +
      escapeHtml(d.desc) +
      '</p>' +
      '<div class="text-forest font-bold flex items-center gap-1 pt-1"><i data-lucide="badge-check" class="w-4 h-4"></i> Đã đối chiếu bản gốc tại 2N VINA</div></div>';
    openSheet('doc-sheet');
    if (window.lucide && lucide.createIcons) lucide.createIcons();
  };

  window.openB2BSheet = function (title, formId) {
    if (formId) {
      kjsSwapB2bForm(formId);
    }
    var titleEl = document.getElementById('b2b-sheet-title');
    if (titleEl) titleEl.textContent = title || '';
    kjsSetB2bCooperationType(title);
    openSheet('b2b-sheet');
    if (window.lucide && lucide.createIcons) lucide.createIcons();
  };

  document.addEventListener('DOMContentLoaded', kjsCacheB2bDefaultFormHtml);

  window.submitMobileB2B = function () {};

  window.scrollToSection = function (id, btnEl) {
    var target = document.getElementById(id);
    var scrollArea = document.getElementById('mobile-scroll-area');
    if (target && scrollArea) {
      scrollArea.scrollTo({
        top: target.offsetTop - 56,
        behavior: 'smooth'
      });
    }
    if (btnEl) {
      document.querySelectorAll('.bnav-btn').forEach(function (b) {
        b.className = 'bnav-btn flex flex-col items-center justify-center py-1 text-stone-500 hover:text-burgundy';
      });
      btnEl.className = 'bnav-btn flex flex-col items-center justify-center py-1 text-burgundy font-bold';
    }
  };

  window.toggleDrawer = function (open) {
    var drawer = document.getElementById('mobile-drawer');
    if (!drawer) return;
    drawer.classList.toggle('hidden', !open);
    document.querySelectorAll('.kjs-float-nav').forEach(function (nav) {
      nav.classList.toggle('is-covered', !!open);
    });
    syncModalOpenClass();
  };

  window.drawerNav = function (id) {
    toggleDrawer(false);
    scrollToSection(id);
  };

  window.openSheet = function (id) {
    var el = document.getElementById(id);
    if (el) el.classList.remove('hidden');
    syncModalOpenClass();
  };

  window.closeSheet = function (id) {
    var el = document.getElementById(id);
    if (el) el.classList.add('hidden');
    if (id === 'video-sheet') {
      var sheetFrame = document.getElementById('video-sheet-frame');
      if (sheetFrame) {
        sheetFrame.removeAttribute('src');
        setVideoFrameVisible(sheetFrame, false);
      }
      setVideoPlaceholderVisible(document.getElementById('video-sheet-placeholder'), true);
    }
    syncModalOpenClass();
  };

  window.toggleSearchBar = function () {
    var bar = document.getElementById('mobile-search-bar');
    if (!bar) return;
    bar.classList.toggle('hidden');
    if (!bar.classList.contains('hidden')) {
      var input = document.getElementById('mobile-search-input');
      if (input) input.focus();
    }
  };

  window.showMobileToast = function (msg) {
    var box = document.getElementById('mobile-toast');
    if (!box) return;
    var el = document.createElement('div');
    el.className =
      'bg-burgundy text-white px-3.5 py-2 rounded-full shadow-lg border border-champagne/60 text-[11px] font-medium flex items-center gap-1.5 transition-all';
    el.innerHTML =
      '<i data-lucide="check-circle" class="w-3.5 h-3.5 text-champagne-light shrink-0"></i><span>' + msg + '</span>';
    box.innerHTML = '';
    box.appendChild(el);
    if (window.lucide && lucide.createIcons) lucide.createIcons();
    setTimeout(function () {
      el.remove();
    }, 2800);
  };

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-kjs-home-filters]').forEach(function (bar) {
      bar.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-cat], [data-mcat]');
        if (!btn || !bar.contains(btn)) return;
        var cat = btn.getAttribute('data-cat') || btn.getAttribute('data-mcat') || 'all';
        var isMobile = !!btn.closest('#sec-products') || btn.classList.contains('mcat-btn');
        if (isMobile) {
          filterMobileProducts(cat);
        } else {
          filterProducts(cat);
        }
      });
    });

    if (window.lucide && lucide.createIcons) lucide.createIcons();
    if (window.kjs && typeof window.kjs.equalizeProductCardMeta === 'function') {
      window.kjs.equalizeProductCardMeta();
    }
  });
})();
