<?php

namespace Drupal\local44_user_directory\Cron;

use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\migrate\MigrateExecutable;
use Drupal\migrate\Plugin\MigrationPluginManagerInterface;
use Drupal\migrate\MigrateMessage;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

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
   * Constructs the UserMigrationCron class.
   *
   * @param \Drupal\migrate\Plugin\MigrationPluginManagerInterface $migration_manager
   *   The migration plugin manager service.
   * @param \Symfony\Contracts\EventDispatcher\EventDispatcherInterface $event_dispatcher
   *   The event dispatcher service.
   */
  public function __construct(MigrationPluginManagerInterface $migration_manager, EventDispatcherInterface $event_dispatcher) {
    $this->migrationManager = $migration_manager;
    $this->eventDispatcher = $event_dispatcher;
  }

  /**
   * Factory method for creating the service.
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('plugin.manager.migration'),
      $container->get('event_dispatcher')
    );
  }

  /**
   * Executes the user migration during cron.
   */
  public function run() {
    try {
      $users = $this->LoadUserData();
      if ($users && isset($users['data']) && is_array($users['data'])) {
        foreach ($users['data'] as $user_data) {
          $member_user = $this->getUserByMemberId($user_data['user_id']);
          if ($member_user) {
            $member_user->set('field_name', $user_data['name']);
            $member_user->set('name', $user_data['username']);
            $member_user->set('mail', $user_data['email']);
            $member_user->set('status', $user_data['blocked'] == 1 ? 0 : 1);
            $member_user->save();
          }
          else {
            $migration = $this->migrationManager->createInstance('custom_users_migration');
            if ($migration) {
              $message = new MigrateMessage();
              try {
                $executable = new MigrateExecutable($migration, $message);
                $executable->import();
              }
              catch (\Exception $e) {
                \Drupal::logger('local44_user_directory')
                  ->error('Error during cron user migration: @error', ['@error' => $e->getMessage()]);
              }
            }
          }
        }
        \Drupal::logger('local44_user_directory')->notice('User migration completed successfully.');
      }
    }
    catch (\Exception $e) {
      \Drupal::logger('local44_user_directory')
        ->error('Error during user migration: @error', ['@error' => $e->getMessage()]);
    }
  }

  /**
   * Load user data from JSON file.
   *
   * @return string
   *   The user data from JSON file.
   */
  public function loadUserData() {
    $context = stream_context_create([
      'ssl' => [
        'verify_peer' => FALSE,
        'verify_peer_name' => FALSE,
      ],
    ]);
    $json_data = file_get_contents('http://api.ddev.local44.org/api/users', FALSE, $context);
    return json_decode($json_data, TRUE);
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
