<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a Local44 User Directory form.
 */
abstract class MemberEditBaseForm extends FormBase
{

  protected $memberApi;
  public static function create(ContainerInterface $container) {
    $static = parent::create($container);
    $static->setMemberApi($container->get('local44_user_directory.member_api'));
    return $static;
  }

  protected function setMemberApi(MemberApiInterface $memberApi) {
    $this->memberApi = $memberApi;
  }
}
