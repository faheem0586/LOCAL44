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
final class EditUnionCardForm extends MemberEditBaseForm
{
 
  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_edit_union_card_form';
  }


  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $member = NULL): array
  { 
     // Set the theme template.
   $form['#theme'] = 'local44_user_directory_member_edit_union_card_form';

    //Third tab: Union Card.
    $form['union_card']['union_card_number'] = [
     '#type' => 'textfield',
     '#title' => $this->t('Union Card Number'),
   ];

   $form['union_card']['last_4ssn_digits'] = [
     '#type' => 'textfield',
     '#title' => $this->t('Last 4 SSN Digits'),
   ];

   $form['union_card']['membership_standing'] = [
     '#type' => 'textfield',
     '#title' => $this->t('Membership Standing'),

   ];

   $form['union_card']['membership_type'] = [
     '#type' => 'textfield',
     '#title' => $this->t(' Membership Type '),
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
    $this->messenger()->addStatus($this->t('My union_card Form submitted.'));
    $form_state->setRedirect('<front>');
  }

  protected function getFormData(FormStateInterface $form_state) {
    $data = [];
    $values = $form_state->getValues();
    foreach ($values['union_card'] as $field => $val) {
      $data[$field] = $val;
    } 
    return $data;
  }
 
}
