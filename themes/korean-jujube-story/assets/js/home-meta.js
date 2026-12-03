(function ($) {
  'use strict';

  $(function () {
    var $root = $('[data-kjs-home-meta]');
    if (!$root.length) {
      return;
    }

    $root.on('click', '[data-kjs-image-pick]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-kjs-image-field]');
      var frame = wp.media({
        title: 'Chọn ảnh',
        button: { text: 'Dùng ảnh này' },
        multiple: false
      });
      frame.on('select', function () {
        var att = frame.state().get('selection').first().toJSON();
        var url = (att.sizes && att.sizes.medium && att.sizes.medium.url) || att.url;
        $field.find('[data-kjs-image-id]').val(att.id);
        $field.find('.kjs-home-meta__preview').html('<img src="' + url + '" alt="" style="max-width:120px;height:auto">');
      });
      frame.open();
    });

    $root.on('click', '[data-kjs-image-clear]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-kjs-image-field]');
      $field.find('[data-kjs-image-id]').val('0');
      $field.find('.kjs-home-meta__preview').empty();
    });
  });
})(jQuery);
