<?php

namespace Drupal\local44_domain\Utility;

/**
 *
 */
class Local44Helper implements Local44HelperInterface {

  /**
   *
   */
  public static function isLocal44Domain(): bool {
    return self::getDomainName() == self::LOCAL44_DOMAIN_NAME;
  }

  /**
   *
   */
  public static function isMyDomain(): bool {
    return self::getDomainName() == self::LOCAL44_MY_DOMAIN_NAME;
  }

  /**
   *
   */
  public static function getDomainName(): string {
    $domainNegotiator = \Drupal::service('domain.negotiator');
    return $domainNegotiator->getActiveId();
  }

}
