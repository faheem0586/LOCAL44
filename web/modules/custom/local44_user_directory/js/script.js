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
        const $checkAll = $('#check-all');
        const $directoryList = $('.directory-list');

        function submitForm(isChecked) {
          $.get(window.location.href, $checkAll.closest('form').serialize() + `&check_all=${+isChecked}`, (response) => {
            let $newContent = $(response).find('.directory-list');
            $directoryList.html($newContent.length ? $newContent.html() : response);
            response.pager_url ? $('.js-load-more').attr('href', response.pager_url) : $('.js-load-more').remove();
          }).fail(() => console.error('AJAX Error'));
        }

        $checkAll.on('change', function () {
          let isChecked = this.checked;
          $('.dropdown-menu input[type="checkbox"]').not(this)
            .prop({ checked: isChecked, disabled: isChecked })
            .closest('label').css('opacity', isChecked ? '0.5' : '1');
          submitForm(isChecked);
        });

        if ($checkAll.is(':checked')) $checkAll.trigger('change');
      });
    }
  };
})(jQuery, Drupal);
