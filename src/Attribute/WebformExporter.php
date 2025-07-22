<?php

namespace Drupal\webform\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Defines a results exporter attribute object.
 *
 * Plugin Namespace: Plugin\WebformExporter.
 *
 * For a working example, see
 * \Drupal\webform\Plugin\WebformExporter\DelimitedText/WebformExporter
 *
 * @see hook_webform_exporter_info_alter()
 * @see \Drupal\webform\Plugin\WebformExporterInterface
 * @see \Drupal\webform\Plugin\WebformExporterBase
 * @see \Drupal\webform\Plugin\WebformExporterManager
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class WebformExporter extends Plugin {

  /**
   * Constructs a new WebformExporter instance.
   *
   * @param string $id
   *   The plugin ID.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup $label
   *   The human-readable name of the results exporter.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup|null $category
   *   The category in the admin UI where the block will be listed.
   * @param \Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the results exporter. This will be shown when
   *   adding or configuring this results exporter.
   * @param bool $archive
   *   Generates zipped archive.
   * @param bool $files
   *   Download uploaded files (in a zipped archive).
   * @param bool $options
   *   Using export options.
   * @param class-string|null $deriver
   *   (optional) The deriver class.
   */
  public function __construct(
    public readonly string $id,
    public readonly TranslatableMarkup $label,
    public readonly TranslatableMarkup|null $category = NULL,
    public readonly TranslatableMarkup|null $description = NULL,
    public readonly bool $archive = FALSE,
    public readonly bool $files = TRUE,
    public readonly bool $options = TRUE,
    public readonly ?string $deriver = NULL,
  ) {}

}
