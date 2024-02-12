/**
 * @file
 * Local44 User Directory behaviors.
 */
(function ($, Drupal) {
  'use strict';
  Drupal.behaviors.local44UserDirectoryScript = {
    attach: function (context, settings) {
      $(once('js-load-more', '.js-load-more')).click(function (e) {
        e.preventDefault();
        var url = $(this).attr('href');
        $.ajax({
          url: url,
          type: 'GET',
          success: function (response) {
            // Replace content with the loaded response.
            $('.directory-list').append(response.members_list);
            if (response.pager_url) {
              $('.js-load-more').attr('href', response.pager_url);
            } else {
              $('.js-load-more').remove();
            }
          },
          error: function (xhr, status, error) {
            console.error('AJAX Error:', status, error);
          }
        });
      });
    }
  };
})(jQuery, Drupal);
