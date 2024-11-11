<?php

namespace Drupal\local44_user_directory\Service;

use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Url;
use Drupal\local44_user_directory\Member;
use GuzzleHttp\ClientInterface;

/**
 * Defines a service provider for the Local44 User Directory module.
 *
 * @see https://www.drupal.org/node/2026959
 */
class MemberApi implements MemberApiInterface {
  protected $total = 0;
  protected $logger;
  protected $configFactory;
  protected $apiHost;

  /**
   * Construct function.
   */
  public function __construct(
    protected readonly ClientInterface $httpClient,
    LoggerChannelFactoryInterface $loggerFactory,
    ConfigFactoryInterface $configFactory,
  ) {
    $this->logger = $loggerFactory->get('local44_user_directory');
    $this->configFactory = $configFactory;
    // Set the API Host URL.
    $this->apiHost = $this->getApiHost();
  }

  /**
   * Get Api Host.
   */
  public function getApiHost() {
    return $this->configFactory->get('local44_user_directory.local44_api')->get('api_host');
  }

  /**
   * Get Members.
   */
  public function getMembers($query = []) {
    return $this->callServer('members', $query);
  }

  /**
   * Get Crafts.
   */
  public function getCrafts() {
    $response = $this->callServer('crafts');
    if (!empty($response['data'])) {
      return $response['data'];
    }
    return [];
  }

  /**
   * Request the Server with suitable url and data to access API.
   */
  public function callServer($relativeUrl, array $data = [], $method = 'GET') {
    $endpoint = $this->apiHost . '/' . $relativeUrl;
    try {
      $request = $this->httpClient->request($method, $endpoint, [
        'json' => $data,
        'headers' => [],
      ]);
      $api_response = $request->getBody()->getContents();
      return json_decode($api_response, TRUE);
    }
    catch (\Exception $exception) {
      $this->logger->error('Something wrong with the ' . 'request @url,  post @data and response is @response', [
        '@url' => $endpoint,
        '@data' => '<pre>' . print_r($data, TRUE) . '</pre>',
        '@response' => $exception->getMessage(),
      ]);
    }
  }

  /**
   * Get Member List according to the input query.
   */
  public function getMemberList($query = []) {
    $this->prepareQuery($query);
    $members = $this->getMembers($query);
    if ($members) {
      // Get the retiree_identifier value from the configuration.
      $config = \Drupal::config('local44_misc.local44');
      $retiree_identifiers = $config->get('retiree_identifier');

      // Split the retiree_identifiers into an array by comma.
      $retiree_identifiers_trimmed = $retiree_identifiers ? rtrim($retiree_identifiers, ',') : '';
      $retiree_identifiers_array = $retiree_identifiers_trimmed ? array_map('trim', explode(',', $retiree_identifiers_trimmed)) : [];

      if (!empty($retiree_identifiers_array)) {
        // Loop through the items and set the retired field.
        foreach ($members['data']['items'] as &$item) {
          if (isset($item['activity'])) {
            // Clean up the activity string by removing extra spaces and numeric values.
            $cleaned_activity = preg_replace('/\d+/', '', $item['activity']);
            $cleaned_activity = preg_replace('/\s+/', ' ', trim($cleaned_activity));

            // Rejoin the final cleaned activity string.
            $item['activity'] = $cleaned_activity;

            // Check if any of the retiree_identifiers are present in the activity string.
            $is_retired = FALSE;
            foreach ($retiree_identifiers_array as $identifier) {
              if (strpos($item['activity'], $identifier) !== FALSE) {
                $is_retired = TRUE;
                break;
              }
            }
            $item['retired'] = $is_retired;
          }
          else {
            $item['retired'] = FALSE;
          }
        }
      }

    }
    $this->total = $members['data']['meta']['total'];
    $pager_url = $this->getPagerUrl($members, $query);
    return [
      '#members_list' => [
        '#theme' => 'local44_user_directory_members_list',
        '#items' => $members['data']['items'] ?? [],
      ],
      '#pager_url' => $pager_url,
      '#cache' => [
        'tags' => ['user_list'],
        'contexts' => [
          'url',
          'url.query_args',
        ],
      ],
    ];
  }

