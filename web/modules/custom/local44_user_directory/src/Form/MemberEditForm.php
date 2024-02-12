<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a Local44 User Directory form.
 */
final class MemberEditForm extends FormBase
{

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_member_edit';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {

    // First tab: My Information.
    // Fields within the My Information tab.
    $form['my_information']['first_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('First Name'),
      '#placeholder' => $this->t('John'),
      '#required' => TRUE,
    ];

    $form['my_information']['last_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Last Name'),
      '#placeholder' => $this->t('Doe'),
      '#required' => TRUE,
    ];

    $form['my_information']['aka'] = [
      '#type' => 'textfield',
      '#title' => $this->t('aka'),
      '#required' => TRUE,
    ];

    $form['my_information']['primary_craft'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Primary Craft'),
      '#placeholder' => $this->t('Special Effects'),
    ];

    $form['my_information']['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#required' => TRUE,
      '#placeholder' => $this->t('john@email.com'),
    ];

    $form['my_information']['email_opt_in'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Email Opt-in'),
      '#description' => $this->t('Receive Local 44 emails including dues reminders, event notifications, membership meeting information, and Newsreel.'),
    ];

    $form['my_information']['address'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Address'),
      '#placeholder' => $this->t('Enter your address'),
    ];

    $form['my_information']['city'] = [
      '#type' => 'textfield',
      '#title' => $this->t('City'),
      '#placeholder' => $this->t('Enter your city'),
    ];

    $form['my_information']['state'] = [
      '#type' => 'textfield',
      '#title' => $this->t('State'),
    ];

    $form['my_information']['zip'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Zip'),
    ];

    $form['my_information']['home_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Home Phone'),
    ];

    $form['my_information']['work_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Work Phone'),
    ];

    $form['my_information']['cell_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Cell Phone'),
    ];

    $form['my_information']['emergency_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Emergency Phone'),
    ];

    $form['my_information']['other_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Other Phone'),
    ];

    $form['my_information']['fax'] = [
      '#type' => 'tel',
      '#title' => $this->t('Fax'),
    ];

    $form['my_information']['pager'] = [
      '#type' => 'tel',
      '#title' => $this->t('Pager'),
    ];

    $form['my_information']['website'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Website'),
    ];

    $form['my_information']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Update'),
    ];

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

  // Theme template.
  $form['#theme'] = 'local44_user_directory_member_edit_form';
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void
  {
    // @todo Validate the form here.
    // Example:
    // @code
    //   if (mb_strlen($form_state->getValue('message')) < 10) {
    //     $form_state->setErrorByName(
    //       'message',
    //       $this->t('Message should be at least 10 characters.'),
    //     );
    //   }
    // @endcode
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void
  {
    $this->messenger()->addStatus($this->t('The message has been sent.'));
    $form_state->setRedirect('<front>');
  }
}
