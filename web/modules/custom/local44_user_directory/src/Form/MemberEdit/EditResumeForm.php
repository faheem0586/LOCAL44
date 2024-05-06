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
    $member_user = $member->loadDrupalUser();

    $remove_button = $form_state->getTriggeringElement() ? $form_state->getTriggeringElement()['#parents'][1] : NULL;
    if ($remove_button === 'remove_button') {
      $member_user->setResume(NULL);
      $member_user->save();
    }

    $resume = $member_user->getResume();
    $file = $resume ? File::load($resume->id()) : NULL;

    // Set the theme template.
    $form['#theme'] = 'local44_user_directory_member_edit_resume_form';

    // Fifth tab.Resume.
    $form['resume']['resume_upload'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('Resume File Upload'),
      '#description' => $this->t('Upload your resume file here. 
          <span class="gray-2">Please Note:</span> Your file must be of docx, doc, pdf type. 
          Your file should exceed 1 KB. Your file should not exceed 5 MBs. 
          By uploading, you certify that you have the right to distribute this file.'),
      '#upload_location' => 'private://resume_files',
      '#default_value' => $file ? [$file->id()] : [],
    ];

    $form['resume']['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];
    $form['resume']['resume_details'] = [
      '#type' => 'text_format',
      '#title' => $this->t('Resume'),
      '#maxlength' => 4000,
      '#minlength' => 0,
      '#format' => 'full_html',
      '#title_display' => 'invisible',
      '#allowed_formats' => ['full_html'],
      '#required' => TRUE,
      '#default_value' => $member ? $member->getResume() : NULL,
    ];
    $form['resume']['resume_update'] = [
      '#type' => 'submit',
      '#value' => $this->t('Save'),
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
    $data = $this->getFormData($form_state);
    $resumeData['resume'] = $data['resume_details']['value'];
    $response = $this->memberApi->updateResume($this->member, $resumeData);
    if ($response['success']) {
      $this->messenger()->addMessage($this->t($response['message']));
    }
    else {
      $this->messenger()->addError($this->t('Failed to update resume. Please check your input and try again..!'));
    }
    $options = [
      'fragment' => 'resume-tab',
    ];

    $form_state->setRedirect('local44_user_directory.member_edit',
       ['member' => $data['user_id']],
        $options
    );

    $resume_upload = $data["resume_upload"];
    if (!empty($resume_upload)) {
      $file = File::load($resume_upload[0]);
      $file->setPermanent();
      $file->save();

      $memberUser = $this->member->loadDrupalUser();
      $memberUser->setResume($file->id());
      $memberUser->save();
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
