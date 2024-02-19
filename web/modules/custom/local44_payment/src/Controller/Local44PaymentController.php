<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for Local44 payment routes.
 */
final class Local44PaymentController extends ControllerBase {

  /**
   * Pay bill controller.
   *
   * @return []
   */
  public function payBill() {
   return [
     '#theme' => 'pay_bill'
   ];
 }
  
}
