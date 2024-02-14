<?php declare(strict_types=1);

namespace Drupal\local44_user_directory\Plugin\Block;

use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Url;
use Drupal\local44_user_directory\Form\MemberDirectoryForm;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a member directory block.
 *
 * @Block(
 *   id = "local44_user_directory_member_directory",
 *   admin_label = @Translation("Member Directory"),
 *   category = @Translation("Custom"),
 * )
 */
final class MemberDirectoryBlock extends BlockBase implements ContainerFactoryPluginInterface {

  protected $logger;

  /**
   * Constructs the plugin instance.
   */
  public function __construct(
    array                                            $configuration,
                                                     $plugin_id,
                                                     $plugin_definition,
    private readonly MemberApiInterface              $memberApi,
    private readonly FormBuilderInterface            $formBuilder,
    protected readonly LoggerChannelFactoryInterface $logger_factory
  ) {
    $this->logger = $logger_factory->get('local44_user_directory');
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
      $container->get('logger.factory')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $build['content'] = [
      '#theme' => 'local44_user_directory_members',
      '#form' => $this->formBuilder->getForm(MemberDirectoryForm::class),
    ] + $this->memberApi->getMemberList(\Drupal::request()->query->all());

    // Attach the library.
    $build['#attached']['library'][] = 'local44_user_directory/script';
    return $build;
  }

  /**
   * {@inheritdoc}
   * @return int|void
   */
  public function getCacheMaxAge() {
    return 0;
  }


}
