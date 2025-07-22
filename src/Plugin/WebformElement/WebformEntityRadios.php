<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElementEntityOptionsInterface;

/**
 * Provides a 'webform_entity_radios' element.
 */
#[WebformElement(
  id: 'webform_entity_radios',
  label: new TranslatableMarkup('Entity radios'),
  category: new TranslatableMarkup('Entity reference elements'),
  description: new TranslatableMarkup('Provides a form element to select a single entity reference using radio buttons.')
)]
class WebformEntityRadios extends Radios implements WebformElementEntityOptionsInterface {

  use WebformEntityReferenceTrait;
  use WebformEntityOptionsTrait;

}
