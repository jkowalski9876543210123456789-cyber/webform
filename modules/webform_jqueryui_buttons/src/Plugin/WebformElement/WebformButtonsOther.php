<?php

namespace Drupal\webform_jqueryui_buttons\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElement\OptionsBase;
use Drupal\webform\Plugin\WebformElementOtherInterface;

/**
 * Provides a 'buttons_other' element.
 */
#[WebformElement(
  id: 'webform_buttons_other',
  label: new TranslatableMarkup('Buttons other'),
  category: new TranslatableMarkup('Options elements'),
  description: new TranslatableMarkup('Provides a group of multiple buttons used for selecting a value, with the ability to enter a custom value.')
)]
class WebformButtonsOther extends OptionsBase implements WebformElementOtherInterface {}
