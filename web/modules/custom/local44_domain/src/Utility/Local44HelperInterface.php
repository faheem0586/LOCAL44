<?php

namespace Drupal\local44_domain\Utility;

/**
 *
 */
interface Local44HelperInterface {
  const LOCAL44_DOMAIN_NAME = 'local44';
  const LOCAL44_MY_DOMAIN_NAME = 'my_local44';
  const ROLE_MEMBER = 'member';

  /**
   *
   */
  public static function isLocal44Domain(): bool;

  /**
   *
   */
  public static function isMyDomain(): bool;

  /**
   *
   */
  public static function getDomainName(): string;

}
