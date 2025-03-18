<?php

namespace Drupal\local44_user_directory;

use Drupal\local44_bundle\Entity\User\Local44User;

/**
 *
 */
class Member implements MemberInterface {
  protected $user_id;
  protected $member_id;
  protected $email;
  protected $display_alias;
  protected $name_pattern;
  protected $visibility_name;
  protected $visibility_profile_picture;
  protected $visibility_cell;
  protected $visibility_email;
  protected $visibility_website;
  protected $visibility_resume;
  protected $visibility_availability;
  protected $alias;
  protected $first_name;
  protected $middle_name;
  protected $last_name;
  protected $avatar;
  protected $resume;
  protected $resumeFile;
  protected $craft;
  protected $cell_phone;
  protected $website;
  protected $address;
  protected $aka;
  protected $city;
  protected $state;
  protected $zip;
  protected $home_phone;
  protected $work_phone;
  protected $emergency_phone;
  protected $other_phone;
  protected $pager;
  protected $fax;
  protected $union_number;
  protected $standing;
  protected $membership_type;
  protected $last_4ssn_digits;
  protected $projects;
  protected $principal_craft_id;
  protected $percapita_billing_flag;
  protected $deferral_dues_offered;
  protected $deferral_dues_optin;
  protected $deferral_optin_source;
  protected $deferral_not_interested;
  protected $automated_calls_optout;
  protected $email_optin;
  protected $sms_optin;
  protected $member_status;
  protected $member_standing;
  protected $optout_directory;
  protected $member_login;
  protected $directory_craft;
  protected $name_display_format;
  protected $resume_file;
  protected $member_recall_status;

  /**
   * The availability for work status of the member.
   */
  protected $is_available_for_work;

  /**
   * Constructor.
   */
  public function __construct($data) {
    $this->setData($data);
  }

  /**
   * Setter method to set data.
   */
  public function setData($data) {
    if (is_iterable($data)) {
      foreach ($data as $key => $value) {
        if (property_exists($this, $key)) {
          $this->{$key} = $value;
        }
      }
    }
  }

  /**
   * Getter methods for each property.
   */
  public function getUserId() {
    return $this->user_id;
  }

  /**
   * Check if the member is available for work.
   *
   * @return mixed
   *   Availability for work.
   */
  public function getAvailableForWork() {
    return $this->is_available_for_work;
  }

  /**
   *
   */
  public function getMemberId() {
    return $this->member_id;
  }

  /**
   *
   */
  public function getEmail() {
    return $this->email;
  }

  /**
   *
   */
  public function getDisplayAlias() {
    return $this->display_alias;
  }


  /**
   *
   */
  public function getRecallStatus() {
    return $this->member_recall_status;
  }
  

  /**
   * Get Name Pattern.
   */
  public function getNamePattern() {
    return $this->name_pattern;
  }

  /**
   * Get Name Visibility.
   */
  public function getNameVisibility() {
    return $this->visibility_name;
  }

/**
   * Get Profile Picture Visibility.
   */
  public function getProfilePictureVisibility() {
    return $this->visibility_profile_picture;
  }

/**
   * Get Cell Visibility.
   */
  public function getCellVisibility() {
    return $this->visibility_cell;
  }

/**
   * Get Email Visibility.
   */
  public function getEmailVisibility() {
    return $this->visibility_email;
  }

  /**
   * Get Resume File URL.
   */
  public function getResumeFileUrl() {
    if (!empty($this->resume_file)) {
      $user_id = $this->getUserId();
      $file = $this->resume_file;
      $file_path = "public://resume/{$user_id}/{$file}";
      if (file_exists($file_path)) {
        $file_url = \Drupal::service('file_url_generator')->generateAbsoluteString($file_path);
        return $file_url;
      }
    }
    return NULL;
  }

/**
   * Get Website Visibility.
   */
  public function getWebsiteVisibility() {
    return $this->visibility_website;
  }

/**
   * Get Resume Visibility.
   */
  public function getResumeVisibility() {
    return $this->visibility_resume;
  }

/**
   * Get Availability Visibility.
   */
  public function getAvailabilityVisibility() {
    return $this->visibility_availability;
  }

  /**
   *
   */
  public function getAlias() {
    return $this->alias;
  }

  /**
   *
   */
  public function getAvatar() {
    $user = $this->loadDrupalUser();
    if ($user && $user->getUserPicture()) {
      return $user->getUserPicture();
    }
    // $moduleBasePath = \Drupal::service('extension.list.module')->getPath('local44_user_directory');
    // return '/' . $moduleBasePath . '/assets/img/member-default-pic.jpg';
    return NULL;
  }

  /**
   *
   */
  public function getFirstName() {
    return $this->first_name;
  }

  /**
   *
   */
  public function getCellPhone() {
    return $this->cell_phone;
  }

  /**
   *
   */
  public function getResume() {
    return $this->resume;
  }

  /**
   *
   */
  public function getWebsite() {
    return $this->website;
  }

  /**
   *
   */
  public function getCraft() {
    return $this->craft;
  }

