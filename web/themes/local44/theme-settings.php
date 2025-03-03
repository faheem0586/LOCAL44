<?php

/**
 * @file
 * Theme settings for Local44 theme.
 */

use Drupal\Core\File\FileSystemInterface;
use Drupal\Core\Form\FormStateInterface;

/**
 * Implements hook_form_system_theme_settings_alter().
 */
function local44_form_system_theme_settings_alter(&$form, FormStateInterface $form_state, $form_id = NULL) {
  // Work-around for a core bug affecting admin themes. See issue #943212.
  if (isset($form_id)) {
    return;
  }

  // Get the theme handler service.
  $theme = \Drupal::theme()->getActiveTheme()->getName();

  // Custom logo settings for My Domain.
  $form['local44_domain_logo'] = [
    '#type' => 'details',
    '#title' => t('Logo image for My Domain'),
    '#open' => TRUE,
  ];

  $form['local44_domain_logo']['local44_my_default_logo'] = [
    '#type' => 'checkbox',
    '#title' => t('Use the domain logo supplied by the theme'),
    '#default_value' => theme_get_setting('domain_logo.use_default', $theme),
    '#tree' => FALSE,
  ];

  $form['local44_domain_logo']['settings'] = [
    '#type' => 'container',
    '#states' => [
      'invisible' => [
        'input[name="local44_my_default_logo"]' => ['checked' => TRUE],
      ],
    ],
  ];

  $form['local44_domain_logo']['settings']['local44_my_domain_logo_path'] = [
    '#type' => 'textfield',
    '#title' => t('Path to custom domain logo'),
    '#default_value' => theme_get_setting('domain_logo.path', $theme),
  ];

  $form['local44_domain_logo']['settings']['local44_my_domain_logo_upload'] = [
    '#type' => 'file',
    '#title' => t('Upload domain logo image'),
    '#default_value' => theme_get_setting('local44_my_domain_logo_upload'),
    '#description' => t("If you don't have direct file access to the server, use this field to upload your domain logo."),
    '#upload_validators' => [
      'FileExtension' => [
        'extensions' => 'png gif jpg jpeg apng svg',
      ],
    ],
  ];

  // Add validate and submit handlers.
  $form['#validate'][] = 'local44_theme_settings_validate';
  $form['#submit'][] = 'local44_theme_settings_submit';
  $form['local44_site_slogan'] = [
    '#type'          => 'textfield',
    '#title'         => t('Site Slogan'),
    '#default_value' => theme_get_setting('local44_site_slogan'),
    '#description'   => t("The site slogan text that will go in the footer."),
  ];

  $form['local44_company_address'] = [
    '#type'          => 'textfield',
    '#title'         => t('Company Address'),
    '#default_value' => theme_get_setting('local44_company_address'),
    '#description'   => t("The company address that will go in the footer."),
  ];
  $form['local44_company_phone'] = [
    '#type'          => 'textfield',
    '#title'         => t('Compay Phone'),
    '#default_value' => theme_get_setting('local44_company_phone'),
    '#description'   => t("The company phone number that will go in the footer."),
  ];
  $form['local44_company_email'] = [
    '#type'          => 'textfield',
    '#title'         => t('Company Email'),
    '#default_value' => theme_get_setting('local44_company_email'),
    '#description'   => t("The company email that will go in the footer."),
  ];

  $form['local44_site_copyright'] = [
    '#type'          => 'textfield',
    '#title'         => t('Site Copyright'),
    '#default_value' => theme_get_setting('local44_site_copyright'),
    '#description'   => t("The copyright text that will go in the footer."),
  ];

}

/**
 * Validation handler for theme settings form.
 */
function local44_theme_settings_validate($form, FormStateInterface $form_state) {
  $validators = ['FileExtension' => ['extensions' => 'png gif jpg jpeg apng svg']];

  if ($file = file_save_upload('local44_my_domain_logo_upload', $validators, FALSE, 0)) {
    $directory = 'public://domain-logos';
    $file_system = \Drupal::service('file_system');
    $file_system->prepareDirectory($directory, FileSystemInterface::CREATE_DIRECTORY);

    try {
      $destination = $directory . '/' . $file_system->basename($file->getFileUri());
      $file = \Drupal::service('file.repository')->move($file, $destination);

      if ($file) {
        $form_state->setValue('local44_my_domain_logo_path', $file->getFileUri());
      }
    }
    catch (\Exception $e) {
      \Drupal::messenger()->addError(t('Failed to save the uploaded file.'));
    }
  }
}

/**
 * Submit handler for theme settings form.
 */
function local44_theme_settings_submit($form, FormStateInterface $form_state) {
  $settings = [];

  if ($form_state->getValue('local44_my_default_logo')) {
    $settings['domain_logo']['use_default'] = TRUE;
    $settings['domain_logo']['path'] = '';
  }
  else {
    $settings['domain_logo']['use_default'] = FALSE;
    $settings['domain_logo']['path'] = basename($form_state->getValue('local44_my_domain_logo_path'));
  }

  \Drupal::configFactory()
    ->getEditable('local44.settings')
    ->setData($settings)
    ->save();
}
