<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElementEntityOptionsInterface;

/**
 * Provides a 'webform_entity_checkboxes' element.
 */
#[WebformElement(
  id: 'webform_entity_checkboxes',
  label: new TranslatableMarkup('Entity checkboxes'),
  category: new TranslatableMarkup('Entity reference elements'),
  description: new TranslatableMarkup('Provides a form element to select multiple entity references using checkboxes.')
)]
class WebformEntityCheckboxes extends Checkboxes implements WebformElementEntityOptionsInterface {

  use WebformEntityReferenceTrait;
  use WebformEntityOptionsTrait;

}
