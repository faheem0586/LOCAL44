<?php

namespace Drupal\local44_misc\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Hero Section Config Form.
 */
class HeroSectionConfigForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames() {
    return ['local44_misc.hero'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'hero_config_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.hero');

    $form['hero_image_size'] = [
      '#type' => 'select',
      '#title' => $this->t('Hero Image Size'),
      '#default_value' => $config->get('hero_image_size') ?: '1',
      '#options' => [
        '3' => $this->t('Small'),
        '2' => $this->t('Medium'),
        '1' => $this->t('Full'),
      ],
      '#description' => $this->t('Configure the size of the image shown in the hero section. <br>
       ( Note: This configuration affects all the hero sections except that of the landing page. )'),
    ];

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $config = $this->config('local44_misc.hero');
    $config->set('hero_image_size', $form_state->getValue('hero_image_size'));
    $config->save();

    parent::submitForm($form, $form_state);
  }

}
