<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'webform_computed_token' element.
 */
#[WebformElement(
  id: 'webform_computed_token',
  ,
  label: new TranslatableMarkup('Computed token'),
  category: new TranslatableMarkup('Computed Elements'),
  description: new TranslatableMarkup('Provides an item to display computed webform submission values using tokens.')
)]
class WebformComputedToken extends WebformComputedBase {

}
