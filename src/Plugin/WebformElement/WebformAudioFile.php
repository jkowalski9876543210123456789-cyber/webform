<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;

/**
 * Provides a 'webform_audio_file' element.
 */
#[WebformElement(
  id: 'webform_audio_file',
  api: '',
  dependencies: ['file'],
  label: new TranslatableMarkup('Audio file'),
  category: new TranslatableMarkup('File upload elements'),
  description: new TranslatableMarkup('Provides a form element for uploading and saving an audio file.'),
  states_wrapper: TRUE
)]
class WebformAudioFile extends WebformManagedFileBase {

  /**
   * {@inheritdoc}
   */
  public function getItemFormats() {
    $formats = parent::getItemFormats();
    $formats['file'] = $this->t('HTML5 Audio player (MP3 only)');
    return $formats;
  }

}
