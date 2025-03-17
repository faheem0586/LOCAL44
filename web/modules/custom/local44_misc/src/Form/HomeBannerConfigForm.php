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

    $form['configuration'] = [
      '#type' => 'fieldset',
      '#title' => $this->t('Configuration'),
    ];

    $form['configuration']['border_width'] = [
      '#type' => 'number',
      '#title' => $this->t('Border Width (px)'),
      '#min' => 0,
      '#default_value' => $config->get('border_width') ?: 0,
    ];

    $form['configuration']['border_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Border Color'),
      '#default_value' => $config->get('border_color') ?: '#000000',
    ];

    $form['configuration']['background_color'] = [
      '#type' => 'color',
      '#title' => $this->t('Background Color'),
      '#default_value' => $config->get('background_color') ?: '#ffffff',
    ];

    $form['configuration']['background_transparency'] = [
      '#type' => 'number',
      '#title' => $this->t('Background Transparency (%)'),
      '#min' => 0,
      '#max' => 100,
      '#default_value' => $config->get('background_transparency') ?: 100,
    ];

    $form['configuration']['transparency'] = [
      '#type' => 'number',
      '#title' => $this->t('Transparency (%)'),
      '#min' => 0,
      '#max' => 100,
      '#default_value' => $config->get('transparency') ?: 100,
    ];

    $form['configuration']['location'] = [
      '#type' => 'radios',
      '#title' => $this->t('Location'),
      '#options' => [
        'top' => $this->t('Top'),
        'bottom' => $this->t('Bottom'),
      ],
      '#default_value' => $config->get('location') ?: 'top',
    ];

    $form['configuration']['position'] = [
      '#type' => 'radios',
      '#title' => $this->t('Position'),
      '#options' => [
        'left' => $this->t('Left'),
        'center' => $this->t('Center'),
        'right' => $this->t('Right'),
      ],
      '#default_value' => $config->get('position') ?: 'center',
    ];

    $form['configuration']['width'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Banner Width (px or %)'),
      '#default_value' => $config->get('width') ?: '100%',
    ];

    $form['configuration']['height'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Banner Height (px or %)'),
      '#default_value' => $config->get('height') ?: 'auto',
    ];

    $form['configuration']['floating'] = [
      '#type' => 'radios',
      '#title' => $this->t('Floating'),
      '#options' => [
        'none' => $this->t('None'),
        'left' => $this->t('Left'),
        'right' => $this->t('Right'),
      ],
      '#default_value' => $config->get('floating') ?? 'none',
    ];

    $form['configuration']['sticky'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Sticky'),
      '#default_value' => $config->get('sticky'),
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
      ->set('border_width', $form_state->getValue('border_width'))
      ->set('border_color', $form_state->getValue('border_color'))
      ->set('background_color', $form_state->getValue('background_color'))
      ->set('background_transparency', $form_state->getValue('background_transparency'))
      ->set('transparency', $form_state->getValue('transparency'))
      ->set('location', $form_state->getValue('location'))
      ->set('position', $form_state->getValue('position'))
      ->set('width', $form_state->getValue('width'))
      ->set('height', $form_state->getValue('height'))
      ->set('floating', $form_state->getValue('floating'))
      ->set('sticky', $form_state->getValue('sticky'))
      ->save();

    parent::submitForm($form, $form_state);
  }

}
