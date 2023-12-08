<?php


namespace Drupal\local44_misc\Form;

use Drupal\user\Form\UserLoginForm as FormUserLoginForm;

/**
 * Provides a local44_misc form.
 */
class UserLoginForm extends FormUserLoginForm {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_misc_user_login_form';
  }

}
