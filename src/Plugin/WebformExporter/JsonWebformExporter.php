<?php

namespace Drupal\webform\Plugin\WebformExporter;

use Drupal\Component\Serialization\Json;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformExporter;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Defines a JSON document exporter.
 */
#[WebformExporter(
  id: 'json',
  label: new TranslatableMarkup('JSON documents'),
  description: new TranslatableMarkup('Exports results as JSON documents.'),
  archive: TRUE,
  options: FALSE
)]
class JsonWebformExporter extends DocumentBaseWebformExporter {

  /**
   * {@inheritdoc}
   */
  public function writeSubmission(WebformSubmissionInterface $webform_submission) {
    $file_name = $this->getSubmissionBaseName($webform_submission) . '.json';
    $json = Json::encode($webform_submission->toArray(TRUE, TRUE));
    $this->addToArchive($json, $file_name);
  }

}
