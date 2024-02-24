<?php

namespace Drupal\local44_user_directory\Service;

use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Url;
use GuzzleHttp\ClientInterface;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\local44_user_directory\Member;

/**
 * Defines a service provider for the Local44 User Directory module.
 *
 * @see https://www.drupal.org/node/2026959
 */
class MemberApi  implements  MemberApiInterface {
  protected $total = 0;
  protected $logger;
  protected $configFactory;
  protected $apiHost;

  public function __construct(protected readonly ClientInterface $httpClient, LoggerChannelFactoryInterface $loggerFactory,
  ConfigFactoryInterface $configFactory) {
    $this->logger = $loggerFactory->get('local44_user_directory');
    $this->configFactory = $configFactory;
    // Set the API Host URL
    $this->apiHost = $this->getApiHost();
  }

  public function getApiHost() {
   return $this->configFactory->get('local44_user_directory.local44_api')->get('api_host');
 }

  public function getMembers($query = []) {
    return $this->callServer('members', $query);
  }


  public function getCrafts() {
    $response = $this->callServer('crafts');
    if (!empty($response['data'])) {
      return $response['data'];
    }
    return [];
  }

  public function callServer($relativeUrl, array $data = [], $method = 'GET') {
    $endpoint = $this->apiHost . '/' . $relativeUrl;
    try {
      $request = $this->httpClient->request($method, $endpoint, [
        'json' => $data,
        'headers' => [],
      ]);
      $api_response = $request->getBody()->getContents();
      return json_decode($api_response, TRUE);
    } catch (\Exception $exception) {
      $this->logger->error('Something wrong with the ' . 'request @url,  post @data and response is @response', [
        '@url' => $endpoint,
        '@data' => '<pre>' . print_r($data, TRUE) . '</pre>',
        '@response' => $exception->getMessage(),
      ]);
    }
  }


  public function getMemberList($query = []) {
   $this->prepareQuery($query);
    $members = $this->getMembers($query);
    $this->total = $members['data']['meta']['total'];
    $pager_url = $this->getPagerUrl($members, $query);
    return [
      '#members_list' => [
        '#theme' => 'local44_user_directory_members_list',
        '#items' => $members['data']['items'] ?? [],
      ],
      '#pager_url' => $pager_url,
    ];
  }

  protected function prepareQuery(&$query) {
   if (isset($query['keys'])) {
    $query['s'] = $query['keys'];
    unset($query['keys']);
  }

  if (isset($query['crafts'])) {
    $query['c'] = implode(',', $query['crafts']);
    unset($query['crafts']);
  }

  if (isset($query['alphabets'])) {
   $query['a'] = $query['alphabets'];
   unset($query['alphabets']);
 }
}

  public function getPagerUrl($members, $query) {
    if ($members['data']['meta']['next_page_url']) {
      $parse = UrlHelper::parse($members['data']['meta']['next_page_url']);
      return Url::fromRoute('local44_user_directory.member_directory', [], ['query' => ($parse['query'] + $query)])->toString();
    }
  }

  public function getMember($memberId) {
    $response = $this->callServer('members/' . $memberId);
    return new Member($response['data']);
  }

  public function getWorkHistory($memberId = NULL){
    $response = $this->callServer('members/' . $memberId . '/work_history');
    return $response['success'] ? $response['data'] : NULL;
  }

  public function getBalance($memberId = NULL){
   $response = $this->callServer('members/' . $memberId . '/balance');
   return $response['success'] ? $response['data'] : NULL;
 }

  public function updateProfile($member) {
   return $this->callServer('members/' . $member['user_id'] .'/profile',$member,'POST');
  }

  public function getProjectTypes(){
    $response = $this->callServer('project_types');
    if($response){
    $options = $response['data'];
      return $options;
    }
  return [];

  }

  public function getPayrollCompanies(){
    $response = $this->callServer('payroll_companies');
    if ($response) {
    $options = $response['data'];
      return $options;
    }
  return [];
  }

  public function submitWorkExperience($member){
     return $this->callServer('members/'. $member['user_id']. '/work_history', $member, 'POST');
  }

 // public function updateWorkExperience($member) {

//  $data = [
//  "start_date" => "2024-02-02",
//  "end_date" => "2024-02-29",
//  "short_description" => "dasfdsdf",
//  "form_build_id" => "form-TP9e-kK-FtuWkVjuO4DUR7RDKF5hjNGZ1f6Stu3FWmo",
//  "form_token" => "JkGRaxcVXPOUM9CcySD8L3V5gsblmlry5ueE6HSx4lk",
//  "form_id" => "local44_user_directory_edit_work_experience_form"
// ];

  // return $this->callServer('members/' . $member['user_id'] .'/work_history',$data,'POST');
 // }

  public function getTotal() {
   return $this->total;
  }

  public function getFutureProjects() {
    $response = $this->callServer('future_projects');
    if (isset($response['success']) && $response['success'] == true) {
      return $response['data'];
    }
    return [];
  }


  public function getCurrentProjects() {
    $response = $this->callServer('current_projects');
    if (isset($response['success']) && $response['success'] == true) {
      return $response['data'];
    }
    return [];
  }
}
