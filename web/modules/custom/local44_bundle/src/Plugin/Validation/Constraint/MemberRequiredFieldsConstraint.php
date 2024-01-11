<?php

namespace Drupal\local44_bundle\Plugin\Validation\Constraint;

use Symfony\Component\Validator\Constraint;

/**
 * Validates that the required fields are filled when the member checkbox is checked.
 *
 * @Constraint(
 *   id = "member_required_fields_constraint",
 *   label = @Translation("Member Required Fields", context = "Validation"),
 *   type = "string"
 * )
 */
class MemberRequiredFieldsConstraint extends Constraint {

   /**
   * Constraint message.
   *
   * @var string
   */


  public $single_field = 'The %field is required when the member checkbox is checked.';
  public $multiple_fields = 'The %field are required when the member checkbox is checked.';

}
