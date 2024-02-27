<?php

namespace Drupal\local44_bundle\Plugin\Validation\Constraint;

use Drupal\local44_bundle\Local44UserInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * Validates the MemberRequiredFieldsConstraint constraint.
 */
class MemberRequiredFieldsConstraintValidator extends ConstraintValidator {

  /**
   *
   */
  public function validate($entity, Constraint $constraint) {
    // Get the role value from the entity.
    $roles = $entity->get('roles')->getValue();
    $is_member_checked = in_array('member', array_column($roles, 'target_id'));
    // Define the fields to validate.
    $fields_to_validate = [
      Local44UserInterface::FIELD_CRAFT,
      Local44UserInterface::FIELD_SSN,
      Local44UserInterface::FIELD_UNION_CARD_NUMBER,
      Local44UserInterface::FIELD_MEMBERSHIP_STANDING,
      Local44UserInterface::FIELD_MEMBERSHIP_STATUS,
    ];
    $empty_fields = [];
    // Loop through the fields to validate.
    foreach ($fields_to_validate as $field_name) {
      // Check if the role is 'member' and the field value is empty.
      if ($is_member_checked && $entity->hasField($field_name) && $entity->get($field_name)->isEmpty()) {
        // Retrieve the field definition.
        $field_definition = $entity->get($field_name)->getFieldDefinition();
        // Get the field label.
        $field_label = $field_definition->getLabel();
        $empty_fields[] = $field_label;
      }
    }
    if (!empty($empty_fields)) {
      $message = (count($empty_fields) > 1) ? $constraint->multiple_fields : $constraint->single_field;
      $this->context->addViolation($message, ['%field' => implode(', ', $empty_fields)]);
    }
  }

}
