<?php

namespace Drupal\webform\Plugin\WebformElement;

use Drupal\Core\Form\FormStateInterface;
use Drupal\webform\Utility\WebformArrayHelper;
use Drupal\webform\WebformSubmissionInterface;

/**
 * Provides a 'number' element.
 *
 * @WebformElement(
 *   id = "number",
 *   api = "https://api.drupal.org/api/drupal/core!lib!Drupal!Core!Render!Element!Number.php/class/Number",
 *   label = @Translation("Number"),
 *   description = @Translation("Provides a form element for numeric input, with special numeric validation."),
 *   category = @Translation("Advanced elements"),
 * )
 */
class Number extends NumericBase {

  /**
   * {@inheritdoc}
   */
  protected function defineDefaultProperties() {
    return [
      // Number settings.
      'min' => NULL,
      'max' => NULL,
      'step' => NULL,
      'ltrim_zeros' => FALSE,
    ] + parent::defineDefaultProperties()
      + $this->defineDefaultMultipleProperties();
  }


  /**
   * {@inheritdoc}
   */
  public function prepare(array &$element, ?WebformSubmissionInterface $webform_submission = NULL) {
    parent::prepare($element, $webform_submission);
    if (!empty($element['#ltrim_zeros'])) {
      $element['#element_validate'][] = [get_class($this), 'validateTrimLeadingZeros'];
    }
  }

  /**
   * Form API callback. Handle trimming leading zeros.
   */
  public static function validateTrimLeadingZeros(array &$element, FormStateInterface $form_state, array &$completed_form) {
    $value = $form_state->getValue($element['#parents'], []);
    $value = is_array($value)
      ? array_map(fn($item) => ltrim($item, '0'), $value)
      : ltrim($value, '0');
    $form_state->setValueForElement($element, $value);
  }

  /**
   * {@inheritdoc}
   */
  public function form(array $form, FormStateInterface $form_state) {
    $form = parent::form($form, $form_state);
    $form['number']['ltrim_zeros'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Trim leading zeros'),
      '#description' => $this->t('if checked, leading zeros will be trimmed from the number, which is stored as string.'),
    ];
    return $form;
  }

  /* ************************************************************************ */

  /**
   * {@inheritdoc}
   */
  public function preview() {
    return parent::preview() + [
      '#min' => 0,
      '#max' => 10,
      '#step' => 1,
    ];
  }

}
