<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\local44_user_directory\Form\MemberEditBaseForm;
use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a Local44 User Directory My Information form.
 */
final class EditSecurityForm extends MemberEditBaseForm
{


 protected $memberApi;

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_edit_my_info';
  }


  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array
  { 
     // Set the theme template.
   $form['#theme'] = 'local44_user_directory_member_edit_security_form';

    // Second tab: Security. 
    $form['security']['username'] = [
     '#type' => 'textfield',
     '#title' => $this->t('Username'),
     '#placeholder' => $this->t('johnny'),
     '#required' => TRUE,
   ];

   $form['security']['current_password'] = [
     '#type' => 'password',
     '#title' => $this->t('Type your current password'),
     '#required' => TRUE,
   ];

   $form['security']['new_password'] = [
     '#type' => 'password',
     '#title' => $this->t('Type your new password'),
     '#required' => TRUE,
     '#description' => $this->t('Password must be at least <span class="green">6 Characters</span> and must contain at least a <span class="green">Lower and Upper Case Letter</span>, a <span class="green">Number</span>, and a <span class="green">Special Character</span>.'),
     '#attributes' => ['pattern' => '^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\da-zA-Z]).{6,}$'],
   ];


   $form['security']['confirm_new_password'] = [
     '#type' => 'password',
     '#title' => $this->t('Retype your new password'),
     '#required' => TRUE,
     '#attributes' => ['pattern' => '^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^\da-zA-Z]).{6,}$'],
   ];

   $form['security']['forgot'] = [
     '#type' => 'submit',
     '#value' => $this->t('Forgot password'),
   ];

   $form['security']['save'] = [
     '#type' => 'submit',
     '#value' => $this->t('Save'),
   ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void
  {
    // Add validation logic if needed.
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void
  { 
    $data = $this->getFormData($form_state);
    $this->memberApi->updateProfile($data); 
    $this->messenger()->addStatus($this->t('My Info Form submitted.'));
    $form_state->setRedirect('<front>');
  }

  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values['my_information'] as $field => $val) {
      $data[$field] = $val;
    } 
    return $data;
  } 
}
