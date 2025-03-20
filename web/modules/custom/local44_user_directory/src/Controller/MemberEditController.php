<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Url;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\local44_bundle\Local44UserInterface;
use Drupal\file\Entity\File;
use Drupal\local44_domain\Utility\Local44Helper;
use Drupal\local44_user_directory\Member;
use Drupal\media\Entity\Media;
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
    $hero_data = $this->getHeroImageData();
    $workExperienceForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditWorkExperienceForm', $member);
    $workExperienceForm['#hero_image_url'] = $hero_data['url'];
    $workExperienceForm['#hero_image_size'] = $hero_data['size'];
    return $workExperienceForm;
  }

  /**
   *
   */
  public function editWorkHistoryProjectForm($project_id) {
    $member = $this->getCurrentMember();
    $this->checkAllPermissions($member);
    $workExperienceForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditWorkHistoryProject', $member, $project_id);
    return $workExperienceForm;
  }

/**
 * Get the hero image URL.
 */
  private function getHeroImageData(): array {
    $config = $this->config('local44_misc.hero');

    $hero_image_id = $config->get('hero_image');
    $hero_image_size = $config->get('hero_image_size') ?: '1';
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
      'url' => $hero_image_url,
      'size' => $hero_image_size,
    ];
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
    $callsAndCommunicationsForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\MembersCallsAndCommunicationsForm', $member);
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
    $hero_image_data = $this->getHeroImageData();
    $hero_image_url = $hero_image_data['url'];
    $hero_image_size = $hero_image_data['size'];
    // If ($member) {
    //   $privacyForm['#action'] = $this->getPrivacyTabUrl($member);
    // }
    return [
      '#theme' => 'local44_user_directory_member_edit_form',
      '#my_info_form' => $myInfoForm,
      '#hero_image_url' => $hero_image_url,
      '#hero_image_size' => $hero_image_size,
      '#security_form' => $securityForm,
      '#membership_form' => $membershipForm,
      '#calls_and_communications_form' => $callsAndCommunicationsForm,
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
