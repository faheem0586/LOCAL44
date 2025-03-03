<?php

declare(strict_types=1);

namespace Drupal\local44_user_directory\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Url;
use Drupal\file\Entity\File;
use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\media\Entity\Media;
use Symfony\Component\HttpFoundation\RedirectResponse;

/**
 * Returns responses for Local44 User Directory routes.
 */
final class MemberViewController extends ControllerBase {

  /**
   * Builds the response.
   */
  public function __invoke(): array {
    $build['content'] = [
      '#type' => 'item',
      '#markup' => $this->t('It works!'),
    ];
    return $build;
  }

  /**
   * Get the member view page.
   */
  public function memberView($member) {
    $id = Local44User::load($this->currentUser()->id());
    $current_mid = $id->field_member_id->getValue();

    $config = $this->config('local44_misc.hero');
    $hero_image_id = $config->get('hero_image');
    $hero_image_url = '';

    if (!empty($hero_image_id)) {
      $media = Media::load($hero_image_id);
      if ($media) {
        $file_field = $media->get('field_media_image')->entity;
        if ($file_field instanceof File) {
          $hero_image_url = $file_field->getFileUri();
        }
      }
    }
    return [
      '#theme' => 'local44_user_member_view',
      '#member' => $member,
      '#current_mid' => $current_mid,
      '#hero_image_url' => $hero_image_url,
    ];
  }

  /**
   * Get the current member view page.
   */
  public function memberPage() {
    $member = Local44User::load($this->currentUser()->id())->loadMember();
    if (!$member) {
      return $this->redirect('entity.user.canonical', ['user' => $this->currentUser()->id()]);
    }

    $config = $this->config('local44_misc.hero');
    $hero_image_id = $config->get('hero_image');
    $hero_image_url = '';

    if (!empty($hero_image_id)) {
      $media = Media::load($hero_image_id);
      if ($media) {
        $file_field = $media->get('field_media_image')->entity;
        if ($file_field instanceof File) {
          $hero_image_url = $file_field->getFileUri();
        }
      }
    }

    return [
      '#theme' => 'local44_user_member_view',
      '#member' => $member,
      '#hero_image_url' => $hero_image_url,
    ];
  }

  /**
   * Returns a redirect response object for the specified route.
   *
   * @param string $route_name
   *   The name of the route to which to redirect.
   * @param array $route_parameters
   *   (optional) Parameters for the route.
   * @param array $options
   *   (optional) An associative array of additional options.
   * @param int $status
   *   (optional) The HTTP redirect status code for the redirect. The default is
   *   302 Found.
   *
   * @return \Symfony\Component\HttpFoundation\RedirectResponse
   *   A redirect response object that may be returned by the controller.
   */
  protected function redirect($route_name, array $route_parameters = [], array $options = [], $status = 302) {
    $options['absolute'] = TRUE;
    return new RedirectResponse(Url::fromRoute($route_name, $route_parameters, $options)->toString(), $status);
  }

}
