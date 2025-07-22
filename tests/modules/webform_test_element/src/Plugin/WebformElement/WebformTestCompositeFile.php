<?php

namespace Drupal\webform_test_element\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElement\WebformCompositeBase;

/**
 * Provides a 'webform_test_composite_file' element.
 */
#[WebformElement(
  id: 'webform_test_composite_file',
  label: new TranslatableMarkup('Test composite element file'),
  description: new TranslatableMarkup('Provides a Webform composite file element for testing.'),
  multiline: TRUE,
  composite: TRUE,
  states_wrapper: TRUE
)]
class WebformTestCompositeFile extends WebformCompositeBase {

  /**
   * {@inheritdoc}
   */
  public function preview() {
    return [];
  }

}
