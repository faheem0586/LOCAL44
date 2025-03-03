<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Url;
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
class MemberEditController extends ControllerBase {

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
   *
   */
  private function checkAllPermissions($member) {
    // Check if public domain then redirect to 404.
    if (!Local44Helper::isMyDomain() && !$this->currentUser->hasPermission('administer site configuration')) {
      throw new NotFoundHttpException();
    }

    // Check page access.
    if ($member) {
      $this->accessCheck($member->getUserId());

    }
  }

  /**
   *
   */
  public function editResumeForm() {
    $member = $this->getCurrentMember();
    $this->checkAllPermissions($member);
    $resumeForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditResumeForm', $member);
    return $resumeForm;
  }

  /**
   *
   */
  public function editWorkExperianceForm() {
    $member = $this->getCurrentMember();
    $this->checkAllPermissions($member);
    $workExperienceForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditWorkExperienceForm', $member);
    return $workExperienceForm;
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
  public function editMember() {
    return $this->edit($this->getCurrentMember());
  }

  /**
   * Load edit page.
   */
  public function edit($member) {
    // Check if public domain then redirect to 404.
    if (!Local44Helper::isMyDomain() && !$this->currentUser->hasPermission('administer site configuration')) {
      throw new NotFoundHttpException();
    }

    if (empty($member)) {
      return [
        '#markup' => $this->t('This member has no data.'),
        '#prefix' => '<div class="custom-no-data-message">',
        '#suffix' => '</div>',
      ];
    }
    $this->accessCheck($member->getUserId());
    $myInfoForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditMyInfoForm', $member);
    $visibilityForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\MembershipVisibilityForm', $member);
    $workCallsForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\MemberWorkCallsForm', $member);
    $communicationsForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\MemberCommunicationsForm', $member);
    // $resumeForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditResumeForm', $member);
    // $workExperienceForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditWorkExperienceForm', $member);
    // $route_match = \Drupal::routeMatch();
    $memberEntity = $member->loadDrupalUser();

    if ($memberEntity) {
      $securityForm = $this->entityFormBuilder()->getForm($memberEntity, 'member_account');
      // $privacyForm = $this->entityFormBuilder()->getForm($memberEntity, 'privacy_settings');
      $securityForm["actions"]["submit"]["#value"] = $this->t('Submit');
      $membershipForm = $this->entityFormBuilder()->getForm($memberEntity, 'membership_optins');
      $membershipForm["actions"]["submit"]["#value"] = $this->t('Submit');
    }

    $securityForm["account"]["pass"]["pass1"]["#title"] = "New Password";
    $securityForm["account"]["pass"]["pass2"]["#title"] = "Confirm New Password";

    // If ($member) {
    //   $privacyForm['#action'] = $this->getPrivacyTabUrl($member);
    // }
    return [
      '#theme' => 'local44_user_directory_member_edit_form',
      '#my_info_form' => $myInfoForm,
      '#security_form' => $securityForm,
      '#membership_form' => $membershipForm,
      '#member_work_calls_form' => $workCallsForm,
      '#member_communications_form' => $communicationsForm,
      '#visibility_form' => $visibilityForm,
      // '#resume_form' => $resumeForm,
      // '#work_experience_form' => $workExperienceForm,
      '#member' => $member,
    ];
  }

  /**
   * Get Privacy Tab Url for a member edit page.
   */
  public function getPrivacyTabUrl($member) {
    $privacy_tab_url_options = [
      'fragment' => 'privacy-tab',
    ];
    if ($member->getUserId()) {
      $privacy_tab_url = Url::fromRoute(
        'local44_user_directory.member_edit',
        ['member' => $member->getUserId()],
        $privacy_tab_url_options
      )->toString();
      return $privacy_tab_url ?? NULL;
    }
  }

}
