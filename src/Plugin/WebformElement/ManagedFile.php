<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'managed_file' element.
 */
#[WebformElement(
id: 'managed_file',
  api: 'https://api.drupal.org/api/drupal/core!modules!file!src!Element!ManagedFile.php/class/ManagedFile',
  label: new TranslatableMarkup('File'),
  category: new TranslatableMarkup('File upload elements'),
  description: new TranslatableMarkup('Provides a form element for uploading and saving a file.'),
  states_wrapper: TRUE
)]
class ManagedFile extends WebformManagedFileBase {}
