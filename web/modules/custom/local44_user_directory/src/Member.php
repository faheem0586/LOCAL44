<?php
class Member {
  public $member_id;
  public $email;
  public $alias;
  public $first_name;
  public $middle_name;
  public $last_name;
  public $avatar;
  public $resume;
  public $union_number;
  public $craft;
  public $resume_file;
  public $aka;
  public $address;
  public $city;
  public $state;
  public $zip;
  public $home_phone;
  public $cell_phone;
  public $emergency_phone;
  public $fax;
  public $other_phone;
  public $pager;
  public $website;
  public $activity;
  public $accept_low_scale;
  public $recall_status;
  public $standing;
  public $payment_status;
  public $office_linked;
  public $principal_craft_id;

  public function __construct($memberData)
  {
    foreach ($memberData as $key => $value) {
      $this->$key = $value;
    }
  }
}
