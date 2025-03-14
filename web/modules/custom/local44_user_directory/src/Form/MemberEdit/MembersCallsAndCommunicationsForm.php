<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a combined Member Work Calls and Communications form.
 */
final class MembersCallsAndCommunicationsForm extends MemberEditBaseForm {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_user_directory_members_calls_and_communications';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {
    // Set theme template.
    $form['#theme'] = 'local44_user_directory_members_calls_and_communications_form';

    $form['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];

    $form['email'] = [
      '#type' => 'hidden',
      '#default_value' => $member ? $member->getEmail() : '',
    ];

    // Work Calls Section.
    $form['work_calls'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Work Calls (unavailable)'),
    ];

    $form['work_calls']['accept_hall_call'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Accept Hall Call'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['work_calls']['will_call'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Will Call'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['work_calls']['asap_calls'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('ASAP Calls'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['work_calls']['no_hammer_calls'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('No Hammer Calls'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['work_calls']['no_heavy_lifting'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('No Heavy Lifting'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['work_calls']['accept_below_scale'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Accept Below Scale'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    // Communications Section.
    $form['communications'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Member Communications'),
    ];

    $form['communications']['email_optin'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Subscribe to our news, events, and training emails'),
      '#default_value' => $member ? $member->getEmailOptin() : FALSE,
    ];

    $form['communications']['sms_optin'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Receive text updates, msg & data rates may apply'),
      '#default_value' => $member ? $member->getSmsOptin() : FALSE,
    ];

    $form['communications']['automated_calls_optout'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Receive automated call alerts'),
      '#default_value' => $member ? $member->getAutomatedCallsOptout() : FALSE,
    ];

    // Submit button.
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
      '#disabled' => TRUE,
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $data = $this->getFormData($form_state);
    $response = $this->memberApi->updateProfile($data);
    if ($response['success']) {
      $this->messenger()->addMessage($this->t($response['message']));
    }
    else {
      $this->messenger()->addError($this->t('Failed to update Call and Communicatoins Information...!'));
    }

    $options = [
      'fragment' => 'information-tab',
    ];

    $form_state->setRedirect('local44_user_directory.member_edit',
        ['member' => $data['user_id']],
        $options
    );
  }

  /**
   * Get the form data.
   */
  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values as $field => $val) {
      $data[$field] = $val;
    }
    return $data;
  }

}
