<?php

namespace Drupal\webform_test_variant\Plugin\WebformVariant;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformVariant;
use Drupal\webform\Plugin\WebformVariantBase;
use Drupal\webform\Utility\WebformDialogHelper;

/**
 * Webform variant off-canvas width.
 */
#[WebformVariant(
  id: 'test_offcanvas_width',
  label: new TranslatableMarkup('Test off-canvas width'),
  category: new TranslatableMarkup('Test'),
  description: new TranslatableMarkup('Test of a webform variant off-canvas width.')
)]
class TestWebformOffCanvasWidthVariant extends WebformVariantBase {

  /**
   * {@inheritdoc}
   */
  public function getOffCanvasWidth() {
    return WebformDialogHelper::DIALOG_WIDE;
  }

}
