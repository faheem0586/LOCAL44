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
final class EditResumeForm extends MemberEditBaseForm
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
   $form['#theme'] = 'local44_user_directory_member_edit_resume_form';

    //Fifth tab.Resume
    $form['resume']['resume_upload'] = [
     '#type' => 'file',
     '#title' => $this->t('Resume File Upload'),
     '#description' => $this->t('Upload your resume file here. <span class="gray-2">Please Note:</span> Your file must be of docx, doc, pdf type. Your file should exceed 1 KB. Your file should not exceed 5 MBs. By uploading, you certify that you have the right to distribute this file.'),
   ];
   $form['resume']['display_resume'] = [
     '#type' => 'checkbox',
     '#title' => $this->t('Display Resume to Public'),
   ];
   $form['resume']['resume_details'] = [
     '#type' => 'textarea',
     '#title' => $this->t('Resume'),
     '#maxlength' => 4000,
     '#minlength' => 0,
   ];
   $form['resume']['resume_update'] = [
     '#type' => 'submit',
     '#value' => $this->t('Update'),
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
    $this->messenger()->addStatus($this->t('Resume Form submitted.'));
    $form_state->setRedirect('<front>');
  }

  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values['resume'] as $field => $val) {
      $data[$field] = $val;
    } 
    return $data;
  }
 
}
