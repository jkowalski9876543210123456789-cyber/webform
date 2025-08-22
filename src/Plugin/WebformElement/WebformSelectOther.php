<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElementOtherInterface;

/**
 * Provides a 'select_other' element.
 */
#[WebformElement(
  id: 'webform_select_other',
  label: new TranslatableMarkup('Select other'),
  category: new TranslatableMarkup('Options elements'),
  description: new TranslatableMarkup('Provides a form element for a drop-down menu or scrolling selection box, with the ability to enter a custom value.')
)]
class WebformSelectOther extends Select implements WebformElementOtherInterface {}
