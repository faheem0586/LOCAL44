<?php

declare(strict_types=1);

namespace Drupal\local44_misc\Plugin\Menu;

use Drupal\local44_bundle\Entity\User\Local44User;
use Drupal\user\Plugin\Menu\LoginLogoutMenuLink;

/**
 * @todo Provide description for this class.
 *
 * @DCG
 * Typically a module-defined menu link relies on
 * \Drupal\Core\Menu\MenuLinkDefault class that builds the link using plugin
 * definitions located in YAML files (MODULE_NAME.links.menu.yml). The purpose
 * of having custom menu link class is to make the link dynamic. Sometimes, the
 * title and the URL of a link should vary based on some context, i.e. user
 * being logged, current page URL, etc. Check out the parent classes for the
 * methods you can override to make the link dynamic.
 *
 * @DCG It is important to supply the link with correct cache metadata.
 * @see self::getCacheContexts()
 * @see self::getCacheTags()
 *
 * @DCG
 * You can apply the class to a link as follows.
 * @code
 * foo.example:
 *   title: Example
 *   route_name: foo.example
 *   menu_name: main
 *   class: \Drupal\foo\Plugin\Menu\FooMenuLink
 * @endcode
 */
final class Local44MiscMenuWork extends LoginLogoutMenuLink {

  /**
   * {@inheritDoc}
   */
  public function getTitle() {
    if ($this->pluginDefinition['menu_name'] == 'my-quick-links') {
      $workHistory = $this->t('Work History');

      return $workHistory;
    }
    return $this->t('Work History');
  }

  /**
   * {@inheritdoc}
   */
  public function getRouteName() {
    $user = $this->getCurrentUser();
    if ($user->isMember() && $user->hasMemberUid()) {
      return 'local44_user_directory.member_edit';
    }
    return 'local44_user_directory.edit_work_experience_form';
  }

  /**
   * {@inheritdoc}
   */
  public function getRouteParameters() {
    $user = $this->getCurrentUser();
    if ($user->isMember() && $user->hasMemberUid()) {
      return ['member' => $user->getMemberUid()];
    }
    return ['user' => $this->currentUser->id()];
  }

  /**
   * Load current user.
   *
   * @return \Drupal\local44_bundle\Entity\User\Local44UserInterface
   */
  protected function getCurrentUser() {
    $current_user = \Drupal::currentUser();
    return Local44User::load($current_user->id());
  }

  /**
   * {@inheritdoc}
   */
  public function getOptions() {
    return ['fragment' => 'work-experience-tab'];
  }

}
