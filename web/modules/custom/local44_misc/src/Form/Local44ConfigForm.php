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

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.local44');
    $config->set('logo_url', $form_state->getValue('logo_url'));
    $config->save();

    parent::submitForm($form, $form_state);
  }

}
