jQuery(document).ready(function ($) {
  const $scanBtn = $("#scanbtn");
  if (!$scanBtn.length) return;

  $scanBtn.on("click", function (e) {
    e.preventDefault();

    // Ensure localized object exists (otherwise AJAX will fail).
    if (typeof scan_ajax_obj === "undefined" || !scan_ajax_obj.ajax_url) {
      console.error("scan_ajax_obj missing or invalid");
      alert("Scan is not configured correctly. Please refresh and try again.");
      return;
    }

    const urlInput = document.getElementById("site_url");
    const urlValue = urlInput ? String(urlInput.value || "").trim() : "";
    const errorBox = document.getElementById("aa-scan-url-error");

    if (errorBox) errorBox.style.display = "none";

    // Validate URL before showing loader and calling APIs.
    if (!urlValue) {
      if (errorBox) {
        errorBox.style.display = "block";
      } else {
        alert("Please enter a valid URL to scan.");
      }
      return;
    }

    const normalizedUrl = /^https?:\/\//i.test(urlValue) ? urlValue : `https://${urlValue}`;

    $scanBtn.prop("disabled", true);
    $(".loader").css("display", "flex");

    // 1) Call audit API
    $.ajax({
      url: scan_ajax_obj.ajax_url,
      type: "POST",
      data: {
        action: "run_accessibility_audit",
        target_url: normalizedUrl
      },
      success: function (response) {
        // 2) Convert audit JSON to HTML
        $.ajax({
          url: scan_ajax_obj.ajax_url,
          type: "POST",
          data: {
            action: "render_audit_html",
            audit_data: JSON.stringify(response)
          },
          success: function (html) {
            try {
              // Store result markup for the result page, then navigate to it.
              sessionStorage.setItem("aa_scan_result_html", html);
            } catch (e) {
              // If storage fails, fall back to showing on the scan page.
              $("#audit-result").html(html);
            }

            $(".loader").hide();
            $scanBtn.prop("disabled", false);

            if (scan_ajax_obj.scannerResultUrl) {
              // Give the user a moment to see the loader state before navigation.
              setTimeout(function () {
                window.location.href = scan_ajax_obj.scannerResultUrl;
              }, 400);
              return;
            }

            // Fallback: show on the scan page if result URL is missing.
            $("#audit-result").html(html);
          },
          error: function (xhr) {
            console.error("Error rendering HTML:", xhr.responseText);
            alert("Something went wrong rendering results!");
            $(".loader").hide();
            $scanBtn.prop("disabled", false);
          }
        });
      },
      error: function (xhr) {
        console.error("Error fetching audit:", xhr.responseText);
        alert("Something went wrong fetching the audit!");
        $(".loader").hide();
        $scanBtn.prop("disabled", false);
      }
    });
  });
});
