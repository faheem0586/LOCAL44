(function ($, Drupal) {
  Drupal.behaviors.customPreviewBehavior = {
    attach: function (context, settings) {
      $('#edit-preview', context).on('mouseover', function () {
        $('.node-form').attr('target', '_blank');
      });

      $('#edit-preview', context).on('mouseout', function () {
        $('.node-form').removeAttr('target');
      });

      $('#edit-preview', context).on('click', function () {
        $('.node-form').attr('data-drupal-form-submit-last', '');
      });
    }
  };
})(jQuery, Drupal);
