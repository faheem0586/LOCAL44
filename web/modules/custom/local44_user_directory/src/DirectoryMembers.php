<?php

namespace Drupal\local44_user_directory;

/**
 *
 */
class DirectoryMembers {
  public $total;
  public $per_page;
  public $has_pages;
  public $current_page;
  public $last_page;
  public $next_page_url;
  public $prev_page_url;
  public $from;
  public $to;
  public $options;

  public function __construct($metaData) {
    $this->total = $metaData['total'];
    $this->per_page = $metaData['per_page'];
    $this->has_pages = $metaData['has_pages'];
    $this->current_page = $metaData['current_page'];
    $this->last_page = $metaData['last_page'];
    $this->next_page_url = $metaData['next_page_url'];
    $this->prev_page_url = $metaData['prev_page_url'];
    $this->from = $metaData['from'];
    $this->to = $metaData['to'];
    $this->options = $metaData['options'];
  }

}
