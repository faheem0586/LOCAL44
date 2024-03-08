<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Local44 Payment settings for this site.
 */
final class PaymentProcessors extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_payment_payment_processors';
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
      'pos' => $this->t('POS'),
      'disabled' => $this->t('Disabled'),
      'processor_name' => $this->t('Processor Name'),
      'batch_cutoff_time' => $this->t('Batch Cutoff Time'),
      'paid_by' => $this->t('Paid By'),
      'fee_method' => $this->t('Fee Method'),
      'fee_factor' => $this->t('Fee Factor'),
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
        if ($key === 'disabled') {
          $row[$key] = [
            'data' => [
              '#type' => 'checkbox',
              '#default_value' => isset($staticData[$i][$key]) ? $staticData[$i][$key] : 0,
            ],
          ];
        } else {
          $row[$key] = [
            'data' => [
              '#type' => 'textfield',
              '#default_value' => isset($staticData[$i][$key]) ? $staticData[$i][$key] : '',
            ],
          ];
        }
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
    $config = $this->config('local44_payment.settings');

    // Define an array of field names
    $fieldNames = ['id', 'pos', 'disabled', 'processor_name', 'batch_cutoff_time', 'paid_by', 'fee_method', 'fee_factor'];

    // Loop through each field name and set the corresponding configuration value
    foreach ($fieldNames as $fieldName) {
      $config->set($fieldName, $form_state->getValue($fieldName));
    }

    // Save the configuration
    $config->save();

    parent::submitForm($form, $form_state);
  }
}
