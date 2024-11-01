<?php

namespace Drupal\local44_domain\Service;

use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_domain\Utility\Local44Helper;
use Drupal\user\UserAuthentication;

/**
 *
 */
class Local44UserAuth extends UserAuthentication {

  /**
   * {@inheritdoc}
   */
  public function authenticate($username, #[\SensitiveParameter] $password) {
    if (Local44Helper::isLocal44Domain()) {
      if (!empty($username) && strlen($password) > 0) {
        $account_search = $this->entityTypeManager->getStorage('user')->loadByProperties(['name' => $username]);
        /**
         * Local44User
         */
        if ($account = reset($account_search)) {
          if ($account->hasRole(Local44Helper::ROLE_MEMBER) && $account->id() != 1 && !$account->hasRole(Local44User::ROLE_ADMIN)) {
            return;
          }
        }
      }
    }
    return parent::authenticate($username, $password);
  }

}
