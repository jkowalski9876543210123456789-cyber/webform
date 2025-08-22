<?php

namespace Drupal\webform_test_element\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElement\WebformCompositeBase;

/**
 * Provides a 'webform_test_composite' element.
 */
#[WebformElement(
  id: 'webform_test_composite',
  label: new TranslatableMarkup('Test composite element'),
  description: new TranslatableMarkup('Provides a Webform composite element for testing.'),
  multiline: TRUE,
  composite: TRUE,
  states_wrapper: TRUE
)]
class WebformTestComposite extends WebformCompositeBase {

  /**
   * {@inheritdoc}
   */
  public function preview() {
    return [];
  }

}
