(function ($) {
  'use strict';

  function showToast(message) {
    var $toast = $('#kjs-admin-toast');
    if (!$toast.length) {
      $toast = $('<div id="kjs-admin-toast" class="kjs-toast" role="status"></div>').appendTo('body');
    }
    $toast.text(message).addClass('is-visible');
    window.setTimeout(function () {
      $toast.removeClass('is-visible');
    }, 2800);
  }

  function bindLogoField($field) {
    var $id = $field.find('.kjs-logo-id-input');
    var $preview = $field.find('.kjs-logo-preview');
    var $upload = $field.find('.kjs-logo-upload');
    var $remove = $field.find('.kjs-logo-remove');
    var emptyMsg = $preview.data('empty') || 'Chưa chọn logo';
    var frame;

    $upload.on('click', function (e) {
      e.preventDefault();
      if (frame) {
        frame.open();
        return;
      }
      frame = wp.media({
        title: (window.kjsAdminOptions && kjsAdminOptions.chooseLogo) || 'Chọn logo',
        button: { text: (window.kjsAdminOptions && kjsAdminOptions.useLogo) || 'Dùng ảnh này' },
        multiple: false
      });
      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        var url = (attachment.sizes && attachment.sizes.medium)
          ? attachment.sizes.medium.url
          : attachment.url;
        $id.val(attachment.id);
        $preview.html('<img src="' + url + '" alt="">');
        $remove.prop('disabled', false);
      });
      frame.open();
    });

    $remove.on('click', function (e) {
      e.preventDefault();
      $id.val('');
      $preview.html('<span class="kjs-logo-placeholder">' + emptyMsg + '</span>');
      $remove.prop('disabled', true);
    });
  }

  var faIcons = null;
  var faIconsPromise = null;
  var $activePicker = null;

  function loadFaIcons() {
    if (faIcons) {
      return $.Deferred().resolve(faIcons).promise();
    }
    if (faIconsPromise) {
      return faIconsPromise;
    }
    var url = (window.kjsAdminOptions && kjsAdminOptions.iconsUrl) || '';
    if (!url) {
      return $.Deferred().reject().promise();
    }
    faIconsPromise = $.getJSON(url).then(function (list) {
      faIcons = Array.isArray(list) ? list : [];
      return faIcons;
    });
    return faIconsPromise;
  }

  function setPickerValue($picker, name) {
    name = String(name || 'circle').replace(/[^a-z0-9-]/g, '') || 'circle';
    $picker.find('.kjs-fa-picker__input').val(name);
    $picker.find('.kjs-fa-picker__name').text(name);
    $picker.find('.kjs-fa-picker__preview').html('<i class="fa-solid fa-' + name + '" aria-hidden="true"></i>');
  }

  function closeFaModal() {
    var $modal = $('#kjs-fa-modal');
    $modal.attr('hidden', true);
    $('body').removeClass('kjs-fa-modal-open');
    $activePicker = null;
  }

  function renderFaGrid(query) {
    var $grid = $('#kjs-fa-modal-grid');
    var $count = $('#kjs-fa-modal-count');
    var q = String(query || '').trim().toLowerCase();
    var selected = $activePicker ? String($activePicker.find('.kjs-fa-picker__input').val() || '') : '';
    var list = faIcons || [];
    if (q) {
      list = list.filter(function (name) {
        return name.indexOf(q) !== -1;
      });
    }
    $count.text(list.length + ' icon');
    if (!list.length) {
      $grid.html('<p class="kjs-fa-modal__empty">' + ((window.kjsAdminOptions && kjsAdminOptions.noIcons) || 'Không tìm thấy icon.') + '</p>');
      return;
    }
    // Cap DOM nodes for snappy filter; full list still searchable.
    var max = q ? 400 : 240;
    var slice = list.slice(0, max);
    var html = slice.map(function (name) {
      var active = name === selected ? ' is-active' : '';
      return '<button type="button" class="kjs-fa-modal__icon' + active + '" data-icon="' + name + '" title="' + name + '">' +
        '<i class="fa-solid fa-' + name + '" aria-hidden="true"></i>' +
        '<span>' + name + '</span></button>';
    }).join('');
    if (list.length > max) {
      html += '<p class="kjs-fa-modal__more">+' + (list.length - max) + ' — gõ thêm để thu hẹp</p>';
    }
    $grid.html(html);
  }

  function openFaModal($picker) {
    $activePicker = $picker;
    var $modal = $('#kjs-fa-modal');
    var $search = $('#kjs-fa-modal-search');
    $modal.removeAttr('hidden');
    $('body').addClass('kjs-fa-modal-open');
    $search.val('');
    loadFaIcons().done(function () {
      renderFaGrid('');
      $search.trigger('focus');
    }).fail(function () {
      $('#kjs-fa-modal-grid').html('<p class="kjs-fa-modal__empty">Không tải được danh sách icon.</p>');
    });
  }

  function bindFaPickers() {
    var $modal = $('#kjs-fa-modal');
    if (!$modal.length) {
      return;
    }

    $(document).on('click', '.kjs-fa-picker__trigger', function (e) {
      e.preventDefault();
      openFaModal($(this).closest('[data-kjs-fa-picker]'));
    });

    $(document).on('click', '.kjs-fa-picker__clear', function (e) {
      e.preventDefault();
      setPickerValue($(this).closest('[data-kjs-fa-picker]'), 'circle');
    });

    $modal.on('click', '[data-kjs-fa-close]', function (e) {
      e.preventDefault();
      closeFaModal();
    });

    $modal.on('click', '.kjs-fa-modal__icon', function (e) {
      e.preventDefault();
      if (!$activePicker) {
        return;
      }
      setPickerValue($activePicker, $(this).data('icon'));
      closeFaModal();
    });

    $('#kjs-fa-modal-search').on('input', function () {
      renderFaGrid($(this).val());
    }).on('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
      }
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape' && !$modal.is('[hidden]')) {
        closeFaModal();
      }
    });
  }

  $(function () {
    if (window.kjsAdminOptions && kjsAdminOptions.justSaved) {
      showToast('Đã lưu cài đặt');
    }
    $('[data-kjs-logo]').each(function () {
      bindLogoField($(this));
    });
    bindFaPickers();
  });
})(jQuery);
