/**
 * @file
 * local44_notifyjs behaviors.
 */
(function ($, Drupal) {

  'use strict';

  Drupal.behaviors.local44Notifyjs = {
    attach (context, settings) {
      let messages = settings.local44_notifyjs.messages;
      $.notify.defaults( {   globalPosition: 'bottom right'} )
      for(let type in messages) {
        switch (type) {
          case 'status':
            messages[type].forEach(function(v) {
              $.notify(v, "success",);
            });

            break;
          case 'error':
          case 'warning':
            messages[type].forEach(function(v) {
              $.notify(v , "error");
            });

            break;
          case 'info':
            messages[type].forEach(function(v) {
              $.notify(v, "info",);
            });
            break;
        }
        delete messages[type];
      }
    }
  };

} (jQuery, Drupal));
