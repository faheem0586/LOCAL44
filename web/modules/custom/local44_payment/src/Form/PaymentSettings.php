<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Local44 Payment settings for this site.
 */
final class PaymentSettings extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_payment_payment_settings';
  }

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['local44_payment.settings'];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $header = [
      'id' => $this->t('ID'),
      'name' => $this->t('Name'),
      'value' => $this->t('Value'),
    ];
    // Initialize the number of rows
    $num_rows = 10;

    // Check if the form_state has stored the number of rows
    if ($form_state->has('num_rows')) {
      $num_rows = $form_state->get('num_rows');
    }

    $form['table'] = [
      '#theme' => 'table',
      '#header' => $header,
      '#rows' => [],
    ];

    // Populate the table with text fields and a checkbox for the 'Disabled' column
    for ($i = 0; $i < $num_rows; $i++) {
      $row = [];
      foreach ($header as $key => $label) {
          $row[$key] = [
            'data' => [
              '#type' => 'textfield',
              '#default_value' => isset($staticData[$i][$key]) ? $staticData[$i][$key] : '',
            ],
          ];
      }
      $form['table']['#rows'][] = $row;
    }

    return parent::buildForm($form, $form_state);
  }


  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    // @todo Validate the form here.
    // Example:
    // @code
    //   if ($form_state->getValue('example') === 'wrong') {
    //     $form_state->setErrorByName(
    //       'message',
    //       $this->t('The value is not correct.'),
    //     );
    //   }
    // @endcode
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->config('local44_payment.settings')
    //  ->set('example', $form_state->getValue('example'))
      ->set('id', $form_state->getValue('id'))
      ->set('name', $form_state->getValue('name'))
      ->set('value', $form_state->getValue('value'))
      ->save();
    parent::submitForm($form, $form_state);
  }

}
