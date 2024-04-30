<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Local44 Payment settings for this site.
 */
final class PaymentSettings extends ConfigFormBase {
  const CONFIG_NAME = 'local44_payment.payment_settings.settings';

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
    return [self::CONFIG_NAME];;
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config(self::CONFIG_NAME)->get('settings');
    $header = [
      'id' => $this->t('ID'),
      'name' => $this->t('Name'),
      'value' => $this->t('Value'),
    ];
    // Initialize the number of rows
    $num_rows = 1;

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
        if ($key == 'id') {
          $row[$key] = [
            'data' => [
              '#markup' => $i + 1, // Display numeric value (assuming IDs start from 1)
            ],
          ];
        } else {
          $row[$key] = [
            'data' => [
              '#type' => 'textfield',
              '#default_value' => isset($staticData[$i][$key]) ? $staticData[$i][$key] : '',
              '#name' => "settings[$i][$key]",
              '#value' => $config[$i][$key] ?? NULL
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
    parent::validateForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $config = $this->config(self::CONFIG_NAME);
    $userInputValues = $form_state->getUserInput();
    if (isset($userInputValues['settings'])) {
      $config->set('settings', $userInputValues['settings']);
      $config->save();
    }
    parent::submitForm($form, $form_state);
  }

}
