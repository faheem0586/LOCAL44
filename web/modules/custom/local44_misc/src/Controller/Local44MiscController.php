<?php

declare(strict_types=1);

namespace Drupal\local44_misc\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\node\Entity\Node;

/**
 * Returns responses for local44_misc routes.
 */
final class Local44MiscController extends ControllerBase
{

  /**
   * Builds the response.
   */
  public function __invoke(): array
  {
    $entity = Node::create(['type' => 'toolcrib']);

    $form = $this->entityFormBuilder()->getForm($entity, 'public');
    $form['#theme'] = 'local44_misc_toolcrib_public_form';
    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];

    return $form;
  }
}
