<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'number' element.
 */
#[WebformElement(
id: 'number',
  api: 'https://api.drupal.org/api/drupal/core!lib!Drupal!Core!Render!Element!Number.php/class/Number',
  label: new TranslatableMarkup('Number'),
  category: new TranslatableMarkup('Advanced elements'),
  description: new TranslatableMarkup('Provides a form element for numeric input, with special numeric validation.')
)]
class Number extends NumericBase {

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    return [
      // Number settings.
      'min' => NULL,
      'max' => NULL,
      'step' => NULL,
    ] + parent::defineDefaultProperties()
      + $this->defineDefaultMultipleProperties();
  }

  /* ************************************************************************ */

  /**
   * {@inheritdoc}
   */
  public function preview() {
    return parent::preview() + [
      '#min' => 0,
      '#max' => 10,
      '#step' => 1,
    ];
  }

}
