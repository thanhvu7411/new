(function ($) {
  'use strict';

  $(function () {
    $(document).on('click', '[data-sp-image-pick]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-sp-image-field]');
      var frame = wp.media({
        title: 'Chọn ảnh',
        button: { text: 'Dùng ảnh này' },
        multiple: false
      });
      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        $field.find('[data-sp-image-id]').val(attachment.id);
        $field.find('[data-sp-image-slug]').val('');
        var url = (attachment.sizes && attachment.sizes.medium) ? attachment.sizes.medium.url : attachment.url;
        $field.find('[data-sp-image-preview]').html('<img src="' + url + '" alt="">');
      });
      frame.open();
    });

    $(document).on('click', '[data-sp-image-clear]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-sp-image-field]');
      $field.find('[data-sp-image-id]').val('0');
      $field.find('[data-sp-image-slug]').val('');
      if ($field.is('[data-sp-image-optional]') || $field.closest('[data-sp-brand-meta]').length) {
        $field.find('[data-sp-image-preview]').empty();
      }
    });
  });
})(jQuery);
