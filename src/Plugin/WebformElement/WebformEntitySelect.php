<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElementEntityOptionsInterface;

/**
 * Provides a 'webform_entity_select' element.
 */
#[WebformElement(
  id: 'webform_entity_select',
  label: new TranslatableMarkup('Entity select'),
  category: new TranslatableMarkup('Entity reference elements'),
  description: new TranslatableMarkup('Provides a form element to select a single or multiple entity references using a select menu.')
)]
class WebformEntitySelect extends Select implements WebformElementEntityOptionsInterface {

  use WebformEntityReferenceTrait;
  use WebformEntityOptionsTrait;

}
