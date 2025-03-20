<?php

namespace Drupal\local44_user_directory\Routing;

use Drupal\Core\ParamConverter\ParamConverterInterface;
use Drupal\local44_user_directory\Service\MemberApiInterface;
use Symfony\Component\Routing\Route;

/**
 *
 */
class MemberParamConverter implements ParamConverterInterface {

  protected $memberApi;

  /**
   * The constructor.
   *
   * @param \Drupal\local44_user_directory\Service\MemberApiInterface $memberApi
   *   The meber api.
   */
  public function __construct(MemberApiInterface $memberApi) {
    $this->memberApi = $memberApi;
  }

  /**
   * {@inheritdoc}
   */
  public function convert($value, $definition, $name, array $defaults) {
    if (!empty($value) && $value !== 'settings') {
      return $this->memberApi
        ->getMember($value);
    }
    return NULL;
  }

  /**
   * {@inheritdoc}
   */
  public function applies($definition, $name, Route $route) {
    return !empty($definition['type']) && $definition['type'] == 'member';
  }

}
