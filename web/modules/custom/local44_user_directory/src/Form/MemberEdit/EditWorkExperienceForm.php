<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

/**
 * Provides a Local44 User Directory Work Experience form.
 */
final class EditWorkExperienceForm extends MemberEditBaseForm {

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
    return 'local44_user_directory_edit_work_experience_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array {

    // Set the theme template.
    $form['#theme'] = 'local44_user_directory_member_edit_work_experience_form';

    $form['work_experience'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Work Experience'),
    ];
    $form['work_experience']['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];

    $form['work_experience']['project_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Project Name'),
      '#required' => TRUE,
    ];

    $form['work_experience']['start_date'] = [
      '#type' => 'date',
      '#title' => $this->t('Start Date'),
      '#date_format' => 'm/d/Y',
      '#required' => TRUE,
    ];

    $form['work_experience']['end_date'] = [
      '#type' => 'date',
      '#title' => $this->t('End Date'),
      '#date_format' => 'm/d/Y',
    ];

    // $form['work_experience']['short_description'] = [
    //   '#type' => 'textarea',
    //   '#title' => $this->t('Short Description'),
    //   '#maxlength' => 200,
    //   '#minlength' => 0,
    // ];

    $form['work_experience']['project_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Project Type'),
      '#options' => $this->memberApi->getProjectTypes(),
      '#empty_option' => $this->t('Please select'),
      '#required' => TRUE,
    ];

    $form['work_experience']['payroll_company'] = [
      '#type' => 'select',
      '#title' => $this->t('Payroll Company'),
      '#options' => $this->memberApi->getPayrollCompanies(),
      '#empty_option' => $this->t('Please select'),
      '#required' => TRUE,
    ];

    $form['work_experience']['save'] = [
      '#type' => 'submit',
      '#value' => $this->t('ADD PROJECT'),
    ];

    $work_history = $member ? $this->memberApi->getWorkHistory($member->getUserId()) : NULL;
    $form['#work_history'] = $work_history ? $this->mapWorkHistoryStatus($work_history) : NULL;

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
    $response = $this->memberApi->submitWorkExperience($data);
    if ($response['success']) {
      $this->messenger()->addMessage($this->t($response['message']));
    }
    else {
      $this->messenger()->addError($this->t('Failed to update Work Experience. Please check your input and try again..!'));
    }
    // $options = [
    //   'fragment' => 'work-experience-tab',
    // ];

    // $form_state->setRedirect('local44_user_directory.member_edit',
    //    ['member' => $data['user_id']],
    //    $options
    //  );

  }

  /**
   * Get the date from the Form inputs.
   */
  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values as $field => $val) {
      $data[$field] = $val;
    }
    return $data;
  }

  /**
   * Maps update_record values to human-readable labels.
   *
   * @param array $work_history
   *   The work history array.
   *
   * @return array
   *   The updated work history array with status labels.
   */
  private function mapWorkHistoryStatus(array $work_history): array {
    foreach ($work_history as &$history) {
      $history['update_record_label'] = match ($history['update_record']) {
        '1'   => 'Unconfirmed',
        '-1'  => 'Disapproved',
        '-2'  => 'Dup submit',
        '0', '' => 'Confirmed',
        default => '',
      };
    }
    unset($history);
    return $work_history;
  }

}
