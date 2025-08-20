/**
 * @file
 * Machine name fix for duplicating a webform.
 */

(function ($, Drupal, once) {

  'use strict';

  const attach = Drupal.behaviors.machineName.attach;

  /**
   * Wraps machine name behavior to ensure a webform's machine name is updated.
   *
   * @type {Drupal~behavior}
   *
   * @prop {Drupal~behaviorAttach} attach
   *   Attaches machine-name behaviors.
   */
  Drupal.behaviors.machineName.attach = function (context, settings) {
    const $context = $(context);

    Object.keys(settings.machineName).forEach((sourceId) => {
      // Make sure the machine name target is enabled.
      const options = settings.machineName[sourceId];
      const $target = $context
        .find(options.target)
        .addClass('machine-name-target');
      if ($target[0].disabled) {
        return;
      }

      // Move the default value to a data attribute so that machine name
      // is updated.
      const $source = $context.find(sourceId);
      if ($source.length && $source.val()) {
        $source.data('webform_default_value', $source.val());
        $source.val('');
      }
    });

    // Call the machine name behavior.
    attach.call(this, context, settings);

    Object.keys(settings.machineName).forEach((sourceId) => {
      // Reset the default value and trigger on change event to update
      // the machine name.
      const $source = $context.find(sourceId);
      if ($source.length && $source.data('webform_default_value')) {
        $source
          .val($source.data('webform_default_value'))
          .removeData('webform_default_value')
          .change();
      }
    });

  };

})(jQuery, Drupal, once);
