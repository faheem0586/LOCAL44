<?php

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Drupal\local44_user_directory\Form\CurrentShowFilter;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Controller for the current projects page.
 */
class FuturePrintController extends ControllerBase {

  /**
   * The member API service.
   *
   * @var \Drupal\local44_user_directory\Service\MemberApiInterface
   */
  protected $memberApi;

  /**
   * Constructs a CurrentProjectsController object.
   *
   * @param \Drupal\local44_user_directory\Service\MemberApiInterface $member_api
   *   The member API service.
   */
  public function __construct(MemberApiInterface $member_api) {
    $this->memberApi = $member_api;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('local44_user_directory.member_api')
    );
  }

  /**
   * Controller content callback: Renders the current projects page.
   */
  public function content() {
    $items = $this->memberApi->getFutureProjects();
    $form = \Drupal::formBuilder()->getForm(CurrentShowFilter::class);

    return [
      '#theme' => 'local44_user_directory_future_print_view',
      '#items' => $items,
      '#filter' => $form,
    ];
  }

}