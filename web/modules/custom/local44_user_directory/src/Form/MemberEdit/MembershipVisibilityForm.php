<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Local44 User Directory Membership Visibility form.
 */
final class MembershipVisibilityForm extends MemberEditBaseForm {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_user_directory_membership_visibility';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {
    // Set the theme template.
    $form['#theme'] = 'local44_user_directory_membership_visibility_form';

    $form['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];

    $form['email'] = [
      '#type' => 'hidden',
      '#default_value' => $member ? $member->getEmail() : '',
    ];

    $form['optout_directory'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Opt out of directory listing'),
      '#default_value' => $member ? $member->getDirectoryAvailability() : 'FALSE',
    ];

    // $form['visibility_availability'] = [
    //   '#type' => 'checkbox',
    //   '#title' => $this->t('Show my availability'),
    //   '#default_value' => $member ? $member->getAvailabilityVisibility() : 'FALSE',
    //   '#disabled' => TRUE,
    // ];

    // $form['visibility_headshot'] = [
    //   '#type' => 'checkbox',
    //   '#title' => $this->t('Show my headshot'),
    //   '#default_value' => 'FALSE',
    //   '#disabled' => TRUE,
    // ];

    $visibility_options = [
      'private' => $this->t('Private'),
      'members' => $this->t('Members'),
      'public' => $this->t('Public'),
    ];

    $form['visibility_website'] = [
      '#type' => 'radios',
      '#title' => $this->t('Website'),
      '#options' => $visibility_options,
      '#default_value' => $member ? $member->getWebsiteVisibility() : 'private',
    ];

    $form['visibility_resume'] = [
      '#type' => 'radios',
      '#title' => $this->t('Resume'),
      '#options' => $visibility_options,
      '#default_value' => $member ? $member->getResumeVisibility() : 'private',
      '#disabled' => TRUE,
    ];

    $form['visibility_email'] = [
      '#type' => 'radios',
      '#title' => $this->t('Email'),
      '#options' => $visibility_options,
      '#default_value' => $member ? $member->getEmailVisibility() : 'private',
    ];

    $form['visibility_cell'] = [
      '#type' => 'radios',
      '#title' => $this->t('Cell'),
      '#options' => $visibility_options,
      '#default_value' => $member ? $member->getCellVisibility() : 'private',
    ];

    // $form['visibility_profile_picture'] = [
    //   '#type' => 'radios',
    //   '#title' => $this->t('Photo'),
    //   '#options' => $visibility_options,
    //   '#default_value' => $member ? $member->getProfilePictureVisibility() : 'private',
    // ];

    // Add submit button.
    $form['submit'] = [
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
      $this->messenger()->addError($this->t('Failed to update Visibility Information. Please check your input and try again..!'));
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
   * Helper function to extract form data.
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
