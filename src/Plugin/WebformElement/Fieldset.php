<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'fieldset' element.
 */
#[WebformElement(
  id: 'fieldset',
  api: 'https://api.drupal.org/api/drupal/core!lib!Drupal!Core!Render!Element!Fieldset.php/class/Fieldset',
  label: new TranslatableMarkup('Fieldset'),
  category: new TranslatableMarkup('Containers'),
  description: new TranslatableMarkup('Provides an element for a group of form elements.')
)]
class Fieldset extends ContainerBase {

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    return [
      // Description/Help.
      'help' => '',
      'help_title' => '',
      'help_display' => '',
      'description' => '',
      'more' => '',
      'more_title' => '',
      // Title.
      'title_display' => '',
      'description_display' => '',
    ] + parent::defineDefaultProperties();
  }

  /* ************************************************************************ */

  /**
   * {@inheritdoc}
   */
  public function getItemDefaultFormat() {
    return 'fieldset';
  }

}
