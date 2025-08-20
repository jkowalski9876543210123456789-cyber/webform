/**
 * @file
 * Dropbutton feature.
 */

(function ($, Drupal, once) {

  'use strict';

  // Make sure that dropButton behavior exists.
  if (!Drupal.behaviors.tableDrag) {
    return;
  }

  /**
   * Webform's drag and drop table rows with field manipulation enhancements.
   *
   * Trigger changed warning when an input (required is checked) is changed
   * within a drag and drop table.
   *
   * @type {Drupal~behavior}
   */
  Drupal.behaviors.webformAdminTableDrag = {
    attach(context, settings) {
      Object.keys(settings.tableDrag || {}).forEach( function(base) {
        $(once('webform-tabledrag', '#' + base, context))
          .on('change', function (event) {
            if (event.target.tagName.toLowerCase() !== 'input' &&
              event.target.tagName.toLowerCase() !== 'select' &&
              event.target.tagName.toLowerCase() !== 'textarea'
            ) {
              return;
            }

            var table = event.target.closest('table.draggable-table');
            var row = event.target.closest('tr.draggable');
            if (!table || !row) {
              return;
            }

            var tableDrag = Drupal.tableDrag[table.id];
            var rowObject = new tableDrag.row(row, 'mouse', tableDrag.indentEnabled, tableDrag.maxDepth, true);

            rowObject.markChanged();
            rowObject.addChangedWarning();
          });
      });
    }
  };

  $(function () {
    $('head').append('<style type="text/css">.webform-tabledrag-hide {display: table-cell;}</style>');
  });

})(jQuery, Drupal, once);
