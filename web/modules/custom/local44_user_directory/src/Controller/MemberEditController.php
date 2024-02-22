<?php declare(strict_types = 1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\local44_bundle\Entity\User\Local44User;

class MemberEditController extends ControllerBase {

 public function edit($member) {
  $myInfoForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditMyInfoForm', $member);
//   $securityForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditSecurityForm', $member);
  // $unionCardForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditUnionCardForm', $member);
  // $timeLanguageForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditTimeLanguageForm', $member);
  $resumeForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditResumeForm', $member);
  $workExperienceForm = \Drupal::formBuilder()->getForm('Drupal\local44_user_directory\Form\MemberEdit\EditWorkExperienceForm', $member);
$route_match = \Drupal::routeMatch();
  $memberEntity = $route_match->getParameter('member')->loadDrupalUser();
  $securityForm = $this->entityFormBuilder()->getForm($memberEntity,'member_account');


      return [
         '#theme' => 'local44_user_directory_member_edit_form',
         '#my_info_form' => $myInfoForm,
         '#security_form' => $securityForm,
         // '#union_card_form' => $unionCardForm,
         // '#time_language_form' => $timeLanguageForm,
         '#resume_form' => $resumeForm,
         '#work_experience_form' => $workExperienceForm,
         '#member' => $member,
      ];
   }

}
