<?php

/**
 * @file
 * Locall4 theme settings file
 */

function local44_form_system_theme_settings_alter(&$form, \Drupal\Core\Form\FormStateInterface $form_state, $form_id = NULL) {
  // Work-around for a core bug affecting admin themes. See issue #943212.
  if (isset($form_id)) {
    return;
  }

  $form['local44_site_slogan'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Site Slogan'),
    '#default_value' => theme_get_setting('local44_site_slogan'),
    '#description'   => t("The site slogan text that will go in the footer."),
  );

  $form['local44_company_address'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Company Address'),
    '#default_value' => theme_get_setting('local44_company_address'),
    '#description'   => t("The company address that will go in the footer."),
  );
  $form['local44_company_phone'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Compay Phone'),
    '#default_value' => theme_get_setting('local44_company_phone'),
    '#description'   => t("The company phone number that will go in the footer."),
  );
  $form['local44_company_email'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Company Email'),
    '#default_value' => theme_get_setting('local44_company_email'),
    '#description'   => t("The company email that will go in the footer."),
  );

  $form['local44_site_copyright'] = array(
    '#type'          => 'textfield',
    '#title'         => t('Site Copyright'),
    '#default_value' => theme_get_setting('local44_site_copyright'),
    '#description'   => t("The copyright text that will go in the footer."),
  );
}
