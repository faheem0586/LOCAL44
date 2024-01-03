(function ($, Drupal, drupalSettings) {
  Drupal.behaviors.local44LoadMore = {
    attach: function (context, settings) {
      this.showMore();
      this.categoryFilter();
    },

    showMore: function () {
      const items = $('.list-wrapper');
      const showMoreBtn = $('.show-more-list');
      const showLessBtn = $('.show-less-list');

      // Hide buttons initially
      showLessBtn.hide();
      showMoreBtn.hide();

      let show_items = 8;
      if (items.length > show_items) {
        showMoreBtn.show();
      }

      // Initially hide items above 8
      items.each(function (index) {
        if (index >= show_items) { // Ensure proper indexing
          $(this).hide();
        }
      });

      // Show all items and hide "Show More" button
      showMoreBtn.click(function () {
        items.show();
        showMoreBtn.hide();
        showLessBtn.show();
      });

      // Hide extra items and show "Show More" button
      showLessBtn.click(function () {
        items.each(function (index) {
          if (index >= show_items) {
            $(this).hide();
          }
        });
        showMoreBtn.show();
        showLessBtn.hide();
      });
    },

    categoryFilter: function() {
      // When a category link is clicked
    $('.category').on('click', function(e) {
      e.preventDefault(); // Prevent default action
      
      var tid = $(this).data('tag-tid'); // Get the data-tag-tid value
      
      $('.js-form-item-field-category-target-id .form-select').val(tid).trigger('change');
      
    });
    }
  };
})(jQuery, Drupal, drupalSettings);
