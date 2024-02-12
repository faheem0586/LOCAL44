<?php declare(strict_types = 1);

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a Local44 User Directory form.
 */
class MemberDirectoryForm extends FormBase {

  protected $memberApi;

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'local44_user_directory_member_directory';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {

    $form['#method'] = 'get';
    $form['#theme'] = 'local44_user_directory_form';
    $form['#attributes']['class'][] = 'directory-search-form';

    $form['keys'] = [
      '#type' => 'search',
      '#title' => $this->t('Search'),
      '#title_display' => 'invisible',
      '#size' => 15,
      '#default_value' => '',
      '#attributes' => ['title' => $this->t('Enter the terms you wish to search for.')],
    ];

    $form['actions'] = ['#type' => 'actions'];
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Search'),
    ];

    $form['crafts'] = [
      '#type' => 'checkboxes',
      '#options' => $this->memberApi->getCrafts(),
    ];
    $form['alphabets'] = [
      '#type' => 'radios',
      '#options' => array_combine(range('a', 'z'), range('A', 'Z')),
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void {
    // @todo Validate the form here.
    // Example:
    // @code
    //   if (mb_strlen($form_state->getValue('message')) < 10) {
    //     $form_state->setErrorByName(
    //       'message',
    //       $this->t('Message should be at least 10 characters.'),
    //     );
    //   }
    // @endcode
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $this->messenger()->addStatus($this->t('The message has been sent.'));
    $form_state->setRedirect('<front>');
  }

  public static function create(ContainerInterface $container) {
    $static = parent::create($container);
    $static->setMemberApi($container->get('local44_user_directory.member_api'));
    return $static;
  }

  protected function setMemberApi(MemberApiInterface $member_api) {
    $this->memberApi = $member_api;
  }
}
