<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for Local44 payment routes.
 */
final class Local44PaymentController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function __invoke(): array {

    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $build;
  }

}
