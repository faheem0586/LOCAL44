<?php

namespace Drupal\local44_user_directory\Plugin\migrate\process;

use Drupal\migrate\MigrateExecutableInterface;
use Drupal\migrate\ProcessPluginBase;
use Drupal\migrate\Row;

/**
 * Provides a process plugin for hashing passwords.
 *
 * @MigrateProcessPlugin(
 *   id = "local44_user_directory_user_pass_encypt"
 * )
 */
class CustomCallback extends ProcessPluginBase {

  /**
   * {@inheritdoc}
   */
  public function transform($value, MigrateExecutableInterface $migrate_executable, Row $row, $destination_property) {
    // You can adjust the hashing algorithm or additional options as needed.
    return password_hash($value, PASSWORD_DEFAULT);
  }

}
