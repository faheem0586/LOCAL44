<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form\MemberEdit;

use Drupal\local44_user_directory\Form\MemberEditBaseForm;
use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a Local44 User Directory Work Experience form.
 */
final class EditWorkExperienceForm extends MemberEditBaseForm
{

 protected $member;

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_edit_work_experience_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array
  {
        // Set the theme template.
   $form['#theme'] = 'local44_user_directory_member_edit_work_experience_form';

  $form['work_experience'] = [
    '#type' => 'fieldset',
    '#title' => $this->t('Work Experience'),
  ];
  $form['work_experience']['user_id'] = [
    '#type' => 'hidden',
    '#value' => $member ? $member->getUserId() : null,
  ];

  $form['work_experience']['project_name'] = [
    '#type' => 'textfield',
    '#title' => $this->t('Project Name'),
  ];

  $form['work_experience']['start_date'] = [
    '#type' => 'date',
    '#title' => $this->t('Start Date'),
    '#date_format' => 'm/d/Y',
  ];

  $form['work_experience']['end_date'] = [
    '#type' => 'date',
    '#title' => $this->t('End Date'),
    '#date_format' => 'm/d/Y',
  ];

  $form['work_experience']['short_description'] = [
    '#type' => 'textarea',
    '#title' => $this->t('Short Description'),
    '#maxlength' => 200,
    '#minlength' => 0,
  ];


$form['work_experience']['project_type'] = [
    '#type' => 'select',
    '#title' => $this->t('Project Type'),
    '#options' => $this->memberApi->getProjectTypes(),
    '#empty_option' => $this->t('- Select -'),
];



$form['work_experience']['payroll_company'] = [
    '#type' => 'select',
    '#title' => $this->t('Payroll Company'),
    '#options' => $this->memberApi->getPayrollCompanies(),
    '#empty_option' => $this->t('- Select -'),
];






  $form['work_experience']['save'] = [
    '#type' => 'submit',
    '#value' => $this->t('Save'),
  ];

  $work_history = is_null($member) ? NULL : $this->memberApi->getWorkHistory($member->getMemberId());
  $form['work_history'] = $work_history;

    $this->member = $member;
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
    // $response = $this->memberApi->updateWorkExperience($this->member);
    $this->memberApi->submitWorkExperience($data);
    $this->messenger()->addStatus($this->t('My work_experience Form submitted.'));
  }

  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values as $field => $val) {
      $data[$field] = $val;
    }
    return $data;
  }


}
