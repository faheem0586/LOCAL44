<?php

declare(strict_types=1);

namespace Drupal\local44_misc\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\Core\Field\FormatterBase;

/**
 * Plugin implementation of the 'field_formater' formatter.
 *
 * @FieldFormatter(
 *   id = "local44_misc_phone_number",
 *   label = @Translation("Phone number"),
 *   field_types = {"phone_number"},
 * )
 */
final class FieldFormaterFormatter extends FormatterBase {


  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode): array {
    $element = [];
    foreach ($items as $delta => $item) {
      $formatted_number = $this->formatPhoneNumber($item->value);
      if ($formatted_number !== NULL) {
        $element[$delta] = [
          '#markup' => $formatted_number,
        ];
      }
    }
    return $element;
  }

  /**
   * Formats a phone number based on digit count.
   *
   * @param string $number
   *   The raw phone number string.
   *
   * @return string|null
   *   The formatted phone number, or NULL if it should not be displayed.
   */
  private function formatPhoneNumber(string $number): ?string {
    // Remove any non-digit characters.
    $digits = preg_replace('/\D/', '', $number);
    $length = strlen($digits);

    // If the number is 11 digits, remove the first digit.
    if ($length == 11) {
      $digits = substr($digits, 1);
      $length = 10;
    }

    // Apply formatting based on the number of digits.
    switch (TRUE) {
      case $length < 7:
        // Do not display if less than 7 digits.
        return NULL;

      case $length >= 7 && $length <= 9:
        // Format 7-9 digit numbers.
        return $this->formatShortNumber($digits);

      case $length == 10:
        // Format as (xxx) xxx-xxxx for 10-digit numbers.
        return sprintf('(%s) %s-%s', substr($digits, 0, 3), substr($digits, 3, 3), substr($digits, 6));

      case $length > 10:
        // Format as xxxxxxx-xxx-xxxx for numbers longer than 10 digits.
        return sprintf('%s-%s-%s', substr($digits, 0, 7), substr($digits, 7, 3), substr($digits, 10));

      default:
        return NULL;
    }
  }

  /**
   * Formats a short phone number with 7-9 digits.
   *
   * @param string $digits
   *   The digit-only phone number string.
   *
   * @return string
   *   Formatted number.
   */
  private function formatShortNumber(string $digits): string {
    $length = strlen($digits);
    switch ($length) {
      case 7:
        return sprintf('%s-%s', substr($digits, 0, 3), substr($digits, 3));

      case 8:
        return sprintf('%s-%s-%s', substr($digits, 0, 1), substr($digits, 1, 3), substr($digits, 4));

      case 9:
        return sprintf('%s-%s-%s', substr($digits, 0, 2), substr($digits, 2, 3), substr($digits, 5));

      default:
        return $digits;
    }
  }

}
