<?php declare(strict_types = 1);

namespace Drupal\local44_domain;

use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\DependencyInjection\ServiceModifierInterface;
use Drupal\local44_domain\Service\Local44UserAuth;

/**
 * Defines a service provider for the Local44 Domain module.
 *
 * @see https://www.drupal.org/node/2026959
 */
final class Local44DomainServiceProvider implements ServiceModifierInterface {

  /**
   * {@inheritdoc}
   */
  public function alter(ContainerBuilder $container): void {
      if ($container->hasDefinition('user.auth')) {
        $container->getDefinition('user.auth')
          ->setClass(Local44UserAuth::class);
      }
  }

}
