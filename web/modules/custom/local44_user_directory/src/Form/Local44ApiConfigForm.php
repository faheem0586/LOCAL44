<?php

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 *
 */
class Local44ApiConfigForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['local44_user_directory.local44_api'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'local44_api_config_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('local44_user_directory.local44_api');

    $form['api_host'] = [
      '#type' => 'textfield',
      '#title' => $this->t('API Host'),
      '#default_value' => $config->get('api_host'),
      '#description' => $this->t('Enter the API Host URL.'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->config('local44_user_directory.local44_api');
    $config->set('api_host', $form_state->getValue('api_host'));
    $config->save();

    parent::submitForm($form, $form_state);
  }

}
