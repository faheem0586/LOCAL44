<?php

namespace Drupal\send_notification;

use Drupal\user\Entity\User;
use Drupal\Core\StringTranslation\StringTranslationTrait;

/**
 * Provides batch operations for sending notifications.
 */
class NotificationBatch {

  use StringTranslationTrait;

  /**
   * Sends notifications in batch.
   */
  public static function sendNotifications($type, $recipients, &$context) {
    if (!isset($context['sandbox']['progress'])) {
      $context['sandbox']['progress'] = 0;
      $context['sandbox']['current_id'] = 0;
      $context['results']['succeeded'] = 0;
      $context['results']['failed'] = 0;

      // Get total users to process.
      $query = \Drupal::entityQuery('user')
        ->condition('status', 1)
        ->accessCheck(FALSE);

      if ($type === 'roles') {
        $roles = explode(',', $recipients);
        $query->condition('roles', $roles, 'IN');
      }
      elseif ($type === 'member_api') {
        // Add your condition for Member API users.
        $query->condition('field_is_member_api', TRUE);
      }

      $context['sandbox']['max'] = $query->count()->execute();
    }

    // Process users in chunks of 50.
    $query = \Drupal::entityQuery('user')
      ->condition('status', 1)
      ->condition('uid', $context['sandbox']['current_id'], '>')
      ->sort('uid')
      ->range(0, 50)
      ->accessCheck(FALSE);

    if ($type === 'roles') {
      $roles = explode(',', $recipients);
      $query->condition('roles', $roles, 'IN');
    }
    elseif ($type === 'member_api') {
      // Add your condition for Member API users.
      $query->condition('field_is_member_api', TRUE);
    }

    $uids = $query->execute();

    foreach ($uids as $uid) {
      $user = User::load($uid);
      if (static::sendEmail($user)) {
        $context['results']['succeeded']++;
      }
      else {
        $context['results']['failed']++;
      }
      $context['sandbox']['progress']++;
      $context['sandbox']['current_id'] = $uid;
    }

    $context['message'] = \Drupal::translation()->translate('Processed @current out of @total users', [
      '@current' => $context['sandbox']['progress'],
      '@total' => $context['sandbox']['max'],
    ]);

    $context['finished'] = $context['sandbox']['progress'] / $context['sandbox']['max'];
  }

  /**
   * Sends an email to a user.
   */
  protected static function sendEmail($user) {
    $config = \Drupal::config('send_notification.settings');
    $mailManager = \Drupal::service('plugin.manager.mail');

    $params['subject'] = $config->get('subject');
    $params['body'] = $config->get('body.value');

    return $mailManager->mail(
      'send_notification',
      'notification',
      $user->getEmail(),
      $user->getPreferredLangcode(),
      $params,
      NULL,
      TRUE
    );
  }

  /**
   * Batch finished callback.
   */
  public static function finished($success, $results, $operations) {
    if ($success) {
      $message = \Drupal::translation()->translate('Successfully sent @success emails. Failed to send @failed emails.', [
        '@success' => $results['succeeded'],
        '@failed' => $results['failed'],
      ]);
    }
    else {
      $message = \Drupal::translation()->translate('Finished with an error.');
    }
    \Drupal::messenger()->addMessage($message);
  }

}
