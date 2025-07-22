<?php

namespace Drupal\webform\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Plugin\WebformHandlerInterface;

/**
 * Defines a webform handler attribute object.
 *
 * Plugin Namespace: Plugin\WebformHandler.
 *
 * For a working example, see
 * \Drupal\webform\Plugin\WebformHandler\EmailWebformHandler
 *
 * @see hook_webform_handler_info_alter()
 * @see \Drupal\webform\Plugin\WebformHandlerInterface
 * @see \Drupal\webform\Plugin\WebformHandlerBase
 * @see \Drupal\webform\Plugin\WebformHandlerManager
 * @see plugin_api
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class WebformHandler extends Plugin {

  /**
   * Constructs a new WebformHandler instance.
   *
   * @var string $id
   *   The plugin ID.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup $label
   *   The human-readable name of the webform handler.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup|null $category
   *   The category in the admin UI where the block will be listed.
   * @var \Drupal\Core\StringTranslation\TranslatableMarkup|null $description
   *   A brief description of the webform handler. This will be shown when
   *   adding or configuring this webform handler.
   * @var int $cardinality
   *   The maximum number of instances allowed for this webform handler.
   *
   *   Possible values are positive integers or
   *   \Drupal\webform\Plugin\WebformHandlerInterface::CARDINALITY_UNLIMITED or
   *   \Drupal\webform\Plugin\WebformHandlerInterface::CARDINALITY_SINGLE.
   * @var bool $results
   *   Notifies the webform that this handler processes results.
   *   When set to TRUE, 'Disable saving of submissions.' can be set.
   * @var bool $conditions
   *   Indicated whether handler supports condition logic.
   *   Most handlers will support conditional logic, this flat allows custom
   *   handlers and custom modules to easily disabled conditional logic for
   *   a handler.
   * @var bool$tokens
   *   Indicated whether handler supports tokens.
   * @var bool $submission
   *   Indicated whether submission must be stored in the database for this handler processes results.
   */
  public function __construct(
    public readonly string $id,
    public readonly TranslatableMarkup $label,
    public readonly TranslatableMarkup|null $category = NULL,
    public readonly TranslatableMarkup|null $description = NULL,
    public readonly int $cardinality = WebformHandlerInterface::CARDINALITY_UNLIMITED,
    public readonly bool $results = WebformHandlerInterface::RESULTS_IGNORED,
    public readonly bool $conditions = TRUE,
    public readonly bool $tokens = FALSE,
    public readonly bool $submission = WebformHandlerInterface::SUBMISSION_OPTIONAL,
  ) {}

}
