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

  $(function () {
    if (window.kjsAdminOptions && kjsAdminOptions.justSaved) {
      showToast('Đã lưu cài đặt giao diện');
    }

    var frame;
    $('#kjs-logo-upload').on('click', function (e) {
      e.preventDefault();
      if (frame) {
        frame.open();
        return;
      }
      frame = wp.media({
        title: (kjsAdminOptions && kjsAdminOptions.chooseLogo) || 'Chọn logo',
        button: { text: (kjsAdminOptions && kjsAdminOptions.useLogo) || 'Dùng ảnh này' },
        multiple: false
      });
      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        var url = (attachment.sizes && attachment.sizes.medium)
          ? attachment.sizes.medium.url
          : attachment.url;
        $('#kjs-logo-id').val(attachment.id);
        $('#kjs-logo-preview').html('<img src="' + url + '" alt="">');
        $('#kjs-logo-remove').prop('disabled', false);
      });
      frame.open();
    });

    $('#kjs-logo-remove').on('click', function (e) {
      e.preventDefault();
      $('#kjs-logo-id').val('');
      $('#kjs-logo-preview').html(
        '<span class="kjs-logo-placeholder">Chưa chọn logo — header dùng biểu tượng mặc định</span>'
      );
      $(this).prop('disabled', true);
    });
  });
})(jQuery);