  /**
   *
   */
  public function getAddress() {
    return $this->address;
  }

  /**
   * @return mixed
   */
  public function getMiddleName() {
    return $this->middle_name;
  }

  /**
   *
   */
  public function getLastName() {
    return $this->last_name;
  }

  /**
   *
   */
  public function getAka() {
    return $this->aka;
  }

  /**
   *
   */
  public function getCity() {
    return $this->city;
  }

  /**
   *
   */
  public function getState() {
    return $this->state;
  }

  /**
   *
   */
  public function getZip() {
    return $this->zip;
  }

  /**
   *
   */
  public function getHomePhone() {
    return $this->home_phone;
  }

  /**
   *
   */
  public function getWorkPhone() {
    return $this->work_phone;
  }

  /**
   *
   */
  public function getEmergencyPhone() {
    return $this->emergency_phone;
  }

  /**
   *
   */
  public function getOtherPhone() {
    return $this->other_phone;
  }

  /**
   *
   */
  public function getPager() {
    return $this->pager;
  }

  /**
   *
   */
  public function getFax() {
    return $this->fax;
  }

  /**
   *
   */
  public function getUnionNumber() {
    return $this->union_number;
  }

  /**
   *
   */
  public function getStanding() {
    return $this->standing;
  }

  /**
   *
   */
  public function getLast4ssnDigits() {
    return $this->last_4ssn_digits;
  }

  /**
   *
   */
  public function getMembershipType() {
    return $this->membership_type;
  }

  /**
   *
   */
  public function getProjects() {
    return $this->projects;
  }

  /**
   * Setter methods for each property.
   */
  public function setUserId($user_id) {
    $this->user_id = $user_id;
  }

  /**
   *
   */
  public function setMemberId($member_id) {
    $this->member_id = $member_id;
  }

  /**
   *
   */
  public function setEmail($email) {
    $this->email = $email;
  }

  /**
   *
   */
  public function setDisplayAlias($display_alias) {
    $this->display_alias = $display_alias;
  }


  /**
   * Set the user's name pattern.
   */
  public function setNamePattern($name_pattern) {
    $this->name_pattern = $name_pattern;
  }

  /**
   * Set the user's name Visibility.
   */
  public function setNameVisibility($visibility_name) {
    $this->visibility_name = $visibility_name;
  }

  /**
   * Set the user's profile picture Visibility.
   */
  public function setProfilePictureVisibility($visibility_profile_picture) {
    $this->visibility_profile_picture = $visibility_profile_picture;
  }

  /**
   * Set the user's cell Visibility.
   */
  public function setCellVisibility($visibility_cell) {
    $this->visibility_cell = $visibility_cell;
  }

  /**
   * Set the user's email Visibility.
   */
  public function setEmailVisibility($visibility_email) {
    $this->visibility_email = $visibility_email;
  }

  /**
   * Set the user's website Visibility.
   */
  public function setWebsiteVisibility($visibility_website) {
    $this->visibility_website = $visibility_website;
  }

  /**
   * Set the user's Resume Visibility.
   */
  public function setResumeVisibility($visibility_resume) {
    $this->visibility_resume = $visibility_resume;
  }
  /**
   * Set the user's Availability Visibility.
   */
  public function setAvailabilityVisibility($visibility_availability) {
    $this->visibility_availability = $visibility_availability;
  }

  /**
   *
   */
  public function setAlias($alias) {
    $this->alias = $alias;
  }

  /**
   *
   */
  public function setAvatar($avatar) {
    $this->avatar = $avatar;
  }

  /**
   *
   */
  public function setFirstName($first_name) {
    $this->first_name = $first_name;
  }

  /**
   * Get Resume File.
   */
  public function getResumeFile() {
    $user = $this->loadDrupalUser();
    if ($user) {
      if ($file_uri = $user->getResumeUrl()) {
        $url = \Drupal::service('file_url_generator')->generate($file_uri);
        return $url->toString();
      }
    }
    return NULL;
  }

  /**
   *
   */
  public function setResume($resume) {
    $this->resume = $resume;
  }

  /**
   *
   */
  public function setCellPhone($cell_phone) {
    $this->cell_phone = $cell_phone;
  }

  /**
   *
   */
  public function setWebsite($website) {
    $this->website = $website;
  }

  /**
   *
   */
  public function setCraft($craft) {
    $this->craft = $craft;
  }

  /**
   *
   */
  public function setAddress($address) {
    $this->address = $address;
  }

  /**
   *
   */
  public function setLastName($last_name) {
    $this->last_name = $last_name;
  }

  /**
   * @param mixed $middle_name
   */
  public function setMiddleName($middle_name): void {
    $this->middle_name = $middle_name;
  }

  /**
   *
   */
  public function setAka($aka) {
    $this->aka = $aka;
  }

  /**
   *
   */
  public function setCity($city) {
    $this->city = $city;
  }

  /**
   *
   */
  public function setState($state) {
    $this->state = $state;
  }

  /**
   *
   */
  public function setZip($zip) {
    $this->zip = $zip;
  }

  /**
   *
   */
  public function setHomePhone($home_phone) {
    $this->home_phone = $home_phone;
  }

