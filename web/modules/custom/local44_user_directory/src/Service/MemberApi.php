<?php

namespace Drupal\local44_user_directory\Service;

use Drupal\Component\Utility\UrlHelper;
use Drupal\Core\Cache\Cache;
use Drupal\Core\Config\ConfigFactoryInterface;
use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Url;
use Drupal\local44_bundle\Entity\User\Local44User;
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
    // Prepare the query parameters.
    $this->prepareQuery($query);

    // Generate a unique cache key based on the query.
    $cache_key = 'members_list:' . md5(serialize($query));

    // Attempt to retrieve cached data.
    $cache = \Drupal::cache()->get($cache_key);
    // if ($cache) {
    //   $members = $cache->data; // Use cached data if available.
    // } else {
      // Fetch members from the API if not cached.
      $members = $this->getMembers($query);

      // Process members if data exists.
      if ($members) {
        $members = $this->processMembers($members);

        \Drupal::cache()->set(
          $cache_key,
          $members,
          time() + 1800,
          ['user_list']
        );
      }
    // }

    // Set the total members count and pager URL.
    $this->total = $members['data']['meta']['total'] ?? 0;
    $pager_url = $this->getPagerUrl($members, $query);

    // Return the render array with cache contexts and expiration.
    return [
      '#members_list' => [
        '#theme' => 'local44_user_directory_members_list',
        '#items' => $members['data']['items'] ?? [],
      ],
      '#pager_url' => $pager_url,
      '#cache' => [
        'tags' => ['user_list'],
        'contexts' => ['url.query_args'],
        'max-age' => 1800,
      ],
    ];
  }

  /**
   * Process members to set retired status based on configuration.
   */
  protected function processMembers($members) {
    $current_user = \Drupal::currentUser();
    $current_user_roles = $current_user->getRoles();
    $is_current_member = in_array('member', $current_user_roles);

    $config = \Drupal::config('local44_misc.local44');
    $retiree_identifiers = $config->get('retiree_identifier');

    // Split retiree_identifiers into an array.
    $retiree_identifiers_trimmed = $retiree_identifiers ? rtrim($retiree_identifiers, ',') : '';
    $retiree_identifiers_array = $retiree_identifiers_trimmed ? array_map('trim', explode(',', $retiree_identifiers_trimmed)) : [];

    // Loop through the members and set the retired field.
    foreach ($members['data']['items'] as &$item) {
      if (!empty($retiree_identifiers_array)) {
        if (isset($item['activity'])) {
          // Clean up the activity string.
          $cleaned_activity = preg_replace('/\d+/', '', $item['activity']);
          $cleaned_activity = preg_replace('/\s+/', ' ', trim($cleaned_activity));
          $item['activity'] = $cleaned_activity;

          // Check if the activity matches any retiree identifier.
          $item['retired'] = $this->isRetired($cleaned_activity, $retiree_identifiers_array);
        } else {
          $item['retired'] = FALSE;
        }
      }

      $item['resume_privacy'] = $this->checkPrivacy($is_current_member, $item["visibility_resume"]);
    }

    return $members;
  }

  /**
   * Check user privacy.
   */
  protected function checkPrivacy($is_current_member, $field_value) {
    if ($field_value == "public") {
      return TRUE;
    }
    elseif ($field_value == 'members' && $is_current_member) {
      return TRUE;
    }
    return FALSE;
  }

  /**
   * Check if the activity matches any retiree identifier.
   */
  protected function isRetired($activity, $identifiers)
  {
    foreach ($identifiers as $identifier) {
      if (strpos($activity, $identifier) !== FALSE) {
        return TRUE;
      }
    }
    return FALSE;
  }

  /**
   * Convert indexes according to the server.
   */
  protected function prepareQuery(&$query)
  {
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
  public function getBalance($memberId = NULL) {
    if ($memberId) {
      $response = $this->callServer('members/' . $memberId . '/balance');
      return $response['success'] ? $response['data'] : NULL;
    }
    return NULL;
  }

  /**
   * Update user Profile.
   */
  public function updateProfile($member) {
    $response = $this->callServer('members/' . $member['user_id'] . '/profile', $member, 'POST');

    // Clear user list cache to avoid errors.
    if (!empty($response) && is_array($response) && isset($response['success']) && $response['success']) {
      $this->clearUserListCache();
    }

    return $response;
  }

  /**
   * Clears the cache for the user list.
   */
  public function clearUserListCache() {
    try {
      Cache::invalidateTags(['user_list']);
      \Drupal::logger('local44_user_directory')->notice('User list cache cleared by user @uid', [
        '@uid' => \Drupal::currentUser()->id(),
      ]);
    }
    catch (\Exception $e) {
      \Drupal::logger('local44_user_directory')->error('Cache clearing failed: @message', [
        '@message' => $e->getMessage(),
      ]);
    }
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
 * {@inheritdoc}
 */
  public function updateWorkHistoryProject($user_id, $project_id, $data) {
    return $this->callServer('members/' . $user_id . '/work_history/' . $project_id . '/end_date', $data, 'POST');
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

    // Set sort_by to title and sort_order deafault to asc by default.
    $query['sort_by'] = (isset($query['sort_by'])) ? $query['sort_by'] : 'Title';
    $query['sort_order'] = (isset($query['sort_order'])) ? $query['sort_order'] : 'asc';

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

    // Set sort_by to title and sort_order to asc by default.
    $query['sort_by'] = (isset($query['sort_by'])) ? $query['sort_by'] : 'ProjectName';
    $query['sort_order'] = (isset($query['sort_order'])) ? $query['sort_order'] : 'asc';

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

  /**
   * Upload Resume.
   *
   * @return array|mixed
   */
  public function uploadResume($memeber_id, $file_name = NULL) {
    $response = $this->callServer('members/' . $memeber_id . '/resume_file', ['resume_file' => $file_name], 'POST');
    if (isset($response['success']) && $response['success'] == TRUE) {
      return TRUE;
    }
    return [];
  }

}
