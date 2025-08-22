<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\webform\Attribute\WebformElement;
use Drupal\Core\Form\FormStateInterface;
use Drupal\webform\Twig\WebformTwigExtension;
use Drupal\webform\Utility\WebformElementHelper;

/**
 * Provides a 'webform_computed_twig' element.
 */
#[WebformElement(
  id: 'webform_computed_twig',
  label: new TranslatableMarkup('Computed Twig'),
  category: new TranslatableMarkup('Computed Elements'),
  description: new TranslatableMarkup('Provides an item to display computed webform submission values using Twig.')
)]
class WebformComputedTwig extends WebformComputedBase {

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    return [
      'whitespace' => '',
    ] + parent::defineDefaultProperties();
  }

  /* ************************************************************************ */

  /**
   * {@inheritdoc}
   */
  public function form(array $form, FormStateInterface $form_state) {
    $form = parent::form($form, $form_state);

    $form['computed']['help'] = WebformTwigExtension::buildTwigHelp();
    $form['computed']['template']['#mode'] = 'twig';

    // Set #access so that help is always visible.
    WebformElementHelper::setPropertyRecursive($form['computed']['help'], '#access', TRUE);

    return $form;
  }

}
