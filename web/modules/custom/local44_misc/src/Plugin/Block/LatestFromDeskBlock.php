<?php

declare(strict_types=1);

namespace Drupal\local44_misc\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Datetime\DrupalDateTime;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a latest from desk block.
 *
 * @Block(
 *   id = "local44_misc_latest_from_desk",
 *   admin_label = @Translation("Latest From Desk"),
 *   category = @Translation("Custom"),
 * )
 */
final class LatestFromDeskBlock extends BlockBase implements ContainerFactoryPluginInterface {

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition): self {
    return new self(
      $configuration,
      $plugin_id,
      $plugin_definition
    );
  }

  /**
   * {@inheritdoc}
   */
  public function build(): array {

    $nodes = $this->getFromDesk();

    $final_nodes = [];
    foreach ($nodes as $node) {
      $final_nodes[$node->get('field_the_desk_from')->target_id] = $node;
    }

    $items = [];
    foreach ($final_nodes as $tid => $data_item) {

      // Make date_object from field_desk_date of $data_item.
      $date_object = new DrupalDateTime($data_item->get('field_desk_date')->value);

      $item['#title'] = $data_item->get('title')->value;
      $item['#body'] = $this->getBody($data_item);
      $item['#from'] = $data_item->get('field_the_desk_from')->entity->getName();
      $item['#date'] = $date_object->format('F, d, Y');
      $item['#image'] = $this->getImageUrl($data_item);
      $item['#url'] = $this->getNodeUrl($data_item);

      $items[$tid] = $item;
    }

    $build['content'] = [
      '#theme' => 'local44_misc_latest_from_desk',
      '#items' => $items,
    ];

    return $build;
  }

  /**
   * Get From Desk content node data.
   */
  protected function getFromDesk() {
    $entityTypeManager = \Drupal::entityTypeManager();

    $query = $entityTypeManager->getStorage('node')
      ->getQuery()
      ->condition('type', 'the_desk')
      ->sort('field_desk_date', 'ASC')
      ->accessCheck(FALSE);
    $nids = $query->execute();

    return $entityTypeManager->getStorage('node')->loadMultiple($nids);
  }

  /**
   * Get the From Desk node Url.
   */
  protected function getNodeUrl($node) {
    $url = Url::fromRoute('entity.node.canonical', ['node' => $node->id()])->toString();
    return $url;
  }

  /**
   * Get image url from node.
   */
  protected function getImageUrl($node) {
    $media_entity = $node->get('field_desk_author_thumbnail')->entity;
    if ($media_entity) {
      if ($media_entity->hasField('thumbnail') && !$media_entity->get('thumbnail')->isEmpty()) {
        $file_entity = $media_entity->get('thumbnail')->entity;
        $file_path = $file_entity->getFileUri();
        $file_url = \Drupal::service('file_url_generator')->generateString($file_path);
        return $file_url;
      }
    }
    return NULL;
  }

  /**
   * Get body field data from node.
   */
  protected function getBody($node) {
    $htmlContent = $node->get('body')->value;

    // Extract text content from HTML using strip_tags.
    $textContent = strip_tags($htmlContent);

    // Limit the text to 220 characters and append "...".
    $limitedText = strlen($textContent) > 220 ? substr($textContent, 0, 220) . '...' : $textContent;

    return $limitedText;
  }

}