  /**
   * Convert indexes according to the server.
   */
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

  /**
   * Get the Pager Url.
   */
  public function getPagerUrl($members, $query) {
    if ($members['data']['meta']['next_page_url']) {
      $parse = UrlHelper::parse($members['data']['meta']['next_page_url']);
      return Url::fromRoute('local44_user_directory.member_directory', [], ['query' => ($parse['query'] + $query)])->toString();
    }
  }

  /**
   * Get Member data.
   */
  public function getMember($userId) {
    $response = $this->callServer('members/' . $userId);
    if (!is_array($response) || !isset($response['data'])) {
      return NULL;
    }
    return new Member($response['data']);
  }

  /**
   * Get Work History data.
   */
  public function getWorkHistory($userId = NULL) {
    if ($userId) {
      $response = $this->callServer('members/' . $userId . '/work_history');
      return $response['success'] ? $response['data'] : NULL;
    }
    return NULL;
  }

  /**
   * Get Balance data.
   */
  public function getBalance($userId = NULL) {
    if ($userId) {
      $response = $this->callServer('members/' . $userId . '/balance');
      return $response['success'] ? $response['data'] : NULL;
    }
    return NULL;
  }

  /**
   * Update user Profile.
   */
  public function updateProfile($member) {
    return $this->callServer('members/' . $member['user_id'] . '/profile', $member, 'POST');
  }

  /**
   * Update the Resume.
   */
  public function updateResume($member, $resumeData) {
    $response = $this->callServer('members/' . $member->getUserId() . '/resume', $resumeData, 'POST');
    return $response;
  }

  /**
   * Get Project Types.
   */
  public function getProjectTypes() {
    $response = $this->callServer('project_types');
    if ($response) {
      $options = $response['data'];
      return $options;
    }
    return [];
  }

  /**
   * Get Payroll Companies.
   */
  public function getPayrollCompanies() {
    $response = $this->callServer('payroll_companies');
    if ($response) {
      $options = $response['data'];
      return $options;
    }
    return [];
  }

  /**
   * Submit Work Experience.
   */
  public function submitWorkExperience($member) {
    return $this->callServer('members/' . $member['user_id'] . '/work_history', $member, 'POST');
  }

  /**
   * Get Total.
   */
  public function getTotal() {
    return $this->total;
  }

  /**
   * Get Future Projects.
   */
  public function getFutureProjects() {
    $query = \Drupal::request()->query->all();
    if (isset($query['search_by']) && $query['search_by'] == 'ShowType') {
      $query['search_value'] = self::mediaTypes($query['search_value']);
    }
    $response = $this->callServer('future_projects', $query);

    if (isset($response['success']) && $response['success'] == TRUE) {
      return $response['data'];
    }
    return [];
  }

  /**
   *
   */
  public static function mediaTypes($key = NULL) {
    $shows = ['F' => 'Feature', 'T' => 'Television', 'P' => 'Pilot', 'N' => 'NEW'];
    if ($key) {
      $flip_show = array_flip($shows);
      return $flip_show[$key] ?? $key;
    }
    return $shows;
  }

  /**
   * Get Current Projects.
   */
  public function getCurrentProjects() {
    $query = \Drupal::request()->query->all();
    if (isset($query['search_by']) && $query['search_by'] == 'ShowType') {
      $query['search_value'] = self::mediaTypes($query['search_value']);
    }
    $response = $this->callServer('current_projects', $query);
    if (isset($response['success']) && $response['success'] == TRUE) {
      return $response['data'];
    }
    return [];
  }

  /**
   * Get list of countries.
   *
   * @return array|mixed
   */
  public function getCountries() {
    $response = $this->callServer('countries');
    if (isset($response['success']) && $response['success'] == TRUE) {
      return $response['data'];
    }
    return [];
  }

}
