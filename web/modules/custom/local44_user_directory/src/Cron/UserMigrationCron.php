<?php

namespace Drupal\local44_user_directory\Cron;

use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\migrate\MigrateExecutable;
use Drupal\migrate\Plugin\MigrationPluginManagerInterface;
use Drupal\migrate\MigrateMessage;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Drupal\Core\Config\ConfigFactoryInterface;

/**
 * Class UserMigrationCron.
 *
 * Handles user migration on cron.
 */
class UserMigrationCron {

  /**
   * The migration plugin manager service.
   *
   * @var \Drupal\migrate\Plugin\MigrationPluginManagerInterface
   */
  protected $migrationManager;

  /**
   * The event dispatcher service.
   *
   * @var \Symfony\Contracts\EventDispatcher\EventDispatcherInterface
   */
  protected $eventDispatcher;

  /**
   * The config factory.
   *
   * @var \Drupal\Core\Config\ConfigFactoryInterface
   */
  protected $configFactory;

  /**
   * Constructs the UserMigrationCron class.
   *
   * @param \Drupal\migrate\Plugin\MigrationPluginManagerInterface $migration_manager
   *   The migration plugin manager service.
   * @param \Symfony\Contracts\EventDispatcher\EventDispatcherInterface $event_dispatcher
   *   The event dispatcher service.
   * @param \Drupal\Core\Config\ConfigFactoryInterface $config_factory
   *   The config factory.
   */
  public function __construct(MigrationPluginManagerInterface $migration_manager, EventDispatcherInterface $event_dispatcher, ConfigFactoryInterface $config_factory) {
    $this->migrationManager = $migration_manager;
    $this->eventDispatcher = $event_dispatcher;
    $this->configFactory = $config_factory;
  }

  /**
   * Factory method for creating the service.
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('plugin.manager.migration'),
      $container->get('event_dispatcher'),
      $container->get('config.factory')
    );
  }

  /**
   * Executes the user migration during cron.
   */
  public function run() {
    try {
      $users = $this->loadUserData();
      if ($users && isset($users['data']) && is_array($users['data'])) {
        foreach ($users['data'] as $user_data) {
          $member_user = $this->getUserByMemberId($user_data['user_id']);
          $user_hash = $this->generateIncomingUserHash($user_data);
          if ($member_user) {
            $existing_hash = $this->generateMemberUserHash($member_user);
            if ($user_hash !== $existing_hash) {
              $member_user->set('field_name', $user_data['name']);
              $member_user->set('name', $user_data['username']);
              $member_user->set('mail', $user_data['email']);
              $member_user->set('status', $user_data['blocked'] == 1 ? 0 : 1);
              $member_user->save();
            }
          } 
          else {
            $source_url = $this->getDynamicMigrationSourceUrl();
            if ($source_url) {
              $migration = $this->migrationManager->createInstance('custom_users_migration', [
                'source' => [
                  'urls' => [$source_url],
                ],
              ]);
              if ($migration) {
                $message = new MigrateMessage();
                try {
                  $executable = new MigrateExecutable($migration, $message);
                  $executable->import();
                } catch (\Exception $e) {
                  \Drupal::logger('local44_user_directory')
                    ->error('Error during cron user migration: @error', ['@error' => $e->getMessage()]);
                }
              }
            } else {
              \Drupal::logger('local44_user_directory')
                ->warning('No source URL configured for user migration.');
            }
          }
        }
        \Drupal::logger('local44_user_directory')->notice('User migration completed successfully.');
      }
    } catch (\Exception $e) {
      \Drupal::logger('local44_user_directory')
        ->error('Error during user migration: @error', ['@error' => $e->getMessage()]);
    }
  }
  

  /**
   * Fetches the dynamic migration source URL from the configuration.
   *
   * @return string|null
   *   The URL or NULL if not set.
   */
  protected function getDynamicMigrationSourceUrl() {
    $config = $this->configFactory->get('local44_user_directory.local44_api');
    return $config->get('api_host') . '/api/users';
  }

  /**
   * Generate a hash for incoming user data.
   *
   * @param array $user_data
   *   The incoming user data array.
   *
   * @return string
   *   The generated hash.
   */
  protected function generateIncomingUserHash(array $user_data) {
    return hash('sha256', implode('', $user_data));
  }

  /**
   * Generate a hash for an existing member user entity.
   *
   * @param \Drupal\user\UserInterface $member_user
   *   The existing member user entity.
   *
   * @return string
   *   The generated hash.
   */
  protected function generateMemberUserHash($member_user) {
    $status = $member_user->isActive() ? 0 : 1; 
    $hash_data = $member_user->get('field_name')->value
      . $member_user->get('name')->value
      . $member_user->get('mail')->value
      . $status;
    return hash('sha256', $hash_data);
  }


/**
 * Load user data from the JSON file using a dynamic URL.
 *
 * @return array|null
 *   The user data from the JSON file, or NULL if the URL is invalid or the data cannot be retrieved.
 */
public function loadUserData() {
  $config = $this->configFactory->get('local44_user_directory.local44_api');
  $user_sync_url = $config->get('api_host');

  if (!empty($user_sync_url)) {
    $context = stream_context_create([
      'ssl' => [
        'verify_peer' => FALSE,
        'verify_peer_name' => FALSE,
      ],
    ]);
    $json_data = @file_get_contents($user_sync_url, FALSE, $context);
    return $json_data ? json_decode($json_data, TRUE) : NULL;
  }

  return NULL;
}


  /**
   * Get User By Member Id.
   *
   * @param string $member_id
   *   The member Id of user.
   *
   * @return object
   *   The Local44User user object.
   */
  public function getUserByMemberId($member_id) {
    if ($member_id) {
      $query = \Drupal::entityQuery('user');
      $query->condition(Local44User::FIELD_MEMBER_UID, $member_id, '=');
      $query->accessCheck(FALSE);
      $result = $query->execute();
      $id = array_shift($result);
      return empty($id) ? NULL : Local44User::load($id);
    }
  }
}
