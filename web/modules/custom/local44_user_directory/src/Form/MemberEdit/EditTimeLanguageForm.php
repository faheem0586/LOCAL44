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
final class EditTimeLanguageForm extends MemberEditBaseForm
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
   $form['#theme'] = 'local44_user_directory_member_edit_time_language_form';

   $form['time_zone_language']['time_zone'] = [
    '#type' => 'select',
    '#title' => $this->t('Time Zone'),
    '#options' => [
    'use-default' => $this->t('Use Default'), 
    ],
  ]; 

  $form['time_zone_language']['frontend_language'] = [
    '#type' => 'select',
    '#title' => $this->t('Frontend Language'),
    '#options' => [
    'use-default' => $this->t('English (USA)'), 
    ],
    ];

  $form['time_zone_language']['backend_language'] = [
    '#type' => 'select',
    '#title' => $this->t(' Backend Language '),
    '#options' => [
    'use-default' => $this->t('English (USA)'), 
    ],
    ];

  $form['time_zone_language']['accept_low_scale'] = [
    '#type' => 'checkbox',
    '#title' => $this->t('Accept Low Scale'),
     '#id' => 'accept-low-scale',
    ];

  $form['time_zone_language']['update'] = [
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
    $this->messenger()->addStatus($this->t('My time_zone_language Form submitted.'));
    $form_state->setRedirect('<front>');
  }

  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values['time_zone_language'] as $field => $val) {
      $data[$field] = $val;
    } 
    return $data;
  } 

}
