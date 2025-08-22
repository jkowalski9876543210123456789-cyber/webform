<?php

namespace Drupal\webform\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines a webform source entity attribute object.
 *
 * Plugin Namespace: Plugin\WebformSourceEntity.
 *
 * For a working example, see
 * \Drupal\webform\Plugin\WebformSourceEntity\QueryStringWebformSourceEntity
 *
 * @see hook_webform_source_entity_info()
 * @see \Drupal\webform\Plugin\WebformSourceEntityInterface
 * @see \Drupal\webform\Plugin\WebformSourceEntityManager
 * @see \Drupal\webform\Plugin\WebformSourceEntityManagerInterface
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class WebformSourceEntity extends Plugin {

  /**
   * Constructs a new WebformSourceEntity instance.
   *
   * @var string $id
   *   The plugin ID.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup $label
   *   The human-readable name of the plugin.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the plugin.
   * @var int $weight
   *   Weight (priority) of the plugin.
   * @var array $dependencies
   *   The element's module dependencies.
   *   @see webform_webform_element_info_alter()
   */
  public function __construct(
    public readonly string $id,
    public readonly TranslatableMarkup $label,
    public readonly TranslatableMarkup|null $description = NULL,
    public readonly int $weight = 0,
    public readonly array $dependencies = [],
  ) {}

}
