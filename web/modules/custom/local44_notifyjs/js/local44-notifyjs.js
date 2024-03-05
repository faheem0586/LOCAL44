/**
 * @file
 * local44_notifyjs behaviors.
 */
(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.local44NotifyjsLocal44Notifyjs = {
    attach (context, settings) {

      $.notify("Access granted", "success");

    }
  };

} (jQuery, Drupal));
