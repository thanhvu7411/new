(function ($) {
  'use strict';

  function galleryThumbHtml(id, url) {
    return (
      '<figure class="kjs-home-meta__thumb" data-id="' + id + '">' +
        '<img src="' + url + '" alt="">' +
        '<button type="button" class="button-link kjs-home-meta__thumb-remove" data-kjs-gallery-remove aria-label="Xóa ảnh">&times;</button>' +
      '</figure>'
    );
  }

  function syncGalleryIds($field) {
    var ids = [];
    $field.find('.kjs-home-meta__thumb').each(function () {
      var id = parseInt($(this).attr('data-id'), 10);
      if (id > 0) {
        ids.push(id);
      }
    });
    $field.find('[data-kjs-gallery-ids]').val(ids.join(','));
    var $preview = $field.find('[data-kjs-gallery-preview]');
    if (!ids.length && !$preview.find('.kjs-home-meta__ph').length) {
      $preview.html('<span class="kjs-home-meta__ph">Chưa chọn ảnh</span>');
    }
  }

  $(function () {
    var $root = $('[data-kjs-home-meta], [data-kjs-about-meta], [data-kjs-page-header-meta], [data-kjs-contact-meta], [data-kjs-products-page-meta]');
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

    $root.on('click', '[data-kjs-gallery-pick]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-kjs-gallery-field]');
      var frame = wp.media({
        title: 'Chọn ảnh gallery',
        button: { text: 'Thêm vào gallery' },
        multiple: true
      });
      frame.on('select', function () {
        var selection = frame.state().get('selection');
        var $preview = $field.find('[data-kjs-gallery-preview]');
        $preview.find('.kjs-home-meta__ph').remove();
        selection.each(function (attachment) {
          var att = attachment.toJSON();
          var id = att.id;
          if ($preview.find('.kjs-home-meta__thumb[data-id="' + id + '"]').length) {
            return;
          }
          var url = (att.sizes && att.sizes.thumbnail && att.sizes.thumbnail.url) ||
            (att.sizes && att.sizes.medium && att.sizes.medium.url) ||
            att.url;
          $preview.append(galleryThumbHtml(id, url));
        });
        syncGalleryIds($field);
      });
      frame.open();
    });

    $root.on('click', '[data-kjs-gallery-clear]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-kjs-gallery-field]');
      $field.find('[data-kjs-gallery-preview]').html('<span class="kjs-home-meta__ph">Chưa chọn ảnh</span>');
      $field.find('[data-kjs-gallery-ids]').val('');
    });

    $root.on('click', '[data-kjs-gallery-remove]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-kjs-gallery-field]');
      $(this).closest('.kjs-home-meta__thumb').remove();
      syncGalleryIds($field);
    });
  });
})(jQuery);
