<?php

namespace Drupal\local44_misc\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Home Banner Config Form.
 */
class HomeBannerConfigForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['local44_misc.home_banner'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'home_banner_config_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.home_banner');
    $form['banner_text'] = [
      '#type' => 'text_format',
      '#title' => $this->t('Banner Text'),
      '#default_value' => $config->get('banner_text')['value'],
      '#format' => $config->get('banner_text')['format'] ?: 'full_html',
      '#rows' => 5,
    ];

    $form['enable'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Enable'),
      '#default_value' => $config->get('enable'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.home_banner');
    $config
      ->set('enable', $form_state->getValue('enable'))
      ->set('banner_text', $form_state->getValue('banner_text'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
