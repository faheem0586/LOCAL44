<?php

declare(strict_types=1);

namespace Drupal\local44_payment\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_bundle\Local44UserInterface;
use Drupal\local44_domain\Utility\Local44Helper;
use Drupal\local44_payment\Form\PaymentProcessors;
use Drupal\local44_payment\Form\PaymentSettings;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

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
    // Check if public domain then redirect to 404.
    if (!Local44Helper::isMyDomain() && !$this->currentUser->hasPermission('administer site configuration')) {
      throw new NotFoundHttpException();
    }

    $payment_processor_config = $this->config(PaymentProcessors::CONFIG_NAME);
    $payment_setting_config = $this->config(PaymentSettings::CONFIG_NAME);
    //$balance = $this->memberApi->getBalance($this->memberId);
    $countries = $this->memberApi->getCountries();
    return [
      '#theme' => 'pay_bill',
      '#api_url' => $this->memberApi->getApiHost(),
      '#member' => $this->member,
      '#balance' => $this->balance,
      '#user_id' => $this->getUserId(),
      '#member_id' => $this->getMemberId(),
      '#standing' => $this->getStanding(),
      '#union_number' => $this->getUnionNumber(),
      '#show_payment_form' => $this->showPaymentForm(),
      '#error' => $this->getError(),
      '#description' => $this->paymentDescription(),
      '#misc_dues' => $this->miscliniousDues(),
      '#prepaid_balance' => $this->prepaidBalance(),
      '#sub_total' => $this->subtotal(),
      '#deferral_min_payable_amount' => $this->getDeferralMinPayableAmount(),
      '#payment_processors' => $this->getPaymentProcessors(),
      '#payment_disclosure' => $this->getPaymentDisclosure(),
      '#pending_quarter' => $this->pendingQuarter(),
      '#is_deferral_accepted' => $this->isDeferralAccepted(),
      '#current_quarter' => $this->getCurrentQuarter(),
      '#next_dues_1' => $this->nextDues1(),
      '#next_dues_2' => $this->nextDues2(),
      '#next_dues_3' => $this->nextDues3(),
      '#next_dues_4' => $this->nextDues4(),
      '#payment_processor_config' => $payment_processor_config,
      '#payment_setting_config' => $payment_setting_config,
      '#countries' => $countries,
      '#attached' => [
        'library' => ['local44_payment/vue','local44_payment/axios']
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

  function getUserId()
  {
    return $this->member->getUserId();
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
    return $this->balance['violation_fine_bal'] > 0;
  }

  function isDropped()
  {
    return $this->getStanding() == 'Dropped';
  }

  function isSuspended()
  {
    return $this->getStanding() == 'Suspended';
  }

  function hasPendingPayment() {
    if ($this->balance['payment_pending']) {
      return trim($this->balance['payment_pending']) != '';
    }
    return FALSE;
  }

  function getDeferralMinPayableAmount()
  {
    $deferralBalance = (float)$this->balance['deferral_balance'];
    $deferralMinPayableAmount = (1/4) * $deferralBalance;
    return $deferralMinPayableAmount;
  }

  public function getCurrentQuarter() {
    $curMonth = date("m", time());
    $curQuarter = ceil($curMonth/3);
    return $curQuarter;
  }

  function nextDues1()
  {
    return (floatval($this->balance['next_dues1']) > 0) ? floatval($this->balance['next_dues1']) : 0;
  }

  function nextDues2()
  {
    return (floatval($this->balance['next_dues2']) > 0) ? floatval($this->balance['next_dues2']) + $this->nextDues1() : 0;
  }


  function nextDues3()
  {
    return (floatval($this->balance['next_dues3']) > 0) ? floatval($this->balance['next_dues3']) + $this->nextDues2() : 0;
  }


  function nextDues4()
  {
    return (floatval($this->balance['next_dues4']) > 0) ? floatval($this->balance['next_dues4']) + $this->nextDues3() : 0;
  }


  function getError()
  {
    $errors = $this->errors();
    $error = [];
    if($this->hasViolated()) $error = $errors['violation_error'];
    elseif($this->isDropped()) $error = $errors['dropped_error'];
    elseif($this->isSuspended()) $error = $errors['suspended_error'];
    elseif($this->hasPendingPayment()) $error = $errors['payment_pending_error'];
    return $error;
  }

  function paidThroughQuarterLabel()
  {
    $suffixes = [0 => 'st', 1 => 'nd', 2 => 'rd', 3 => 'th'];
    return $this->balance['paid_through_quarter'] . $suffixes[intval($this->balance['paid_through_quarter']) - 1];
  }

  function showPaymentForm()
  {
    return !$this->hasViolated() && !$this->isDropped() && !$this->hasPendingPayment();
  }

  function miscliniousDues()
  {
    $miscDues =  (float)$this->balance['prior_quarter_dues_amount'] + (float)$this->balance['initfees_bal'] + (float)$this->balance['reinstfees_bal']
      + (float)$this->balance['nsf_bal'] + (float)$this->balance['day_fine_amount'];
    return $miscDues > 0 ? $miscDues : 0;
  }

  function prepaidBalance()
  {
    return (float)$this->balance['deposits_bal'] + (float)$this->balance['holdingfund_bal'];
  }

  function currentQuarterDues()
  {
    return (float)$this->balance["current_quarter_dues_amount"];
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
    $vFutureQuartersPaid = ((float)$this->balance['dues_rate'] > 0) ? ($vTotalDuesPaid - $this->currentQuarterDues()
        - (float)$this->balance['prior_quarter_dues_amount']) / (float)$this->balance['dues_rate'] : 0;
    $vFutureQuartersPaid = intval($vFutureQuartersPaid);

    if ((float)$this->balance['initfees_bal'] > 0) $desc .= 'Initiation, ';
    if ((float)$this->balance['reinstfees_bal'] > 0) $desc .= 'Reinstatement, ';

    if ($vTotalDuesPaid > 0) {
      $desc .= 'Dues ';
      if ($this->balance['paid_through_quarter']  == '4') {
        $desc .= $this->balance['paid_through_year'] . 'Q1';
      } else {
        $desc .= $this->balance['paid_through_year'] . 'Q' . (int)$this->balance['paid_through_quarter'] + 1;
      }
      if ($vFutureQuartersPaid > 0) {
        if ($this->balance['paid_through_quarter']  == '4') {
          $nextYear = (int)date('Y') + 1;
          $desc .= ' - ' . $nextYear . 'Q' . $vFutureQuartersPaid;
        } else {
          $month = date("n");
          $quarter = intval(ceil($month / 3));

          $desc .= ' - ' . date('Y') . 'Q' . $quarter . $vFutureQuartersPaid;
        }
      }
    }

    if ((float)$this->balance['nsf_bal'] > 0) $desc .= ', NSF';
    if ((float)$this->balance['day_fine_amount'] > 0) $desc .= ', Late Fee ';
    return $desc;
  }

  function getPaymentProcessors()
  {
    return [
      'credit' => [
        'fee_method' => 'Percentage',
        'fee_factor' => 0.029,
        'batch_cutoff_time' => '17:50:00'
      ],
      'debit' => [
        'fee_method' => 'Value',
        'fee_factor' => 0.75,
        'batch_cutoff_time' => '17:50:00'
      ],
    ];
  }

  function getPaymentDisclosure()
  {
    return "<b>Processing Fee</b><br>Your payment will include  $1.95 for debit card payments or 2.90% for credit card payments";
  }

  function pendingQuarter()
  {
    return $this->balance['paid_through_quarter'] + 1;
  }

  public function isDeferralAccepted() {
    if($this->member->getDeferralDuesOptin() == '1') return true;
    return false;
  }

  function getCardInfoNutrino($cardNumber)
  {
    $apiUrl = "https://neutrinoapi.net/bin-lookup";
    $apiKey = 'PusKc8EmaVz3TIPRlsBuzAQhfSRTlNiDOqp89u5aZVRpBRUg';


    $headers = array(
      'User-ID: L44admin@local44.org',
      'API-Key: ' . $apiKey,
    );
    $payLoad = array(
      'bin-number' => $cardNumber,
      'output-case' => 'snake',
      'include-iso3' => false,
      'include-8digit' => false
    );
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payLoad));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
      echo '[]';
      //echo 'Error: ' . curl_error($ch);
      exit;
    }
    curl_close($ch);

    $data = json_decode($response);
    echo  json_encode($data);
    exit;
  }


}
