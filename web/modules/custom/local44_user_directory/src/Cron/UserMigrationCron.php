<?php

namespace Drupal\local44_user_directory\Cron;

use Drupal\migrate\MigrateExecutable;
use Drupal\migrate\Plugin\MigrationPluginManagerInterface;
use Drupal\migrate\MigrateMessage;
use Drupal\migrate\Row;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;
use Drupal\migrate\Event\MigratePreRowSaveEvent;
use Drupal\migrate\Event\MigrateEvents;
use Drupal\migrate\Plugin\MigrationInterface;
use Drupal\user\Entity\User;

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
   * Executes the migration during cron.
   */
  public function run() {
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

