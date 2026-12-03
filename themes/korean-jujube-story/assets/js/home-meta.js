(function ($) {
  'use strict';

  $(function () {
    var $root = $('[data-kjs-home-meta]');
    if (!$root.length) {
      return;
    }

    $root.on('click', '.kjs-home-meta__tab', function () {
      var tab = $(this).data('tab');
      $root.find('.kjs-home-meta__tab').removeClass('is-active');
      $(this).addClass('is-active');
      $root.find('.kjs-home-meta__panel').removeClass('is-active');
      $root.find('.kjs-home-meta__panel[data-panel="' + tab + '"]').addClass('is-active');
    });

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
        $field.find('.kjs-home-meta__preview').html('<img src="' + url + '" alt="">');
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
