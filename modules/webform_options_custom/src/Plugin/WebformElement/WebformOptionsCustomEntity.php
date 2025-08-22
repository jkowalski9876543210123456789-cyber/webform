<?php

namespace Drupal\webform_options_custom\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\webform\Plugin\WebformElement\WebformEntityOptionsTrait;
use Drupal\webform\Plugin\WebformElement\WebformEntityReferenceTrait;
use Drupal\webform\Plugin\WebformElementEntityOptionsInterface;
use Drupal\webform_options_custom\Plugin\Derivative\WebformOptionsCustomEntityDeriver;

/**
 * Provides a custom options entity reference element.
 */
#[WebformElement(
  id: 'webform_options_custom_entity',
  label: new TranslatableMarkup('Custom entity reference'),
  category: new TranslatableMarkup('Custom elements'),
  description: new TranslatableMarkup('Provides a form element for creating custom options using HTML and SVG markup with entity references.'),
  deriver: WebformOptionsCustomEntityDeriver::class
)]
class WebformOptionsCustomEntity extends WebformOptionsCustom implements WebformElementEntityOptionsInterface {

  use WebformEntityReferenceTrait;
  use WebformEntityOptionsTrait;

  /**
   * {@inheritdoc}
   */
  protected function setOptions(array &$element, array $settings = []) {
    [$type, $options_custom] = explode(':', $this->getPluginId());
    $element['#type'] = $type;
    $element['#options_custom'] = $options_custom;

    /** @var \Drupal\webform_options_custom\Element\WebformOptionsCustomInterface $class */
    $class = $this->getFormElementClassDefinition();
    $class::setTemplateOptions($element);
  }

}
