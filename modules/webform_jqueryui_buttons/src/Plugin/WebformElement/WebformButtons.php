<?php

namespace Drupal\webform_jqueryui_buttons\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElement\OptionsBase;

/**
 * Provides a 'buttons' element.
 */
#[WebformElement(
  id: 'webform_buttons',
  label: new TranslatableMarkup('Buttons'),
  category: new TranslatableMarkup('Options elements'),
  description: new TranslatableMarkup('Provides a group of multiple buttons used for selecting a value.')
)]
class WebformButtons extends OptionsBase {

}
