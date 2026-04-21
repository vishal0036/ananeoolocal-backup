<?php
if (!defined('ABSPATH')) exit;

$shopid = sanitize_text_field(get_option('accessibility_shopid'));
$token  = get_option('accessibility_tokken');

// Call API (same as old plugin)
$data    = array('shopid' => $shopid);
$content = $this->api->call('/NewGetShopData', $data, 'get');

// ---------- SAFE DATA WRAPPER ----------
$content   = is_array($content) ? $content : [];
$dataArray = isset($content['data']) && is_array($content['data']) ? $content['data'] : [];
$data_defaults = [
    'id' => '',
    'plan' => '',
    'plan_display_name' => '',
    'access_by_admin' => 0,
    'has_yearly' => '0',
    'is_installation_popup_shown' => 0,
    'is_plan_select_popup_shown' => 0,
];
$dataArray = wp_parse_args($dataArray, $data_defaults);
$content['data'] = $dataArray;

// Safe assignments
$primary_id   = $dataArray['id'] ?? null;
$current_plan = (string) $dataArray['plan'];
$member_plan  = (string) $dataArray['plan_display_name'];
$access_by_admin = (string) $dataArray['access_by_admin'];
$has_yearly = (string) $dataArray['has_yearly'];
$is_installation_popup_shown = (int) $dataArray['is_installation_popup_shown'];
$is_plan_select_popup_shown  = (int) $dataArray['is_plan_select_popup_shown'];

// Update DB only if values exist
if (!empty($primary_id)) {
    update_option('accessibility_primaryid', $primary_id);
} else {
    $primary_id = get_option('accessibility_primaryid');
}
if (empty($current_plan)) {
    $current_plan = (string) get_option('accessibility_plan', '');
    $dataArray['plan'] = $current_plan;
    $content['data'] = $dataArray;
}
if (!empty($current_plan)) {
    update_option('accessibility_plan', $current_plan);
}

$plugin_url = plugin_dir_url(__FILE__);

// Popup Logic Safely
if (
    $is_installation_popup_shown == 0 && 
    $is_plan_select_popup_shown == 0 && 
    !empty($member_plan) && 
    strpos(strtolower($member_plan), 'develop') !== false
) {
    require_once plugin_dir_path(__FILE__) . 'popups/installation-popup.php';
}

if (
    $is_plan_select_popup_shown == 0 && 
    !empty($current_plan) && 
    $is_installation_popup_shown == 1 && 
    $current_plan !== "free" && 
    !empty($member_plan) && 
    strpos(strtolower($member_plan), 'develop') !== false
) {
    require_once plugin_dir_path(__FILE__) . 'popups/thankyou-popup.php';
}

// Access notices (safe)
if ((string)$access_by_admin === '1') {
    echo "<p class='free-trial-note'>" . esc_html__('You have admin access', 'accessibility-assistant') . "</p>";
}

if (!empty($current_plan) && !empty($member_plan) && strpos(strtolower($member_plan), 'develop') !== false) {
    echo "<p class='free-trial-note'>" . esc_html__('You have member access', 'accessibility-assistant') . "</p>";
}

?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var loader = document.querySelector('.loader');
        const subscriptionState = {
            'P-35K01299U9683925CNCXQCWQ': false, // Startup Yearly 
            'P-6PH08230SW1221533NCXQFDI': false, // Growth Yearly 
            'P-8G832338VE3662532NCXQGPY': false, // Scale yearly
            'P-0435226135173445FNCXQH3Y': false, // Established yearly
            'P-9RN66465GC576060SNCXQBOQ': false, // Startup monthly
            'P-08J8713181620520JNCXQD6I': false, //  Growth monthly
            'P-0W37673755385335MNCXQFZQ': false, // Scale monthly
            'P-95K28443VH221700RNCXQHLI': false, //  Established monthly
        };

        // Common function to handle subscription approval
        function handleSubscriptionApproval(planId, subscriptionID) {
            if (subscriptionState[planId]) {
                console.log(`Subscription for plan ${planId} already processed.`);
                return Promise.resolve();
            }

            subscriptionState[planId] = true;

            return fetch(myScript.assistantUrl + '/v1/paypal/subscription-created', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        subscription_id: subscriptionID,
                        custom_id: '<?php echo esc_js($shopid); ?>'
                    })
                })
                .then(response => {
                    console.log('response create suscription' + response);
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status == 200) {
                        window.location.href = myScript.accessibilitywidget;
                    } else {
                        loader.style.display = 'none';
                        subscriptionState[planId] = false; // Reset on failure
                        alert('Failed to activate subscription. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    loader.style.display = 'none';
                    subscriptionState[planId] = false; // Reset on error
                    alert('An error occurred while activating the subscription.');
                });
        }

        // Initialize all PayPal buttons
        const plans = [
            'P-35K01299U9683925CNCXQCWQ', // Startup Yearly 
            'P-6PH08230SW1221533NCXQFDI', // Growth Yearly 
            'P-8G832338VE3662532NCXQGPY', // Scale yearly
            'P-0435226135173445FNCXQH3Y', // Established yearly
            'P-9RN66465GC576060SNCXQBOQ', // Startup monthly
            'P-08J8713181620520JNCXQD6I', //  Growth monthly
            'P-0W37673755385335MNCXQFZQ', // Scale monthly
            'P-95K28443VH221700RNCXQHLI', //  Established monthly
        ];

        plans.forEach(planId => {
            const selector = `#paypal-button-container-${planId}`;
            const container = document.querySelector(selector);

            // FIX: Skip if HTML container does not exist yet
            if (!container) {
                //console.warn("PayPal container not found, skipping:", selector);
                return;
            }

            paypal.Buttons({
                style: {
                    shape: 'rect',
                    color: 'gold',
                    layout: 'vertical',
                    label: 'subscribe'
                },
                onClick: function() {
                    loader.style.display = 'flex';
                },
                createSubscription: function(data, actions) {
                    return actions.subscription.create({
                        plan_id: planId,
                        custom_id: '<?php echo esc_js($shopid); ?>',
                    });
                },
                onApprove: function(data, actions) {
                    return handleSubscriptionApproval(planId, data.subscriptionID);
                }
            }).render(selector);
        });
    });
