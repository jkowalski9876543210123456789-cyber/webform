<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'webform_document_file' element.
 */
#[WebformElement(
  id: 'webform_document_file',
  api: '',
  dependencies: ['file'],
  label: new TranslatableMarkup('Document file'),
  category: new TranslatableMarkup('File upload elements'),
  description: new TranslatableMarkup('Provides a form element for uploading and saving a document.'),
  states_wrapper: TRUE
)]
class WebformDocumentFile extends WebformManagedFileBase {}
