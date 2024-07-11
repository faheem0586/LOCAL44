(function ($, Drupal, drupalSettings) {
  Drupal.behaviors.local44Misc = {
    attach: function (context, settings) {
      this.eventTimeRemove();
      this.setEndDate();
      this.enableBackButton();
    },
    eventTimeRemove: function () {
      const $this = this;
      // Code to execute when the DOM is ready
      var checkbox = $("#edit-field-all-day-value");

      // Check if the checkbox is checked or not
      var isChecked = checkbox.is(":checked");

      // Hide the field of content if the checkbox is checked
      if (isChecked) {
        $this.hideTime();
      }

      $("#edit-field-all-day-value").on("click", function () {
        if ($(this).is(":checked")) {
          $this.hideTime();

          $("#edit-field-event-start-date-0-value-time").val("00:00:00");
          $("#edit-field-event-end-date-0-value-time").val("23:59:59");
        } else {
          $(
            "#edit-field-event-start-date-0-value-time, #edit-field-event-end-date-0-value-time"
          ).show();
        }
      });
    },
    hideTime: function () {
      $(
        "#edit-field-event-start-date-0-value-time, #edit-field-event-end-date-0-value-time"
      ).hide();
    },
  };
})(jQuery, Drupal, drupalSettings);





