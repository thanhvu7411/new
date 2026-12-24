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

    function pageTemplate() {
      var $select = $('#page_template');
      if ($select.length) {
        return String($select.val() || '');
      }
      var $block = $('.editor-page-attributes__template select, select[id*="page-template"]');
      return $block.length ? String($block.val() || '') : '';
    }

    function syncContentBoxes(openMatch) {
      if (!$('body').hasClass('post-type-page')) {
        return;
      }
      var map = {
        'page-templates/homepage.php': 'sp-homepage',
        'page-templates/about.php': 'sp-about',
        'page-templates/contact.php': 'sp-contact'
      };
      var show = map[pageTemplate()] || '';
      var body = document.body;
      body.classList.remove('sp-edit-home', 'sp-edit-about', 'sp-edit-contact');
      if (show === 'sp-homepage') {
        body.classList.add('sp-edit-home');
      } else if (show === 'sp-about') {
        body.classList.add('sp-edit-about');
      } else if (show === 'sp-contact') {
        body.classList.add('sp-edit-contact');
      }
      ['sp-homepage', 'sp-about', 'sp-contact'].forEach(function (id) {
        var $box = $('#' + id);
        var on = id === show;
        $box.toggleClass('sp-box-off', !on);
        var $option = $('#adv-settings label').has('#' + id + '-hide');
        if (!$option.length) {
          $option = $('#' + id + '-hide').closest('label');
        }
        $option.toggle(on);
        if (on && openMatch && $box.hasClass('closed')) {
          $box.removeClass('closed');
        }
      });
    }

    if ($('body').hasClass('post-type-page')) {
      syncContentBoxes(true);
      $(document).on('change', '#page_template, .editor-page-attributes__template select', function () {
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
