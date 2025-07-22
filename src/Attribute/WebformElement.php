<?php

namespace Drupal\webform\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines a webform element attribute object.
 *
 * Plugin Namespace: Plugin\WebformElement.
 *
 * For a working example, see
 * \Drupal\webform\Plugin\WebformElement\Email
 *
 * @see hook_webform_element_info_alter()
 * @see \Drupal\webform\Plugin\WebformElementInterface
 * @see \Drupal\webform\Plugin\WebformElementBase
 * @see \Drupal\webform\Plugin\WebformElementManager
 * @see \Drupal\webform\Plugin\WebformElementManagerInterface
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class WebformElement extends Plugin {

  /**
   * Constructs a new WebformElement instance.
   *
   * @param string $id
   *   The plugin ID.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup $label
   *   The human-readable name of the webform element.
   * @param string $api
   *    URL to the element's API documentation.
   * @param array $dependencies
   *   The element's module dependencies.
   * @param string $default_key
   *   The default key used for new webform element.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup|null $category
   *   The category in the admin UI where the webform will be listed.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the webform element. This will be shown when
   *   adding or configuring this webform element.
   * @param bool $hidden
   *   Flag that defines hidden element.
   * @param bool $multiline
   *   Flag that defines multiline element.
   * @param bool $composite
   *   Flag that defines composite element.
   * @param bool $states_wrapper
   *   Flag that defines if #states wrapper should applied be to the element.
   * @param bool $deprecated
   *   Flag that indicates the element has been deprecated.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup|null $deprecated_message
   *   Deprecated message.
   * @param class-string|null $deriver
   *   (optional) The deriver class.
   *
   * @see webform_webform_element_info_alter()
   */
  public function __construct(
    public readonly string $id,
    public readonly TranslatableMarkup $label,
    public readonly string $api = '',
    public readonly array $dependencies = [],
    public readonly string $default_key = '',
    public readonly TranslatableMarkup|null $category = NULL,
    public readonly TranslatableMarkup|null $description = NULL,
    public readonly bool $hidden = FALSE,
    public readonly bool $multiline = FALSE,
    public readonly bool $composite = FALSE,
    public readonly bool $states_wrapper = FALSE,
    public readonly bool $deprecated = FALSE,
    public readonly TranslatableMarkup|null $deprecated_message = NULL,
    public readonly ?string $deriver = NULL,
  ) {}

}
