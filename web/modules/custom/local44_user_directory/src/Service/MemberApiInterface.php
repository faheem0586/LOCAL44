<?php
namespace Drupal\local44_user_directory\Service;

interface MemberApiInterface {

  /**
   * @param $relativeUrl
   * @param array $data
   * @param $method
   *
   * @return mixed
   */
  public function callServer($relativeUrl, array $data = [], $method = 'GET');

   /**
   * @param $member
   *
   * @return mixed
   */
   public function updateProfile($member);

}
