<?php

namespace Drupal\webform_test_alter_hooks\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Messenger\MessengerInterface;

/**
 * Hook implementations for webform_test_alter_hooks.
 */
class WebformTestAlterHooksHooks {

  public function __construct(
    protected readonly MessengerInterface $messenger,
  ) {}

  /* ************************************************************************** */
  // Form hooks.
  /* ************************************************************************** */

  /**
   * Implements hook_form_alter().
   */
  #[Hook('form_alter')]
  public function formAlter(&$form, FormStateInterface $form_state, $form_id) {
    if (strpos($form_id, 'webform_') === 0) {
      $this->messenger->addStatus(t("@hook: '@form_id' executed.", ['@hook' => 'hook_form_alter()', '@form_id' => $form_id]), TRUE);
    }
  }

  /**
   * Implements hook_form_webform_submission_form_alter().
   */
  #[Hook('form_webform_submission_form_alter')]
  public function formWebformSubmissionFormAlter(array $form, FormStateInterface $form_state, $form_id) {
    $this->messenger->addStatus(t("@hook: '@form_id' executed.", ['@hook' => 'hook_form_webform_submission_form_alter()', '@form_id' => $form_id]), TRUE);
  }

  /**
   * Implements hook_webform_submission_form_alter().
   *
   * @see \Drupal\webform\WebformSubmissionForm::buildForm
   */
  #[Hook('webform_submission_form_alter')]
  public function webformSubmissionFormAlter(array &$form, FormStateInterface $form_state, $form_id) {
    $this->messenger->addStatus(t("@hook: '@form_id' executed.", ['@hook' => 'hook_webform_submission_form_alter()', '@form_id' => $form_id]), TRUE);
  }

  /* ************************************************************************** */
  // Element hooks.
  /* ************************************************************************** */

  /**
   * Implements hook_webform_element_alter().
   *
   * @see webform.api.php
   * @see \Drupal\webform\WebformSubmissionForm::prepareElements
   */
  #[Hook('webform_element_alter')]
  public function webformElementAlter(array &$element, FormStateInterface $form_state, array $context) {
    $this->messenger->addStatus(t("@hook: '@webform_key' executed.", [
      '@hook' => 'hook_webform_element_alter()',
      '@webform_key' => $element['#webform_key'],
    ]), TRUE);
  }

}
