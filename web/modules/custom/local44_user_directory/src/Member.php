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
  protected $alias;
  protected $first_name;
  protected $avatar;
  protected $resume;
  protected $craft;
  protected $cell_phone;
  protected $website;
  protected $address;
  protected $last_name;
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
  protected $union_card_number;
  protected $membership_standing;
  protected $membership_type;
  protected $last_4ssn_digits;
  protected $projects;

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
    foreach ($data as $key => $value) {
      if (property_exists($this, $key)) {
        $this->{$key} = $value;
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
    $moduleBasePath = \Drupal::service('extension.list.module')->getPath('local44_user_directory');
    return '/' . $moduleBasePath . '/assets/img/member-default-pic.jpg';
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
  public function getUnionCardNumber() {
    return $this->union_card_number;
  }

  /**
   *
   */
  public function getMembershipStanding() {
    return $this->membership_standing;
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
  public function setUnionCardNumber($union_card_number) {
    $this->union_card_number = $union_card_number;
  }

  /**
   *
   */
  public function setMembershipStanding($membership_standing) {
    $this->membership_standing = $membership_standing;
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

}
