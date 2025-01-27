<?php

namespace Drupal\send_notification\Form;

use Drupal\Core\Form\ConfirmFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Url;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a confirmation form for sending notifications.
 */
class NotificationConfirmForm extends ConfirmFormBase {

  /**
   * The recipient type.
   *
   * @var string
   */
  protected $type;

  /**
   * The recipients.
   *
   * @var string
   */
  protected $recipients;

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a new NotificationConfirmForm.
   *
   * @param \Drupal\Core\Entity\EntityTypeManagerInterface $entity_type_manager
   *   The entity type manager.
   */
  public function __construct(EntityTypeManagerInterface $entity_type_manager) {
    $this->entityTypeManager = $entity_type_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'send_notification_confirm_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state, $type = NULL, $recipients = NULL) {
    $this->type = $type;
    $this->recipients = $recipients;
    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function getQuestion() {
    $count = $this->getRecipientsCount();

    if ($this->type === 'roles') {
      $roles = $this->getRoleNames();
      return $this->t('Are you sure you want to send email to @count users with role(s): @roles?', [
        '@count' => $count,
        '@roles' => implode(', ', $roles),
      ]);
    }
    else {
      return $this->t('Are you sure you want to send email to @count Member API users?', [
        '@count' => $count,
      ]);
    }
  }

  /**
   * Gets the count of recipients.
   *
   * @return int
   *   The number of recipients.
   */
  protected function getRecipientsCount() {
    $query = $this->entityTypeManager->getStorage('user')->getQuery()
      ->condition('status', 1)
      ->accessCheck(FALSE);

    if ($this->type === 'roles') {
      $roles = explode(',', $this->recipients);
      $query->condition('roles', $roles, 'IN');
    }
    elseif ($this->type === 'member_api') {
      // Add your condition for Member API users.
      $query->condition('field_is_member_api', TRUE);
    }

    return $query->count()->execute();
  }

  /**
   * Gets the role names for display.
   *
   * @return array
   *   Array of role names.
   */
  protected function getRoleNames() {
    $roles = explode(',', $this->recipients);
    $role_names = [];

    foreach ($roles as $rid) {
      if ($role = $this->entityTypeManager->getStorage('user_role')->load($rid)) {
        $role_names[] = $role->label();
      }
    }

    return $role_names;
  }

  /**
   * {@inheritdoc}
   */
  public function getCancelUrl() {
    return new Url('send_notification.send');
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $batch = [
      'title' => $this->t('Sending notifications...'),
      'operations' => [
        [
          ['\Drupal\send_notification\NotificationBatch', 'sendNotifications'],
          [$this->type, $this->recipients],
        ],
      ],
      'finished' => ['\Drupal\send_notification\NotificationBatch', 'finished'],
    ];

    batch_set($batch);
  }

}
