<?php

namespace Drupal\local44_bundle;

Interface Local44UserInterface {
 /**
   * Field constants.
   */
  const FIELD_CRAFT = 'field_craft';
  const FIELD_SSN = 'field_ssn';
  const FIELD_UNION_CARD_NUMBER = 'field_union_card_number';
  const FIELD_MEMBERSHIP_STANDING = 'field_membership_standing';
  const FIELD_MEMBERSHIP_STATUS = 'field_membership_status';

  // Roles.
  const ROLE_MEMBER = 'member';
  const ROLE_ADMIN = 'administrator';

  /**
   * Check user is member user or not.
   *
   * @return boolean
   *  True if user is member otherwise false.
   */
  public function isMember(): bool;
}