<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElementOtherInterface;

/**
 * Provides a 'radios_other' element.
 */
#[WebformElement(
  id: 'webform_radios_other',
  label: new TranslatableMarkup('Radios other'),
  category: new TranslatableMarkup('Options elements'),
  description: new TranslatableMarkup('Provides a form element for a set of radio buttons, with the ability to enter a custom value.')
)]
class WebformRadiosOther extends Radios implements WebformElementOtherInterface {}
