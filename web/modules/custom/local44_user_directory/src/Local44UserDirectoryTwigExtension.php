<?php declare(strict_types = 1);

namespace Drupal\local44_user_directory;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;
use Twig\TwigTest;

/**
 * Twig extension.
 */
final class Local44UserDirectoryTwigExtension extends AbstractExtension {

  /**
   * {@inheritdoc}
   */
  public function getFunctions(): array {
    $functions[] = new TwigFunction(
      'load_members',[
        $this , 'loadMembers'
      ]

    );
    return $functions;
  }

  /**
   * {@inheritdoc}
   */
  public function getFilters(): array {
    $filters[] = new TwigFilter(
      'example',
      static function (string $text): string {
        return str_replace('example', 'EXAMPLE', $text);
      },
    );
    return $filters;
  }

  /**
   * {@inheritdoc}
   */
  public function getTests(): array {
    $tests[] = new TwigTest(
      'example',
      static function (string $text): bool {
        return $text === 'example';
      },
    );
    return $tests;
  }

   /**
   * Provides render array for block id.
   *
   * @param string $block_id
   *   Valid block id.
   *
   * @return array|string
   *   NUll or render array of block.
   */
  public function loadMembers($data) {
    $member = new Member($data);
    return $member->getAvatar();
  }


}
