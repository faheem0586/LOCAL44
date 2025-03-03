<?php

namespace Drupal\local44_misc\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Defines a form to configure hero section settings.
 */
class Local44ConfigForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['local44_misc.local44'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'local44_config_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.local44');

    $form['logo_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Logo URL'),
      '#default_value' => $config->get('logo_url') ?? '',
      '#placeholder' => $this->t('e.g. https://example.com'),
      '#description' => $this->t('Enter URL for the logo.'),
    ];

    $form['retiree_identifier'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Identify Retiree Field'),
      '#default_value' => $config->get('retiree_identifier') ?? '',
      '#placeholder' => $this->t('e.g. Retired'),
      '#description' => $this->t("Enter the retiree field value that will identify the
       retiree state of a member in the members list from LOCAL44's server."),
    ];

    // Add checkbox to enable/disable cron.
    $form['enable_user_sync'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enable User Sync'),
      '#default_value' => $config->get('enable_user_sync') ?? '',
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.local44');
    $config->set('logo_url', $form_state->getValue('logo_url'));
    $config->set('retiree_identifier', $form_state->getValue('retiree_identifier'));
    $config->set('enable_user_sync', $form_state->getValue('enable_user_sync'));
    $config->save();

    parent::submitForm($form, $form_state);
  }

}
