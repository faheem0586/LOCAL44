<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Member Work Calls form.
 */
final class MemberWorkCallsForm extends MemberEditBaseForm {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_user_directory_member_work_calls';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {
    // Set theme template.
    // $form['#theme'] = 'local44_user_directory_member_work_calls_form';

    $form['work_calls'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Work Calls'),
    ];

    $form['work_calls']['accept_hall_call'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Accept Hall Call'),
    ];

    $form['work_calls']['will_call'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Will Call'),
    ];

    $form['work_calls']['asap_calls'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('ASAP Calls'),
    ];

    $form['work_calls']['no_hammer_calls'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('No Hammer Calls'),
    ];

    $form['work_calls']['no_heavy_lifting'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('No Heavy Lifting'),
    ];

    $form['work_calls']['accept_below_scale'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Accept Below Scale'),
    ];

    // Submit button.
    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $values = $form_state->getValues();
    // Process form submission logic here.
    $this->messenger()->addMessage($this->t('Work Calls preferences updated successfully.'));
  }
}
