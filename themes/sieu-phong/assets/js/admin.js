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
        'page-templates/contact.php': 'sp-contact',
        'page-templates/products.php': 'sp-products',
        'page-templates/product-service.php': 'sp-product-service'
      };
      var show = map[pageTemplate()] || '';
      var body = document.body;
      body.classList.remove('sp-edit-home', 'sp-edit-about', 'sp-edit-contact', 'sp-edit-products', 'sp-edit-product-service');
      if (show === 'sp-homepage') {
        body.classList.add('sp-edit-home');
      } else if (show === 'sp-about') {
        body.classList.add('sp-edit-about');
      } else if (show === 'sp-contact') {
        body.classList.add('sp-edit-contact');
      } else if (show === 'sp-products') {
        body.classList.add('sp-edit-products');
      } else if (show === 'sp-product-service') {
        body.classList.add('sp-edit-product-service');
      }
      ['sp-homepage', 'sp-about', 'sp-contact', 'sp-products', 'sp-product-service'].forEach(function (id) {
        var $box = $('#' + id);
        var on = id === show;
        var $check = $('#' + id + '-hide');
        $box.toggleClass('sp-box-off', !on);
        $check.closest('label').toggle(on);
        if (on) {
          $box.removeClass('hide-if-js');
          $check.prop('checked', true);
          if (openMatch) {
            $box.removeClass('closed');
          }
        }
      });
    }

    if ($('body').hasClass('post-type-page')) {
      syncContentBoxes(true);
      $(document).on('change', '#page_template, .editor-page-attributes__template select', function () {
        syncContentBoxes(true);
      });
    }

    function syncWhyMedia($group) {
      var media = $group.find('[data-sp-why-choice]:checked').val() === 'image' ? 'image' : 'icon';
      $group.find('[data-sp-why-icons]').prop('hidden', media !== 'icon');
      $group.find('[data-sp-why-image]').prop('hidden', media !== 'image');
    }

    $('[data-sp-why-media]').each(function () {
      syncWhyMedia($(this));
    });

    $(document).on('change', '[data-sp-why-choice]', function () {
      syncWhyMedia($(this).closest('[data-sp-why-media]'));
    });

    $(document).on('click', '[data-sp-phone-add]', function (e) {
      e.preventDefault();
      var $rows = $(this).closest('[data-sp-phone-repeater]').find('[data-sp-phone-rows]');
      $rows.append('<div class="sp-phone-row"><input type="text" name="sp_contact[hero_phones][]" value="" class="large-text"><button type="button" class="button-link-delete" data-sp-phone-remove>Xóa</button></div>');
    });

    $(document).on('click', '[data-sp-phone-remove]', function (e) {
      e.preventDefault();
      var $rows = $(this).closest('[data-sp-phone-rows]');
      $(this).closest('.sp-phone-row').remove();
      if (!$rows.children().length) {
        $rows.append('<div class="sp-phone-row"><input type="text" name="sp_contact[hero_phones][]" value="" class="large-text"><button type="button" class="button-link-delete" data-sp-phone-remove>Xóa</button></div>');
      }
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
