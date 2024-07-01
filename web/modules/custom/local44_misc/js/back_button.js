(function ($, Drupal, drupalSettings) {
  Drupal.behaviors.backButton = {
    attach: function (context, settings) {
      this.enableBackButton();
    },
    enableBackButton: function () {
      const $this = this;
      var checkbox = $("[data-drupal-selector='edit-field-section-0-subform-field-enable-back-button-value']");
      var isChecked = checkbox.is(":checked");
      if (isChecked) {
        $this.showButton(); // Initially show the button if checked
      } else {
        $this.hideButton(); // Initially hide the button if not checked
      }
      checkbox.on("click", function () {
        if ($(this).is(":checked")) {
          $this.showButton();
        } else {
          $this.hideButton();
        }
      });

    },
    showButton: function () {
      var selectorValue = $('[data-drupal-selector="edit-field-section-0-subform-field-back-button-0"]');
      selectorValue.show();
    },
    hideButton: function () {
       var selectorValue = $('[data-drupal-selector="edit-field-section-0-subform-field-back-button-0"]');
      selectorValue.hide();
    },
  };
})(jQuery, Drupal, drupalSettings);
