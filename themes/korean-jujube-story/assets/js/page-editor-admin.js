(function ($) {
  'use strict';

  var cfg = window.kjsPageEditor || {};
  var map = cfg.metaboxMap || {};
  var homepageTpl = cfg.homepageTpl || 'page-templates/homepage.php';

  function normalizeTemplate(tpl) {
    tpl = (tpl || '').toString().trim();
    if (!tpl || tpl === 'default') {
      return '';
    }
    return tpl;
  }

  function readTemplateFromDom() {
    var $classic = $('#page_template');
    if ($classic.length) {
      return normalizeTemplate($classic.val());
    }
    var $alt = $('select[name="page_template"]');
    if ($alt.length) {
      return normalizeTemplate($alt.val());
    }
    return normalizeTemplate(cfg.initialTemplate || '');
  }

  function readTemplateFromBlockEditor() {
    try {
      if (!window.wp || !wp.data || !wp.data.select) {
        return null;
      }
      var editor = wp.data.select('core/editor');
      if (!editor || typeof editor.getEditedPostAttribute !== 'function') {
        return null;
      }
      return normalizeTemplate(editor.getEditedPostAttribute('template') || '');
    } catch (e) {
      return null;
    }
  }

  function currentTemplate() {
    var blockTpl = readTemplateFromBlockEditor();
    if (blockTpl !== null) {
      return blockTpl;
    }
    return readTemplateFromDom();
  }

  function setEditorHidden(hide) {
    var body = document.body;
    if (!body) {
      return;
    }
    body.classList.toggle('kjs-page-hide-editor', !!hide);
  }

  function setHeaderVisible(show) {
    var $panel = $('[data-kjs-page-header-panel]');
    if (!$panel.length) {
      return;
    }
    $panel.toggleClass('hidden', !show);
    $panel.attr('hidden', show ? null : 'hidden');
  }

  function setMetaboxVisible(id, show) {
    var $box = $('#' + id);
    if (!$box.length) {
      return;
    }
    $box.toggleClass('kjs-metabox-hidden', !show);
    if (show) {
      $box.removeClass('closed');
      $box.find('.inside').show();
    }
  }

  function applyTemplate(tpl) {
    tpl = normalizeTemplate(tpl);
    var isContentTpl = Object.prototype.hasOwnProperty.call(map, tpl);
    var activeId = isContentTpl ? map[tpl] : '';

    Object.keys(map).forEach(function (key) {
      setMetaboxVisible(map[key], map[key] === activeId);
    });

    setEditorHidden(isContentTpl);
    setHeaderVisible(tpl !== homepageTpl);
  }

  function bindClassicTemplateSelect() {
    $(document).on('change', '#page_template, select[name="page_template"]', function () {
      applyTemplate($(this).val());
    });
  }

  function bindBlockEditorTemplate() {
    if (!window.wp || !wp.data || !wp.data.subscribe) {
      return;
    }
    var last = null;
    wp.data.subscribe(function () {
      var tpl = readTemplateFromBlockEditor();
      if (tpl === null) {
        return;
      }
      if (tpl === last) {
        return;
      }
      last = tpl;
      applyTemplate(tpl);
    });
  }

  function lockPinnedHeader() {
    var $panel = $('[data-kjs-page-header-panel]');
    if (!$panel.length) {
      return;
    }
    var $normal = $('#normal-sortables');
    if ($normal.length) {
      // Keep header as the first panel in the meta-box stack.
      $normal.prepend($panel);
      try {
        if ($normal.hasClass('ui-sortable') || $normal.data('ui-sortable')) {
          $normal.sortable('option', 'items', '> .postbox:not(.kjs-pinned-header-panel)');
        }
      } catch (e) {
        // Sortable may not be ready yet.
      }
    }
    // Block handle interactions that would collapse/drag.
    $panel.find('.hndle, .handle-actions, .handlediv').off('.kjsPin');
    $panel.on('mousedown.kjsPin click.kjsPin', '.hndle, .handle-actions, .handlediv', function (e) {
      e.preventDefault();
      e.stopPropagation();
      return false;
    });
    applyTemplate(currentTemplate());
  }

  $(function () {
    bindClassicTemplateSelect();
    bindBlockEditorTemplate();
    applyTemplate(currentTemplate());
    // Gutenberg reflows metaboxes after load.
    setTimeout(lockPinnedHeader, 0);
    setTimeout(lockPinnedHeader, 400);
    setTimeout(function () {
      applyTemplate(currentTemplate());
    }, 600);
  });
})(jQuery);
