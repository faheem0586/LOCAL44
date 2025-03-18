<?php

namespace Drupal\local44_user_directory;

/**
 * Interface for Member entity.
 */
interface MemberInterface {

  /**
   * Get the user ID.
   *
   * @return mixed
   */
  public function getUserId();

  /**
   * Get the member ID.
   *
   * @return mixed
   */
  public function getMemberId();

  /**
   * Get the user's email.
   *
   * @return mixed
   */
  public function getEmail();

  /**
   * Get the user's display alias.
   *
   * @return mixed
   */
  public function getDisplayAlias();

  /**
   * Get the user's name pattern.
   *
   * @return string
   *   Name pattern key.
   */
  public function getNamePattern();

  /**
   * Get the user's name Visibility.
   *
   * @return string
   *   Name Visibility key.
   */
  public function getNameVisibility();

  /**
   * Get member recall status.
   *
   * @return string
   *   Member recall status.
   */
  public function getRecallStatus();

  /**
   * Get the user's Profile Picture Visibility.
   *
   * @return string
   *   Profile Picture Visibility key.
   */
  public function getProfilePictureVisibility();

  /**
   * Get the user's Cell Visibility.
   *
   * @return string
   *   Cell Visibility key.
   */
  public function getCellVisibility();

  /**
   * Get the user's Email Visibility.
   *
   * @return string
   *   Email Visibility key.
   */
  public function getEmailVisibility();

  /**
   * Get the user's Website Visibility.
   *
   * @return string
   *   Website Visibility key.
   */
  public function getWebsiteVisibility();

  /**
   * Get the user's Resume Visibility.
   *
   * @return string
   *   Resume Visibility key.
   */
  public function getResumeVisibility();

  /**
   * Get the user's Availability Visibility.
   *
   * @return string
   *   Availability Visibility key.
   */
  public function getAvailabilityVisibility();

  /**
   * Get the user's alias.
   *
   * @return mixed
   */
  public function getAlias();

  /**
   * Get the user's avatar.
   *
   * @return mixed
   */
  public function getAvatar();

  /**
   * Get the user's first name.
   *
   * @return mixed
   */
  public function getFirstName();

  /**
   * Get the user's cell phone number.
   *
   * @return mixed
   */
  public function getCellPhone();

  /**
   * Get the user's resume.
   *
   * @return mixed
   */
  public function getResume();

  /**
   * Get the user's website URL.
   *
   * @return mixed
   */
  public function getWebsite();

  /**
   * Get the user's craft.
   *
   * @return mixed
   */
  public function getCraft();

  /**
   * Get the user's address.
   *
   * @return mixed
   */
  public function getAddress();

  /**
   * Get the user's last name.
   *
   * @return mixed
   */
  public function getLastName();

  /**
   * Get the user's alias (also known as).
   *
   * @return mixed
   */
  public function getAka();

  /**
   * Get the user's city.
   *
   * @return mixed
   */
  public function getCity();

  /**
   * Get the Resume file url.
   *
   * @return mixed
   */
  public function getResumeFileUrl();

  /**
   * Get the user's state.
   *
   * @return mixed
   */
  public function getState();

  /**
   * Get the user's ZIP code.
   *
   * @return mixed
   */
  public function getZip();

  /**
   * Get the user's home phone number.
   *
   * @return mixed
   */
  public function getHomePhone();

  /**
   * Get the user's work phone number.
   *
   * @return mixed
   */
  public function getWorkPhone();

  /**
   * Get the user's emergency phone number.
   *
   * @return mixed
   */
  public function getEmergencyPhone();

  /**
   * Get the user's emergency phone number.
   *
   * @return mixed
   */
  public function getMemberLogin();

  /**
   * Get the user's other phone number.
   *
   * @return mixed
   */
  public function getOtherPhone();

  /**
   * Get the user's pager number.
   *
   * @return mixed
   */
  public function getPager();

  /**
   * Get the user's fax number.
   *
   * @return mixed
   */
  public function getFax();

  /**
   * Get the user's projects.
   *
   * @return mixed
   */
  public function getProjects();

  /**
   * Get the user's automated calls opt-out preference.
   *
   * @return string
   */
  public function getMemberStatus();

  /**
   * Get the user's automated calls opt-out preference.
   *
   * @return string
   */
  public function getMemberStanding();

  /**
   * Get the user's fax number.
   *
   * @return mixed
   */
  public function getDirectoryAvailability();

  /**
   * Get the user's fax number.
   *
   * @return mixed
   */
  public function getUnionNumber();

  /**
   * Get the user's emails opt-in preference.
   *
   * @return mixed
   */
  public function getEmailOptin();

  /**
   * Get the user's sms opt-in preference.
   *
   * @return mixed
   */
  public function getSmsOptin();

  /**
   * Get the user's automated calls opt-out preference.
   *
   * @return mixed
   */
  public function getAutomatedCallsOptout();

  /**
   * Get the user's name display format.
   *
   * @return string|null
   */
  public function getNameDisplayFormat();

}
