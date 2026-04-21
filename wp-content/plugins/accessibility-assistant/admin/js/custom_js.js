jQuery(document).ready(function ($) {
  // Auto-close success notices across plugin admin pages (same behavior as widget page).
  $('.alert.alert-success.alert-dismissible').each(function () {
    const $alert = $(this);
    setTimeout(function () {
      $alert.fadeOut(300, function () {
        $alert.remove();
      });
    }, 3000);
  });

  /***choose design reason start */
  jQuery('#choose_design').on('change', function () {
    var selected = jQuery(this).val();
    jQuery('.design-description').removeClass('active');
    jQuery('.design-description[data-design="' + selected + '"]').addClass('active');
  });
  /***choose design reason end */

  /**Footer popup show start */

  let footerPopup_shown = false;
  const $footerPopup_checkbox = $('#enable_link');
  const $footerPopup_element = $('.ada-cc-footer-popup');
  const $footerPopup_closeBtn = $('.ada-cc-popup-close-footer');

  $footerPopup_checkbox.on('change', function () {
    if ($footerPopup_checkbox.is(':checked') && !footerPopup_shown) {
      footerPopup_shown = true;
      footerPopup_show();
    }
  });
  $footerPopup_closeBtn.on('click', function () {
    footerPopup_hide();
  });
  function footerPopup_show() {
    $footerPopup_element.css('display', 'flex');
  }
  function footerPopup_hide() {
    $footerPopup_element.css('display', 'none');
  }

  /**Footer popup show end */

  // Cancel Plan button handler
  jQuery(document).on('click', '.cancel-plan-btn', function (e) {
    e.preventDefault();
    jQuery(".loader").css("display", "flex");
    jQuery.post(ada_ajax.ajax_url, {
      action: 'ada_cancel_subscription',
      _ajax_nonce: ada_ajax.nonce
    }, function (response) {
      if (response.success) {
        window.location.reload();
      } else {
        console.error("Failed to cancel subscription");
      }
    });
  });


  /****Testimonial start */
  const testimonialSliderSecond = document.querySelector('.testimonial-slider');
  if (testimonialSliderSecond && typeof Swiper !== 'undefined' && !testimonialSliderSecond.classList.contains('swiper-initialized')) {
    const swiper = new Swiper('.testimonial-slider', {
      loop: true,
      navigation: {
        nextEl: '.custom-next',
        prevEl: '.custom-prev'
      },

      slidesPerView: 1,
      autoHeight: true,
      spaceBetween: 20,
      breakpoints: {
        768: {
          slidesPerView: 2,
          autoHeight: false,
        },
        1230: { slidesPerView: 3, autoHeight: false, }
      },
      on: {
        init: function () {
          updateCounter(this);
          fixLastSlideMargin(this);
        },
        slideChange: function () {
          updateCounter(this);
          fixLastSlideMargin(this);
        },
        resize: function () {
          fixLastSlideMargin(this);
        }
      }
    });

    function updateCounter(swiper) {
      const current = document.querySelector('.swiper-custom-pagination .current');
      const total = document.querySelector('.swiper-custom-pagination .total');
      if (!current || !total) return;

      const realSlides = swiper.slides.length - (swiper.loopedSlides * 2);
      const safeTotal = realSlides > 0 ? realSlides : swiper.slides.length;
      const realIndex = ((swiper.realIndex % safeTotal) + 1);

      current.textContent = realIndex.toString().padStart(2, '0');
      total.textContent = safeTotal.toString().padStart(2, '0');
    }

    const pagination = document.querySelector('.swiper-custom-pagination');
    if (pagination) {
      pagination.classList.add('color-left-gray');
      pagination.classList.remove('color-left-gray');
      pagination.classList.add('color-right-black');
      pagination.classList.remove('color-right-black');
    }

    function fixLastSlideMargin(swiper) {
      swiper.slides.forEach(slide => {
        slide.style.marginRight = '20px';
      });

      const visibleSlides = swiper.slides.filter(slide => slide.classList.contains('swiper-slide-visible'));
      if (visibleSlides.length > 0) {
        visibleSlides[visibleSlides.length - 1].style.marginRight = '0';
      }
    }
  }
  /****Testimonial end */

  /**Edit-language page start */
  jQuery(".edit-btn").on("click", function (event) {
    event.preventDefault(); // Prevent default anchor behavior
    jQuery(".loader").css("display", "flex");
    var language = jQuery(this).data("languagecode");
    var shop_id = jQuery(this).data("shop_id");
    var redirecturl =
      myScript.editLanguagesUrl + "& lang=" + language + "& shop_id=" + shop_id;
    window.location.href = redirecturl;
  });
  /**Edit-language page end */

  // Handle click event for the back button
  jQuery("#btnBack").on("click", function (e) {
    e.preventDefault();
    jQuery(".loader").css("display", "flex");
    window.location.href = myScript.backtolanguages;
  });
  /***** Widgets page start *****/
  /***Pointer slider start */
  $(function () {
    function initSlider(containerSelector, hiddenInputSelector, isWidgetSize = false) {
      const $container = $(containerSelector);
      const $pointer = $container.find(".pointer");
      const $progressBar = $container.find(".progress-bar");
      const $valueDisplay = $container.find("#value");
      const $hiddenInput = $container.find(hiddenInputSelector);
      const containerWidth = $container.width();
      const maxProgress = 100;
      const minProgress = isWidgetSize ? 25 : 0;

      // Initial setup
      let initialProgress = parseInt($valueDisplay.text(), 10);
      if (isNaN(initialProgress) || initialProgress === 0) {
        initialProgress = parseInt($hiddenInput.val(), 10) || minProgress;
      }
      initialProgress = Math.max(minProgress, Math.min(initialProgress, maxProgress));

      // Calculate the visual position (0-100% for the progress bar)
      const visualProgress = isWidgetSize
        ? ((initialProgress - 25) / (100 - 25)) * 100  // Map 25-100 to 0-100
        : initialProgress;

      // Set visuals
      $progressBar.width(visualProgress + "%");
      $pointer.css("left", visualProgress + "%");
      $valueDisplay.text(initialProgress);
      $hiddenInput.val(initialProgress);

      // Update active indicators
      function updateActiveIndicators(progress) {
        $container.find(".item-0").toggleClass("active", progress > 0);
        $container.find(".item-25").toggleClass("active", progress >= 25);
        $container.find(".item-50").toggleClass("active", progress >= 50);
        $container.find(".item-75").toggleClass("active", progress >= 75);
        $container.find(".item-100").toggleClass("active", progress >= 100);
      }

      updateActiveIndicators(initialProgress);

      $pointer.draggable({
        containment: "parent",
        drag: function (event, ui) {
          // Get the raw progress value (0-100 based on pointer position)
          let rawProgress = Math.round((ui.position.left / containerWidth) * 100);

          // Convert to actual value based on slider type
          let actualProgress;
          let visualProgress;

          if (isWidgetSize) {
            // For widget size: map 0-100% pointer position to 25-100 actual value
            actualProgress = Math.round(25 + (rawProgress / 100) * (100 - 25));
            actualProgress = Math.max(25, Math.min(actualProgress, 100));
            // Visual progress is the raw pointer position (0-100%)
            visualProgress = rawProgress;
          } else {
            // For padding: direct mapping
            actualProgress = Math.max(0, Math.min(rawProgress, 100));
            visualProgress = actualProgress;
          }

          // Update visuals
          $progressBar.width(visualProgress + "%");
          $pointer.css("left", visualProgress + "%");
          $valueDisplay.text(actualProgress);
          $hiddenInput.val(actualProgress);
          updateActiveIndicators(actualProgress);
        },
      });
    }

    // Initialize both sliders
    initSlider(".progress-container:eq(0)", ".bottom_padding_val", false);
    initSlider(".progress-container:eq(1)", ".widget_size_val", true);
  });
  /***Pointer slider end */


  /** Color picker js [Start] */
  jQuery(".clrpickertext").on("input", function () {
    var colorValue = jQuery(this).val();

    // Check if the input length is greater than 7
    if (colorValue.length > 7) {
      jQuery(this).val(colorValue.slice(0, 7)); // Limit to 7 characters
      return; // Exit the function early
    }

    // Validate that the value is a valid hex color code with '#'
    if (/^#[0-9A-F]{0,6}$/i.test(colorValue)) {
      jQuery(this).next(".clrpicker").val(colorValue);
    } else {
      // Optionally clear the invalid input
      jQuery(this).val("");
    }
  });

  jQuery(".clrpicker").on("input", function () {
    var colorValue = jQuery(this).val();

    // Check if the input length is greater than 7
    if (colorValue.length > 7) {
      jQuery(this).val("#000000"); // Reset to default if invalid
      jQuery(this).prev(".clrpickertext").val("#000000"); // Sync text input as well
      return; // Exit the function early
    }

    // Ensure the value is exactly 7 characters long (including '#')
    if (/^#[0-9A-F]{6}$/i.test(colorValue)) {
      jQuery(this).prev(".clrpickertext").val(colorValue);
    } else {
      jQuery(this).val("#000000"); // Reset to default if invalid
      jQuery(this).prev(".clrpickertext").val("#000000"); // Sync text input as well
    }
  });
  /** Color picker js [End] */
  /***** Widgets page end *****/
  /***** Widgets page end *****/

  /***Plan list start */
  $("ul.tabs li").click(function () {
    var tab_id = $(this).attr("data-tab");

    $("ul.tabs li").removeClass("current");
    $(".tab-content").removeClass("current");

    $(this).addClass("current");
    $("#" + tab_id).addClass("current");
  });
  /***Plan list end */

  /**Installation poup js [Start] */
  function closeInstallationPopup() {
    const requestCloseData = {
      shop_data: myScript.shopId,
    };

    // Strict mode: if shopId isn't available, do not call remote APIs.
    if (!requestCloseData.shop_data) {
      return Promise.resolve({ status: 0, message: 'Missing shop id' });
    }

    return fetch(myScript.assistantUrl + "/v1/close/Installtionpopup", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(requestCloseData),
    }).then((response) => response.json());
  }

  jQuery(".ada-cc-popup-close").on("click", async function () {
    jQuery(".loader").show();
    try {
      const popupdata = await closeInstallationPopup();
      if (popupdata.status == 200) {
        jQuery(".ada-cc-welcome-popup-main").hide();
        jQuery.ajax({
          url: myScript.ajax_url,
          method: "POST",
          data: { action: "load_plan_popup" },
          success: function (response) {
            jQuery("body").append(response);
            jQuery(".ada-cc-plan-popup").fadeIn();
            jQuery("body").addClass("ada-cc-popup-open");
          },
          error: function (err) {
            console.error("Failed to load plan popup:", err);
          },
        });
      }
    } catch (error) {
      console.error("Error:", error);
    } finally {
      jQuery(".loader").hide();
      jQuery("body").removeClass("ada-cc-popup-open");
    }
  });

  jQuery(".ada-cc-welcome-popup-button").on("click", async function () {
    jQuery(".loader").show();
    try {
      const data = await closeInstallationPopup();
      if (data.status == 200) {
        jQuery(".ada-cc-welcome-popup-main").hide();
        jQuery.ajax({
          url: myScript.ajax_url,
          method: "POST",
          data: { action: "load_plan_popup" },
          success: function (response) {
            jQuery("body").append(response);
            jQuery(".ada-cc-plan-popup").fadeIn();
            jQuery("body").addClass("ada-cc-popup-open ");
          },
          error: function (err) {
            console.error("Failed to load plan popup:", err);
          },
        });
      }
    } catch (error) {
      console.error("Error:", error);
    } finally {
      jQuery(".loader").hide();
      jQuery("body").removeClass("ada-cc-popup-open");
    }
  });

  /**Installation poup js [End] */

  /**Thank-you poup js [Start] */
  jQuery(".thankyou-close").on("click", function () {
    var requestCloseData = {
      shop_data: myScript.shopId,
    };
    if (!requestCloseData.shop_data) {
      return;
    }
    fetch(myScript.assistantUrl + "/v1/close/Thankyoupopup", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(requestCloseData),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.status == 200) {
          jQuery(".ada-cc-popup-main").hide();
          window.location.reload();
        }
      })
      .catch((error) => {
        console.error("Error:", error);
      });
    window.location.href = myScript.accessibilitywidget;
  });
  jQuery(".thank-you-btn").on("click", function () {
    var requestCloseData = {
      shop_data: myScript.shopId,
    };
    if (!requestCloseData.shop_data) {
      return;
    }
    fetch(myScript.assistantUrl + "/v1/close/Thankyoupopup", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(requestCloseData),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.status == 200) {
          jQuery(".ada-cc-popup-main").hide();
        }
      })
      .catch((error) => {
        console.error("Error:", error);
      });
    window.location.href = myScript.accessibilitywidget;
  });
  /**Thank-you poup js [End] */

  /***User guide start */

  // accordion ------------------------

  const accordions = document.querySelectorAll(".accordion");

  accordions.forEach((accordion) => {
    // Attach event listener only to the accordion header
    const header = accordion.querySelector(".accordion-header");

    header.addEventListener("click", () => {
      // Close all other accordions
      accordions.forEach((item) => {
        if (item !== accordion) {
          item.querySelector(".accordion-body").classList.remove("active");
          item.classList.remove("active"); // Remove purple border and reset icon
          item
            .querySelector(".arrow")
            .classList.replace("fa-angle-down", "fa-angle-right"); // Reset to angle-right
        }
      });

      // Toggle current accordion
      const body = accordion.querySelector(".accordion-body");
      body.classList.toggle("active");
      accordion.classList.toggle("active"); // Add purple border

      // Toggle the icon
      const icon = accordion.querySelector(".arrow");
      if (body.classList.contains("active")) {
        icon.classList.replace("fa-angle-right", "fa-angle-down");
      } else {
        icon.classList.replace("fa-angle-down", "fa-angle-right");
      }
    });
  });

  /***User guide end */
});

