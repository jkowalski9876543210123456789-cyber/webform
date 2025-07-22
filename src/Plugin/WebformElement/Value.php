<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElementBase;
use Drupal\webform\WebformInterface;

/**
 * Provides a 'value' element.
 */
#[WebformElement(
  id: 'value',
  api: 'https://api.drupal.org/api/drupal/core!lib!Drupal!Core!Render!Element!Value.php/class/Value',
  label: new TranslatableMarkup('Value'),
  category: new TranslatableMarkup('Advanced elements'),
  description: new TranslatableMarkup('Provides a form element for storage of internal information.')
)]
class Value extends WebformElementBase {

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    return [
      // Element settings.
      'title' => '',
      'value' => '',
    ];
  }

  /* ************************************************************************ */

  /**
   * {@inheritdoc}
   */
  public function preview() {
    return [
      '#type' => 'value',
      '#title' => $this->t('Value'),
      '#value' => 'preview',
    ];
  }

  /**
   * {@inheritdoc}
   */
  public function getTestValues(array $element, WebformInterface $webform, array $options = []) {
    // Value elements should never get a test value.
    return NULL;
  }

}
