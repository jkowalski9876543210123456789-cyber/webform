<?php

namespace Drupal\webform\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines a webform variant attribute object.
 *
 * Plugin Namespace: Plugin\WebformVariant.
 *
 * For a working example, see
 * \Drupal\webform\Plugin\WebformVariant\OverrideWebformVariant
 *
 * @see hook_webform_variant_info_alter()
 * @see \Drupal\webform\Plugin\WebformVariantInterface
 * @see \Drupal\webform\Plugin\WebformVariantBase
 * @see \Drupal\webform\Plugin\WebformVariantManager
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class WebformVariant extends Plugin {

  /**
   * Constructs a new WebformVariant instance.
   *
   * @var string $id
   *   The plugin ID.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup $label
   *   The human-readable name of the webform variant.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup|null $category
   *   The category in the admin UI where the block will be listed.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the webform variant.
   *   This will be shown when adding or configuring this webform variant.
   * @var string $machine_name_replace_pattern
   *   The machine name replacement pattern.
   * @var string $machine_name_replace
   *   The machine name replacement character.
   */
  public function __construct(
    public readonly string $id,
    public readonly TranslatableMarkup $label,
    public readonly TranslatableMarkup|null $category = NULL,
    public readonly TranslatableMarkup|null $description = NULL,
    public readonly string $machine_name_replace_pattern = '[^a-zA-Z0-9_-]+',
    public readonly string $machine_name_replace = '_',
  ) {}

}
