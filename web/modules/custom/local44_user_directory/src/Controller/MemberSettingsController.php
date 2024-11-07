<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_bundle\Local44UserInterface;
use Drupal\local44_domain\Utility\Local44Helper;
use Drupal\local44_user_directory\Member;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 *
 */
class MemberSettingsController extends ControllerBase {

  protected $currentUser;
  protected $currentMemberId;

  public function __construct() {
    $this->currentUser = \Drupal::currentUser();
    $this->currentMemberId = $this->getCurrentMemberId();
  }

  /**
   *
   */
  public static function create(ContainerInterface $container) {
    return new static(
     $container->get('current_user')
    );
  }

  /**
   * Get the Member Id From current user.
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
   * Get the Member From current user.
   */
  private function getCurrentMember(): ?Member {
    if ($this->currentUser->isAuthenticated()) {
      $local44User = Local44User::load($this->currentUser->id());
      if ($local44User instanceof Local44UserInterface) {
        return $local44User->loadMember();
      }
    }
    return NULL;
  }

  /**
   * Check page access.
   */
  public function accessCheck($memberId) {
    $hasAdminId = $this->currentUser->id() == 1;
    $hasAdminRole = $this->currentUser->hasRole('administrator');
    $isCurrentMember = $this->currentMemberId == $memberId;
    if ($hasAdminId || $hasAdminRole || $isCurrentMember) {
      return;
    }
    throw new AccessDeniedHttpException();
  }

  /**
   * Load edit page.
   */
  public function edit($member = NULL) {
    if (!$member) {
      $member = $this->getCurrentMember();
    }

    // Check if public domain then redirect to 404.
    if (!Local44Helper::isMyDomain() && !$this->currentUser->hasPermission('administer site configuration')) {
      throw new NotFoundHttpException();
    }

    // Check page access.
    $this->accessCheck($member->getUserId());
    $memberEntity = $member->loadDrupalUser();
    if ($memberEntity) {
      $securityForm = $this->entityFormBuilder()->getForm($memberEntity, 'member_account');
      // $membershipForm = $this->entityFormBuilder()->getForm(entity: $memberEntity, 'membership_optins');


      $securityForm["actions"]["submit"]["#value"] = $this->t('Submit');
      $membershipForm["actions"]["submit"]["#value"] = $this->t('Submit');
    }

    $securityForm["account"]["pass"]["pass1"]["#title"] = "New Password";
    $securityForm["account"]["pass"]["pass2"]["#title"] = "Confirm New Password";

    return [
      '#theme' => 'local44_user_directory_member_settings_form',
      '#security_form' => $securityForm,
      // '#membership_form' => $membershipForm,
    ];
  }

}
