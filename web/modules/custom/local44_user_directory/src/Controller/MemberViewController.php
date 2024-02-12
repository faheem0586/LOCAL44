<?php declare(strict_types = 1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;

/**
 * Returns responses for Local44 User Directory routes.
 */
final class MemberViewController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function __invoke(): array {

    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $build;
  }

  public function memberView($member) {

   return [
    '#theme' => 'local44_user_member_view',
    '#member' => $member,
   ];
  }

}
