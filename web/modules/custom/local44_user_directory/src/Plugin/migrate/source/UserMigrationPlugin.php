<?php

namespace Drupal\local44_user_directory\Plugin\migrate\source;

use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\migrate\Plugin\MigrationInterface;
use Drupal\migrate\Row;
use Drupal\migrate_plus\Plugin\migrate\source\Url;
use Symfony\Component\DependencyInjection\ContainerInterface;
use GuzzleHttp\Client;

/**
 * Source plugin to retrieve user data via URLs from Tixly API.
 *
 * @MigrateSource(
 *   id = "user_migration_plugin"
 * )
 */
class UserMigrationPlugin extends Url implements ContainerFactoryPluginInterface {

  /**
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected ConfigFactoryInterface $configFactory;

  /**
   * @var \GuzzleHttp\Client
   */
  protected Client $httpClient;

  /**
   * Constructs the UserMigrationPlugin.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param mixed $plugin_definition
   *   The plugin implementation definition.
   * @param \Drupal\migrate\Plugin\MigrationInterface $migration
   *   The migration entity.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $configFactory
   *   The config factory.
   * @param \GuzzleHttp\Client $httpClient
   *   The HTTP client service.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    MigrationInterface $migration,
    ConfigFactoryInterface $configFactory,
    Client $httpClient,
  ) {
    $this->configFactory = $configFactory;
    $this->httpClient = $httpClient;

    // Retrieve and validate API URL.
    $api_url = $configFactory->get('local44_user_directory.local44_api')->get('api_host');

    if (is_array($api_url)) {
      $api_url = reset($api_url);
    }

    $configuration['urls'] = [trim($api_url)];
    parent::__construct($configuration, $plugin_id, $plugin_definition, $migration);
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition, ?MigrationInterface $migration = NULL): self {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $migration,
      $container->get('config.factory'),
      $container->get('http_client')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getIterator() {
    $api_urls = (array) $this->configuration['urls'];
    $api_url = reset($api_urls);

    try {
      $response = $this->httpClient->get($api_url, ['verify' => FALSE]);
      \Drupal::logger('local44_user_directory')->notice('API Response Status: ' . $response->getStatusCode());

      $users_data = json_decode($response->getBody()->getContents(), TRUE);

      if (!isset($users_data['data']) || !is_array($users_data['data'])) {
        throw new \Exception('Error: Invalid JSON structure. Expected "data" key.');
      }

      \Drupal::logger('local44_user_directory')->notice('Fetched user data: ' . print_r($users_data['data'], TRUE));

      // Debugging: Check if data is actually being returned as an iterator.
      if (empty($users_data['data'])) {
        \Drupal::logger('local44_user_directory')->error('No users found in API response.');
      }

      return new \ArrayIterator($users_data['data']);
    }
    catch (\Exception $e) {
      \Drupal::logger('local44_user_directory')->error('HTTP request failed: ' . $e->getMessage());
      return new \ArrayIterator([]);
    }
  }

  /**
   * {@inheritdoc}
   */
  public function prepareRow(Row $row) {
    $data = $row->getSource();
    $row->setSourceProperty('uid', $data['user_id'] ?? '');
    $row->setSourceProperty('name', $data['name'] ?? '');
    $row->setSourceProperty('username', $data['username'] ?? '');
    $row->setSourceProperty('mail', $data['email'] ?? '');
    $row->setSourceProperty('pass', $data['password'] ?? '');
    $status = isset($data['blocked']) && $data['blocked'] == "1" ? 0 : 1;
    $row->setSourceProperty('status', $status);

    // Debugging: Log the prepared row.
    \Drupal::logger('local44_user_directory')->notice('Prepared row: ' . print_r($row->getSource(), TRUE));

    return parent::prepareRow($row);
  }

}
