<?php

namespace Drupal\local44_misc\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Render\Markup;
use Drupal\Core\Render\RendererInterface;
use Drupal\Core\Session\AccountInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a 'HomeBanner' block.
 *
 * @Block(
 *   id = "home_banner_block",
 *   admin_label = @Translation("Home Banner Block"),
 * )
 */
class HomeBannerBlock extends BlockBase implements ContainerFactoryPluginInterface
{

  /**
   * The config factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * The current user.
   *
   * @var \Drupal\Core\Session\AccountInterface
   */
  protected $currentUser;

  /**
   * The renderer service.
   *
   * @var \Drupal\Core\Render\RendererInterface
   */
  protected $renderer;

  /**
   * Constructs a new HomeBannerBlock instance.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin ID for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory.
   * @param \Drupal\Core\Session\AccountInterface $current_user
   *   The current user.
   * @param \Drupal\Core\Render\RendererInterface $renderer
   *   The renderer service.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, ConfigFactoryInterface $config_factory, AccountInterface $current_user, RendererInterface $renderer)
  {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->configFactory = $config_factory;
    $this->currentUser = $current_user;
    $this->renderer = $renderer;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition)
  {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('config.factory'),
      $container->get('current_user'),
      $container->get('renderer')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->configFactory->get('local44_misc.home_banner');

    if (!$config->get('enable')) {
      return [];
    }
    $banner_text = $config->get('banner_text');
    $background_color = $config->get('background_color');
    $background_transparency = $config->get('background_transparency');
    $border_width = $config->get('border_width');
    $border_color = $config->get('border_color');
    $transparency = $config->get('transparency');
    $location = $config->get('location');
    $position = $config->get('position');
    $width = $config->get('width');
    $height = $config->get('height');
    $floating = $config->get('floating') ? 'position: absolute;' : '';
    $sticky = $config->get('sticky') ? 'position: fixed;' : '';

    $background_style = "background-color: $background_color; opacity: " . ($background_transparency / 100) . ";";
    $border_style = "border: {$border_width}px solid $border_color;";
    $text_transparency = "opacity: " . ($transparency / 100) . ";";
    $position_style = "text-align: $position; width: $width; height: $height; $floating $sticky";
    $location_style = $location === 'top' ? 'top: 0;' : 'bottom: 0;';
    $styles = "style='$background_style $border_style $position_style $location_style $text_transparency'";
    return [
      '#type' => 'inline_template',
      '#template' => "<div $styles>{{ banner_text }}</div>",
      '#context' => ['banner_text' => ['#type' => 'processed_text', '#text' => $banner_text['value'], '#format' => $banner_text['format']]],
      '#cache' => ['max-age' => 0],
    ];

  }

  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    return 0;
  }

}
