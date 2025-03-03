<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Member Communications form.
 */
final class MemberCommunicationsForm extends MemberEditBaseForm {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_user_directory_member_communications';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {
    // Set theme template.
    // $form['#theme'] = 'local44_user_directory_member_communications_form';

    $form['communications'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Member Communications'),
    ];

    $form['communications']['subscribe_news'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Subscribe to our news, events and training emails'),
    ];

    $form['communications']['receive_text_updates'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Receive text updates, msg & data rates may apply'),
    ];

    $form['communications']['receive_call_alerts'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Receive automated call alerts'),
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
    $this->messenger()->addMessage($this->t('Communication preferences updated successfully.'));
  }

}
