<?php

declare(strict_types=1);

namespace Drupal\local44_payment\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_bundle\Local44UserInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for Local44 payment routes.
 */
final class Local44PaymentController extends ControllerBase {

  protected $memberApi;
  protected $currentUser;
  protected $userId;
  protected $member;
  protected $balance;
  protected $officeEmail;
  protected $officePhone;

  public function __construct(MemberApiInterface $memberApi) {
    $this->memberApi = $memberApi;
    $this->currentUser = \Drupal::currentUser();
    $this->userId = $this->getCurrentMemberId();
    $this->member = $this->memberApi->getMember($this->userId);
    $this->balance = $this->memberApi->getBalance($this->userId);
    $this->officePhone = '(818) 769-2500 ';
    $this->officeEmail = 'businessoffice@local44.org';
  }

  /**
   *
   */
  public static function create(ContainerInterface $container) {
    return new static(
     $container->get('local44_user_directory.member_api'),
     $container->get('current_user')
    );
  }

  /**
   * Get the Member Id From current user.
   *
   * @return int|null
   */
  private function getCurrentMemberId(): ?int {
    if ($this->currentUser->isAuthenticated()) {
      $local44User = Local44User::load($this->currentUser->id());
      if ($local44User instanceof Local44UserInterface) {
        return $local44User->getMemberUid();
      }
    }
    return NULL;
  }

  /**
   * Pay bill controller.
   *
   * @return array
   */
  public function payBill() {
    //$balance = $this->memberApi->getBalance($this->memberId);
    return [
      '#theme' => 'pay_bill',
      '#member' => $this->member,
      '#balance' => $this->balance,
      '#member_id' => $this->getMemberId(),
      '#standing' => $this->getStanding(),
      '#union_number' => $this->getUnionNumber(),
      '#show_payment_form' => $this->showPaymentForm(),
      '#error' => $this->getError(),
      '#payment_description' => $this->paymentDescription(),
      '#attached' => [
        'library' => 'local44_payment/vue'
      ]
    ];
  }

  function errors() {
    return [
      'violation_error' => [
        'heading' => 'Account violation error!',
        'message' => "We're sorry, but we're unable to process your payment online.  Please contact the business office
        at {$this->officePhone} for assistance."
      ],
      'dropped_error' => [
        'heading' => 'Account standing error!',
        'message' => "Your standing is currently DROPPED. You must contact the Business Office at {$this->officePhone} to make payments."
      ],
      'suspended_error' => [
        'heading' => 'Account standing error!',
        'message' => "Your standing is currently SUSPENDED. You must contact the Business Office at {$this->officePhone} to make payments."
      ],
      'payment_pending_error' => [
        'heading' => 'Your payment is pending!',
        'message' => "You have a payment pending with Local 44.  Please allow 1 business day for your payment to be processed before making another payment.
                      If you feel you are receiving this message in error please contact the Business Office by email
                       <a href=\"mailto:{$this->officeEmail}?subject=Payment processing question\">{$this->officeEmail}</a> or call {$this->officePhone}."
      ]
    ];
  }

  function getMemberId()
  {
    return $this->member->getMemberId();
  }

  function getStanding()
  {
    return $this->member->getStanding();
  }

  function getUnionNumber()
  {
    return $this->member->getUnionNumber();
  }

  function hasViolated()
  {
    return $this->balance->ViolationFine_Bal > 0;
  }

  function isDropped()
  {
    return $this->getStanding() == 'Dropped';
  }

  function isSuspended()
  {
    return $this->getStanding() == 'Suspended';
  }

  function hasPendingPayment()
  {
    return (int)$this->balance->payment_pending > 0;
  }

  function getError()
  {
    $errors = $this->errors();
    if($this->hasViolated()) $error = $errors['violation_error'];
    elseif($this->isDropped()) $error = $errors['dropped_error'];
    elseif($this->isSuspended()) $error = $errors['suspended_error'];
    elseif($this->hasPendingPayment()) $error = $errors['payment_pending_error'];
    return $error;
  }

  function paidThroughQuarterLabel()
  {
    $suffixes = [0 => 'st', 1 => 'nd', 2 => 'rd', 3 => 'th'];
    return $this->balance->PaidThroughQuarter . $suffixes[intval($this->balance->PaidThroughQuarter) - 1];
  }

  function showPaymentForm()
  {
//    $hasDues = !empty($this->balance->PriorQuarterDuesAmount) ||
//      !empty($this->balance->CurrentQuarterDuesAmount) ||
//      intval($this->balance->initfees_bal)      != 0 ||
//      intval($this->balance->reinstfees_bal)    != 0 ||
//      intval($this->balance->nsf_bal)           != 0 ||
//      intval($this->balance->ViolationFine_Bal) != 0 ||
//      floatval($this->balance->NextDues1) > 0;
    return !$this->hasViolated() && !$this->isDropped() && !$this->hasPendingPayment();
  }

  function miscliniousDues()
  {
    return (float)$this->balance->PriorQuarterDuesAmount + (float)$this->balance->initfees_bal + (float)$this->balance->reinstfees_bal
      + (float)$this->balance->nsf_bal + (float)$this->balance->day_fine_amount;
  }

  function prepaidBalance()
  {
    return (float)$this->balance->deposits_bal + (float)$this->balance->holdingfund_bal;
  }

  function currentQuarterDues()
  {
    return (float)$this->balance->CurrentQuarterDuesAmount;
  }

  function subtotal()
  {
    $prepaidBalance = $this->prepaidBalance();
    $miscDues = $this->miscliniousDues();
    $total = $this->currentQuarterDues() + $miscDues;
    $netTotal = $total - $prepaidBalance;
    return $netTotal;
  }

  function paymentDescription()
  {
    $desc = "";
    $vTotalDuesPaid =  $this->subtotal();
    $vFutureQuartersPaid = ((float)$this->balance->DuesRate > 0) ? ($vTotalDuesPaid - $this->currentQuarterDues($this->balance)
        - (float)$this->balance->PriorQuarterDuesAmount) / (float)$this->balance->DuesRate : 0;
    $vFutureQuartersPaid = intval($vFutureQuartersPaid);

    if ((float)$this->balance->initfees_bal > 0) $desc .= 'Initiation, ';
    if ((float)$this->balance->reinstfees_bal > 0) $desc .= 'Reinstatement, ';

    if ($vTotalDuesPaid > 0) {
      $desc .= 'Dues ';
      if ($this->balance->PaidThroughQuarter  == '4') {
        $desc .= $this->balance->PaidThroughYear . 'Q1';
      } else {
        $desc .= $this->balance->PaidThroughYear . 'Q' . (int)$this->balance->PaidThroughQuarter + 1;
      }
      if ($vFutureQuartersPaid > 0) {
        if ($this->balance->PaidThroughQuarter  == '4') {
          $nextYear = (int)date('Y') + 1;
          $desc .= ' - ' . $nextYear . 'Q' . $vFutureQuartersPaid;
        } else {
          $month = date("n");
          $quarter = intval(ceil($month / 3));

          $desc .= ' - ' . date('Y') . 'Q' . $quarter . $vFutureQuartersPaid;
        }
      }
    }

    if ((float)$this->balance->nsf_bal > 0) $desc .= ', NSF';
    if ((float)$this->balance->day_fine_amount > 0) $desc .= ', Late Fee ';
    return $desc;
  }


}
