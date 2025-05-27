<?php

namespace Drupal\webform_test_third_party_settings\Hook;

use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Messenger\MessengerInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\webform\WebformThirdPartySettingsManagerInterface;

/**
 * Hook implementations for webform_test_third_party_settings.
 */
class WebformTestThirdPartySettingsWebformHooks {
  use StringTranslationTrait;

  public function __construct(
    protected readonly MessengerInterface $messenger,
    protected readonly WebformThirdPartySettingsManagerInterface $webformThirdPartySettingsManager,
  ) {}

  /**
   * Implements hook_webform_admin_third_party_settings_form_alter().
   */
  #[Hook('webform_admin_third_party_settings_form_alter')]
  public function webformAdminThirdPartySettingsFormAlter(&$form, FormStateInterface $form_state) {
    $form['third_party_settings']['webform_test_third_party_settings'] = [
      '#type' => 'details',
      '#title' => $this->t('Webform test third party admin settings'),
      '#open' => TRUE,
    ];
    $form['third_party_settings']['webform_test_third_party_settings']['message'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Display the below message on every webform'),
      '#default_value' => $this->webformThirdPartySettingsManager->getThirdPartySetting('webform_test_third_party_settings', 'message'),
    ];
    $form['third_party_settings']['webform_test_third_party_settings']['error'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Display as error'),
      '#default_value' => $this->webformThirdPartySettingsManager->getThirdPartySetting('webform_test_third_party_settings', 'error'),
      '#return_value' => TRUE,
      '#states' => [
        'visible' => [
          ':input[name="third_party_settings[webform_test_third_party_settings][message]"]' => [
            'filled' => TRUE,
          ],
        ],
      ],
    ];
    $form['#validate'][] = '_webform_test_third_party_settings_form_validate';
  }

  /**
   * Implements hook_webform_third_party_settings_form_alter().
   */
  #[Hook('webform_third_party_settings_form_alter')]
  public function webformThirdPartySettingsFormAlter(&$form, FormStateInterface $form_state) {
    /** @var \Drupal\webform\WebformInterface $webform */
    $webform = $form_state->getFormObject()->getEntity();
    $form['third_party_settings']['webform_test_third_party_settings'] = [
      '#type' => 'details',
      '#title' => $this->t('Webform test third party settings'),
      '#open' => TRUE,
    ];
    $form['third_party_settings']['webform_test_third_party_settings']['message'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Display the below message'),
      '#default_value' => $webform->getThirdPartySetting('webform_test_third_party_settings', 'message'),
    ];
    $form['third_party_settings']['webform_test_third_party_settings']['error'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Display as error'),
      '#default_value' => $webform->getThirdPartySetting('webform_test_third_party_settings', 'error'),
      '#return_value' => TRUE,
      '#states' => [
        'visible' => [
          ':input[name="third_party_settings[webform_test_third_party_settings][message]"]' => [
            'filled' => TRUE,
          ],
        ],
      ],
    ];
    $form['#validate'][] = '_webform_test_third_party_settings_form_validate';
  }

  /**
   * Implements hook_webform_submission_form_alter().
   */
  #[Hook('webform_submission_form_alter')]
  public function webformSubmissionFormAlter(&$form, FormStateInterface $form_state, $form_id) {
        // phpcs:ignore DrupalPractice.Variables.GetRequestData.SuperglobalAccessed
    if (!empty($_POST)) {
      return;
    }
    /** @var \Drupal\webform\WebformSubmissionInterface $webform_submission */
    $webform_submission = $form_state->getFormObject()->getEntity();
    $webform = $webform_submission->getWebform();
    // Get message from the webform settings or the webform admin settings.
    $message = $webform->getThirdPartySetting('webform_test_third_party_settings', 'message') ?: $this->webformThirdPartySettingsManager->getThirdPartySetting('webform_test_third_party_settings', 'message');
    $error = $webform->getThirdPartySetting('webform_test_third_party_settings', 'error') ?: $this->webformThirdPartySettingsManager->getThirdPartySetting('webform_test_third_party_settings', 'error');
    // If a message is set, display it.
    if ($message) {
      $this->messenger->addMessage($message, $error ? MessengerInterface::TYPE_ERROR : MessengerInterface::TYPE_STATUS);
    }
  }

}
