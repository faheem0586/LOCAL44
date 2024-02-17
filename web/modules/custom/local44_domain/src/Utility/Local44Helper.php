<?php
namespace Drupal\local44_domain\Utility;

class Local44Helper {
  const LOCAL44_DOMAIN_NAME = 'local44';
  const ROLE_MEMBER = 'member';
  public static function isLocal44Domain() {
    if (self::getDomainName() == self::LOCAL44_DOMAIN_NAME) {
      return TRUE;
    }
    return FALSE;
  }

  public static function getDomainName() {
    $domainNegotiator = \Drupal::service('domain.negotiator');
    return $domainNegotiator->getActiveId();
  }
}
