<?php

namespace Drupal\webform_test_handler\Plugin\WebformHandler;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformHandler;
use Drupal\webform\Plugin\WebformHandlerBase;
use Drupal\webform\Utility\WebformDialogHelper;

/**
 * Webform submission test off-canvas width handler.
 */
#[WebformHandler(
  id: 'test_offcanvas_width',
  label: new TranslatableMarkup('Test off-canvas width'),
  category: new TranslatableMarkup('Testing'),
  description: new TranslatableMarkup('Tests handler off-canvas width.')
)]
class TestWebformOffCanvasWidthHandler extends WebformHandlerBase {

  /**
   * {@inheritdoc}
   */
  public function getOffCanvasWidth() {
    return WebformDialogHelper::DIALOG_WIDE;
  }

}
