<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\local44_user_directory\Form\CurrentShowFilter;

/**
 * Provides a current projects block.
 *
 * @Block(
 *   id = "local44_user_directory_current_projects",
 *   admin_label = @Translation("Current Projects"),
 *   category = @Translation("Custom"),
 * )
 */
final class CurrentProjectsBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * Constructs the plugin instance.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    private readonly MemberApiInterface $memberApi,
    protected readonly FormBuilderInterface $formBuilder
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('local44_user_directory.member_api'),
      $container->get('form_builder'),
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $items = $this->memberApi->getCurrentProjects();
    $form = $this->formBuilder->getForm(CurrentShowFilter::class);
    $build['content'] = [
      '#theme' => 'local44_user_directory_current_projects',
      '#items' => $items,
      '#filter' => $form,
    ];
    return $build;
  }
  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    return 0;
  }
}
