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
      $(document).ready(function () {
        $('#check-all').on('change', function () {
          var $craftCheckboxes = $('.dropdown-menu input[type="checkbox"]').not('#check-all');

          if ($(this).is(':checked')) {
            $craftCheckboxes.prop('checked', true).prop('disabled', true).closest('label').css('opacity', '0.5');
          } else {
            $craftCheckboxes.prop('disabled', false).closest('label').css('opacity', '1');
          }
        });

        // Ensure initial state is respected
        $('#check-all').trigger('change');
      });
    }
  };
})(jQuery, Drupal);
