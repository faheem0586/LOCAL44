<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Controller;

use Drupal\Core\Controller\ControllerBase;  
use Drupal\Core\Session\AccountInterface;
use Drupal\Core\Session\AccountProxyInterface;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\local44_bundle\Local44UserInterface;
/**
 * Returns responses for Local44 payment routes.
 */
final class Local44PaymentController extends ControllerBase {

 protected $memberApi;
 protected $currentUser;
 protected $memberId;

  public function __construct(MemberApiInterface $memberApi) {
   $this->memberApi = $memberApi;
   $this->currentUser =  \Drupal::currentUser();
   $this->memberId = $this->getCurrentMemberId();
 }

 public static function create(ContainerInterface $container) {
   return new static(
     $container->get('local44_user_directory.member_api'),
     $container->get('current_user')
   );
 }

 /**
  * Get the Member Id From current user.
  *
  * @return integer|null
  */
 private function getCurrentMemberId(): ?int {
  if ($this->currentUser->isAuthenticated()) {
    $local44User = Local44User::load($this->currentUser->id());
    if ($local44User instanceof Local44UserInterface) {
      return $local44User->getMemberUid();
    }
  }
  return null;
}

  /**
   * Pay bill controller.
   *
   * @return []
   */
  public function payBill() {
   $balance = $this->memberApi->getBalance($this->memberId);
   return [
     '#theme' => 'pay_bill',
     '#balance' => $balance
   ];
 }
  
}
