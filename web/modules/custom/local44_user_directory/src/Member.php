<?php
namespace Drupal\local44_user_directory;

class Member {
    private $member_id;
    private $email;
    private $alias;
    private $first_name;
    private $avatar;
    private $resume;
    private $craft;
    private $cell_phone;
    private $website;
    private $address;
    private $moduleBasePath;


    // Constructor
    public function __construct($data) {
        $this->setData($data);
    }

    // Setter method to set data
    public function setData($data) {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }
    }

    // Getter methods for each property
    public function getMemberId() {
        return $this->member_id;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getAlias() {
        return $this->alias;
    }

    public function getAvatar() {
      $moduleBasePath = \Drupal::service('extension.list.module')->getPath('local44_user_directory');
        return $this->avatar ? $this->avatar : '/' . $moduleBasePath . '/assets/img/member-default-pic.jpg';
    }

    public function getFirstName() {
        return $this->first_name;
    }

    public function getCellPhone() {
        return $this->cell_phone;
    }

    public function getResume() {
        return $this->resume;
    }

    public function getWebsite() {
        return $this->website;
    }

    public function getCraft() {
        return $this->craft;
    }

    public function getAddress() {
        return $this->address;
    }

    // Setter methods for each property
    public function setMemberId($member_id) {
        $this->member_id = $member_id;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setAlias($alias) {
        $this->alias = $alias;
    }

    public function setAvatar($avatar) {
        $this->avatar = $avatar;
    }

     public function setFirstName($first_name) {
        $this->first_name = $first_name;
    }

    public function setResume($resume) {
        $this->resume = $resume;
    }

    public function setCellPhone($cell_phone) {
        $this->cell_phone = $cell_phone;
    }

    public function setWebsite($website) {
        $this->website = $website;
    }

    public function setCraft($craft) {
        $this->craft = $craft;
    }

    public function setAddress($address) {
        $this->address = $address;
    }
}
