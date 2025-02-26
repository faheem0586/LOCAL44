<?php

namespace Drupal\send_notification\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a form for sending notifications.
 */
class SendNotificationForm extends FormBase {

  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  /**
   * Constructs a new SendNotificationForm.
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
    return 'send_notification_send_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    $form['recipient_type'] = [
      '#type' => 'radios',
      '#title' => $this->t('Select Recipients'),
      '#options' => [
        'roles' => $this->t('By Role'),
        'member_api' => $this->t('Member API Users'),
      ],
      '#required' => TRUE,
    ];

    // Get all roles except 'anonymous' and 'authenticated'.
    $roles = $this->entityTypeManager->getStorage('user_role')->loadMultiple();
    unset($roles['anonymous']);
    $role_options = [];
    foreach ($roles as $role_id => $role) {
      $role_options[$role_id] = $role->label();
    }

    $form['roles'] = [
      '#type' => 'checkboxes',
      '#title' => $this->t('Select Roles'),
      '#options' => $role_options,
      '#states' => [
        'visible' => [
          ':input[name="recipient_type"]' => ['value' => 'roles'],
        ],
      ],
    ];

    $form['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Continue'),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    $type = $form_state->getValue('recipient_type');
    $recipients = ($type === 'roles')
      ? implode(',', array_filter($form_state->getValue('roles')))
      : 'all';

    $form_state->setRedirect('send_notification.confirm', [
      'type' => $type,
      'recipients' => $recipients,
    ]);
  }

}
