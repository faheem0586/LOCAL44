<?php

namespace Drupal\local44_user_directory\Service;

/**
 *
 */
interface MemberApiInterface {

  /**
   * Retrieves the API host from the configuration.
   *
   * @return string
   *   The API host URL.
   */
  public function getApiHost();

  /**
   * Retrieves a list of members.
   *
   * @param array $query
   *   An array of query parameters.
   *
   * @return array
   *   An array of members.
   */
  public function getMembers($query = []);

  /**
   * Retrieves a list of crafts.
   *
   * @return array
   *   An array of crafts.
   */
  public function getCrafts();

  /**
   * Calls the server API.
   *
   * @param string $relativeUrl
   *   The relative URL for the API endpoint.
   * @param array $data
   *   An array of data to send with the request.
   * @param string $method
   *   The HTTP method for the request (GET by default).
   *
   * @return array|null
   *   The API response.
   */
  public function callServer($relativeUrl, array $data = [], $method = 'GET');

  /**
   * Retrieves a list of members and prepares a formatted list.
   *
   * @param array $query
   *   An array of query parameters.
   *
   * @return array
   *   An array containing the formatted list of members and pager URL.
   */
  public function getMemberList($query = []);

  /**
   * Constructs the pager URL based on the API response and provided query.
   *
   * @param array $members
   *   The API response containing member data.
   * @param array $query
   *   The original query parameters.
   *
   * @return string|null
   *   The constructed pager URL.
   */
  public function getPagerUrl($members, $query);

  /**
   * Retrieves information about a specific member.
   *
   * @param int $userId
   *   The ID of the member.
   *
   * @return Member
   *   An object representing the member.
   */
  public function getMember($userId);

  /**
   * Retrieves the work history of a specific member.
   *
   * @param int|null $userId
   *   The ID of the member. Defaults to NULL.
   *
   * @return array|null
   *   An array representing the work history, or NULL if not available.
   */
  public function getWorkHistory($userId = NULL);

  /**
   * Retrieves the balance information of a specific member.
   *
   * @param int|null $userId
   *   The ID of the member. Defaults to NULL.
   *
   * @return array|null
   *   An array representing the balance information, or NULL if not available.
   */
  public function getBalance($userId = NULL);

  /**
   * Updates the profile information of a member.
   *
   * @param array $member
   *   An array containing the member data to be updated.
   *
   * @return array
   *   The API response for the update operation.
   */
  public function updateProfile($member);

  /**
   * Updates the resume information of a member.
   *
   * @param array $member
   *   An array containing the member data to be updated.
   *
   * @param array $resumeData
   *   An array containing the member data to be updated.
   *
   * @return array
   *   The API response for the update operation.
   */
  public function updateResume($member, $resumeData);

  /**
   * Retrieves the total number of members from the last request.
   *
   * @return int
   *   The total number of members.
   */
  public function getTotal();

  /**
   * Get the total project types.
   *
   * @return array
   *   The project types.
   */
  public function getProjectTypes();

  /**
   * Get the total payroll companies.
   *
   * @return array
   *   The payroll companies.
   */
  public function getPayrollCompanies();

  /**
   * Updates the work experience of a member.
   *
   * @param array $member
   *   An array containing the member data to be updated.
   *
   * @return array
   *   The API response for the update operation.
   */
  public function submitWorkExperience($member);

  /**
   * Updates the work history project of a member.
   *
   * @param array $member
   *   An array containing the member data to be updated.
   *
   * @return array
   *   The API response for the update operation.
   */
  public function updateWorkHistoryProject($member, $project_id, $data);

  /**
   * Get the list of countries.
   *
   * @return array
   *   The countries list.
   */
  public function getCountries();

}
