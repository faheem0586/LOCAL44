<?php declare(strict_types = 1);

namespace Drupal\local44_payment\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Configure Local44 Payment settings for this site.
 */
final class PaymentProcessors extends ConfigFormBase {
  const CONFIG_NAME = 'local44_payment.payment_processors.settings';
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
    return [self::CONFIG_NAME];
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config(self::CONFIG_NAME)->get('processors');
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
    $num_rows = 7;

    if ($form_state->has('num_rows')) {
      $num_rows = $form_state->get('num_rows');
    }

    $form['table'] = [
      '#theme' => 'table',
      '#header' => $header,
      '#rows' => [],
    ];

    for ($i = 0; $i < $num_rows; $i++) {
      $row = [];
      foreach ($header as $key => $label) {
        if ($key == 'id') {
          $row[$key] = [
            'data' => [
              '#markup' => $i + 1, // Display numeric value (assuming IDs start from 1)
            ],
          ];
        } elseif ($key == 'disabled') {
          $row[$key] = [
            'data' => [
              '#type' => 'checkbox',
              '#name' => "processors[$i][$key]",
              '#checked' => $config[$i][$key] ?? FALSE
            ],
          ];
        } else {
          $row[$key] = [
            'data' => [
              '#type' => 'textfield',
              '#name' => "processors[$i][$key]",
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
    if(isset($userInputValues['processors'])){
      $config->set('processors', $userInputValues['processors']);
      $config->save();
    }
    parent::submitForm($form, $form_state);
  }
}