document.addEventListener("DOMContentLoaded", function () {
  const pluginLanguage = document.getElementById("plugin_language");
  if (pluginLanguage) {
    pluginLanguage.addEventListener("change", function () {
      document.getElementById("language-switcher-form").submit();
    });
  }
});

/**Form loader Start */
document.addEventListener("DOMContentLoaded", function () {
  /****tawk open start */
  function openTawkTo() {
    if (typeof Tawk_API !== 'undefined') {
      Tawk_API.maximize();
    } else {
      window.open('https://tawk.to', '_blank');
    }
  }

  var chatLinks = document.querySelectorAll('.open-tawk-chat');
  chatLinks.forEach(function (link) {
    link.addEventListener('click', function (e) {
      e.preventDefault(); // Prevent default link behavior
      openTawkTo();       // Call the function
    });
  });
  /****tawk open end */
 
    /** Add tooltip start */
  function isInsideAdaGuide(element) {
    return element.closest('.ada-cc-usage-guide') !== null;
  }

  // For checkbox inputs
  const checkboxes = document.querySelectorAll('input[type="checkbox"]');
  checkboxes.forEach(checkbox => {
    if (checkbox.disabled) {
      const tooltip = document.createElement('p');
      tooltip.classList.add('chkbox-tooltip');
      tooltip.style.display = 'none';
      checkbox.parentNode.appendChild(tooltip);

      checkbox.addEventListener('mouseover', function () {
        if (isInsideAdaGuide(checkbox)) return;
        tooltip.textContent = myScript.tooltipText;
        tooltip.style.display = 'block';
      });

      checkbox.addEventListener('mouseout', function () {
        tooltip.style.display = 'none';
      });
    }
  });

  // For text inputs
  const textInputs = document.querySelectorAll('input[type="text"]');
  textInputs.forEach(input => {
    if (input.disabled) {
      const tooltip = document.createElement('p');
      tooltip.classList.add('inputtxt-tooltip');
      tooltip.style.display = 'none';
      input.parentNode.appendChild(tooltip);

      input.addEventListener('mouseover', function () {
        if (isInsideAdaGuide(input)) return;
        tooltip.textContent = myScript.tooltipText;
        tooltip.style.display = 'block';
      });

      input.addEventListener('mouseout', function () {
        tooltip.style.display = 'none';
      });
    }
  });

  // For color inputs
  const colorIn = document.querySelectorAll('input[type="color"]');
  colorIn.forEach(input => {
    if (input.disabled) {
      const tooltip = document.createElement('p');
      tooltip.classList.add('colortxt-tooltip');
      tooltip.style.display = 'none';
      input.parentNode.appendChild(tooltip);

      input.addEventListener('mouseover', function () {
        if (isInsideAdaGuide(input)) return;
        tooltip.textContent = myScript.tooltipText;
        tooltip.style.display = 'block';
      });

      input.addEventListener('mouseout', function () {
        tooltip.style.display = 'none';
      });
    }
  });

  // For buttons
  const buttons = document.querySelectorAll('button.rank-btn');
  buttons.forEach(button => {
    if (button.disabled) {
      const container = button.closest('.main-move-up, .main-move-down');

      if (container) {
        const tooltip = document.createElement('p');
        tooltip.classList.add('chkbox-tooltip');
        tooltip.style.display = 'none';
        container.appendChild(tooltip);

        button.addEventListener('mouseover', function () {
          if (isInsideAdaGuide(button)) return;
          tooltip.textContent = myScript.tooltipText;
          tooltip.style.display = 'block';
        });

        button.addEventListener('mouseout', function () {
          tooltip.style.display = 'none';
        });
      }
    }
  });

  // For select option Start
  document.querySelectorAll('.no-access-allowed select').forEach(select => {
    const parent = select.closest('.no-access-allowed');
    if (parent) {
      // Ensure only one tooltip element per parent (reuse if exists)
      let tooltip = parent.querySelector('.select-tooltip');
      if (!tooltip) {
        tooltip = document.createElement('p');
        tooltip.classList.add('select-tooltip');
        tooltip.style.display = 'none';
        parent.style.position = 'relative'; // Important for positioning
        parent.appendChild(tooltip);
      }

      // Show tooltip when hovering over the select itself (not entire parent)
      select.addEventListener('mouseenter', () => {
        if (typeof isInsideAdaGuide === 'function' && isInsideAdaGuide(parent)) return;
        tooltip.textContent = myScript.tooltipText || 'Upgrade your plan to enable this feature';
        tooltip.style.display = 'block';

        // Calculate tooltip position relative to parent
        const rect = select.getBoundingClientRect();
        const parentRect = parent.getBoundingClientRect();

        const top = rect.bottom - parentRect.top;
        const left = rect.left - parentRect.left + (rect.width / 2) - (tooltip.offsetWidth / 2);

        tooltip.style.top = `${top}px`;
        tooltip.style.left = `${left}px`;
      });

      // Hide tooltip when mouse leaves the select
      select.addEventListener('mouseleave', () => {
        tooltip.style.display = 'none';
      });
    }
  });

  // For progress-container Start
  document.querySelectorAll('.no-access-allowed .progress-container').forEach(container => {
    const parent = container.closest('.no-access-allowed');
    if (parent) {
      // Ensure only one tooltip per parent
      let tooltip = parent.querySelector('.progress-tooltip');
      if (!tooltip) {
        tooltip = document.createElement('p');
        tooltip.classList.add('progress-tooltip');
        tooltip.style.display = 'none';
        parent.style.position = 'relative'; // Important for positioning
        parent.appendChild(tooltip);
      }

      // Show tooltip when hovering over the progress container
      container.addEventListener('mouseenter', () => {
        if (typeof isInsideAdaGuide === 'function' && isInsideAdaGuide(parent)) return;
        tooltip.textContent = myScript.tooltipText;
        tooltip.style.display = 'block';

        // Calculate tooltip position
        const rect = container.getBoundingClientRect();
        const parentRect = parent.getBoundingClientRect();

        const top = rect.top - parentRect.top + rect.height + 8;
        const left = rect.left - parentRect.left + (rect.width / 2) - (tooltip.offsetWidth / 2);

        tooltip.style.top = `${top}px`;
        tooltip.style.left = `${left}px`;
      });

      // Hide tooltip on mouse leave
      container.addEventListener('mouseleave', () => {
        tooltip.style.display = 'none';
      });
    }
  });
  // For progress-container End

  // For choose-widget-icon Start
  document.querySelectorAll('.choose-widget-icon.disabled').forEach(container => {
    const parent = container.closest('.choose-widget-icon.disabled');
    if (parent) {
      // Ensure only one tooltip per container
      let tooltip = parent.querySelector('.widget-icon-tooltip');
      if (!tooltip) {
        tooltip = document.createElement('p');
        tooltip.classList.add('widget-icon-tooltip');
        tooltip.style.display = 'none';
        parent.style.position = 'relative'; // Important for positioning
        parent.appendChild(tooltip);
      }

      // Show tooltip when hovering anywhere inside the disabled icon wrapper
      parent.addEventListener('mouseenter', () => {
        if (typeof isInsideAdaGuide === 'function' && isInsideAdaGuide(parent)) return;
        tooltip.textContent = myScript.tooltipText || 'Upgrade your plan to enable this feature';
        tooltip.style.display = 'block';

        // Calculate tooltip position
        const rect = parent.getBoundingClientRect();
        const parentRect = parent.getBoundingClientRect();

        const top = rect.top - parentRect.top + rect.height + 8;
        const left = rect.left - parentRect.left + (rect.width / 2) - (tooltip.offsetWidth / 2);

        tooltip.style.top = `${top}px`;
        tooltip.style.left = `${left}px`;
      });

      // Hide tooltip when leaving the disabled section
      parent.addEventListener('mouseleave', () => {
        tooltip.style.display = 'none';
      });
    }
  });
  // For choose-widget-icon End
  /** Add tooltip end */


  /****Testimonial start */
  const testimonialSlider = document.querySelector('.testimonial-slider');
  if (testimonialSlider && typeof Swiper !== 'undefined' && !testimonialSlider.classList.contains('swiper-initialized')) {
    const swiper = new Swiper('.testimonial-slider', {
      loop: true,
      navigation: {
        nextEl: '.custom-next',
        prevEl: '.custom-prev'
      },

      slidesPerView: 1,
      autoHeight: true,
      spaceBetween: 20,
      breakpoints: {
        768: {
          slidesPerView: 2,
          autoHeight: false,
        },
        1230: { slidesPerView: 3, autoHeight: false, }
      },
      on: {
        init: function () {
          updateCounter(this);
          fixLastSlideMargin(this);
        },
        slideChange: function () {
          updateCounter(this);
          fixLastSlideMargin(this);
        },
        resize: function () {
          fixLastSlideMargin(this);
        }
      }
    });

    function updateCounter(swiper) {
      const current = document.querySelector('.swiper-custom-pagination .current');
      const total = document.querySelector('.swiper-custom-pagination .total');
      if (!current || !total) return;

      const realSlides = swiper.slides.length - (swiper.loopedSlides * 2);
      const safeTotal = realSlides > 0 ? realSlides : swiper.slides.length;
      const realIndex = ((swiper.realIndex % safeTotal) + 1);

      current.textContent = realIndex.toString().padStart(2, '0');
      total.textContent = safeTotal.toString().padStart(2, '0');
    }

    const pagination = document.querySelector('.swiper-custom-pagination');
    if (pagination) {
      pagination.classList.add('color-left-gray');
      pagination.classList.remove('color-left-gray');
      pagination.classList.add('color-right-black');
      pagination.classList.remove('color-right-black');
    }

    function fixLastSlideMargin(swiper) {
      swiper.slides.forEach(slide => {
        slide.style.marginRight = '20px';
      });

      const visibleSlides = swiper.slides.filter(slide => slide.classList.contains('swiper-slide-visible'));
      if (visibleSlides.length > 0) {
        visibleSlides[visibleSlides.length - 1].style.marginRight = '0';
      }
    }
  }
  /****Testimonial end */
  /**widget dashboard form start */
  const dashboard_form = document.getElementById("accessibility_dashboard_form");
  const lanpgform = document.getElementById("accessibility_language_frm");
  const loader = document.querySelector(".loader");

  if (dashboard_form) {
    dashboard_form.addEventListener("submit", function () {
      if (loader) loader.style.display = "flex";
    });
  }

  if (lanpgform) {
    lanpgform.addEventListener("submit", function () {
      if (loader) loader.style.display = "flex";
    });
  }
  /**widget dashboard form end */

  /**Language switcher Start */
  const languageSelector = document.getElementById("plugin_language");
  const form_lang_dropdown = document.getElementById("language-switcher-form");

  if (languageSelector && form_lang_dropdown) {
    languageSelector.addEventListener("change", function () {
      if (loader) loader.style.display = "flex";
      form_lang_dropdown.submit();
    });
  }
  /**Language switcher End */

  /*** free plan start (scoped per block) ***/

  document.querySelectorAll('.pricing-tab.custom-pricing').forEach(planBlock => {
    /*** Element References (scoped to planBlock) ***/
    const popup = planBlock.querySelector('.ada-cc-free-plan-popup');
    const openBtns = planBlock.querySelectorAll('.ada-cc-free-plan-btn');
    const closeBtn = popup?.querySelector('.ada-cc-close');
    const form = popup?.querySelector('.ada-cc-form');
    const frmloader = document.querySelector('.loader');

    const otpPopup = planBlock.querySelector('.ada-cc-otp-popup');
    const otpCloseBtn = otpPopup?.querySelector('.ada-cc-otp-close');
    const otpForm = otpPopup?.querySelector('.ada-cc-otp-form');

    const existsPopup = planBlock.querySelector('.ada-cc-exists-popup');
    const existsCloseBtn = existsPopup?.querySelector('.ada-cc-exists-close');
    const existOtpForm = existsPopup?.querySelector('.exist-otp-form');

    // Keep legacy behavior: popups stay hidden until explicit click.
    if (popup) popup.style.display = 'none';
    if (otpPopup) otpPopup.style.display = 'none';
    if (existsPopup) existsPopup.style.display = 'none';

    /*** Utility Functions ***/
    function showError(input, message) {
      const errorSpan = input.nextElementSibling?.classList.contains('error-message')
        ? input.nextElementSibling
        : input.parentElement?.querySelector('.error-message');
      if (errorSpan) {
        errorSpan.textContent = message;
        errorSpan.style.display = 'block';
      }
    }

    function hideError(input) {
      const errorSpan = input.nextElementSibling?.classList.contains('error-message')
        ? input.nextElementSibling
        : input.parentElement?.querySelector('.error-message');
      if (errorSpan) {
        errorSpan.textContent = '';
        errorSpan.style.display = 'none';
      }
    }

    function showInlineMessage(container, message, isError = true) {
      let msg = container.querySelector('.inline-message');
      if (!msg) {
        msg = document.createElement('span');
        msg.classList.add('inline-message');
        container.appendChild(msg);
      }
      msg.textContent = message;
      msg.style.color = isError ? 'red' : 'green';
    }

    function clearInlineMessage(container) {
      const msg = container.querySelector('.inline-message');
      if (msg) msg.textContent = '';
    }

    /*** Validation Listeners ***/
    if (form) {
      const nameInput = form.querySelector('.ada-cc-name');
      const emailInput = form.querySelector('.ada-cc-email');
      const codeInput = form.querySelector('.ada-cc-code');
      const phoneInput = form.querySelector('.ada-cc-number');
      const websiteInput = form.querySelector('.ada-cc-website');

      [nameInput, emailInput, codeInput, phoneInput, websiteInput].forEach(input => {
        if (!input) return;
        input.addEventListener('input', () => {
          const val = input.value.trim();
          if (!val) return showError(input, `${input.placeholder || input.className} is required.`);
          if (input === emailInput && !/^\S+@\S+\.\S+$/.test(val)) return showError(input, 'Enter a valid email.');
          if (input === codeInput && !/^\d{1,4}$/.test(val)) return showError(input, 'Enter valid country code.');
          if (input === phoneInput && !/^\d{6,15}$/.test(val)) {
            return showError(input, 'Enter a valid phone number (6–15 digits).');
          }
          if (input === websiteInput && !/^https?:\/\/\S+$/.test(val)) return showError(input, 'Enter URL starting with http:// or https://');
          hideError(input);
        });
      });
    }

    [...planBlock.querySelectorAll('.otp-input')].forEach(input => {
      input.addEventListener('input', () => {
        input.value = input.value.replace(/\D/g, '');
        const val = input.value.trim();
        if (!val) return showError(input, 'OTP is required.');
        if (!/^\d{6}$/.test(val)) return showError(input, 'Enter a valid 6-digit OTP.');
        hideError(input);
        input.closest('.field-main') && clearInlineMessage(input.closest('.field-main'));
      });
      input.addEventListener('paste', e => {
        if (!/^\d+$/.test(e.clipboardData.getData('text'))) {
          e.preventDefault();
          showError(input, 'Only digits allowed.');
        }
      });
    });

    /*** Reusable OTP Submission Handler ***/
    async function handleOtpSubmit(e, formEl, popupEl) {
      e.preventDefault();
      const otpInput = formEl.querySelector('.otp-input');
      const container = otpInput.closest('.field-main') || formEl;
      hideError(otpInput);
      clearInlineMessage(container);

      const otp = otpInput.value.trim();
      if (!otp) return showError(otpInput, 'OTP is required.');
      if (!/^\d{6}$/.test(otp)) return showError(otpInput, 'Enter a valid 6-digit OTP.');

      const email = sessionStorage.getItem('ada_cc_email');
      const site_url = sessionStorage.getItem('ada_cc_websiteurl');
      if (!email) {
        showInlineMessage(container, 'Session expired, please restart.', true);
        popup.style.display = 'flex';
        popupEl.style.display = 'none';
        return;
      }

      try {
        frmloader.style.display = 'flex';

        const res = await fetch(`${myScript.assistantUrl}/v1/free-customer/verify`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ site_url, auth_code: otp })
        });

        const data = await res.json();

        if (res.status === 200 && data.status === "success") {
          showInlineMessage(container, 'Verified! Access granted.', false);
          sessionStorage.removeItem('ada_cc_email');
          sessionStorage.removeItem('ada_cc_websiteurl');
          otpPopup.style.display = 'none';
          popup.style.display = 'none';
          window.location.href = myScript.accessibilitywidget;
        } else if (res.status === 422 && data.errors) {
          const fieldErrors = data.errors.auth_code || [];
          const errorMessage = fieldErrors.length > 0 ? fieldErrors[0] : 'Validation error.';
          showError(otpInput, errorMessage);
        } else if (res.status === 404 && data.message) {
          showError(otpInput, data.message || 'Invalid auth code.');
        } else if (res.status === 410 && data.message) {
          showError(otpInput, data.message || 'Auth code expired.');
        } else if (res.status === 500 && data.message) {
          showError(otpInput, data.message || 'Something went wrong while verifying.');
        } else {
          showError(otpInput, data.message || 'Verification failed.');
        }
      } catch {
        showError(otpInput, 'Network error. Try again.');
      } finally {
        frmloader.style.display = 'none';
      }
    }

    /*** Reusable Resend Logic ***/
    function attachResend(button, formEl) {
      let intervalId;
      const startCount = () => {
        let secs = 60;
        button.disabled = true;
        intervalId = setInterval(() => {
          button.textContent = `Resend OTP (${secs--}s)`;
          if (secs < 0) {
            clearInterval(intervalId);
            button.disabled = false;
            button.textContent = 'Resend OTP';
          }
        }, 1000);
      };

      button.addEventListener('click', async () => {
        const email = sessionStorage.getItem('ada_cc_email');
        const site_url = sessionStorage.getItem('ada_cc_websiteurl');
        const container = formEl.querySelector('.field-main') || formEl;
        clearInlineMessage(container);
        if (!email) {
          showInlineMessage(container, 'Session expired, please restart.', true);
          popup.style.display = 'flex';
          otpPopup.style.display = existsPopup.style.display = 'none';
          return;
        }
        startCount();
        try {
          const res = await fetch(`${myScript.assistantUrl}/v1/free-customer/resend-code`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ site_url })
          });
          const data = await res.json();
          if (res.status === 202 && data.status === "success") {
            showInlineMessage(container, data.message || 'OTP has been resent to your email.', false);
          } else {
            showInlineMessage(container, data.message || 'Error resending OTP.', true);
          }
        } catch (error) {
          clearInterval(intervalId);
          button.disabled = false;
          button.textContent = 'Resend OTP';
          showInlineMessage(container, 'Error resending OTP.', true);
        }
      });
    }

    /*** Attach OTP Logic ***/
    if (otpForm) {
      otpForm.addEventListener('submit', e => handleOtpSubmit(e, otpForm, otpPopup));
      attachResend(otpForm.querySelector('.resend-button'), otpForm);
    }

    if (existOtpForm) {
      existOtpForm.addEventListener('submit', e => handleOtpSubmit(e, existOtpForm, existsPopup));
      attachResend(existOtpForm.querySelector('.resend-button'), existOtpForm);
    }

    /*** Main Registration Form Submission ***/
    if (form) {
      form.addEventListener('submit', async e => {
        e.preventDefault();
        clearInlineMessage(form);
        form.querySelectorAll('.error-message').forEach(span => span.textContent = '');

        const name = form.querySelector('.ada-cc-name').value.trim();
        const email = form.querySelector('.ada-cc-email').value.trim();
        const code = form.querySelector('.ada-cc-code').value.trim();
        const phone = form.querySelector('.ada-cc-number').value.trim();
        const website = form.querySelector('.ada-cc-website').value.trim();
        var site_url = website;
        // Use numeric primaryId for free customer APIs (API expects integer shop_id).
        const shopIdForApi = (myScript && myScript.primaryId)
          ? parseInt(myScript.primaryId, 10)
          : null;

        let valid = true;
        if (!name) { showError(form.querySelector('.ada-cc-name'), 'Name required.'); valid = false; }
        if (!email || !/^\S+@\S+\.\S+$/.test(email)) { showError(form.querySelector('.ada-cc-email'), 'Valid email required.'); valid = false; }
        if (!code || !/^\d{1,4}$/.test(code)) {
          showError(form.querySelector('.ada-cc-code'), 'Valid code required.');
          valid = false;
        }

        if (!phone || !/^\d{6,15}$/.test(phone)) {
          showError(form.querySelector('.ada-cc-number'), 'Enter a valid phone number (6–15 digits).');
          valid = false;
        }
        if (!website || !/^https?:\/\/\S+$/.test(website)) { showError(form.querySelector('.ada-cc-website'), 'Valid URL required (http:// or https://).'); valid = false; }
        if (!shopIdForApi || Number.isNaN(shopIdForApi)) {
          showInlineMessage(form, 'Internal ID missing. Please open the Plans page once or contact support.', true);
          valid = false;
        }
        if (!valid) return;

        try {
          frmloader.style.display = 'flex';

          // Step 1: Register the customer first
          const registerRes = await fetch(`${myScript.assistantUrl}/v1/free-customer/register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              name,
              email,
              phone: code + phone,
              site_url: website,
              shop_id: shopIdForApi
            })
          });

          const registerData = await registerRes.json();

          // Handle register response
          if (registerRes.status === 201 && registerData.status === "success") {
            // Registration successful, now verify to activate free plan
            const verifyRes = await fetch(`${myScript.assistantUrl}/v1/free-customer/verify`, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({
                site_url: website,
                shop_id: myScript.primaryId
              })
            });

            const verifyData = await verifyRes.json();

            if (verifyRes.status === 200 && verifyData.status === "success") {
              // Success - Free plan activated
              showInlineMessage(form, 'Free plan activated successfully!', false);
              form.reset();
              popup.style.display = 'none';
              
              // Redirect to dashboard after short delay
              setTimeout(() => {
                window.location.href = myScript.accessibilitywidget;
              }, 1500);
            } else if (verifyRes.status === 404 && verifyData.message) {
              showInlineMessage(form, verifyData.message || 'Verification failed. Please try again.', true);
            } else if (verifyRes.status === 422 && verifyData.errors) {
              showInlineMessage(form, verifyData.message || 'Verification validation error.', true);
            } else {
              showInlineMessage(form, verifyData.message || 'Failed to activate free plan. Please try again.', true);
            }
          } else if (registerRes.status === 202 && registerData.status === "pending") {
            // Already registered but pending - try to verify
            const verifyRes = await fetch(`${myScript.assistantUrl}/v1/free-customer/verify`, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({
                site_url: website,
                shop_id: myScript.primaryId
              })
            });

            const verifyData = await verifyRes.json();

            if (verifyRes.status === 200 && verifyData.status === "success") {
              showInlineMessage(form, 'Free plan activated successfully!', false);
              form.reset();
              popup.style.display = 'none';
              setTimeout(() => {
                window.location.href = myScript.accessibilitywidget;
              }, 1500);
            } else {
              showInlineMessage(form, verifyData.message || 'Failed to activate free plan. Please try again.', true);
            }
          } else if (registerRes.status === 409 && registerData.status === "error") {
            // Already registered - try to verify directly
            const verifyRes = await fetch(`${myScript.assistantUrl}/v1/free-customer/verify`, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({
                site_url: website,
                shop_id: myScript.primaryId
              })
            });

            const verifyData = await verifyRes.json();

            if (verifyRes.status === 200 && verifyData.status === "success") {
              showInlineMessage(form, 'Free plan activated successfully!', false);
              form.reset();
              popup.style.display = 'none';
              setTimeout(() => {
                window.location.href = myScript.accessibilitywidget;
              }, 1500);
            } else {
              showInlineMessage(form, registerData.message || verifyData.message || 'This website is already registered.', true);
            }
          } else if (registerRes.status === 422 && registerData.errors) {
            // Validation errors from register
            const fieldErrors = registerData.errors;
            if (fieldErrors.shop_id) {
              showInlineMessage(form, fieldErrors.shop_id[0] || 'Shop id is required.', true);
            }
            if (fieldErrors.email) {
              showError(form.querySelector('.ada-cc-email'), fieldErrors.email[0] || 'Invalid email.');
            }
            if (fieldErrors.site_url) {
              showError(form.querySelector('.ada-cc-website'), fieldErrors.site_url[0] || 'Invalid website URL.');
            }
            if (fieldErrors.phone) {
              showError(form.querySelector('.ada-cc-number'), fieldErrors.phone[0] || 'Invalid phone number.');
            }
            if (fieldErrors.name) {
              showError(form.querySelector('.ada-cc-name'), fieldErrors.name[0] || 'Invalid name.');
            }
            if (!fieldErrors.email && !fieldErrors.site_url && !fieldErrors.phone && !fieldErrors.name) {
              showInlineMessage(form, registerData.message || 'Validation error. Please check your inputs.', true);
            }
          } else {
            showInlineMessage(form, registerData.message || 'Registration failed. Please try again.', true);
          }
        } catch (err) {
          console.error("Registration error:", err);
          showInlineMessage(form, "Network error. Please try again later.", true);
        } finally {
          frmloader.style.display = 'none';
        }
      });
    }

    /*** Popup Open/Close Logic ***/
    openBtns.forEach(btn => btn.addEventListener('click', () => {
      if (!popup) return;
      popup.style.display = 'flex';
      document.body.classList.add('ada-cc-popup-open');

      // Force run country code autofill every time popup opens
      const inputEl = popup.querySelector('[name="ada-cc-free-pincode"]');
      if (inputEl) {
        setCountryCode(inputEl, myScript.country_code || defaultCode);
      }
    }));


    closeBtn?.addEventListener('click', () => {
      popup.style.display = 'none';
      document.body.classList.remove('ada-cc-popup-open');
      form?.querySelectorAll('.error-message').forEach(span => {
        span.textContent = '';
      });
      form?.reset();
    });

    popup?.addEventListener('click', e => {
      if (e.target === popup) {
        popup.style.display = 'none';
        document.body.classList.remove('ada-cc-popup-open');
      }
    });

    // OTP Popup
    otpCloseBtn?.addEventListener('click', () => {
      otpPopup.style.display = 'none';

      // Clear the OTP input field
      const otpInput = otpPopup.querySelector('.otp-input');
      if (otpInput) {
        otpInput.value = '';
      }

      // Optional: clear error messages if any
      const errorMessage = otpPopup.querySelector('.error-message');
      if (errorMessage) {
        errorMessage.textContent = '';
      }
      document.body.classList.remove('ada-cc-popup-open');
    });
    otpPopup?.addEventListener('click', e => {
      if (e.target === otpPopup) {
        otpPopup.style.display = 'none';
        document.body.classList.remove('ada-cc-popup-open');
      }
    });

    // Already Exists Popup
    existsCloseBtn?.addEventListener('click', () => {
      // Hide the popup
      existsPopup.style.display = 'none';

      // Reset the OTP input
      const otpInput = existsPopup.querySelector('.otp-input');
      if (otpInput) {
        otpInput.value = '';
      }

      // Clear any error message
      const errorMessage = existsPopup.querySelector('.error-message');
      if (errorMessage) {
        errorMessage.textContent = '';
      }

      // Optional: reset the form completely (if needed)
      const form = existsPopup.querySelector('.exist-otp-form');
      if (form) {
        form.reset(); // This resets all fields in the form
      }
      document.body.classList.remove('ada-cc-popup-open');
    });

    existsPopup?.addEventListener('click', e => {
      if (e.target === existsPopup) {
        existsPopup.style.display = 'none';
        document.body.classList.remove('ada-cc-popup-open');
      }
    });

  });

  /*** free plan end ***/

});

/***Autofill country code start */
const defaultCode = '+91';
let countryCodeApplied = false;
const inputNames = ['ada-cc-free-pincode'];

function setCountryCode(inputElement, code) {
  if (inputElement) {
    const numericCode = code.replace('+', '');
    inputElement.removeAttribute('readonly');  // temporarily allow setting value
    inputElement.value = numericCode;
    inputElement.setAttribute('value', numericCode);  // ensure visible in DOM
    inputElement.placeholder = numericCode;
    inputElement.dataset.countryCodeSet = 'true';

    // Trigger events
    inputElement.dispatchEvent(new Event('input', { bubbles: true }));
    inputElement.dispatchEvent(new Event('change', { bubbles: true }));

    inputElement.setAttribute('readonly', true);  // restore readonly if needed
    countryCodeApplied = true;
    return true;
  }
  return false;
}

function setInitialCountryCode(inputElement) {
  if (inputElement && !inputElement.value && !countryCodeApplied) {
    return setCountryCode(inputElement, myScript.country_code || defaultCode);
  }
  return false;
}

function setupObserver() {
  let initialized = false;
  inputNames.forEach(name => {
    const inputEl = document.getElementsByName(name)[0];
    if (inputEl) {
      if (!inputEl.value && !countryCodeApplied) {
        setInitialCountryCode(inputEl);
      }
      initialized = true;
    }
  });
  return initialized;
}

// Restore country code if user clears it
document.addEventListener('input', function (e) {
  if (inputNames.includes(e.target.name) && !e.target.value && countryCodeApplied) {
    setTimeout(() => {
      setCountryCode(e.target, myScript.country_code || defaultCode);
    }, 100);
  }
});

// Initial setup
if (!setupObserver()) {
  const domObserver = new MutationObserver((mutations, obs) => {
    if (setupObserver()) {
      obs.disconnect();
    }
  });
  domObserver.observe(document.body, {
    childList: true,
    subtree: true
  });
}
/***Autofill country code end */
