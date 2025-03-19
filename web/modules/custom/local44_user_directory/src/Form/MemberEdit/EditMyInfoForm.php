<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Local44 User Directory My Information form.
 */
final class EditMyInfoForm extends MemberEditBaseForm {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_user_directory_edit_my_info';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {
    // Set the theme template.
    $form['#theme'] = 'local44_user_directory_member_edit_my_info_form';

    $form['my_information']['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];

    $form['my_information']['first_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('First Name'),
      '#default_value' => $member ? $member->getFirstName() : '',
    ];

    $form['my_information']['middle_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Middle'),
      '#default_value' => $member ? $member->getMiddleName() : '',
    ];

    $form['my_information']['last_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Last Name'),
      '#required' => TRUE,
      '#default_value' => $member ? $member->getLastName() : '',
    ];

    $form['my_information']['member_status'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Status'),
      '#default_value' => $member ? $member->getMemberStatus() : '',
    ];

    $form['my_information']['member_standing'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Standing'),
      '#default_value' => $member ? $member->getMemberStanding() : '',
    ];

    $form['my_information']['union_number'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Card No'),
      '#default_value' => $member ? $member->getUnionNumber() : '',
    ];

    $form['my_information']['aka'] = [
      '#type' => 'textfield',
      '#title' => $this->t('AKA'),
      '#default_value' => $member ? $member->getAka() : '',
      '#states' => [
        'required' => [
          [':input[name="name_display_format"]' => ['value' => 'aka']],
          [':input[name="name_display_format"]' => ['value' => 'aka_full_name']],
        ],
      ],
    ];

    $form['my_information']['primary_craft'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Craft(s)'),
      '#default_value' => $member ? $member->getCraft() : '',
    ];

    $form['my_information']['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#required' => TRUE,
      '#default_value' => $member ? $member->getEmail() : '',
    ];

    $form['my_information']['name_display_format'] = [
      '#type' => 'select',
      '#title' => $this->t('Name listing preference'),
      '#options' => [
        'full_name' => $this->t('Full Name'),
        'aka' => $this->t('AKA'),
        'aka_full_name' => $this->t('AKA + Full Name'),
      ],
      '#default_value' => $member ? $member->getNameDisplayFormat() : 'full_name',
      '#description' => $this->t('Name pattern shows how your name is listed in the directory.'),
    ];

    $form['my_information']['address'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Address'),
      '#default_value' => $member ? $member->getAddress() : '',
    ];

    $form['my_information']['city'] = [
      '#type' => 'textfield',
      '#title' => $this->t('City'),
      '#default_value' => $member ? $member->getCity() : '',
    ];

    $form['my_information']['state'] = [
      '#type' => 'textfield',
      '#title' => $this->t('State'),
      '#default_value' => $member ? $member->getState() : '',
    ];

    $form['my_information']['zip'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Zipcode'),
      '#default_value' => $member ? $member->getZip() : '',
    ];

    $form['my_information']['home_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Home Phone'),
      '#default_value' => $member ? $member->getHomePhone() : '',
    ];

    $form['my_information']['cell_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Cell Phone'),
      '#default_value' => $member ? $member->getCellPhone() : '',
    ];

    $form['my_information']['member_recall_status'] = [
      '#type' => 'tel',
      '#title' => $this->t('Work Status'),
      '#default_value' => $member ? $member->getRecallStatus() : '',
    ];

    $form['my_information']['emergency_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Emergency Contact (Name, Relationship, Phone No.'),
      '#default_value' => $member ? $member->getEmergencyPhone() : '',
    ];

    $form['my_information']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    // Add validation logic if needed.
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
      $this->messenger()->addError($this->t('Failed to update Information. Please check your input and try again..!'));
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
