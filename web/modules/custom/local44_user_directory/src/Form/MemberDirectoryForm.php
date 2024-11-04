<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Ajax\AjaxResponse;
use Drupal\Core\Ajax\HtmlCommand;
use Drupal\Core\Ajax\InvokeCommand;
use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a Local44 User Directory form.
 */
class MemberDirectoryForm extends FormBase
{

  protected $memberApi;
  protected $alphabets;
  protected $total;

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string
  {
    return 'local44_user_directory_member_directory';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array
  {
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
      '#ajax' => [
        'callback' => '::ajaxFormSubmit',
        'progress' => [
          'type' => 'throbber',
          'message' => NULL,
        ],
      ],
    ];

    $form['is_available'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Show Available'),
      '#default_value' => FALSE,
      '#ajax' => [
        'callback' => '::ajaxFormSubmit',
        'progress' => [
          'type' => 'throbber',
          'message' => NULL,
        ],
      ],
    ];

    $form['crafts'] = [
      '#type' => 'checkboxes',
      '#options' => $this->memberApi->getCrafts(),
      '#ajax' => [
        'callback' => '::ajaxFormSubmit',
        'progress' => [
          'type' => 'throbber',
          'message' => NULL,
        ],
      ],
      '#default_value' => array_keys($this->memberApi->getCrafts()),
    ];
    $form['alphabets'] = [
      '#type' => 'radios',
      '#options' => array_combine(range('a', 'z'), range('A', 'Z')),
      '#ajax' => [
        'callback' => '::ajaxFormSubmit',
        'progress' => [
          'type' => 'throbber',
          'message' => NULL,
        ],
      ],
    ];
    $form['#total'] = $this->memberApi->getTotal();
    return $form;
  }


  /**
   * Ajax callback for updating the form based on the selected alphabet.
   */
  public function ajaxFormSubmit(array &$form, FormStateInterface $form_state)
  {
    $form_state->cleanValues();
    $values = array_filter($form_state->getValues());
    $values['crafts'] = array_filter($values['crafts']);

    $response = new AjaxResponse();

    if (isset($values['alphabets']) && $values['alphabets'] !== '') {
      $form['keys']['#default_value'] = '';
      $response->addCommand(
        new InvokeCommand('input[name="keys"]', 'val', [''])
      );
    }

    $memberList = $this->memberApi->getMemberList($values);

    $response->addCommand(
      new HtmlCommand('.directory-list', $memberList['#members_list'])
    );

    $response->addCommand(
      new InvokeCommand('.member-record .number', 'text', [$this->memberApi->getTotal()])
    );

    if ($memberList['#pager_url']) {
      $response->addCommand(
        new InvokeCommand('.js-load-more', 'show', [])
      );
      $response->addCommand(
        command: new InvokeCommand('.js-load-more', 'attr', ['href', $memberList['#pager_url']])
      );
    } else {
      $response->addCommand(
        new InvokeCommand('.js-load-more', 'hide', [])
      );
    }

    return $response;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state): void
  {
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
  public function submitForm(array &$form, FormStateInterface $form_state): void
  {
    $form_state->setRedirect('<front>');
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container)
  {
    $static = parent::create($container);
    $static->setMemberApi($container->get('local44_user_directory.member_api'));
    $static->memberApi->getMemberList([]);
    $static->total = $static->memberApi->getTotal();
    return $static;
  }

  /**
   * Set the Member API service.
   */
  protected function setMemberApi(MemberApiInterface $member_api)
  {
    $this->memberApi = $member_api;
  }
}
