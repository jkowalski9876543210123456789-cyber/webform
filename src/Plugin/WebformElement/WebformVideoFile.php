<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'webform_video_file' element.
 */
#[WebformElement(
  id: 'webform_video_file',
  label: new TranslatableMarkup('Video file'),
  dependencies: ['file'],
  category: new TranslatableMarkup('File upload elements'),
  description: new TranslatableMarkup('Provides a form element for uploading and saving a video file.'),
  states_wrapper: TRUE
)]
class WebformVideoFile extends WebformManagedFileBase {

  /**
   * {@inheritdoc}
   */
  public function getItemFormats() {
    $formats = parent::getItemFormats();
    $formats['file'] = $this->t('HTML5 Video player (MP4 only)');
    return $formats;
  }

}
