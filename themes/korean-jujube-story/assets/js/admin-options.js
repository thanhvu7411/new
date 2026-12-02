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

  $(function () {
    if (window.kjsAdminOptions && kjsAdminOptions.justSaved) {
      showToast('Đã lưu cài đặt');
    }
    $('[data-kjs-logo]').each(function () {
      bindLogoField($(this));
    });
  });
})(jQuery);
