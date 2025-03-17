<?php

declare(strict_types=1);

namespace Drupal\local44_payment\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_bundle\Local44UserInterface;
use Drupal\local44_domain\Utility\Local44Helper;
use Drupal\file\Entity\File;
use Drupal\local44_payment\Form\PaymentProcessors;
use Drupal\local44_payment\Form\PaymentSettings;
use Drupal\media\Entity\Media;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Returns responses for Local44 payment routes.
 */
final class Local44PaymentController extends ControllerBase {


  /**
   * The member API service.
   *
   * @var \Drupal\local44_user_directory\Service\MemberApiInterface
   */
  protected $memberApi;

  /**
   * The current user account.
   *
   * @var \Drupal\Core\Session\AccountInterface
   */
  protected $currentUser;

  /**
   * The current user's member ID.
   *
   * @var int|null
   */
  protected $userId;

  /**
   * The member entity for the current user.
   *
   * @var \Drupal\local44_bundle\Entity\User\Local44User |null
   */
  protected $member;

  /**
   * The balance information for the member.
   *
   * @var array
   */
  protected $balance;

  /**
   * The office email address.
   *
   * @var string
   */
  protected $officeEmail;

  /**
   * The office phone number.
   *
   * @var string
   */
  protected $officePhone;

  public function __construct(MemberApiInterface $memberApi) {
    $this->memberApi = $memberApi;
    $this->currentUser = \Drupal::currentUser();
    $this->userId = $this->getCurrentMemberId();
    $this->member = $this->memberApi->getMember($this->userId);
    $this->balance = $this->memberApi->getBalance($this->member?->getUserId());
    $this->officePhone = '(818) 769-2500 ';
    $this->officeEmail = 'businessoffice@local44.org';
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
     $container->get('local44_user_directory.member_api'),
     $container->get('current_user')
    );
  }

  /**
   * Get the Member ID from the current user.
   *
   * @return int|null
   *   Returns the member ID or NULL.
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
   *   Returns array, including member, balance, and payment information.
   */
  public function payBill() {
    // Check if public domain then redirect to 404.
    if (!Local44Helper::isMyDomain() && !$this->currentUser->hasPermission('administer site configuration')) {
      throw new NotFoundHttpException();
    }

    $payment_processor_config = $this->config(PaymentProcessors::CONFIG_NAME);
    $payment_setting_config = $this->config(PaymentSettings::CONFIG_NAME);
    // $balance = $this->memberApi->getBalance($this->memberId);
    $countries = $this->memberApi->getCountries();
    $config = $this->config('local44_misc.hero');
    $hero_image_size = $config->get('hero_image_size') ?: '1';
    $hero_image_id = $config->get('hero_image');
    $hero_image_url = '';

    if (!empty($hero_image_id)) {
      $media = Media::load($hero_image_id);
      if ($media) {
        $file_field = $media->get('field_media_image')->entity;
        if ($file_field instanceof File) {
          $hero_image_url = $file_field->getFileUri();
        }
      }
    }
    return [
      '#theme' => 'pay_bill',
      '#hero_image_url' => $hero_image_url,
      '#hero_image_size' => $hero_image_size,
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
      '#optional_payment_description1' => $this->getOptionalPaymentDescription1(),
      '#optional_payment_description2' => $this->getOptionalPaymentDescription2(),
      '#optional_payment_description3' => $this->getOptionalPaymentDescription3(),
      '#optional_payment_description4' => $this->getOptionalPaymentDescription4(),
      '#deferral_total' => $this->getDeferralTotal(),
      '#deferral_balance' => $this->getDeferralBalance(),
      '#is_deferral_paid' => $this->isDeferralPaid(),
      '#payment_processor_config' => $payment_processor_config,
      '#payment_setting_config' => $payment_setting_config,
      '#countries' => $countries,
      '#attached' => [
        'library' => ['local44_payment/vue', 'local44_payment/axios'],
      ],
    ];
  }

  /**
   * Get error messages.
   */
  public function errors() {
    return [
      'violation_error' => [
        'heading' => 'Account violation error!',
        'message' => "We're sorry, but we're unable to process your payment online. Please contact the business office at {$this->officePhone} for assistance.",
      ],
      'dropped_error' => [
        'heading' => 'Account standing error!',
        'message' => "Your standing is currently DROPPED. You must contact the Business Office at {$this->officePhone} to make payments.",
      ],
      'suspended_error' => [
        'heading' => 'Account standing error!',
        'message' => "Your standing is currently SUSPENDED. You must contact the Business Office at {$this->officePhone} to make payments.",
      ],
      'payment_pending_error' => [
        'heading' => 'Your payment is pending!',
        'message' => "You have a payment pending with Local 44. Please allow 1 business day for your payment to be processed before making another payment. If you feel you are receiving this message in error please contact the Business Office by email <a href=\"mailto:{$this->officeEmail}?subject=Payment processing question\">{$this->officeEmail}</a> or call {$this->officePhone}.",
      ],
    ];
  }

  /**
   * Get user ID.
   */
  public function getUserId() {
    return $this->member->getUserId();
  }

  /**
   * Get member ID.
   */
  public function getMemberId() {
    return $this->member->getMemberId();
  }

  /**
   * Get standing.
   */
  public function getStanding() {
    return $this->member->getStanding();
  }

  /**
   * Get union number.
   */
  public function getUnionNumber() {
    return $this->member->getUnionNumber();
  }

  /**
   * Check if there are violations.
   */
  public function hasViolated() {
    if (isset($this->balance['violation_fine_bal'])) {
      return $this->balance['violation_fine_bal'] > 0;
    }
    return FALSE;
  }

  /**
   * Check if the account is dropped.
   */
  public function isDropped() {
    return $this->getStanding() == 'Dropped';
  }

  /**
   * Check if the account is suspended.
   */
  public function isSuspended() {
    return $this->getStanding() == 'Suspended';
  }

  /**
   * Check if there is a pending payment.
   */
  public function hasPendingPayment() {
    return !empty($this->balance['payment_pending']);
  }

  /**
   * Get the minimum payable amount for deferral.
   */
  /*public function getDeferralMinPayableAmount() {
    if (!empty($this->balance) && isset($this->balance['deferral_min_payable_amount'])) {
      return (float) $this->balance['deferral_min_payable_amount'];
    }
    return 0;
  }*/

  /**
   * Get the current quarter.
   */
  public function getCurrentQuarter() {
    $curMonth = date("m", time());
    return ceil($curMonth / 3);
  }

  /**
   * Retrieves the first installment of the dues.
   *
   * Checks if 'next_dues1' has a positive balance and returns it;
   * otherwise, returns 0.
   *
   * @return float
   *   The calculated dues amount for 'next_dues1'.
   */
  public function nextDues1(): float {
    if (isset($this->balance['next_dues1']) && floatval($this->balance['next_dues1']) > 0) {
      return floatval($this->balance['next_dues1']);
    }
    return 0;
  }

  /**
   * Calculates the second installment of the dues.
   *
   * Returns the balance of 'next_dues2' plus the value of 'next_dues1',
   * ensuring a minimum value of 0.
   *
   * @return float
   *   The calculated dues amount for 'next_dues2'.
   */
  public function nextDues2(): float {
    $next_dues1 = $this->nextDues1();
    $next_dues2 = isset($this->balance['next_dues2']) ? floatval($this->balance['next_dues2']) : 0;
    return max(0, $next_dues2 + $next_dues1);
  }

  /**
   * Calculates the third installment of the dues.
   *
   * Returns the balance of 'next_dues3' plus the value of 'next_dues2',
   * ensuring a minimum value of 0.
   *
   * @return float
   *   The calculated dues amount for 'next_dues3'.
   */
  public function nextDues3(): float {
    $next_dues2 = $this->nextDues2();
    $next_dues3 = isset($this->balance['next_dues3']) ? floatval($this->balance['next_dues3']) : 0;
    return max(0, $next_dues3 + $next_dues2);
  }

  /**
   * Calculates the fourth installment of the dues.
   *
   * Returns the balance of 'next_dues4' plus the value of 'next_dues3',
   * ensuring a minimum value of 0.
   *
   * @return float
   *   The calculated dues amount for 'next_dues4'.
   */
  public function nextDues4(): float {
    $next_dues3 = $this->nextDues3();
    $next_dues4 = isset($this->balance['next_dues4']) ? floatval($this->balance['next_dues4']) : 0;
    return max(0, $next_dues4 + $next_dues3);
  }

  public function getOptionalPaymentDescription1()
  {
    return isset($this->balance['optional_payment_description1']) ? $this->balance['optional_payment_description1'] : '';
  }

  public function getOptionalPaymentDescription2()
  {
    return isset($this->balance['optional_payment_description2']) ? $this->balance['optional_payment_description2'] : '';
  }

  public function getOptionalPaymentDescription3()
  {
    return isset($this->balance['optional_payment_description3']) ? $this->balance['optional_payment_description3'] : '';
  }

  public function getOptionalPaymentDescription4()
  {
    return isset($this->balance['optional_payment_description4']) ? $this->balance['optional_payment_description4'] : '';
  }

  public function getDeferralTotal()
  {
    return isset($this->balance['deferral_total']) ? $this->balance['deferral_total'] : 0;
  }

  public function getDeferralBalance()
  {
    return isset($this->balance['deferral_balance']) ? $this->balance['deferral_balance'] : 0;
  }

  public function getDeferralMinPayableAmount()
  {
    $curMonth = date("m", time());
    $currentQuarter = ceil($curMonth/3);
    $deferralTotal = $this->getDeferralTotal();
    $deferralBalance = $this->getDeferralBalance();
    $deferralMinPayableAmount = ($currentQuarter /4) * $deferralTotal; //From 1st Jan, 24 onwards
    if($deferralBalance <= 0) {
      $deferralMinPayableAmount = 0;
    }
    return $deferralMinPayableAmount;
  }

  public function isDeferralPaid()
  {
    $deferralTotal = $this->getDeferralTotal();
    $deferralBalance = $this->getDeferralBalance();
    return ($deferralTotal > 0 && $deferralBalance <= 0);
  }

  /**
   * Get error messages based on account status.
   */
  public function getError() {
    $errors = $this->errors();
    if ($this->hasViolated() && isset($errors['violation_error'])) {
      return $errors['violation_error'];
    }
    elseif ($this->isDropped() && isset($errors['dropped_error'])) {
      return $errors['dropped_error'];
    }
    elseif ($this->isSuspended() && isset($errors['suspended_error'])) {
      return $errors['suspended_error'];
    }
    elseif ($this->hasPendingPayment() && isset($errors['payment_pending_error'])) {
      return $errors['payment_pending_error'];
    }
    return [];
  }

  /**
   * Get the label for paid through quarter.
   */
  public function paidThroughQuarterLabel() {
    if (isset($this->balance['paid_through_quarter'])) {
      $suffixes = [0 => 'st', 1 => 'nd', 2 => 'rd', 3 => 'th'];
      $quarter = intval($this->balance['paid_through_quarter']) - 1;
      return $this->balance['paid_through_quarter'] . ($suffixes[$quarter] ?? 'th');
    }
    return '';
  }

  /**
   * Check if the payment form should be shown.
   */
  public function showPaymentForm() {
    return !$this->hasViolated() && !$this->isDropped() && !$this->hasPendingPayment();
  }

  /**
   * Get miscellaneous dues.
   */
  public function miscliniousDues() {
    $miscDues = 0;
    $fields = ['prior_quarter_dues_amount', 'initfees_bal', 'reinstfees_bal', 'nsf_bal', 'day_fine_amount'];
    foreach ($fields as $field) {
      $miscDues += isset($this->balance[$field]) ? (float) $this->balance[$field] : 0;
    }
    return $miscDues > 0 ? $miscDues : 0;
  }

  /**
   * Get prepaid balance.
   */
  public function prepaidBalance() {
    $deposits = isset($this->balance['deposits_bal']) ? (float) $this->balance['deposits_bal'] : 0;
    $holdingFund = isset($this->balance['holdingfund_bal']) ? (float) $this->balance['holdingfund_bal'] : 0;
    return $deposits + $holdingFund;
  }

  /**
   * Get current quarter dues.
   */
  public function currentQuarterDues() {
    return isset($this->balance["current_quarter_dues_amount"]) ? (float) $this->balance["current_quarter_dues_amount"] : 0;
  }

  /**
   * Calculate subtotal.
   */
  public function subtotal() {
    $prepaidBalance = $this->prepaidBalance();
    $miscDues = $this->miscliniousDues();
    $currentDues = $this->currentQuarterDues();
    return (float)$currentDues + (float)$miscDues - (float)$prepaidBalance;
  }

  /**
   * Get payment description.
   */
  public function paymentDescription() {
    $desc = "";
    $vTotalDuesPaid = $this->subtotal();

    $duesRate = isset($this->balance['dues_rate']) ? (float) $this->balance['dues_rate'] : 0;
    $priorDues = isset($this->balance['prior_quarter_dues_amount']) ? (float) $this->balance['prior_quarter_dues_amount'] : 0;

    $vFutureQuartersPaid = $duesRate > 0
      ? intval(($vTotalDuesPaid - $this->currentQuarterDues() - $priorDues) / $duesRate)
      : 0;

    if (!empty($this->balance['initfees_bal']) && (float) $this->balance['initfees_bal'] > 0) {
      $desc .= 'Initiation, ';
    }
    if (!empty($this->balance['reinstfees_bal']) && (float) $this->balance['reinstfees_bal'] > 0) {
      $desc .= 'Reinstatement, ';
    }

    if ($vTotalDuesPaid > 0) {
      $desc .= 'Dues ';
      $currentYear = date('Y');
      $paidThroughQuarter = isset($this->balance['paid_through_quarter']) ? (int) $this->balance['paid_through_quarter'] : 0;
      $paidThroughYear = isset($this->balance['paid_through_year']) ? (int) $this->balance['paid_through_year'] : $currentYear;

      if ($paidThroughQuarter === 4) {
        $desc .= ($paidThroughYear + 1) . 'Q1';
      }
      else {
        $desc .= $paidThroughYear . 'Q' . ($paidThroughQuarter + 1);
      }

      if ($vFutureQuartersPaid > 0) {
        if ($paidThroughQuarter === 4) {
          $desc .= ' - ' . ($paidThroughYear + 1) . 'Q' . $vFutureQuartersPaid;
        }
        else {
          $desc .= ' - ' . $currentYear . 'Q' . $vFutureQuartersPaid;
        }
      }
    }

    if (!empty($this->balance['nsf_bal']) && (float) $this->balance['nsf_bal'] > 0) {
      $desc .= ', NSF';
    }
    if (!empty($this->balance['day_fine_amount']) && (float) $this->balance['day_fine_amount'] > 0) {
      $desc .= ', Late Fee';
    }

    return $desc;
  }

  /**
   * Get payment processors.
   */
  public function getPaymentProcessors() {
    return [
      'credit' => [
        'fee_method' => 'Percentage',
        'fee_factor' => 2.90,
        'batch_cutoff_time' => '17:50:00',
      ],
      'debit' => [
        'fee_method' => 'Value',
        'fee_factor' => 1.95,
        'batch_cutoff_time' => '17:50:00',
      ],
    ];
  }

  /**
   * Get payment disclosure.
   */
  public function getPaymentDisclosure() {
    return "<b>Processing Fee</b><br>Your payment will include $1.95 for debit card payments or 2.90% for credit card payments";
  }

  /**
   * Get the pending quarter.
   */
  public function pendingQuarter() {
    return isset($this->balance['paid_through_quarter']) ? $this->balance['paid_through_quarter'] + 1 : 0;
  }

  /**
   * Check if deferral is accepted.
   */
  public function isDeferralAccepted() {
    return $this->member->getDeferralDuesOptin() == '1';
  }

  /**
   * Get card information from Nutrino API.
   */
  public function getCardInfoNutrino($cardNumber) {
    $apiUrl = "https://neutrinoapi.net/bin-lookup";
    $apiKey = 'PusKc8EmaVz3TIPRlsBuzAQhfSRTlNiDOqp89u5aZVRpBRUg';

    $headers = [
      'User-ID: L44admin@local44.org',
      'API-Key: ' . $apiKey,
    ];
    $payLoad = [
      'bin-number' => $cardNumber,
      'output-case' => 'snake',
      'include-iso3' => FALSE,
      'include-8digit' => FALSE,
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payLoad));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
      echo '[]';
      // Echo 'Error: ' . curl_error($ch);
      exit;
    }
    curl_close($ch);

    $data = json_decode($response);
    echo json_encode($data);
    exit;
  }

}
