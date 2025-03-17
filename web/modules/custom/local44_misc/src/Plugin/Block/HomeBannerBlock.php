<?php

namespace Drupal\local44_misc\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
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
class HomeBannerBlock extends BlockBase implements ContainerFactoryPluginInterface {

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
  public function __construct(array $configuration, $plugin_id, $plugin_definition, ConfigFactoryInterface $config_factory, AccountInterface $current_user, RendererInterface $renderer)   {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->configFactory = $config_factory;
    $this->currentUser = $current_user;
    $this->renderer = $renderer;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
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
    // Fetch configuration values with defaults.
    $banner_text = $config->get('banner_text') ?? ['value' => '', 'format' => 'plain_text'];
    $border_width = $config->get('border_width') ?? 0;
    $border_color = $config->get('border_color') ?? '#000000';
    $background_color = $config->get('background_color') ?? '#ffffff';
    $background_transparency = $config->get('background_transparency') ?? 100;
    $transparency = $config->get('transparency') ?? 100;
    $location = $config->get('location') ?? 'top';
    $position = $config->get('position') ?? 'center';
    $width = $config->get('width') ?? '100%';
    $height = $config->get('height') ?? 'auto';
    $floating = $config->get('floating') ?? 'none';
    $sticky = $config->get('sticky') ? 'position: fixed;' : '';

    // Convert HEX to RGBA for background transparency.
    $rgba_background = $this->hexToRgba($background_color, $background_transparency / 100);

    // Define container class.
    $container_class = 'centered-container';

    // Set floating styles.
    $floating_style = '';
    if ($floating === 'left') {
      $floating_style = 'justify-content: flex-start;';
    }
    elseif ($floating === 'right') {
      $floating_style = 'justify-content: flex-end;';
    }

    // Create styles array.
    $styles = [
      "display: flex",
      "align-items: center",
      "border: {$border_width}px solid {$border_color}",
      "background-color: {$rgba_background}",
      "width: {$width}",
      "height: {$height}",
      "opacity: " . ($transparency / 100),
      "text-align: {$position}",
      $sticky,
      $floating_style,
    ];

    // Set position based on location.
    if ($location === 'top') {
      $styles[] = "top: 0";
    }
    else {
      $styles[] = "bottom: 0";
    }

    return [
      '#type' => 'inline_template',
      '#template' => "<div class='{{ container_class }}' style='{{ styles }}'>{{ banner_text }}</div>",
      '#context' => [
        'container_class' => $container_class,
        'styles' => implode('; ', array_filter($styles)),
        'banner_text' => [
          '#type' => 'processed_text',
          '#text' => $banner_text['value'],
          '#format' => $banner_text['format'],
        ],
      ],
      '#cache' => ['max-age' => 0],
    ];
  }

  /**
   * Convert HEX color to RGBA for transparency.
   */
  private function hexToRgba($hex, $alpha = 1) {
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
      $r = hexdec(str_repeat(substr($hex, 0, 1), 2));
      $g = hexdec(str_repeat(substr($hex, 1, 1), 2));
      $b = hexdec(str_repeat(substr($hex, 2, 1), 2));
    }
    else {
      $r = hexdec(substr($hex, 0, 2));
      $g = hexdec(substr($hex, 2, 2));
      $b = hexdec(substr($hex, 4, 2));
    }
    return "rgba($r, $g, $b, $alpha)";
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheMaxAge() {
    return 0;
  }

}
