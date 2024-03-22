<?php

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a Local44 User Directory form.
 */
final class CurrentShowFilter extends FormBase
{

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_current_show_filter';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {
    $form_state->setMethod('GET');

    // Container for inline fields
    $form['container'] = [
      '#type' => 'container',
      '#attributes' => ['style' => 'display: flex;'],
    ];

    // Search By field
    $form['container']['search_by'] = [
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
      '#empty_option' => $this->t('- Select -'),
      '#default_value' => $selectedSortBy,
      '#attributes' => ['style' => 'width: 160px; margin-right: 15px;'],
    ];

    // Search Value field
    $form['container']['search_value'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Search Value'),
      '#states' => [
        'visible' => [
          ':input[name="search_by"]' => ['!value' => 'All'],
        ],
      ],
      '#attributes' => ['style' => 'width: 160px; margin-right: 15px;  margin-left: 15px;'],
    ];

    // Sort By field

    $form['container']['sort_by'] = [
      '#type' => 'select',
      '#title' => $this->t('Sort By'),
      '#options' => [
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
      '#empty_option' => $this->t('- Select -'),
      '#attributes' => ['style' => 'width: 160px; margin-right: 15px;  margin-left: 15px;'],
    ];

    // Sort Order field
    $form['container']['sort_order'] = [
      '#type' => 'radios',
      '#title' => $this->t('Sort Order'),
      '#options' => [
        'asc' => $this->t('Ascending'),
        'desc' => $this->t('Descending'),
      ],
      '#default_value' => 'asc',
    ];

    $form['container']['actions'] = [
      '#type' => 'actions',
      '#attributes' => ['style' => 'width: 100%; margin-top: 10px;'],
    ];

    $form['container']['actions']['submit'] = [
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
  }

/**
 * {@inheritdoc}
 */
public function submitForm(array &$form, FormStateInterface $form_state): void
{
    $values = $form_state->getValues();
    $searchBy = $values['container']['search_by'];
    $searchValue = $values['container']['search_value'];
    $sortBy = $values['container']['sort_by'];
    $sortOrder = $values['container']['sort_order'];
    $form_state->setValue('search_by', $searchBy);
    $form_state->setValue('search_value', $searchValue);
    $form_state->setValue('sort_by', $sortBy);
    $form_state->setValue('sort_order', $sortOrder);
    $form_state->setRebuild(TRUE);
}

}
