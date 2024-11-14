<?php

namespace Drupal\local44_user_directory\EventSubscriber;

use Drupal\migrate\Event\MigrateEvents;
use Drupal\migrate\Event\MigratePreRowSaveEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Drupal\user\Entity\User;

/**
 * Handles user migration update logic.
 */
class UserUpdateEventSubscriber implements EventSubscriberInterface {

  /**
   * {@inheritdoc}
   */
  public static function getSubscribedEvents() {
    return [
      MigrateEvents::PRE_ROW_SAVE => 'onMigratePreRowSave',
    ];
  }

  /**
   * Updates users during the migration process.
   *
   * @param \Drupal\migrate\Event\MigratePreRowSaveEvent $event
   *   The migration pre-row save event.
   */
  public function onMigratePreRowSave(MigratePreRowSaveEvent $event) {
    $migration_id = $event->getMigration()->id();

    if ($migration_id === 'custom_users_migration') {
      $row = $event->getRow();
      $uid = $row->getSourceProperty('uid');
      $email = $row->getSourceProperty('mail');
      $username = $row->getSourceProperty('username');
      $name = $row->getSourceProperty('name');
      $status = $row->getSourceProperty('status');
      $existing_user = User::load($uid);
    }
  }
}

