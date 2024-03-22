<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a Local44 User Directory form.
 */
final class FutureShowFilter extends FormBase
{

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_future_show_filter';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {
    $form['search_by'] = [
      '#type' => 'select',
      '#title' => $this->t('Search By'),
      '#options' => [
        'All' => $this->t('All'),
        'ShowType' => $this->t('Show Type'),
        'ProjectName' => $this->t('Project Name'),
        'PayrollCompany' => $this->t('Payroll Company'),
        'StartDateString' => $this->t('Start Date'),
        'EndDateString' => $this->t('End Date'),
        'Notes' => $this->t('Notes'),
        'Studio' => $this->t('Studio'),
        'Location' => $this->t('Location'),
        'SetDecorator' => $this->t('Set Decorator'),
        'LeadPerson' => $this->t('Lead Person'),
        'PropMaster' => $this->t('Prop Master'),
        'AssistantPropMaster' => $this->t('Assistant Prop Master'),
        'ConstructionCoordinator' => $this->t('Construction Coordinator'),
        'GeneralForman' => $this->t('General Foreman'),
        'SpecialEffects' => $this->t('Special Effects'),
        'ProductionPhone' => $this->t('Production Phone'),
        'AltProductionPhone' => $this->t('Alt Production Phone'),
        'ConstructionPhone' => $this->t('Construction Phone'),
        'ContractLink' => $this->t('Contract Link'),
      ],
      '#required' => TRUE,
    ];

    $form['search_value'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Search Value'),
      '#required' => TRUE,
      '#states' => [
        'visible' => [
          ':input[name="search_by"]' => ['!value' => 'All'],
        ],
      ],
    ];

    $form['sort_by'] = [
      '#type' => 'select',
      '#title' => $this->t('Sort By'),
      '#options' => [
        'DateEnteredString' => $this->t('Date Entered'),
        'Title' => $this->t('Title'),
        'ProjectType' => $this->t('Project Type'),
        'Studio' => $this->t('Studio'),
        'Company' => $this->t('Company'),
        'Address' => $this->t('Address'),
        'City' => $this->t('City'),
        'State' => $this->t('State'),
        'Zip' => $this->t('Zip'),
        'Phone' => $this->t('Phone'),
        'Fax' => $this->t('Fax'),
        'Email' => $this->t('Email'),
        'Start' => $this->t('Start'),
        'Location' => $this->t('Location'),
        'Producer' => $this->t('Producer'),
        'Director' => $this->t('Director'),
        'UPM' => $this->t('UPM'),
        'UnionName' => $this->t('Union Name'),
        'ProjectDescription' => $this->t('Project Description'),
        'CrewFilledOrNeeded' => $this->t('Crew Filled or Needed'),
        'CallBack' => $this->t('Call Back'),
      ],
      '#required' => TRUE,
    ];

    $form['sort_order'] = [
      '#type' => 'select',
      '#title' => $this->t('Sort Order'),
      '#options' => [
        '' => $this->t(''),
        'asc' => $this->t('Ascending'),
        'desc' => $this->t('Descending'),
      ],
    ];

    $form['actions']['#type'] = 'actions';
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void
  {
    // @todo Validate the form here.
    // Example:
    // @code
    //   if (mb_strlen($form_state->getValue('message')) < 10) {
    //     $form_state->setErrorByName(
    //       'message',
    //       $this->t('Message should be at least 10 characters.'),
    //     );
    //   }
    // @endcode
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void
  {
    $this->messenger()->addStatus($this->t('The message has been sent.'));
    $form_state->setRedirect('<front>');
  }
}
