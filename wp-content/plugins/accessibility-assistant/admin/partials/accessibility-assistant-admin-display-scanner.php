<?php
if (!defined('ABSPATH')) exit;
$shopid = sanitize_text_field(get_option('accessibility_shopid'));
$token = get_option('accessibility_tokken');
$accessibility_url = get_option('accessibility_url');
$data = array('shopid' => $shopid,);

$content = $this->api->call('/NewGetShopData', $data, 'get');
// Ensure $content is an array
$content = is_array($content) ? $content : [];
$content['data'] = $content['data'] ?? [];

// Safe default values to avoid warnings
$access_by_admin = $content['data']['access_by_admin'] ?? 0;
$current_plan    = $content['data']['plan'] ?? '';
$member_plan     = $content['data']['plan_display_name'] ?? '';

// Safe data extraction
$primary_id = $content['data']['id'] ?? null;
if ($primary_id) {
    update_option('accessibility_primaryid', $primary_id);
} else {
    $primary_id = get_option('accessibility_primaryid');
}

$current_plan = $content['data']['plan'] ?? '';
if (empty($current_plan)) {
    $current_plan = (string) get_option('accessibility_plan', '');
    $content['data']['plan'] = $current_plan;
}
if (!empty($current_plan)) {
    update_option('accessibility_plan', $current_plan);
}

$member_plan     = $content['data']['plan_display_name'] ?? '';
$access_by_admin = $content['data']['access_by_admin'] ?? 0;

// For this redesigned UI we always scan the current WordPress site home URL.
// Users shouldn't be able to edit the URL.
$home_url = (string) get_option('home');
if (empty($home_url)) {
    $home_url = (string) home_url();
}
?>

<?php


$js_url = CDN_URL . "wp_js/{$shopid}.js";
if ($current_plan) {
    update_option('accessibility_url', $js_url);
} else {
    update_option('accessibility_url', '');
}


if ($access_by_admin == '1') {
    echo "<p class='free-trial-note'>" . esc_html__('You have admin access', 'accessibility-assistant') . "</p>";
}
if (!empty($current_plan) && strpos(strtolower($member_plan), 'develop') !== false) {
    echo "<p class='free-trial-note'>" . esc_html__('You have member access', 'accessibility-assistant') . "</p>";
}
if (empty($current_plan)) {
    echo "<p class='no-plan-notice'>";
    _e('Unlock full functionality by upgrading to a paid plan', 'accessibility-assistant');
    echo "</p>";
}
?>
<?php //if(!empty($current_plan)){ 
?>
<div class="loader" style="display: none;">
</div>

<div class="cc-aa-user-admin">
    <div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between ">
        <div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">
            <h2 class="cc-aa-user-admin-page-title"><?php esc_html_e('Accessibility Scanner', 'accessibility-assistant'); ?></h2>
        </div>

        <div class="cc-aa-user-admin-header-right">
            <a href="https://accessibilityassistant.com/wordpress-usage-guide/" class="cc-aa-user-admin-squer-button" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Usage Guide', 'accessibility-assistant'); ?>
            </a>
        </div>
    </div>

    <!-- header -->


    <div class="ada-cc-searchmain">
        <div class="ada-cc-left">
            <div class="ada-cc-bottom">
                <p class="ada-cc-dash-text"><?php esc_html_e('Accessibility Scanner', 'accessibility-assistant'); ?></p>
            </div>
        </div>
        <div class="ada-cc-right"></div>
    </div>

