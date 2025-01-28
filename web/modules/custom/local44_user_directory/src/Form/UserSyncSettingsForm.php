<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Local44 User Directory settings for this site.
 */
class UserSyncSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['local44_user_sync.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'user_sync_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('local44_user_sync.settings');
    $form['user_sync_url'] = [
      '#type' => 'textfield',
      '#title' => $this->t('User Sync URL'),
      '#default_value' => $config->get('user_sync_url'),
      '#required' => TRUE,
    ];
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $this->config('local44_user_sync.settings')
      ->set('user_sync_url', $form_state->getValue('user_sync_url'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
