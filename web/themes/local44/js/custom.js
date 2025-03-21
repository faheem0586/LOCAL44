(function ($, Drupal, drupalSettings, once) {
  Drupal.behaviors.local44Custom = {
    attach: function (context, settings) {

      once('hideEventTabs', 'body', context).forEach(function () {
        var event_tab_1 = document.getElementById("quicktabs-tab-events-0");
        var event_tab_2 = document.getElementById("quicktabs-tab-events-1");

        if (event_tab_1 && event_tab_2) {
          event_tab_1.style.display = "none";
          event_tab_2.style.display = "none";
        }
      });
      // on scroll sticky header
      $(window).on("scroll", function () {
        if ($(document).scrollTop() > 99) {
          $("#header").addClass("sticky");
        } else {
          $("#header").removeClass("sticky");
        }
      });

      // Handle Outside Click Functionality
      // Execute behaviors only once
      if (!context.once) {
        context.once = true;

        // Handle Outside Click Functionality
        function handleOutsideClick(event) {
          if (
            !$(event.target).closest(".search-icon").length &&
            !$(event.target).is(".search-icon")
          ) {
            $(".search-icon").removeClass("active");
          }
        }

        // Search Icon Click Handler
        $(".search-icon").click(function () {
          $(this).toggleClass("active");
        });

        // Stop Propagation on Search Input Click
        $(".search-icon form input").click(function (event) {
          event.stopPropagation();
        });

      // DON'T un-comment the below because it creates problem on
      // the News Landing Page infinite pager.
     // this.showMore(context);
      this.categoryFilter();
      this.changeDirectoryView();
      this.autoSubmit();
      this.activeTab();
      this.sortByButton(context);
      this.sortFutreEvents();
      this.menuPrevent();
      this.eventCalendarTab();
      this.uploadButton();
      this.enterPrevent();
      }
    },

    eventCalendarTab: function () {
      var self = this;
      if (!this.eventCalendarTabSetupDone) {
        document
          .querySelectorAll("#quicktabs-tab-events-2 a")
          .forEach(function (anchor) {
            anchor.innerHTML = '<i class="fa fa-calendar" aria-hidden="true"></i>';
            $(anchor).on("click", function (event) {
              event.preventDefault();
              event.stopImmediatePropagation();
              self.toggleEventCalendar(anchor);
            });
          });

        this.eventCalendarTabSetupDone = true;
      }
    },

    uploadButton: function () {
      let $uploadWrapper = $('.custom-button');
      let $hiddenInput = $uploadWrapper.find('input[type="hidden"]');
      let $removeButton = $uploadWrapper.find('[data-drupal-selector*="remove-button"]');
      
      function toggleButton() {
        let hasFile = $hiddenInput.val() !== "";
        if (hasFile) {
          $uploadWrapper.addClass('custom-button-hidden');
        } else {
          $uploadWrapper.removeClass('custom-button-hidden');
        }
      }

      toggleButton();

      $(document).ajaxSuccess(function () {
        $hiddenInput = $uploadWrapper.find('input[type="hidden"]');
        toggleButton();
      });

      $removeButton.on('click', function () {
        setTimeout(toggleButton, 500);
      });
    },

    toggleEventCalendar: function (anchor) {
      var event_tab_1 = document.getElementById("quicktabs-tab-events-0");
      var event_tab_2 = document.getElementById("quicktabs-tab-events-1");
      var calendar_tab = document.getElementById("quicktabs-tab-events-2");
      var event_tabpage_1 = document.getElementById("quicktabs-tabpage-events-0");
      var event_tabpage_2 = document.getElementById("quicktabs-tabpage-events-1");
      var calendar_tabpage = document.getElementById("quicktabs-tabpage-events-2");

      if (
        event_tab_1 &&
        event_tab_2 &&
        calendar_tab &&
        event_tabpage_1 &&
        event_tabpage_2 &&
        calendar_tabpage
      ) {
        if (
          event_tab_1.getAttribute("aria-selected") === "true" ||
          event_tab_2.getAttribute("aria-selected") === "true"
        ) {
          if (drupalSettings.calendar && drupalSettings.calendar[0]) {
            drupalSettings.calendar[0].destroy();
            drupalSettings.calendar[0].render();
          }

          anchor.innerHTML = '<i class="fa fa-list" aria-hidden="true"></i>';

          // Change tabs display style
          calendar_tab.style.display = "inline-block";
          event_tab_1.style.display = "none";
          event_tab_2.style.display = "none";

          // Change aria-selected property
          calendar_tab.setAttribute("aria-selected", "true");
          event_tab_1.setAttribute("aria-selected", "false");
          event_tab_2.setAttribute("aria-selected", "false");

          // Add/Remove active class from tab
          calendar_tab.classList.add("active");
          event_tab_1.classList.remove("active");
          event_tab_2.classList.remove("active");

          // Add/Remove hide class from models
          calendar_tabpage.classList.remove("quicktabs-hide");
          event_tabpage_1.classList.add("quicktabs-hide");
          event_tabpage_2.classList.add("quicktabs-hide");
        } else {
          anchor.innerHTML = '<i class="fa fa-calendar" aria-hidden="true"></i>';

          // Change tabs display style
          calendar_tab.style.display = "inline-block";
          event_tab_1.style.display = "inline-block";
          event_tab_2.style.display = "inline-block";

          // Change aria-selected property
          calendar_tab.setAttribute("aria-selected", "false");
          event_tab_1.setAttribute("aria-selected", "false");
          event_tab_2.setAttribute("aria-selected", "true");

          // Add/Remove active class from tab
          calendar_tab.classList.remove("active");
          event_tab_1.classList.remove("active");
          event_tab_2.classList.add("active");

          // Add/Remove hide class from models
          calendar_tabpage.classList.add("quicktabs-hide");
          event_tabpage_1.classList.add("quicktabs-hide");
          event_tabpage_2.classList.remove("quicktabs-hide");
        }
      }
    },

    /**
     * Replace the sort by field with a custom one and mimic the behavoir.
     */
    sortByButton: function (context) {
      try {
        const submitButton = document.querySelector('.local44-user-directory-member-directory.directory-search-form #edit-submit');
        if (submitButton) {
          submitButton.addEventListener('mousedown', (event) => {
            const searchInput = document.querySelector('.local44-user-directory-member-directory.directory-search-form #edit-keys');
            if (searchInput) {
              searchInput.value = searchInput.value.trim();
            }
          });
        }

        // Get reference to the dropdown menu
        const dropdownMenus = $(context).find(
          ".local44-user-directory-current-show-filter .dropdown-menu, .local44-user-directory-future-show-filter .dropdown-menu"
        );
        const selectField = $("#edit-sort-by");

        // Get the default value from #edit-sort-by
        const defaultValue = selectField.val();

        // If there is a already a default value, set it in dropdownMenus
        if (defaultValue) {
          dropdownMenus.find(".dropdown-item").removeClass("selected");
          dropdownMenus
            .find(`.dropdown-item[data-value="${defaultValue}"]`)
            .addClass("selected");
        }

        // Add event listener to each dropdown item
        dropdownMenus.find(".dropdown-item").on("click", function (event) {
          event.preventDefault();

          // Get the data-value attribute of the clicked item
          const selectedValue = $(this).data("value");

          // Find the corresponding option in the Drupal select field
          const selectField = $("#edit-sort-by");
          const options = selectField.find("option");

          options.each(function () {
            if ($(this).val() === selectedValue) {
              // Set the selected attribute for the corresponding option
              $(this).prop("selected", true);

              // Trigger change event to update Drupal select field
              selectField.trigger("change");
            }
          });
          $("#local44-user-directory-future-show-filter").submit();
          $("#local44-user-directory-current-show-filter").submit();

          // Remove 'selected' class from all dropdown items
          dropdownMenus.find(".dropdown-item").removeClass("selected");

          // Add 'selected' class to the clicked item
          $(this).addClass("selected");
        });

        document
          .querySelector(
            ".local44-user-directory-member-directory.directory-search-form #edit-keys"
          )
          .addEventListener("keydown", (event) => {
            if (event.key === "Enter") {
              const searchInput = document.querySelector(
                ".local44-user-directory-member-directory.directory-search-form #edit-keys"
              );
              // Trim the search input value
              searchInput.value = searchInput.value.trim();

              const alpha = document.querySelector(
                '.local44-user-directory-member-directory.directory-search-form [name="alphabets"]:checked'
              );
              if (alpha?.checked) {
                alpha.checked = false;
              }

              document
                .querySelector(
                  ".local44-user-directory-member-directory.directory-search-form #edit-submit"
                )
                .dispatchEvent(new Event("mousedown"));
            }
          });
        document
          .querySelectorAll(
            ".local44-user-directory-member-directory.directory-search-form .text"
          )
          .forEach((el) => {
            el.addEventListener("mousedown", function () {
              document.querySelector(
                '.local44-user-directory-member-directory.directory-search-form [name="keys"]'
              ).value = "";
            });
          });

        window.addEventListener("load", function () {
          const checkAll = document.getElementById("check-all");
          const checkboxes = document.querySelectorAll(
            '.dropdown-menu input[type="checkbox"]:not(#check-all)'
          );
          if (checkAll) {
            checkAll.checked = true;
          }
          checkboxes.forEach((checkbox) => {
            checkbox.checked = true;
          });
          if (checkAll) {
            checkAll.addEventListener("change", function () {
              const shouldCheck = checkAll.checked;
              checkboxes.forEach((checkbox) => {
                checkbox.checked = shouldCheck;
              });
            });
          }
        });

        $(".local44-user-directory-member-directory").on(
          "click",
          ".text",
          function () {
            $(".local44-user-directory-member-directory .text").removeClass(
              "active"
            );
            $(this).addClass("active");
          }
        );
      } catch (error) {
        console.log('Error in sortByButton:', error);
      }
    },

    enterPrevent: function () {
      const formElement = document.getElementById('local44-user-directory-edit-my-info');
      if (formElement) {
        formElement.addEventListener('keypress', function(event) {
          if (event.key === 'Enter') {
            event.preventDefault(); // Prevent form submission
          }
        });
      } else {
        console.error('Form element not found!');
      }
    },

    menuPrevent: function () {
      $(".nav-item").mouseout(function () {
        $(".submenu").removeClass("show");
      });
    },

    /*
     Load More bttuon code for multiple pages
     */
    showMore: function (context) {
      const showMoreBtn = $(".btn-load-more.show-more-list", context);
      showMoreBtn.hide();

      // Function to show items based on a given limit
      function showItems(items, limit) {
        // If the number of items exceeds the limit, show the "Show More" button
        if (items.length > limit) {
          showMoreBtn.show();
        }

        // Iterate through each item
        items.each(function (index) {
          if (index >= limit) {
            $(this).hide();
          }
        });
      }

      // Select items from different sections
      const listWrapperItems = $(".list-wrapper", context);
      const directoryListItems = $(".directory-list li", context);
      const reelsListItems = $(".newsreel-list li", context);

      // Specify the limits for each section
      const showItemsListWrapper = 8;
      const showItemsList = 16;

      // Call the showItems function for each section
      showItems(listWrapperItems, showItemsListWrapper);
      showItems(directoryListItems, showItemsList);
      showItems(reelsListItems, showItemsList);

      // Handle "Show More" button click event
      showMoreBtn.click(function () {
        // Show all hidden items and hide the "Show More" button
        listWrapperItems.add(directoryListItems).add(reelsListItems).show();
        showMoreBtn.hide();
      });
    },

    categoryFilter: function () {
      // Function to reset category filter
      function resetCategoryFilter() {
        // Reset the category filter to show all news
        $(".js-form-item-field-category-target-id .form-select")
          .val("All")
          .trigger("change");
      }

      // When a category link is clicked
      $(".category").on("click", function (e) {
        e.preventDefault(); // Prevent default action

        var tid = $(this).data("tag-tid"); // Get the data-tag-tid value

        $(".js-form-item-field-category-target-id .form-select")
          .val(tid)
          .trigger("change");
      });

      // Click event handler for "All News" link
      $(".news-categories .view-header a").on("click", function (e) {
        e.preventDefault(); // Prevent default action

        // Call the resetCategoryFilter function
        resetCategoryFilter();
      });
    },

    sortFutreEvents: function () {
      // Function to handle sorting of future events table
      function sortTable(n, dir) {
        var table,
          rows,
          switching,
          i,
          x,
          y,
          shouldSwitch,
          switchcount = 0;
        table = document.getElementById("table");
        switching = true;

        // Make a loop that will continue until no switching has been done:
        while (switching) {
          switching = false;
          rows = table.rows;

          // Loop through all table rows (except the first, which contains table headers):
          for (i = 1; i < rows.length - 1; i++) {
            shouldSwitch = false;

            // Get the two elements you want to compare, one from current row and one from the next:
            x = rows[i].getElementsByTagName("td")[n];
            y = rows[i + 1].getElementsByTagName("td")[n];

            // Check if the two rows should switch place, based on the direction (asc or desc):
            if (
              dir === "asc"
                ? x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()
                : x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()
            ) {
              shouldSwitch = true;
              break;
            }
          }

          if (shouldSwitch) {
            // If a switch has been marked, make the switch and mark that a switch has been done:
            rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
            switching = true;
            switchcount++;
          } else {
            // If no switching has been done AND the direction is "asc", set the direction to "desc" and run the loop again:
            if (switchcount === 0 && dir === "asc") {
              dir = "desc";
              switching = true;
            }
          }
        }
      }

      $(".table-header th").on("click", function () {
        var columnIndex = $(this).index(); // Get the column index
        var currentDirection = $(this).data("dir") || "asc"; // Get the current direction or default to "asc"
        var newDirection = currentDirection === "asc" ? "desc" : "asc"; // Toggle the direction

        // Remove any existing direction classes and set the new direction class
        $(this).siblings().removeClass("asc desc is-active");
        $(this)
          .data("dir", newDirection)
          .addClass("is-active " + newDirection);

        // Remove arrow classes
        $(".table-header th").removeClass("arrow-upward");
        $(".table-header th").removeClass("arrow-downward");
        // Add arrow class based on direction
        if (newDirection === "asc") {
          $(this).addClass("arrow-upward");
        } else {
          $(this).addClass("arrow-downward");
        }
        // Call the sorting function
        sortTable(columnIndex, newDirection);
      });
    },

    // Craft submit form
    autoSubmit: function () {
      $(".js-craft-submit").on("change", function () {
        $(this).closest("form").find('[type="submit"]').click();
      });
    },
    // active Tab after form submit.
    activeTab: function () {
      $(".nav-link").on("click", function () {
        // Get the ID of the clicked tab.
        var tabId = $(this).attr("id");
        history.replaceState(null, null, "#" + tabId);
      });

      jQuery(window.location.hash).trigger("click");
    },

    /*
     Change the Directory between list to grid view
    */
    changeDirectoryView: function () {
      const bodyTag = $("body");

      $(once("list-icon", ".list-icon")).on("click", function (e) {
        e.preventDefault();

        // Remove class from body tag if have
        if (bodyTag.hasClass("directory-list-view")) {
          bodyTag.removeClass("directory-list-view");

          // Set SVG image for List view
          const svg = $("svg", this);
          svg.attr("width", "32");
          svg.attr("height", "32");
          svg.attr("viewBox", "0 0 32 32");
          svg.html(`
               <path d="M11.9993 8H26.666M11.9993 16H26.666M11.9993 24H26.666M6.66602 8V8.01333M6.66602 16V16.0133M6.66602 24V24.0133" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
           `);
        } else {
          // Add class to body tag
          bodyTag.addClass("directory-list-view");

          // Set SVG image for Grid view
          const svg = $("svg", this);
          svg.attr("width", "24");
          svg.attr("height", "24");
          svg.attr("viewBox", "0 0 24 24");
          svg.html(`
             <path d="M1.33398 2.66683C1.33398 3.02045 1.47446 3.35959 1.72451 3.60964C1.97456 3.85969 2.3137 4.00016 2.66732 4.00016C3.02094 4.00016 3.36008 3.85969 3.61013 3.60964C3.86018 3.35959 4.00065 3.02045 4.00065 2.66683C4.00065 2.31321 3.86018 1.97407 3.61013 1.72402C3.36008 1.47397 3.02094 1.3335 2.66732 1.3335C2.3137 1.3335 1.97456 1.47397 1.72451 1.72402C1.47446 1.97407 1.33398 2.31321 1.33398 2.66683Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M10.6673 2.66683C10.6673 3.02045 10.8078 3.35959 11.0578 3.60964C11.3079 3.85969 11.647 4.00016 12.0007 4.00016C12.3543 4.00016 12.6934 3.85969 12.9435 3.60964C13.1935 3.35959 13.334 3.02045 13.334 2.66683C13.334 2.31321 13.1935 1.97407 12.9435 1.72402C12.6934 1.47397 12.3543 1.3335 12.0007 1.3335C11.647 1.3335 11.3079 1.47397 11.0578 1.72402C10.8078 1.97407 10.6673 2.31321 10.6673 2.66683Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M20.0007 2.66683C20.0007 3.02045 20.1411 3.35959 20.3912 3.60964C20.6412 3.85969 20.9804 4.00016 21.334 4.00016C21.6876 4.00016 22.0267 3.85969 22.2768 3.60964C22.5268 3.35959 22.6673 3.02045 22.6673 2.66683C22.6673 2.31321 22.5268 1.97407 22.2768 1.72402C22.0267 1.47397 21.6876 1.3335 21.334 1.3335C20.9804 1.3335 20.6412 1.47397 20.3912 1.72402C20.1411 1.97407 20.0007 2.31321 20.0007 2.66683Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M1.33398 12.0002C1.33398 12.3538 1.47446 12.6929 1.72451 12.943C1.97456 13.193 2.3137 13.3335 2.66732 13.3335C3.02094 13.3335 3.36008 13.193 3.61013 12.943C3.86018 12.6929 4.00065 12.3538 4.00065 12.0002C4.00065 11.6465 3.86018 11.3074 3.61013 11.0574C3.36008 10.8073 3.02094 10.6668 2.66732 10.6668C2.3137 10.6668 1.97456 10.8073 1.72451 11.0574C1.47446 11.3074 1.33398 11.6465 1.33398 12.0002Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M10.6673 12.0002C10.6673 12.3538 10.8078 12.6929 11.0578 12.943C11.3079 13.193 11.647 13.3335 12.0007 13.3335C12.3543 13.3335 12.6934 13.193 12.9435 12.943C13.1935 12.6929 13.334 12.3538 13.334 12.0002C13.334 11.6465 13.1935 11.3074 12.9435 11.0574C12.6934 10.8073 12.3543 10.6668 12.0007 10.6668C11.647 10.6668 11.3079 10.8073 11.0578 11.0574C10.8078 11.3074 10.6673 11.6465 10.6673 12.0002Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M20.0007 12.0002C20.0007 12.3538 20.1411 12.6929 20.3912 12.943C20.6412 13.193 20.9804 13.3335 21.334 13.3335C21.6876 13.3335 22.0267 13.193 22.2768 12.943C22.5268 12.6929 22.6673 12.3538 22.6673 12.0002C22.6673 11.6465 22.5268 11.3074 22.2768 11.0574C22.0267 10.8073 21.6876 10.6668 21.334 10.6668C20.9804 10.6668 20.6412 10.8073 20.3912 11.0574C20.1411 11.3074 20.0007 11.6465 20.0007 12.0002Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M1.33398 21.3335C1.33398 21.6871 1.47446 22.0263 1.72451 22.2763C1.97456 22.5264 2.3137 22.6668 2.66732 22.6668C3.02094 22.6668 3.36008 22.5264 3.61013 22.2763C3.86018 22.0263 4.00065 21.6871 4.00065 21.3335C4.00065 20.9799 3.86018 20.6407 3.61013 20.3907C3.36008 20.1406 3.02094 20.0002 2.66732 20.0002C2.3137 20.0002 1.97456 20.1406 1.72451 20.3907C1.47446 20.6407 1.33398 20.9799 1.33398 21.3335Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M10.6673 21.3335C10.6673 21.6871 10.8078 22.0263 11.0578 22.2763C11.3079 22.5264 11.647 22.6668 12.0007 22.6668C12.3543 22.6668 12.6934 22.5264 12.9435 22.2763C13.1935 22.0263 13.334 21.6871 13.334 21.3335C13.334 20.9799 13.1935 20.6407 12.9435 20.3907C12.6934 20.1406 12.3543 20.0002 12.0007 20.0002C11.647 20.0002 11.3079 20.1406 11.0578 20.3907C10.8078 20.6407 10.6673 20.9799 10.6673 21.3335Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
             <path d="M20.0007 21.3335C20.0007 21.6871 20.1411 22.0263 20.3912 22.2763C20.6412 22.5264 20.9804 22.6668 21.334 22.6668C21.6876 22.6668 22.0267 22.5264 22.2768 22.2763C22.5268 22.0263 22.6673 21.6871 22.6673 21.3335C22.6673 20.9799 22.5268 20.6407 22.2768 20.3907C22.0267 20.1406 21.6876 20.0002 21.334 20.0002C20.9804 20.0002 20.6412 20.1406 20.3912 20.3907C20.1411 20.6407 20.0007 20.9799 20.0007 21.3335Z" stroke="#15234A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
           `);
        }
      });
    },
  };
})(jQuery, Drupal, drupalSettings, once);
