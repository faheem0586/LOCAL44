<?php

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Form\MemberEditBaseForm;

class EditWorkHistoryProject extends MemberEditBaseForm{

  /**
   * @var int
   */
  protected $projectId;

  /**
   * @var \Drupal\local44_user_directory\Entity\Member
   */
  protected $member;

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'local44_user_directory_edit_work_history_project';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL, $project_id = NULL) {
    $this->projectId = $project_id;
    $this->member = $member;
    $work_history = $member ? $this->memberApi->getWorkHistory($member->getUserId()) : NULL;
    $project = $this->getProject($work_history, $project_id);
    $form['work_experience'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Work Experience'),
    ];
    $form['work_experience']['user_id'] = [
      '#type' => 'hidden',
      '#value' => $member ? $member->getUserId() : NULL,
    ];

    $form['work_experience']['dates_wrapper'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['work_history-dates']],
    ];

    $form['work_experience']['dates_wrapper']['start_date'] = [
      '#type' => 'date',
      '#title' => $this->t('Start Date'),
      '#date_format' => 'm/d/Y',
      '#required' => TRUE,
      '#default_value' => $project ? $this->getFormattedDate($project['start_date']) : NULL,
      '#disabled' => $project ? TRUE : FALSE,
      '#attributes' => ['class' => ['work_history']],
    ];

    $form['work_experience']['dates_wrapper']['end_date'] = [
      '#type' => 'date',
      '#title' => $this->t('End Date'),
      '#date_format' => 'm/d/Y',
      '#default_value' => $project ? $project['end_date'] : NULL,
      '#attributes' => ['class' => ['work_history']],
    ];

    $form['work_experience']['project_wrapper'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['work_history-dates']],
    ];

    $form['work_experience']['project_wrapper']['project_type'] = [
      '#type' => 'select',
      '#title' => $this->t('Project Type'),
      '#options' => $this->memberApi->getProjectTypes(),
      '#empty_option' => $this->t('Please select'),
      '#required' => TRUE,
      '#default_value' => $project ? $project['project_type'] : NULL,
      '#disabled' => $project ? TRUE : FALSE,
      '#attributes' => ['class' => ['work_history']],
    ];

    $form['work_experience']['project_wrapper']['project_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Project Name'),
      '#required' => TRUE,
      '#default_value' => $project ? $project['project_name'] : NULL,
      '#disabled' => $project ? TRUE : FALSE,
      '#attributes' => ['class' => ['work_history']],
    ];

    $form['work_experience']['payroll_wrapper'] = [
      '#type' => 'container',
      '#attributes' => ['class' => ['work_history-dates']],
    ];

    $form['work_experience']['payroll_wrapper']['payroll_company'] = [
      '#type' => 'select',
      '#title' => $this->t('Payroll Company'),
      '#options' => $this->memberApi->getPayrollCompanies(),
      '#empty_option' => $this->t('Please select'),
      '#required' => TRUE,
      '#default_value' => $project ? $project['payroll_company'] : NULL,
      '#disabled' => $project ? TRUE : FALSE,
      '#attributes' => ['class' => ['work_history']],
    ];

    $form['work_experience']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Save'),
      '#attributes' => ['class' => ['work_history-btn']],
    ];

    return $form;
  }

  /**
   * Get the formatted date.
   */
  protected function getFormattedDate($date) {
    return $date ? date('Y-m-d', strtotime($date)) : NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $data = $this->getFormData($form_state);
    $project_id = $this->projectId;
    $user_id = $this->member->getUserId();

    $response = $this->memberApi->updateWorkHistoryProject($user_id, $project_id, $data);
    if (@$response['success']) {
      $this->messenger()->addMessage($this->t($response['message']));
    }
    else {
      $this->messenger()->addError($this->t('Failed to update Work History Project. Please check your input and try again..!'));
    }

    $form_state->setRedirect('local44_user_directory.edit_work_experience_form');
  }

  /**
   * Get the form data.
   */
  protected function getFormData(FormStateInterface $form_state) {
    $values = $form_state->getValues();
    $data = [
      'end_date' => $values['end_date'],
    ];

    return $data;
  }

  /**
   * Get the project.
   */
  protected function getProject($work_history, $project_id) {
    foreach ($work_history as $project) {
      if ($project['member_project_id'] == $project_id) {
        return $project;
      }
    }
    return NULL;
  }


}
