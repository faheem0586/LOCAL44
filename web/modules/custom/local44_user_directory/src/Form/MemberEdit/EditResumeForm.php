<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\file\Entity\File;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Local44 User Directory My Information form.
 */
final class EditResumeForm extends MemberEditBaseForm {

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
    return 'local44_user_directory_edit_resume_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {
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
    $form['#theme'] = 'local44_user_directory_member_edit_resume_form';
    $user_id = $this->member ? $this->member->getUserId() : NULL;

    // Fifth tab.Resume.
    $form['resume']['resume_upload'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('Resume File Upload'),
      '#description' => $this->t('Upload your resume file here.
          <span class="gray-2">Please Note:</span> Your file must be of docx, doc, pdf type.
          Your file should exceed 1 KB. Your file should not exceed 5 MBs.
          By uploading, you certify that you have the right to distribute this file.'),
      '#upload_location' => 'public://resume/' . $user_id,
      '#default_value' => $resume ? [$resume->id()] : [],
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
    $form['resume']['resume_update'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    $this->member = $member;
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