  /**
   *
   */
  public function setWorkPhone($work_phone) {
    $this->work_phone = $work_phone;
  }

  /**
   *
   */
  public function setEmergencyPhone($emergency_phone) {
    $this->emergency_phone = $emergency_phone;
  }

  /**
   *
   */
  public function setOtherPhone($other_phone) {
    $this->other_phone = $other_phone;
  }

  /**
   *
   */
  public function setPager($pager) {
    $this->pager = $pager;
  }

  /**
   *
   */
  public function setFax($fax) {
    $this->fax = $fax;
  }

  /**
   *
   */
  public function setUnionNumber($union_number) {
    $this->union_number = $union_number;
  }

  /**
   *
   */
  public function setStanding($standing) {
    $this->standing = $standing;
  }

  /**
   *
   */
  public function setLast4ssnDigits($last_4ssn_digits) {
    $this->last_4ssn_digits = $last_4ssn_digits;
  }

  /**
   *
   */
  public function setMembershipType($membership_type) {
    $this->membership_type = $membership_type;
  }

  /**
   *
   */
  public function setProjects($projects) {
    $this->projects = $projects;
  }

  /**
   * @return mixed
   */
  public function getPrincipalCraftId() {
    return $this->principal_craft_id;
  }

  /**
   * @param mixed $principal_craft_id
   */
  public function setPrincipalCraftId($principal_craft_id): void {
    $this->principal_craft_id = $principal_craft_id;
  }

  /**
   * @return mixed
   */
  public function getPercapitaBillingFlag() {
    return $this->percapita_billing_flag;
  }

  /**
   * @param mixed $percapita_billing_flag
   */
  public function setPercapitaBillingFlag($percapita_billing_flag): void {
    $this->percapita_billing_flag = $percapita_billing_flag;
  }

  /**
   * @return mixed
   */
  public function getDeferralDuesOffered() {
    return $this->deferral_dues_offered;
  }

  /**
   * @param mixed $deferral_dues_offered
   */
  public function setDeferralDuesOffered($deferral_dues_offered): void {
    $this->deferral_dues_offered = $deferral_dues_offered;
  }

  /**
   * @return mixed
   */
  public function getDeferralDuesOptin() {
    return $this->deferral_dues_optin;
  }

  /**
   * @param mixed $deferral_dues_optin
   */
  public function setDeferralDuesOptin($deferral_dues_optin): void {
    $this->deferral_dues_optin = $deferral_dues_optin;
  }

  /**
   * @return mixed
   */
  public function getDeferralOptinSource() {
    return $this->deferral_optin_source;
  }

  /**
   * @param mixed $deferral_optin_source
   */
  public function setDeferralOptinSource($deferral_optin_source): void {
    $this->deferral_optin_source = $deferral_optin_source;
  }

  /**
   * @return mixed
   */
  public function getDeferralNotInterested() {
    return $this->deferral_not_interested;
  }

  /**
   * @return mixed
   */
  public function getMemberLogin() {
    return $this->member_login;
  }

  /**
   * @param mixed $deferral_not_interested
   */
  public function setDeferralNotInterested($deferral_not_interested): void {
    $this->deferral_not_interested = $deferral_not_interested;
  }

  /**
   * @return string
   */
  public function getMemberStatus() {
    return $this->member_status;
  }

  /**
   * @return string
   */
  public function getMemberStanding() {
    return $this->member_standing;
  }

  /**
   * @return mixed
   */
  public function getDirectoryAvailability() {
    return $this->optout_directory;
  }

  /**
   * @return mixed
   */
  public function getEmailOptin() {
    return $this->email_optin;
  }

  /**
   * @return mixed
   */
  public function getSmsOptin() {
    return $this->sms_optin;
  }

  /**
   * @return mixed
   */
  public function getAutomatedCallsOptout() {
    return $this->automated_calls_optout;
  }

  /**
   * @param mixed $email_optin
   */
  public function setAutomatedEmailOptout($email_optin): void {
    $this->email_optin = $email_optin;
  }

  /**
   * @param mixed $sms_optin
   */
  public function setAutomatedTextOptout($sms_optin): void {
    $this->sms_optin = $sms_optin;
  }

  /**
   * @param mixed $automated_calls_optout
   */
  public function setAutomatedCallsOptout($automated_calls_optout): void {
    $this->automated_calls_optout = $automated_calls_optout;
  }

  /**
   *
   */
  public function loadDrupalUser() {
    if ($this->getUserId()) {
      $query = \Drupal::entityQuery('user');
      $query->condition(Local44User::FIELD_MEMBER_UID, $this->getUserId(), '=');
      $query->accessCheck(FALSE);
      $result = $query->execute();
      $id = array_shift($result);
      return empty($id) ? NULL : Local44User::load($id);
    }

  }

  /**
   * Get Directory Craft.
   */
  public function getDirectoryCraft() {
    return $this->directory_craft;
  }

  /**
   * Get Name Display Format.
   */

  public function getNameDisplayFormat() {
    return $this->name_display_format;
  }

}
