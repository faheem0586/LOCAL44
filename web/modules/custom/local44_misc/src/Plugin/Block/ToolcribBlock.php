<?php declare(strict_types = 1);

namespace Drupal\local44_misc\Plugin\Block;

use Drupal\Core\Block\BlockBase;

/**
 * Provides a toolcrib block.
 *
 * @Block(
 *   id = "local44_misc_toolcrib",
 *   admin_label = @Translation("Toolcrib"),
 *   category = @Translation("Custom"),
 * )
 */
final class ToolcribBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $build['content'] = [
      '#theme' => 'local44_misc_toolcrib_block',
    ];
    return $build;
  }

}
