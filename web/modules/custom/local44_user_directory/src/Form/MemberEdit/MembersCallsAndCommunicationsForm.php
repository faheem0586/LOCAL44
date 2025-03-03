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

    // Work Calls Section.
    $form['work_calls'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Work Calls'),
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

    $form['communications']['subscribe_news'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Subscribe to our news, events, and training emails'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['communications']['receive_text_updates'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Receive text updates, msg & data rates may apply'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    $form['communications']['receive_call_alerts'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Receive automated call alerts'),
      '#default_value' => FALSE,
      '#disabled' => TRUE,
    ];

    // Submit button.
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
      // '#disabled' => TRUE,
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {

  }

}
