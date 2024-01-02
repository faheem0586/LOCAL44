<?php declare(strict_types = 1);

namespace Drupal\local44_bundle\Entity\User;

use Drupal\local44_bundle\Local44UserInterface;
use Drupal\user\Entity\User as UserBase;

/**
 * A bundle class for user entities.
 */
class Local44User extends UserBase  implements Local44UserInterface {

  /**
   *{@inheritDoc}
   */
  public function isMember(): bool {
   if ($this->hasRole(Local44UserInterface::ROLE_MEMBER) || $this->hasRole(Local44UserInterface::ROLE_ADMIN)) {
    return TRUE;
   }
   return FALSE;
  }

}
