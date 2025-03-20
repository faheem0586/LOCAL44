<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Ajax\OpenModalDialogCommand;
use Drupal\file\Entity\File;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Local44 User Directory Membership Visibility form.
 */
final class MembershipVisibilityForm extends MemberEditBaseForm {

  /**
   * The member object.
   *
   * @var object
   */
  protected $member;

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

    $member_user = NULL;
    if (isset($member)) {
      $member_user = $member->loadDrupalUser();
      $remove_button = $form_state->getTriggeringElement() ? $form_state->getTriggeringElement()['#parents'][1] : NULL;
      if ($remove_button === 'remove_button') {
        $member_user->setResume(NULL);
        $member_user->save();
      }
    }
    $resume = $member_user ? $member_user->getResume() : NULL;

    // Set the theme template.
    $user_id = $this->member ? $this->member->getUserId() : NULL;
    $form['#theme'] = 'local44_user_directory_membership_visibility_form';
    
    $form['resume']['resume_upload'] = [
      '#type' => 'managed_file',
      '#upload_location' => 'public://resume/' . $user_id,
      '#default_value' => $resume ? [$resume->id()] : [],
      '#attributes' => [
        'class' => ['custom-button'],
        'id' => 'resume-upload',
      ],
    ];

    $form['resume']['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];
  
    // $form['resume']['resume_details'] = [
    //   '#type' => 'text_format',
    //   '#title' => $this->t('Resume'),
    //   '#format' => 'full_html',
    //   '#title_display' => 'invisible',
    //   '#allowed_formats' => ['full_html'],
    //   '#default_value' => $member ? $member->getResume() : NULL,
    // ];

    $form['html_upload'] = [
      '#type' => 'button',
      '#value' => $this->t('Build Page'),
      '#disabled' => TRUE,
      '#attributes' => [
        'class' => ['custom-button-text'],
      ],
    ];

    $resume_display = [
      'pdf' => $this->t('PDF'),
      'html' => $this->t('HTML'),
    ];

    $resume_display = $form_state->get('resume_display') ?? 'pdf';

    $form['resume_display'] = [
      '#type' => 'radios',
      '#title' => $this->t('Display'),
      '#options' => [
        'pdf' => $this->t('PDF'),
        'html' => $this->t('HTML'),
      ],
      '#default_value' => $resume_display,
    ];

    $this->member = $member;
    $form['visibility_resume'] = [
      '#type' => 'radios',
      '#title' => $this->t('View By'),
      '#options' => $visibility_options,
      '#default_value' => $member ? $member->getResumeVisibility() : 'private',
    ];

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
     // Save the resume_display value to form state.
    $resume_display = $form_state->getValue('resume_display');
    $form_state->set('resume_display', $resume_display);

    try {
      // Check if the member exists.
      if (!$this->member) {
        throw new \Exception('Member not found & User_id as Null.');
      }

      // Retrieve form data.
      $data = $this->getFormData($form_state);

      // Process resume data.
      // $resumeData['resume'] = $data['resume_details']['value'];
      // $response = $this->memberApi->updateResume($this->member, $resumeData);

      // if ($response['success']) {
      //   $this->messenger()->addMessage($this->t($response['message']));
      // }
      // else {
      //   $this->messenger()->addError($this->t('Failed to update resume. Please check your input and try again..!'));
      // }

      // Handle file upload.
      $resume_upload = $data["resume_upload"];
      $file = NULL;
      if (!empty($resume_upload)) {
        $file = File::load($resume_upload[0]);
        $file->setPermanent();
        $file->save();

        $memberUser = $this->member->loadDrupalUser();
        $memberUser->setResume($file->id());
        $memberUser->save();
      }
      // For api user.
      $file_name = $file ? $file->getFilename() : 'NULL';
      \Drupal::service('local44_user_directory.member_api')->uploadResume($this->member->getUserId(), $file_name);
    }
    catch (\Exception $e) {
      // Handle exceptions and display an error message.
      $this->messenger()->addError($this->t($e->getMessage()));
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
