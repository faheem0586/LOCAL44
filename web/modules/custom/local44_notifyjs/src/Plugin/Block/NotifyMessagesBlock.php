<?php

declare(strict_types=1);

namespace Drupal\local44_notifyjs\Plugin\Block;

use Drupal\system\Plugin\Block\SystemMessagesBlock;

/**
 * Provides a notify messages block.
 *
 * @Block(
 *   id = "local44_notifyjs_notify_messages",
 *   admin_label = @Translation("Notify Messages"),
 *   category = @Translation("Custom"),
 * )
 */
final class NotifyMessagesBlock extends SystemMessagesBlock {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $messages = \Drupal::messenger()->deleteAll();

    $build['content'] = [
      '#markup' => $this->t('It works!'),
    ];
    if ($messages) {
      $build['#attached']['library'][] = 'local44_notifyjs/notifyjs';
      $build['#attached']['drupalSettings']['local44_notifyjs']['messages'] = $messages;
    }
    return $build;
  }

}
