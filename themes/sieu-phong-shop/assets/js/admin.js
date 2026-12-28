(function ($) {
  'use strict';

  $(function () {
    $(document).on('click', '[data-sps-file-pick]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-sps-file-field]');
      var frame = wp.media({
        title: 'Chọn catalogue',
        button: { text: 'Dùng file này' },
        multiple: false
      });
      frame.on('select', function () {
        var attachment = frame.state().get('selection').first().toJSON();
        $field.find('[data-sps-file-id]').val(attachment.id);
        $field.find('[data-sps-file-name]').text(attachment.filename || attachment.title || 'Đã chọn file');
      });
      frame.open();
    });

    $(document).on('click', '[data-sps-file-clear]', function (e) {
      e.preventDefault();
      var $field = $(this).closest('[data-sps-file-field]');
      $field.find('[data-sps-file-id]').val('');
      $field.find('[data-sps-file-name]').text('Chưa chọn file');
    });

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

    function pageTemplate() {
      var $select = $('#page_template');
      if ($select.length) {
        return String($select.val() || '');
      }
      var $block = $('.editor-page-attributes__template select, select[id*="page-template"]');
      if ($block.length) {
        return String($block.val() || '');
      }
      return null;
    }

    function syncContentBoxes(openMatch) {
      if (!$('body').hasClass('post-type-page')) {
        return;
      }
      var template = pageTemplate();
      if (template === null) {
        if ($('#page_template, .editor-page-attributes__template select, select[id*="page-template"]').length) {
          return;
        }
        template = '';
        if (document.body.classList.contains('sps-edit-home')) {
          template = 'page-templates/homepage.php';
        } else if (document.body.classList.contains('sps-edit-reviews')) {
          template = 'page-templates/reviews.php';
        } else if (document.body.classList.contains('sps-edit-about')) {
          template = 'page-templates/about.php';
        } else if (document.body.classList.contains('sps-edit-contact')) {
          template = 'page-templates/contact.php';
        }
      }
      var body = document.body;
      body.classList.remove('sps-edit-home', 'sps-edit-reviews', 'sps-edit-about', 'sps-edit-contact');
      if (template === 'page-templates/homepage.php') {
        body.classList.add('sps-edit-home');
      } else if (template === 'page-templates/reviews.php') {
        body.classList.add('sps-edit-reviews');
      } else if (template === 'page-templates/about.php') {
        body.classList.add('sps-edit-about');
      } else if (template === 'page-templates/contact.php') {
        body.classList.add('sps-edit-contact');
      }
      var visible = {
        'sps-homepage': template === 'page-templates/homepage.php',
        'sps-reviews': template === 'page-templates/homepage.php' || template === 'page-templates/reviews.php',
        'sps-about': template === 'page-templates/about.php',
        'sps-contact': template === 'page-templates/contact.php'
      };
      Object.keys(visible).forEach(function (id) {
        var $box = $('#' + id);
        var on = visible[id];
        var $check = $('#' + id + '-hide');
        $box.toggleClass('sps-box-off', !on);
        $check.closest('label').toggle(on);
        if (on) {
          $box.removeClass('hide-if-js closed');
          $check.prop('checked', true);
          if (openMatch) {
            $box.removeClass('closed');
          }
        }
      });
    }

    if ($('body').hasClass('post-type-page')) {
      syncContentBoxes(true);
      window.setTimeout(function () { syncContentBoxes(true); }, 400);
      $(document).on('change', '#page_template, .editor-page-attributes__template select, select[id*="page-template"]', function () {
        syncContentBoxes(true);
      });
    }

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
