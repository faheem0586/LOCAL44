<?php

/**
 *
 */
class MemberApiResponse {
  public $success;
  public $meta;
  public $items;

  public function __construct($responseData) {
    $this->success = $responseData['success'];
    $this->meta = new Meta($responseData['data']['meta']);

    $this->items = [];
    foreach ($responseData['data']['items'] as $item) {
      $this->items[] = new Member($item);
    }
  }

}
