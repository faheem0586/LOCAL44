<?php

namespace Drupal\local44_bundle;

use Drupal\local44_user_directory\MemberInterface;

/**
 *
 */
interface Local44UserInterface {
  /**
    * Field constants.
    */
  const FIELD_CRAFT = 'field_craft';
  const FIELD_SSN = 'field_ssn';
  const FIELD_UNION_CARD_NUMBER = 'field_union_card_number';
  const FIELD_MEMBERSHIP_STANDING = 'field_membership_standing';
  const FIELD_MEMBERSHIP_STATUS = 'field_membership_status';
  const FIELD_MEMBER_UID = 'field_member_id';
  const USER_PICTURE = 'user_picture';

  // Roles.
  const ROLE_MEMBER = 'member';
  const ROLE_ADMIN = 'administrator';

  /**
   * Check user is member user or not.
   *
   * @return bool
   *   True if user is member otherwise false.
   */
  public function isMember(): bool;

  /**
   * Check if the user has a member ID.
   *
   * @return bool
   */
  public function hasMemberId(): bool;

  /**
   * Check if the user has a member ID.
   *
   * @return bool
   */
  public function hasMemberUid(): bool;

  /**
   * Get the member ID.
   *
   * @return int|null
   */
  public function getMemberId(): ?int;

  /**
   * Get the member ID.
   *
   * @return int|null
   */
  public function getMemberUid(): ?int;

  /**
   * Load the associated member.
   *
   * @return \Drupal\local44_user_directory\MemberInterface|null
   */
  public function loadMember(): ?MemberInterface;

  /**
   * Get the user picture.
   *
   * @return string|null
   */
  public function getUserPicture(): ?string;

}