</script>

<?php
if (empty($current_plan)) {
    echo "<p class='no-plan-notice'>";
    _e('Unlock full functionality by upgrading to a paid plan', 'accessibility-assistant');
    echo "</p>";
}
?>
<div class="loader" style="display: none;">
</div>
<div class="cc-aa-user-admin cc-aa-user-admin-plan-settings ada-cc-price-plan ada-cc-price-sec">
    <?php
    $current_lang = get_option('my_plugin_selected_language', 'en_US');
    $languages = require plugin_dir_path(__FILE__) . 'language-options.php';
    ?>
    <div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between">
        <div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">
            <h2 class="cc-aa-user-admin-page-title"><?php esc_html_e('Plans', 'accessibility-assistant'); ?></h2>
        </div>
        <div class="cc-aa-user-admin-header-right">
            <a href="https://accessibilityassistant.com/wordpress-usage-guide/" class="cc-aa-user-admin-squer-button" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Usage Guide', 'accessibility-assistant'); ?></a>
            <div class="cc-aa-user-admin-language d-flex flex-wrap flex-item-center flex-content-end">
                <label for="plugin_language" class="cc-aa-user-admin-language-label font-semibold"><?php esc_html_e('Select Language', 'accessibility-assistant'); ?></label>
                <form method="post" id="language-switcher-form" class="language-switcher-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <select name="plugin_language" id="plugin_language" class="plugin_language">
                        <?php foreach ($languages as $code => $label) : ?>
                            <option value="<?php echo esc_attr($code); ?>" <?php selected($current_lang, $code); ?>>
                                <?php echo esc_html($label); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- price-plan-main-div -->
    <div class="ada-cc-priceplan-main cc-aa-user-admin-content">
        <div class="ada-cc-priceplan-inner">
            <div class="pricing-wrapper">

                <main class="main-section">
                    <div class="container">

                        <!-- Pricing table component -->
                        <div class="tab-menu-main">
                            <ul class="tabs cc-aa-user-admin-pricing-plan-tab">

                                <li class="tab-link current" data-tab="tab-1"><?php esc_html_e('Yearly', 'accessibility-assistant'); ?></li>
                                <li class="tab-link" data-tab="tab-2"><?php esc_html_e('Monthly', 'accessibility-assistant'); ?></li>
                            </ul>
                        </div>

                        <div id="tab-1" class="tab-content current">
                            <div class="pricing-grid cc-aa-user-admin-pricing-plan-cards">
                                <!-- Pricing tab 1 -->
                                <!--Free plan Start--->
                                <div class="pricing-tab custom-pricing <?php if ($current_plan == "free") {
                                                                            echo "plan-selected";
                                                                        } ?>">
                                    <div class="pricing-card cc-aa-user-admin-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Free</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('Try', 'accessibility-assistant'); ?> Accessibility Assistant <?php esc_html_e('for free and instantly boost accessibility', 'accessibility-assistant'); ?> </p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="essential-price" class="price-value">0.00</span>
                                            </div>


                                            <div class="paypal-btn-main">
                                                <?php

                                                if ($current_plan == 'free') { ?>
                                                    <!--Selected button Start--->
                                                    <button class="ada-cc-selected-btn-violate" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                    <!--Selected button End--->
                                                <?php } else { ?>
                                                    <!---local btn start-->
                                                    <button class="ada-cc-free-plan-btn ada-cc-selected-btn-violate" name="btnSelelct" type="submit" <?php if ($current_plan == "free") {
                                                                                                                                                            echo "disabled";
                                                                                                                                                        } ?>>Free</button>
                                                    <!---local btn end-->
                                                <?php }
                                                ?>
                                            </div>

                                            <!--Form popup Start-->
                                            <div class="ada-cc-free-plan-popup" style="display: none;">
                                                <div class="container">
                                                    <div class="ada-cc-close">
                                                        <!-- SVG stays the same -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 22 22" fill="none">
                                                            <g clip-path="url(#clip0_4312_737)">
                                                                <path d="M17 5L5 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M5 5L17 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_4312_737">
                                                                    <rect width="22" height="22" fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>
                                                    <div class="ada-cc-popup-header">
                                                        <h2 class="ada-cc-popup-title"><?php esc_html_e('Unlock insights and free access to our accessibility plugin by submitting your details below.', 'accessibility-assistant'); ?></h2>
                                                    </div>
                                                    <form class="ada-cc-form">
                                                        <div class="field-main">
                                                            <input type="text" class="ada-cc-name" placeholder="<?php _e('Your Name', 'accessibility-assistant'); ?>">
                                                            <span class="error-message"></span>
                                                        </div>
                                                        <div class="field-main">
                                                            <input type="email" class="ada-cc-email" placeholder="<?php _e('Your Email', 'accessibility-assistant'); ?>">
                                                            <span class="error-message"></span>
                                                        </div>
                                                        <div class="field-main phone">
                                                            <div class="ada-cc-phn-main">
                                                                <span class="plus-icon">+</span>
                                                                <input type="number" id="ada-cc-free-pincode" class="ada-cc-code" name="ada-cc-free-pincode" placeholder="" value="" readonly>
                                                                <!-- <span class="error-message"></span> -->
                                                            </div>
                                                            <div class="ada-cc-number-main">
                                                                <input type="text" class="ada-cc-number" placeholder="<?php _e('Your Mobile Number', 'accessibility-assistant'); ?>">
                                                                <span class="error-message"></span>
                                                            </div>
                                                        </div>
                                                        <div class="field-main">
                                                            <input type="text" class="ada-cc-website" placeholder="<?php _e('Your Website URL', 'accessibility-assistant'); ?>">
                                                            <span class="free-plan-siteurl-note" style="font-weight:600; font-size: 12px;"><?php esc_html_e('The free widget is only available for use on the specific website URL you provided.', 'accessibility-assistant'); ?></span>
                                                            <span class="error-message"></span>
                                                        </div>
                                                        <div class="submit-btn">
                                                            <button type="submit" class="button"><?php esc_html_e('Submit', 'accessibility-assistant'); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!--Form popup End-->

                                            <!--OTP popup Start-->
                                            <div class="ada-cc-otp-popup" style="display: none;">
                                                <div class="container">
                                                    <div class="ada-cc-otp-close">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 22 22" fill="none">
                                                            <g clip-path="url(#clip0_4312_737)">
                                                                <path d="M17 5L5 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M5 5L17 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_4312_737">
                                                                    <rect width="22" height="22" fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>

                                                    <div class="ada-cc-otp-header">
                                                        <h2 class="ada-cc-otp-title"><?php esc_html_e('Verify your email', 'accessibility-assistant'); ?></h2>
                                                        <p class="ada-cc-otp-subtitle"><?php esc_html_e('Enter the 6-digit OTP sent to your email address.', 'accessibility-assistant'); ?></p>
                                                    </div>

                                                    <form class="ada-cc-otp-form">
                                                        <div class="field-main">
                                                            <input
                                                                type="text"
                                                                class="otp-input"
                                                                placeholder="<?php _e('Enter OTP', 'accessibility-assistant'); ?>"
                                                                maxlength="6"
                                                                inputmode="numeric"
                                                                pattern="\d*">
                                                            <span class="error-message"></span>
                                                        </div>

                                                        <div class="submit-btn">
                                                            <button type="submit" class="button"><?php esc_html_e('Verify', 'accessibility-assistant'); ?></button>
                                                        </div>

                                                        <div class="ada-cc-otp-footer">
                                                            <?php esc_html_e("Didn't receive the code?", 'accessibility-assistant'); ?> <button type="button" class="resend-button"><?php esc_html_e('Resend OTP', 'accessibility-assistant'); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!--OTP popup End-->

                                            <!--already Exist popup Start-->
                                            <div class="ada-cc-exists-popup" style="display: none;">
                                                <div class="container">
                                                    <div class="ada-cc-exists-close">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 22 22" fill="none">
                                                            <g clip-path="url(#clip0_4312_737)">
                                                                <path d="M17 5L5 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M5 5L17 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_4312_737">
                                                                    <rect width="22" height="22" fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>

                                                    <div class="ada-cc-exists-content">
                                                        <h2 class="exists-title"><?php esc_html_e('Already Registered', 'accessibility-assistant'); ?></h2>
                                                        <p class="exists-message"><?php esc_html_e('The site url you entered is already registered.', 'accessibility-assistant'); ?></p>
                                                        <form class="ada-cc-otp-form exist-otp-form">
                                                            <div class="field-main">
                                                                <input
                                                                    type="text"
                                                                    class="otp-input"
                                                                    placeholder="<?php _e('Enter OTP', 'accessibility-assistant'); ?>"
                                                                    maxlength="6"
                                                                    inputmode="numeric"
                                                                    pattern="\d*">
                                                                <span class="error-message"></span>
                                                            </div>

                                                            <div class="submit-btn">
                                                                <button type="submit" class="button"><?php esc_html_e('Verify', 'accessibility-assistant'); ?></button>
                                                            </div>

                                                            <div class="ada-cc-otp-footer">
                                                                <?php esc_html_e("Didn't receive the code?", 'accessibility-assistant'); ?> <button type="button" class="resend-button"> <?php esc_html_e("Resend OTP", 'accessibility-assistant'); ?></button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>

                                            <!--already Exist popup End-->
                                        </div>

                                        <ul class="features-list cc-aa-user-admin-plan-features">
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Access to all core accessibility tools included in the widget', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Enable or disable the widget as needed', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Standard support via email.', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>

                                    </div>
                                </div>
                                <!--Free plan End-->

                                <!-- Pricing tab 2 -->
                                <div class="pricing-tab custom-pricing">
                                    <div class="pricing-card cc-aa-user-admin-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Growth</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('7 days Free Trial', 'accessibility-assistant'); ?></p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="essential-price" class="price-value">5.92</span>
                                                <span class="price-duration">/<?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                                            </div>
                                            <div class="paypal-btn-main">
                                                <?php
                                                if ($access_by_admin != '1') {
                                                    if ($current_plan == 'pro' &&  $has_yearly == '1') { ?>
                                                        <!--Selected button Start--->
                                                        <button class="ada-cc-selected-btn-violate" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                        <!--Selected button End--->
                                                    <?php } else { ?>

                                                        <!---local btn start-->
                                                        <!-- <div id="paypal-button-container-P-40H37018121182143NA3J2EQ"></div> -->
                                                        <div id="paypal-button-container-P-6PH08230SW1221533NCXQFDI"></div>
                                                        <!---local btn end-->
                                                <?php }
                                                } ?>
                                            </div>
                                            <div class="save-price-text cc-aa-user-admin-plan-price-meta">
                                                <?php
                                                echo '<p>' . sprintf(__('Save', 'accessibility-assistant')) . '<b> $12.89</b> ' . sprintf(__('vs Monthly!', 'accessibility-assistant')) . '</p>';
                                                echo '<p><b>$70.99</b> / ' . sprintf(__('Year', 'accessibility-assistant')) . '</p>';
                                                ?>
                                            </div>
                                        </div>

                                        <ul class="features-list cc-aa-user-admin-plan-features">

                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Access to all core accessibility tools included in the widget', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <strong><?php esc_html_e('Unlimited impressions and unrestricted widget visibility', 'accessibility-assistant'); ?></strong>
                                            </li>

                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Extended widget customization options including layout and branding', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Option to display accessibility widget link in website footer', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Enable readable fonts, reading mask, and title highlighting', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Text enhancer for clarity, image alt tooltips, and option to stop animations', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Customize the widget color scheme to match your brand identity', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <!-- Pricing tab 3-->
                                <div class="pricing-tab">
                                    <div class="pricing-card popular cc-aa-user-admin-plan-card cc-aa-user-admin-highlited-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Scale</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('7 days Free Trial', 'accessibility-assistant'); ?></p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="perform-price" class="price-value">8.00</span>
                                                <span class="price-duration">/<?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                                            </div>
                                            <div class="paypal-btn-main">
                                                <?php
                                                if ($access_by_admin != '1') {
                                                    if ($current_plan == 'premium' &&  $has_yearly == '1') { ?>
                                                        <!--Selected button Start--->
                                                        <button class="ada-cc-selected-btn-white" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                        <!--Selected button End--->
                                                    <?php } else { ?>

                                                        <!--local button start--->

                                                        <div id="paypal-button-container-P-8G832338VE3662532NCXQGPY"></div>
                                                        <!--local button end--->
                                                <?php }
                                                }
                                                ?>
                                            </div>
                                            <div class="save-price-text cc-aa-user-admin-plan-price-meta">
                                                <?php
                                                echo '<p>' . sprintf(__('Save', 'accessibility-assistant')) . '<b> $23.89</b> ' . sprintf(__('vs Monthly!', 'accessibility-assistant')) . '</p>';
                                                echo '<p><b>$95.99</b> / ' . sprintf(__('Year', 'accessibility-assistant')) . '</p>';
                                                ?>
                                            </div>
                                        </div>

                                        <ul class="features-list features-list-white cc-aa-user-admin-plan-features">
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php echo sprintf(esc_html__('Includes all features from the %s Plan', 'accessibility-assistant'), 'Growth'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <strong><?php esc_html_e('Unlimited impressions and unrestricted widget visibility', 'accessibility-assistant'); ?></strong>
                                            </li>

                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Fully customizable widget with advanced control options', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Supports 100+ languages with automatic translation', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Text-to-speech, voice navigation, and talk & type input', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Enable or disable media elements like audio, video, and GIFs', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Personalized accessibility profiles for user-specific needs', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Priority chat support during business hours', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>

                                    </div>
                                </div>

                                <!-- Pricing tab 4 -->
                                <div class="pricing-tab custom-pricing">
                                    <div class="pricing-card cc-aa-user-admin-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Established</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('7 days Free Trial', 'accessibility-assistant'); ?></p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="essential-price" class="price-value">15.00</span>
                                                <span class="price-duration">/<?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                                            </div>
                                            <div class="paypal-btn-main">
                                                <?php
                                                if ($access_by_admin != '1') {
                                                    if ($current_plan == 'established' &&  $has_yearly == '1') { ?>
                                                        <!--Selected button Start--->
                                                        <button class="ada-cc-selected-btn-violate" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                        <!--Selected button End--->
                                                    <?php } else {
                                                    ?>
                                                        <!--local start-->
                                                        <!-- <div id="paypal-button-container-P-0UE7287352961234KNA3J4WY"></div> -->
                                                        <div id="paypal-button-container-P-0435226135173445FNCXQH3Y"></div>
                                                        <!--local end-->
                                                <?php }
                                                }
                                                ?>
                                            </div>
                                            <div class="save-price-text cc-aa-user-admin-plan-price-meta">
                                                <?php
                                                echo '<p>' . sprintf(__('Save', 'accessibility-assistant')) . '<b> $35.89</b> ' . sprintf(__('vs Monthly!', 'accessibility-assistant')) . '</p>';
                                                echo '<p><b>$179.99</b> / ' . sprintf(__('Year', 'accessibility-assistant')) . '</p>';

                                                ?>
                                            </div>
                                        </div>

                                        <ul class="features-list cc-aa-user-admin-plan-features">
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php echo sprintf(esc_html__('Includes all features from the %s Plan', 'accessibility-assistant'), 'Scale'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <strong><?php esc_html_e('Unlimited impressions and unrestricted widget visibility', 'accessibility-assistant'); ?></strong>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Customize the widget launch icon and apply your own branding', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Remove default widget branding for a fully white-labeled experience', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Add a custom accessibility statement or external statement link', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Prioritize and sort languages based on your customer base', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Use language variables for seamless multilingual store integration', 'accessibility-assistant'); ?>
                                            </li>

                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Dedicated account manager for priority onboarding and support', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div id="tab-2" class="tab-content">
                            <div class="pricing-grid cc-aa-user-admin-pricing-plan-cards">

                                <!--Free plan Start--->
                                <div class="pricing-tab custom-pricing <?php if ($current_plan == "free") {
                                                                            echo "plan-selected";
                                                                        } ?>">
                                    <div class="pricing-card cc-aa-user-admin-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Free</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('Try', 'accessibility-assistant'); ?> Accessibility Assistant <?php esc_html_e('for free and instantly boost accessibility', 'accessibility-assistant'); ?> </p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="essential-price" class="price-value">0.00</span>
                                            </div>

                                            <div class="paypal-btn-main">
                                                <?php

                                                if ($current_plan == 'free') { ?>
                                                    <!--Selected button Start--->
                                                    <button class="ada-cc-selected-btn-violate" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                    <!--Selected button End--->
                                                <?php } else { ?>
                                                    <!---local btn start-->
                                                    <button class="ada-cc-free-plan-btn ada-cc-selected-btn-violate" name="btnSelelct" type="submit" <?php if ($current_plan == "free") {
                                                                                                                                                            echo "disabled";
                                                                                                                                                        } ?>>Free</button>
                                                    <!---local btn end-->
                                                <?php }
                                                ?>
                                            </div>

                                            <!--Form popup Start-->
                                            <div class="ada-cc-free-plan-popup" style="display: none;">
                                                <div class="container">
                                                    <div class="ada-cc-close">
                                                        <!-- SVG stays the same -->
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 22 22" fill="none">
                                                            <g clip-path="url(#clip0_4312_737)">
                                                                <path d="M17 5L5 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M5 5L17 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_4312_737">
                                                                    <rect width="22" height="22" fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>
                                                    <div class="ada-cc-popup-header">
                                                        <h2 class="ada-cc-popup-title"><?php esc_html_e('Unlock insights and free access to our accessibility plugin by submitting your details below.', 'accessibility-assistant'); ?></h2>
                                                    </div>
                                                    <form class="ada-cc-form">
                                                        <div class="field-main">
                                                            <input type="text" class="ada-cc-name" placeholder="<?php _e('Your Name', 'accessibility-assistant'); ?>">
                                                            <span class="error-message"></span>
                                                        </div>
                                                        <div class="field-main">
                                                            <input type="email" class="ada-cc-email" placeholder="<?php _e('Your Email', 'accessibility-assistant'); ?>">
                                                            <span class="error-message"></span>
                                                        </div>
                                                        <div class="field-main phone">
                                                            <div class="ada-cc-phn-main">
                                                                <span class="plus-icon">+</span>
                                                                <input type="number" id="ada-cc-free-pincode" class="ada-cc-code" name="ada-cc-free-pincode" placeholder="" value="" readonly>
                                                                <!-- <span class="error-message"></span> -->
                                                            </div>
                                                            <div class="ada-cc-number-main">
                                                                <input type="text" class="ada-cc-number" placeholder="<?php _e('Your Mobile Number', 'accessibility-assistant'); ?>">
                                                                <span class="error-message"></span>
                                                            </div>
                                                        </div>
                                                        <div class="field-main">
                                                            <input type="text" class="ada-cc-website" placeholder="<?php _e('Your Website URL', 'accessibility-assistant'); ?>">
                                                            <span class="free-plan-siteurl-note" style="font-weight:600; font-size: 12px;"><?php esc_html_e('The free widget is only available for use on the specific website URL you provided.', 'accessibility-assistant'); ?></span>
                                                            <span class="error-message"></span>
                                                        </div>
                                                        <div class="submit-btn">
                                                            <button type="submit" class="button"><?php esc_html_e('Submit', 'accessibility-assistant'); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!--Form popup End-->

                                            <!--OTP popup Start-->
                                            <div class="ada-cc-otp-popup" style="display: none;">
                                                <div class="container">
                                                    <div class="ada-cc-otp-close">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 22 22" fill="none">
                                                            <g clip-path="url(#clip0_4312_737)">
                                                                <path d="M17 5L5 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M5 5L17 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_4312_737">
                                                                    <rect width="22" height="22" fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>

                                                    <div class="ada-cc-otp-header">
                                                        <h2 class="ada-cc-otp-title"><?php esc_html_e('Verify your email', 'accessibility-assistant'); ?></h2>
                                                        <p class="ada-cc-otp-subtitle"><?php esc_html_e('Enter the 6-digit OTP sent to your email address.', 'accessibility-assistant'); ?></p>
                                                    </div>

                                                    <form class="ada-cc-otp-form">
                                                        <div class="field-main">
                                                            <input
                                                                type="text"
                                                                class="otp-input"
                                                                placeholder="<?php _e('Enter OTP', 'accessibility-assistant'); ?>"
                                                                maxlength="6"
                                                                inputmode="numeric"
                                                                pattern="\d*">
                                                            <span class="error-message"></span>
                                                        </div>

                                                        <div class="submit-btn">
                                                            <button type="submit" class="button"><?php esc_html_e('Verify', 'accessibility-assistant'); ?></button>
                                                        </div>

                                                        <div class="ada-cc-otp-footer">
                                                            <?php esc_html_e("Didn't receive the code?", 'accessibility-assistant'); ?> <button type="button" class="resend-button"><?php esc_html_e('Resend OTP', 'accessibility-assistant'); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <!--OTP popup End-->

                                            <!--already Exist popup Start-->
                                            <div class="ada-cc-exists-popup" style="display: none;">
                                                <div class="container">
                                                    <div class="ada-cc-exists-close">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 22 22" fill="none">
                                                            <g clip-path="url(#clip0_4312_737)">
                                                                <path d="M17 5L5 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                                <path d="M5 5L17 17" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            </g>
                                                            <defs>
                                                                <clipPath id="clip0_4312_737">
                                                                    <rect width="22" height="22" fill="white"></rect>
                                                                </clipPath>
                                                            </defs>
                                                        </svg>
                                                    </div>

                                                    <div class="ada-cc-exists-content">
                                                        <h2 class="exists-title"><?php esc_html_e('Already Registered', 'accessibility-assistant'); ?></h2>
                                                        <p class="exists-message"><?php esc_html_e('The site url you entered is already registered.', 'accessibility-assistant'); ?></p>
                                                        <form class="ada-cc-otp-form exist-otp-form">
                                                            <div class="field-main">
                                                                <input
                                                                    type="text"
                                                                    class="otp-input"
                                                                    placeholder="<?php _e('Enter OTP', 'accessibility-assistant'); ?>"
                                                                    maxlength="6"
                                                                    inputmode="numeric"
                                                                    pattern="\d*">
                                                                <span class="error-message"></span>
                                                            </div>

                                                            <div class="submit-btn">
                                                                <button type="submit" class="button"><?php esc_html_e('Verify', 'accessibility-assistant'); ?></button>
                                                            </div>

                                                            <div class="ada-cc-otp-footer">
                                                                <?php esc_html_e("Didn't receive the code?", 'accessibility-assistant'); ?> <button type="button" class="resend-button"> <?php esc_html_e("Resend OTP", 'accessibility-assistant'); ?></button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>

                                            <!--already Exist popup End-->
                                        </div>

                                        <ul class="features-list cc-aa-user-admin-plan-features">
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Access to all core accessibility tools included in the widget', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Enable or disable the widget as needed', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Standard support via email.', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>

                                    </div>
                                </div>
                                <!--Free plan End-->

                                <!-- Pricing tab 2 -->
                                <div class="pricing-tab custom-pricing">
                                    <div class="pricing-card cc-aa-user-admin-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Growth</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('7 days Free Trial', 'accessibility-assistant'); ?></p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="essential-price" class="price-value">6.99</span>
                                                <span class="price-duration">/<?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                                            </div>
                                            <div class="paypal-btn-main">
                                                <?php
                                                if ($access_by_admin != '1') {
                                                    if ($current_plan == 'pro' &&  $has_yearly == '0') { ?>
                                                        <!--Selected button Start--->
                                                        <button class="ada-cc-selected-btn-violate" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                        <!--Selected button End--->
                                                    <?php } else { ?>

                                                        <!---local btn start-->
                                                        <!-- <div id="paypal-button-container-P-40H37018121182143NA3J2EQ"></div> -->
                                                        <div id="paypal-button-container-P-08J8713181620520JNCXQD6I"></div>
                                                        <!---local btn end-->
                                                <?php }
                                                } ?>
                                            </div>
                                        </div>

                                        <ul class="features-list cc-aa-user-admin-plan-features">
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Access to all core accessibility tools included in the widget', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <strong><?php esc_html_e('Unlimited impressions and unrestricted widget visibility', 'accessibility-assistant'); ?></strong>
                                            </li>

                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Extended widget customization options including layout and branding', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Option to display accessibility widget link in website footer', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Enable readable fonts, reading mask, and title highlighting', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Text enhancer for clarity, image alt tooltips, and option to stop animations', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Customize the widget color scheme to match your brand identity', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <!-- Pricing tab 3-->
                                <div class="pricing-tab">
                                    <div class="pricing-card popular cc-aa-user-admin-plan-card cc-aa-user-admin-highlited-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Scale</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('7 days Free Trial', 'accessibility-assistant'); ?></p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="perform-price" class="price-value">9.99</span>
                                                <span class="price-duration">/<?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                                            </div>

                                            <div class="paypal-btn-main">
                                                <?php
                                                if ($access_by_admin != '1') {
                                                    if ($current_plan == 'premium' &&  $has_yearly == '0') { ?>
                                                        <!--Selected button Start--->
                                                        <button class="ada-cc-selected-btn-white" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                        <!--Selected button End--->
                                                    <?php } else { ?>

                                                        <!--local button start--->

                                                        <div id="paypal-button-container-P-0W37673755385335MNCXQFZQ"></div>
                                                        <!--local button end--->
                                                <?php }
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <ul class="features-list features-list-white cc-aa-user-admin-plan-features">
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php echo sprintf(esc_html__('Includes all features from the %s Plan', 'accessibility-assistant'), 'Growth'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <strong><?php esc_html_e('Unlimited impressions and unrestricted widget visibility', 'accessibility-assistant'); ?></strong>
                                            </li>

                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Fully customizable widget with advanced control options', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Supports 100+ languages with automatic translation', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Text-to-speech, voice navigation, and talk & type input', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Enable or disable media elements like audio, video, and GIFs', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Personalized accessibility profiles for user-specific needs', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><img src="<?php echo esc_url( $this->get_admin_image_url("check-circle.png") ); ?>" alt="icon">
                                                <?php esc_html_e('Priority chat support during business hours', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>

                                    </div>
                                </div>

                                <!-- Pricing tab 4 -->
                                <div class="pricing-tab custom-pricing">
                                    <div class="pricing-card cc-aa-user-admin-plan-card">
                                        <div class="card-header-sec">
                                            <div class="price-heading-main">
                                                <p class="text cc-aa-user-admin-plan-name">Established</p>
                                                <p class="dm-sans cc-aa-user-admin-plan-trial-info"><?php esc_html_e('7 days Free Trial', 'accessibility-assistant'); ?></p>
                                            </div>

                                            <div class="price cc-aa-user-admin-plan-price">
                                                <span class="currency">$</span>
                                                <span id="essential-price" class="price-value">19.99</span>
                                                <span class="price-duration">/<?php esc_html_e('Monthly', 'accessibility-assistant'); ?></span>
                                            </div>
                                            <div class="paypal-btn-main">
                                                <?php
                                                if ($access_by_admin != '1') {
                                                    if ($current_plan == 'established' &&  $has_yearly == '0') { ?>
                                                        <!--Selected button Start--->
                                                        <button class="ada-cc-selected-btn-violate" name="btnSelelct" type="submit" disabled><?php _e('Your Current Plan', 'accessibility-assistant'); ?></button>
                                                        <!--Selected button End--->
                                                    <?php } else {
                                                    ?>
                                                        <!--local start-->
                                                        <!-- <div id="paypal-button-container-P-0UE7287352961234KNA3J4WY"></div> -->
                                                        <div id="paypal-button-container-P-95K28443VH221700RNCXQHLI"></div>
                                                        <!--local end-->
                                                <?php }
                                                }
                                                ?>
                                            </div>
                                        </div>

                                        <ul class="features-list cc-aa-user-admin-plan-features">
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php echo sprintf(esc_html__('Includes all features from the %s Plan', 'accessibility-assistant'), 'Scale'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <strong><?php esc_html_e('Unlimited impressions and unrestricted widget visibility', 'accessibility-assistant'); ?></strong>
                                            </li>

                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Customize the widget launch icon and apply your own branding', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Remove default widget branding for a fully white-labeled experience', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Add a custom accessibility statement or external statement link', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Prioritize and sort languages based on your customer base', 'accessibility-assistant'); ?>
                                            </li>
                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Use language variables for seamless multilingual store integration', 'accessibility-assistant'); ?>
                                            </li>

                                            <li><span class="icon">
                                                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10.5C0 4.70101 4.70101 0 10.5 0C16.299 0 21 4.70101 21 10.5C21 16.299 16.299 21 10.5 21C4.70101 21 0 16.299 0 10.5ZM14.2127 9.21969C14.5055 8.9268 14.5055 8.45192 14.2127 8.15903C13.9198 7.86614 13.4449 7.86614 13.152 8.15903L9.43968 11.8713L7.84869 10.2804C7.5558 9.98746 7.08092 9.98746 6.78803 10.2804C6.49514 10.5732 6.49514 11.0481 6.78803 11.341L8.90935 13.4623C9.20224 13.7552 9.67712 13.7552 9.97001 13.4623L14.2127 9.21969Z" fill="currentcolor"></path>
                                                </svg>
                                            </span>
                                                <?php esc_html_e('Dedicated account manager for priority onboarding and support', 'accessibility-assistant'); ?>
                                            </li>

                                        </ul>

                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </main>

            </div>


        </div>
        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-plan-helpbar">
            <div class="cc-aa-user-admin-plan-helpbar-content d-flex flex-wrap flex-content-space-between flex-item-center">
                <div class="cc-aa-user-admin-plan-helpbar-text">
                    <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Not Sure Which Plan Fits Best?', 'accessibility-assistant'); ?></h4>
                    <p class="cc-aa-user-admin-card-text"><?php esc_html_e('Our team can help you choose the right plan based on your store size, accessibility goals, and support needs.', 'accessibility-assistant'); ?></p>
                </div>
                <div class="cc-aa-user-admin-plan-helpbar-actions d-flex flex-wrap flex-item-center">
                    <a href="https://accessibilityassistant.com/contact-us/" target="_blank" rel="noopener noreferrer" class="cc-aa-user-admin-button cc-aa-user-admin-gray-button"><?php esc_html_e('Schedule a Call', 'accessibility-assistant'); ?></a>
                    <a href="javascript:void(0)" class="cc-aa-user-admin-button cc-aa-user-admin-primary-color-button open-tawk-chat"><?php esc_html_e('Chat With Us', 'accessibility-assistant'); ?></a>
                </div>
            </div>
        </div>
        <!--Testimonial Start--->
        <div class="slidertestimonial cc-aa-user-admin-testimonials">
            <div class="testimonial-slider swiper">
                <div class="swiper-wrapper cc-aa-user-admin-testimonial-slider">
                    <div class="swiper-slide">
                        <div class="testimonial-box cc-aa-user-admin-testimonial-card">
                            <div class="cc-aa-user-admin-testimonial-card-header d-flex flex-item-center">
                                <div class="cc-aa-user-admin-testimonial-profile-img">
                                    <img src="<?php echo esc_url($this->get_admin_image_url("testimonial-icon.webp")); ?>" alt="testimonial profile">
                                </div>
                                <div class="cc-aa-user-admin-testimonial-profile-info">
                                    <h3 class="cc-aa-user-admin-testimonial-name">responsedigital</h3>
                                    <span class="cc-aa-user-admin-testimonial-country large-text">United States</span>
                                    <div class="cc-aa-user-admin-testimonial-stars" role="img" aria-label="<?php esc_attr_e('5 out of 5 stars', 'accessibility-assistant'); ?>">
                                        <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                    </div>
                                </div>
                            </div>
                            <p class="large-text">"I have never had such a responsive experience with a plug-in developer company. Within minutes of my query, the support team at CartCoders made it a priority to help me. And it turned out that they found a problem with my website which caused the conflict, that they immediately corrected."</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="testimonial-box cc-aa-user-admin-testimonial-card">
                            <div class="cc-aa-user-admin-testimonial-card-header d-flex flex-item-center">
                                <div class="cc-aa-user-admin-testimonial-profile-img">
                                    <img src="<?php echo esc_url($this->get_admin_image_url("testimonial-icon.webp")); ?>" alt="testimonial profile">
                                </div>
                                <div class="cc-aa-user-admin-testimonial-profile-info">
                                    <h3 class="cc-aa-user-admin-testimonial-name">cadlh75</h3>
                                    <span class="cc-aa-user-admin-testimonial-country large-text">United States</span>
                                    <div class="cc-aa-user-admin-testimonial-stars" role="img" aria-label="<?php esc_attr_e('5 out of 5 stars', 'accessibility-assistant'); ?>">
                                        <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                    </div>
                                </div>
                            </div>
                            <p class="large-text">"I would like to thank the entire Accessibility Assistant support team for their professionalism and exemplary responsiveness. As soon as I encountered a problem activating the premium features of my subscription, their team handled my request seriously and efficiently..."</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="testimonial-box cc-aa-user-admin-testimonial-card">
                            <div class="cc-aa-user-admin-testimonial-card-header d-flex flex-item-center">
                                <div class="cc-aa-user-admin-testimonial-profile-img">
                                    <img src="<?php echo esc_url($this->get_admin_image_url("testimonial-icon.webp")); ?>" alt="testimonial profile">
                                </div>
                                <div class="cc-aa-user-admin-testimonial-profile-info">
                                    <h3 class="cc-aa-user-admin-testimonial-name">lethert</h3>
                                    <span class="cc-aa-user-admin-testimonial-country large-text">United States</span>
                                    <div class="cc-aa-user-admin-testimonial-stars" role="img" aria-label="<?php esc_attr_e('5 out of 5 stars', 'accessibility-assistant'); ?>">
                                        <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                    </div>
                                </div>
                            </div>
                            <p class="large-text">"I think, a great plugin. I tested many plugins, I think that's the best. But can you please change 2 small things: – Icon replaceable – Header-Text translatable."</p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="testimonial-box cc-aa-user-admin-testimonial-card">
                            <div class="cc-aa-user-admin-testimonial-card-header d-flex flex-item-center">
                                <div class="cc-aa-user-admin-testimonial-profile-img">
                                    <img src="<?php echo esc_url($this->get_admin_image_url("testimonial-icon.webp")); ?>" alt="testimonial profile">
                                </div>
                                <div class="cc-aa-user-admin-testimonial-profile-info">
                                    <h3 class="cc-aa-user-admin-testimonial-name">davidgalleguillos</h3>
                                    <span class="cc-aa-user-admin-testimonial-country large-text">United States</span>
                                    <div class="cc-aa-user-admin-testimonial-stars" role="img" aria-label="<?php esc_attr_e('5 out of 5 stars', 'accessibility-assistant'); ?>">
                                        <span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span><span aria-hidden="true">★</span>
                                    </div>
                                </div>
                            </div>
                            <p class="large-text">"This plugin works very well. It fulfills its objective very quickly. It integrates very well and is very easy to use. It is stable and does not cause errors..."</p>
                        </div>
                    </div>
                </div>

                <!-- Custom Pagination -->
                <div class="swiper-custom-pagination">
                    <div class="custom-prev custom-arrow">
                        <img src="<?php echo esc_url($this->get_admin_image_url("leftarrow.svg")); ?>" alt="Previous">
                    </div>
                    <div class="page-count">
                        <span class="current">01</span>
                        <span class="divider">/</span>
                        <span class="total">04</span>
                    </div>
                    <div class="custom-next custom-arrow">
                        <img src="<?php echo esc_url($this->get_admin_image_url("leftarrow.svg")); ?>" alt="Next" class="rotate-180">
                    </div>
                </div>
            </div>
        </div>
        <!--Testimonial End--->

        <div class="cc-aa-user-admin-card-background cc-aa-user-admin-faqs">
            <div class="cc-aa-user-admin-card-header d-flex flex-wrap flex-item-center flex-content-space-between">
                <div class="cc-aa-user-admin-card-title-subtext">
                    <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('FAQs', 'accessibility-assistant'); ?></h4>
                    <p class="cc-aa-user-admin-card-text"><?php esc_html_e('Access quick and detailed answers across all categories, helping you understand your accessibility tools without confusion.', 'accessibility-assistant'); ?></p>
                </div>
            </div>

            <div class="cc-aa-user-admin-faqs-main active">
                <div class="cc-aa-user-admin-faq-question">
                    <h5><?php esc_html_e('Real Customer Questions', 'accessibility-assistant'); ?></h5>
                    <img src="<?php echo esc_url($this->get_admin_image_url("faq-arrow.webp")); ?>" alt="arrow" width="16" height="9" class="cc-aa-user-admin-faq-arrow">
                </div>
                <div class="cc-aa-user-admin-faq-ans">
                    <hr>
                    <h6><?php esc_html_e('What does this plugin help with?', 'accessibility-assistant'); ?></h6>
                    <p><?php esc_html_e('It helps store owners offer a more accessible browsing experience with controls for text, contrast, navigation, media, and language support.', 'accessibility-assistant'); ?></p>
                </div>
            </div>

            <div class="cc-aa-user-admin-faqs-main">
                <div class="cc-aa-user-admin-faq-question">
                    <h5><?php esc_html_e('Platform & Integration', 'accessibility-assistant'); ?></h5>
                    <img src="<?php echo esc_url($this->get_admin_image_url("faq-arrow.webp")); ?>" alt="arrow" width="16" height="9" class="cc-aa-user-admin-faq-arrow">
                </div>
                <div class="cc-aa-user-admin-faq-ans">
                    <hr>
                    <h6><?php esc_html_e('Can I use this with multilingual stores?', 'accessibility-assistant'); ?></h6>
                    <p><?php esc_html_e('Yes. Higher plans support broad language coverage, language controls, and easier multilingual storefront accessibility.', 'accessibility-assistant'); ?></p>
                </div>
            </div>

            <div class="cc-aa-user-admin-faqs-main">
                <div class="cc-aa-user-admin-faq-question">
                    <h5><?php esc_html_e('Features & Functionality', 'accessibility-assistant'); ?></h5>
                    <img src="<?php echo esc_url($this->get_admin_image_url("faq-arrow.webp")); ?>" alt="arrow" width="16" height="9" class="cc-aa-user-admin-faq-arrow">
                </div>
                <div class="cc-aa-user-admin-faq-ans">
                    <hr>
                    <h6><?php esc_html_e('Are plans feature-gated?', 'accessibility-assistant'); ?></h6>
                    <p><?php esc_html_e('Yes. Each plan unlocks additional controls and customization. Your current plan determines what appears as enabled in admin pages.', 'accessibility-assistant'); ?></p>
                </div>
            </div>

            <div class="cc-aa-user-admin-faqs-main">
                <div class="cc-aa-user-admin-faq-question">
                    <h5><?php esc_html_e('Support & Partnership', 'accessibility-assistant'); ?></h5>
                    <img src="<?php echo esc_url($this->get_admin_image_url("faq-arrow.webp")); ?>" alt="arrow" width="16" height="9" class="cc-aa-user-admin-faq-arrow">
                </div>
                <div class="cc-aa-user-admin-faq-ans">
                    <hr>
                    <h6><?php esc_html_e('How do I get help if I face issues?', 'accessibility-assistant'); ?></h6>
                    <p><?php esc_html_e('You can reach the support team through the contact link in the footer. Paid plans include stronger support options based on tier.', 'accessibility-assistant'); ?></p>
                </div>
            </div>
        </div>
    </div>
    <!-- contactus-footer-line -->

    <!--cancel plan section start-->
    <?php if ((strpos(strtolower($member_plan), 'develop') !== true)) { ?>
        <div class="ada-cc-price-plan cancel-sub-sec-main cc-aa-user-admin-plan-cancel" <?php if ($current_plan === 'free') echo 'style="display:none;"'; ?>>
            <div class="cancel-sub-sec cc-aa-user-admin-plan-cancel-inner">
                <p class="cancel-plan-note cc-aa-user-admin-plan-cancel-note">
                    <strong><?php _e('Note:', 'accessibility-assistant'); ?></strong>
                    <?php _e('To discontinue using this plugin, please cancel your active subscription by clicking the button below.', 'accessibility-assistant'); ?>
                </p>
                <button class="cancel-plan-btn cc-aa-user-admin-plan-cancel-btn" <?php if ($current_plan == '') {
                                                    echo 'disabled';
                                                } ?>><?php _e('Cancel Plan', 'accessibility-assistant'); ?></button>
            </div>
        </div>
    <?php } ?>
    <!--cancel plan section end-->


    <div class="cc-aa-user-admin-footer font-medium large-text">
        <p class="cc-aa-user-admin-footer-text">
            <?php
            /* translators: 1: Opening anchor tag, 2: Closing anchor tag */
            echo sprintf(
                __('Have questions or need assistance? %1$sContact us%2$s', 'accessibility-assistant'),
                '<a href="https://accessibilityassistant.com/report-a-problem/" target="_blank">',
                '</a>'
            );
            ?>
        </p>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const faqItems = document.querySelectorAll('.cc-aa-user-admin-plan-settings .cc-aa-user-admin-faqs-main');
        if (!faqItems.length) {
            return;
        }

        const hasInitialActive = Array.from(faqItems).some(function(item) {
            return item.classList.contains('active');
        });
        if (!hasInitialActive) {
            faqItems[0].classList.add('active');
        }

        faqItems.forEach(function(item) {
            const question = item.querySelector('.cc-aa-user-admin-faq-question');
            if (!question) {
                return;
            }

            question.addEventListener('click', function() {
                const isAlreadyActive = item.classList.contains('active');
                faqItems.forEach(function(other) {
                    other.classList.remove('active');
                });

                if (!isAlreadyActive) {
                    item.classList.add('active');
                }
            });
        });
    });
</script>



