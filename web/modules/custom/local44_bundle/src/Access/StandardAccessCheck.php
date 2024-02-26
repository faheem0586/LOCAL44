<?php

namespace Drupal\local44_bundle\Access;

use Drupal\Core\Access\AccessResult;
use Drupal\Core\Session\AccountInterface;

/**
 * Check the access.
 */
class StandardAccessCheck {

  /**
   * Checks access for a specific request.
   *
   * @param \Drupal\Core\Session\AccountInterface $account
   *   Run access checks for this account.
   *
   * @return \Drupal\Core\Access\AccessResultInterface
   *   The access result.
   */
  public function access(AccountInterface $account) {
    if ($account->hasRole('administrator')) {
      return AccessResult::allowed();
    }

    return AccessResult::allowedIf($this->isMemberUserProfile());
  }

  /**
   *
   */
  protected function isMemberUserProfile() {
    $local44User = \Drupal::routeMatch()->getParameter('user');
    if ($local44User->isMember()) {
      return TRUE;
    }
    return FALSE;
  }

}
