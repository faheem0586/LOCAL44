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

    $form['my_information']['first_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('First Name'),
      '#default_value' => $member ? $member->getFirstName() : '',
    ];

    $form['my_information']['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];

    $form['my_information']['last_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Last Name'),
      '#required' => TRUE,
      '#default_value' => $member ? $member->getLastName() : '',
    ];

    $form['my_information']['aka'] = [
      '#type' => 'textfield',
      '#title' => $this->t('AKA'),
      '#required' => TRUE,
      '#default_value' => $member ? $member->getAka() : '',
    ];

    $form['my_information']['primary_craft'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Primary Craft'),
      '#default_value' => $member ? $member->getCraft() : '',
    ];

    $form['my_information']['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#required' => TRUE,
      '#default_value' => $member ? $member->getEmail() : '',
    ];

    $form['my_information']['name_pattern'] = [
      '#type' => 'select',
      '#title' => $this->t('Name Pattern'),
      '#options' => [
        'full_name' => $this->t('Full Name'),
        'aka' => $this->t('AKA'),
        'aka_full_name' => $this->t('AKA + Full Name'),
      ],
      '#default_value' => $member ? $member->getNamePattern() : 'full_name',
      '#description' => $this->t('Name pattern shows how your name is listed in the directory.'),
    ];

    $form['my_information']['is_available_for_work'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Available For Work'),
      '#description' => $this->t('Check the box if this member is available for work.'),
      '#default_value' => $member ? $member->getAvailableForWork() : '',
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
      '#title' => $this->t('Zip'),
      '#default_value' => $member ? $member->getZip() : '',
    ];

    $form['my_information']['home_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Home Phone'),
      '#default_value' => $member ? $member->getHomePhone() : '',
    ];

    $form['my_information']['work_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Work Phone'),
      '#default_value' => $member ? $member->getWorkPhone() : '',
    ];

    $form['my_information']['cell_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Cell Phone'),
      '#default_value' => $member ? $member->getCellPhone() : '',
    ];

    $form['my_information']['emergency_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Emergency Contact'),
      '#default_value' => $member ? $member->getEmergencyPhone() : '',
    ];

    $form['my_information']['other_phone'] = [
      '#type' => 'tel',
      '#title' => $this->t('Other Phone'),
      '#default_value' => $member ? $member->getOtherPhone() : '',
    ];

    $form['my_information']['fax'] = [
      '#type' => 'tel',
      '#title' => $this->t('Fax'),
      '#default_value' => $member ? $member->getFax() : '',
    ];

    $form['my_information']['pager'] = [
      '#type' => 'tel',
      '#title' => $this->t('Pager'),
      '#default_value' => $member ? $member->getPager() : '',
    ];

    $form['my_information']['website'] = [
      '#type' => 'url',
      '#title' => $this->t('Website'),
      '#default_value' => $member ? $member->getWebsite() : '',
    ]; 

    // $form['my_information']['visibility_name'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Name Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getNameVisibility() : 'private',
    // ];
    
    // $form['my_information']['visibility_profile_picture'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Profile Picture Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getProfilePictureVisibility() : 'private',
    // ];

    // $form['my_information']['visibility_cell'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Cell Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getCellVisibility() : 'private',
    // ];

    // $form['my_information']['visibility_email'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Email Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getEmailVisibility() : 'private',
    // ];

    // $form['my_information']['visibility_website'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Website Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getWebsiteVisibility() : 'private',
    // ];

    // $form['my_information']['visibility_resume'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Resume Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getResumeVisibility() : 'private',
    // ];

    // $form['my_information']['visibility_availability'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Availability Visibility'),
    //   '#options' => [
    //     'private' => $this->t('Private 🔒'),
    //     'public' => $this->t('Public 🌏︎'),
    //     'members' => $this->t('Member 👥'),
    //   ],
    //   '#default_value' => $member ? $member->getAvailabilityVisibility() : 'private',
    // ];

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
   *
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