<div class="cc-aa-user-admin-content">
    <div class="cc-aa-user-admin-card-background cc-aa-user-admin-scan-accessibility">
            <div class="cc-aa-user-admin-card-header d-flex flex-content-space-between flex-wrap">
                <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Scan To Check Compliance Of Accessibility', 'accessibility-assistant'); ?></h4>
            </div>

            <?php
            $is_no_plan = empty($current_plan);
            $is_limited = ($current_plan === 'free');
            ?>

            <?php if ($is_limited) : ?>
                <div class="cc-aa-admin-user-notice">
                    <h5 class="cc-aa-admin-user-notice-heading d-flex flex-item-center">
                        <img src="<?php echo esc_url($this->get_admin_image_url('warning-sign-icon.webp')); ?>" alt="<?php esc_attr_e('warning sign', 'accessibility-assistant'); ?>" width="21" height="21" class="cc-aa-admin-user-warning-icon">
                        <?php esc_html_e('Limited Scan Notice', 'accessibility-assistant'); ?>
                    </h5>
                    <p class="cc-aa-admin-user-notice-text">
                        <?php esc_html_e('Only the first page of your website will be scanned. To request a full-site accessibility scan, please reach out to our team. ', 'accessibility-assistant'); ?>
                        <a href="https://accessibilityassistant.com/report-a-problem/" target="_blank" rel="noopener noreferrer" class="cc-aa-user-admin-text-link">
                            <?php esc_html_e('Contact us.', 'accessibility-assistant'); ?>
                        </a>
                    </p>
                </div>
            <?php endif; ?>

            <div class="cc-aa-user-admin-scan-accessibility-fields">
                <div class="cc-aa-user-admin-form-field cc-aa-user-admin-radio-form-field">
                    <label class="h5 cc-aa-user-admin-form-field-label"><?php esc_html_e('Scan Scope', 'accessibility-assistant'); ?></label>

                    <label class="cc-aa-user-admin-radio-button cc-aa-user-admin-radio-small" for="app_pages">
                        <input type="radio" name="radio" id="app_pages" class="cc-aa-user-admin-radio-input" disabled>
                        <span class="cc-aa-user-admin-radio-label-text"><?php esc_html_e('All Page', 'accessibility-assistant'); ?></span>
                    </label>

                    <label class="cc-aa-user-admin-radio-button cc-aa-user-admin-radio-small" for="group_pages">
                        <input type="radio" name="radio" id="group_pages" class="cc-aa-user-admin-radio-input" disabled>
                        <span class="cc-aa-user-admin-radio-label-text"><?php esc_html_e('Group Of Pages', 'accessibility-assistant'); ?></span>
                    </label>

                    <label class="cc-aa-user-admin-radio-button cc-aa-user-admin-radio-small" for="specific_page">
                        <input type="radio" name="radio" id="specific_page" class="cc-aa-user-admin-radio-input" checked disabled>
                        <span class="cc-aa-user-admin-radio-label-text cc-aa-user-admin-radio-locked-selected"><?php esc_html_e('Specific Page', 'accessibility-assistant'); ?></span>
                    </label>

                    <input type="text" id="site_url" name="site_url" value="<?php echo esc_attr($home_url); ?>" readonly class="cc-aa-user-admin-form-input">
                    <p id="aa-scan-url-error" class="cc-aa-user-admin-scan-url-error error-message" style="display:none;">
                        <?php esc_html_e('Please enter a valid URL to scan.', 'accessibility-assistant'); ?>
                    </p>

                    <p class="cc-aa-user-admin-form-note">
                        <?php esc_html_e('To Scan All Page Or Group Of Pages, Please ', 'accessibility-assistant'); ?>
                        <a href="https://accessibilityassistant.com/report-a-problem/" target="_blank" rel="noopener noreferrer" class="cc-aa-user-admin-text-link">
                            <?php esc_html_e('Contact Us.', 'accessibility-assistant'); ?>
                        </a>
                    </p>

                    <div class="cc-aa-user-admin-form-field-buttons d-flex flex-wrap flex-item-center gap-10">

                        <button class="cc-aa-user-admin-button cc-aa-user-admin-large-button cc-aa-user-admin-primary-color-button" id="scanbtn" name="scanbtn" type="submit" <?php echo $is_no_plan ? 'disabled' : ''; ?>>
                            <img src="<?php echo esc_url($this->get_admin_image_url('scan-icon.webp')); ?>" alt="<?php esc_attr_e('result', 'accessibility-assistant'); ?>" width="16" height="16">
                            <span class="cc-aa-user-admin-scan-btn-text"><?php esc_html_e('Scan', 'accessibility-assistant'); ?></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-scheduled-scan" style="margin-top: 20px;">
            <div class="cc-aa-user-admin-card-header d-flex flex-content-space-between flex-wrap">
                <div class="cc-aa-user-admin-card-title-subtext">
                    <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Scheduled Scan', 'accessibility-assistant'); ?></h4>
                    <p class="cc-aa-user-admin-card-text"><?php esc_html_e('Automatic scans to ensure your store stays compliant with accessibility standards over time', 'accessibility-assistant'); ?></p>
                </div>

                <label class="cc-aa-user-admin-squer-checkbox" for="scheduled_scan">
                    <input type="checkbox" id="scheduled_scan" name="Scheduled Scan" class="cc-aa-user-admin-checkbox" <?php echo ($is_limited || $is_no_plan) ? 'disabled' : ''; ?>>
                    <span class="cc-aa-user-admin-squer-checkbox-navigaor"></span>
                </label>
            </div>

            <div class="cc-aa-user-admin-scheduled-scan-fields" style="margin-top: 15px;">
                <div class="cc-aa-user-admin-form-field cc-aa-user-admin-radio-form-field">
                    <label class="h5 cc-aa-user-admin-form-field-label"><?php esc_html_e('Scan Interval', 'accessibility-assistant'); ?></label>

                    <label class="cc-aa-user-admin-radio-button cc-aa-user-admin-radio-small" for="daily">
                        <input type="radio" name="radio" id="daily" class="cc-aa-user-admin-radio-input" <?php echo ($is_limited || $is_no_plan) ? 'disabled' : ''; ?>>
                        <span class="cc-aa-user-admin-radio-label-text"><?php esc_html_e('Daily', 'accessibility-assistant'); ?></span>
                    </label>

                    <label class="cc-aa-user-admin-radio-button cc-aa-user-admin-radio-small" for="weekly">
                        <input type="radio" name="radio" id="weekly" class="cc-aa-user-admin-radio-input" <?php echo ($is_limited || $is_no_plan) ? 'disabled' : ''; ?>>
                        <span class="cc-aa-user-admin-radio-label-text"><?php esc_html_e('Weekly', 'accessibility-assistant'); ?></span>
                    </label>

                    <label class="cc-aa-user-admin-radio-button cc-aa-user-admin-radio-small" for="monthly">
                        <input type="radio" name="radio" id="monthly" class="cc-aa-user-admin-radio-input" checked <?php echo ($is_limited || $is_no_plan) ? 'disabled' : ''; ?>>
                        <span class="cc-aa-user-admin-radio-label-text"><?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                    </label>
                </div>

                <div class="cc-aa-user-admin-form-fields d-grid grid-column-2" style="margin-top: 15px;">
                    <div class="cc-aa-user-admin-form-field">
                        <label for="day" class="h5 cc-aa-user-admin-form-field-label"><?php esc_html_e('Day Of Week', 'accessibility-assistant'); ?></label>
                        <select id="day" name="day" class="cc-aa-user-admin-form-select" <?php echo ($is_limited || $is_no_plan) ? 'disabled' : ''; ?>>
                            <option value="monday"><?php esc_html_e('Monday', 'accessibility-assistant'); ?></option>
                            <option value="tuesday"><?php esc_html_e('Tuesday', 'accessibility-assistant'); ?></option>
                            <option value="wednesday"><?php esc_html_e('Wednesday', 'accessibility-assistant'); ?></option>
                            <option value="thursday"><?php esc_html_e('Thursday', 'accessibility-assistant'); ?></option>
                            <option value="friday"><?php esc_html_e('Friday', 'accessibility-assistant'); ?></option>
                            <option value="saturday"><?php esc_html_e('Saturday', 'accessibility-assistant'); ?></option>
                            <option value="sunday"><?php esc_html_e('Sunday', 'accessibility-assistant'); ?></option>
                        </select>
                    </div>

                    <div class="cc-aa-user-admin-form-field">
                        <label for="appointment-time" class="h5 cc-aa-user-admin-form-field-label"><?php esc_html_e('Time Of Day', 'accessibility-assistant'); ?></label>
                        <input type="time" id="appointment-time" name="appointment-time" class="cc-aa-user-admin-form-input" <?php echo ($is_limited || $is_no_plan) ? 'disabled' : ''; ?>>
                    </div>
                </div>
            </div>
        </div>

        <div id="audit-result"></div>
    </div>



    <!-- contactus-footer-line -->

    <div class="cc-aa-user-admin-footer font-medium large-text">
        <?php
        printf(
            esc_html__('Have questions or need assistance? %s', 'accessibility-assistant'),
            '<a href="' . esc_url('https://accessibilityassistant.com/report-a-problem/') . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Contact Us', 'accessibility-assistant') . '</a>'
        );
        ?>
    </div>

</div>

<?php

//}
// }
//}
?>



<script>
    /**select widget icon start */
    function selectWidgetIcon(element) {
        const containers = document.querySelectorAll('.widget-icon-preview-container');
        containers.forEach(container => container.classList.remove('selected'));
        element.classList.add('selected');
        const selectedIcon = element.getAttribute('data-icon');
        document.getElementById('widget_icon_hidden').value = selectedIcon;
    }
    /**select widget icon end */

    /***Show loader show */
    const loader = document.querySelector(".loader");

    function attachLoader(formId) {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener("submit", function(event) {
                if (loader) loader.style.display = "flex";
                jQuery("body").addClass("loader-show");
                // Add slight delay so loader appears before page unloads
                event.preventDefault();
                setTimeout(() => {
                    form.submit(); // Continue with PHP submission
                }, 10); // Delay just enough to show loader
            });
        }
    }

    attachLoader("accessibility_widget_form");
    /***Show loader end */
</script>