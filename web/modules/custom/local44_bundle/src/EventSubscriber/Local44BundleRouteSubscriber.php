<?php declare(strict_types = 1);

namespace Drupal\local44_bundle\EventSubscriber;

use Drupal\Core\Routing\RouteSubscriberBase;
use Symfony\Component\Routing\RouteCollection;

/**
 * Route subscriber.
 */
final class Local44BundleRouteSubscriber extends RouteSubscriberBase {

  /**
   * {@inheritdoc}
   */
  protected function alterRoutes(RouteCollection $collection): void {
    // @see https://www.drupal.org/node/2187643
    if ($route = $collection->get('entity.user.canonical')) {
      $route->setRequirement('_custom_access', 'Drupal\local44_bundle\Access\StandardAccessCheck::access');
    }
  }

}
