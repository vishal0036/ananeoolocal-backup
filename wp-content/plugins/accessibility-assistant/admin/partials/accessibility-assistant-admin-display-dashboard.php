<?php
if (!defined('ABSPATH')) {
    exit;
}

$shopid = sanitize_text_field(get_option('accessibility_shopid'));
$data = ['shopid' => $shopid];

$content = $this->api->call('/NewGetShopData', $data, 'get');
$content = is_array($content) ? $content : [];
$data_array = (isset($content['data']) && is_array($content['data'])) ? $content['data'] : [];

$primary_id = $data_array['id'] ?? null;
$current_plan = sanitize_text_field((string) ($data_array['plan'] ?? ''));
$member_plan = sanitize_text_field((string) ($data_array['plan_display_name'] ?? ''));
$access_by_admin = (int) ($data_array['access_by_admin'] ?? 0);
$is_installation_popup_shown = (int) ($data_array['is_installation_popup_shown'] ?? 0);
$is_plan_select_popup_shown = (int) ($data_array['is_plan_select_popup_shown'] ?? 0);
$widget_status = (int) ($data_array['status'] ?? 0);

if (!empty($primary_id)) {
    update_option('accessibility_primaryid', $primary_id);
} else {
    $primary_id = get_option('accessibility_primaryid');
}

if (empty($current_plan)) {
    $current_plan = (string) get_option('accessibility_plan', '');
    $data_array['plan'] = $current_plan;
}

if (!empty($current_plan)) {
    update_option('accessibility_plan', $current_plan);
}

if (
    $is_installation_popup_shown === 0 &&
    $is_plan_select_popup_shown === 0 &&
    !empty($member_plan) &&
    strpos(strtolower($member_plan), 'develop') !== false
) {
    require_once plugin_dir_path(__FILE__) . 'popups/installation-popup.php';
}

if (
    $is_plan_select_popup_shown === 0 &&
    $is_installation_popup_shown === 1 &&
    $current_plan !== 'free' &&
    !empty($current_plan) &&
    !empty($member_plan) &&
    strpos(strtolower($member_plan), 'develop') !== false
) {
    require_once plugin_dir_path(__FILE__) . 'popups/thankyou-popup.php';
}

$js_url = CDN_URL . "wp_js/{$shopid}.js";
update_option('accessibility_url', $current_plan ? $js_url : '');

$current_lang = get_option('my_plugin_selected_language', 'en_US');
$languages = require plugin_dir_path(__FILE__) . 'language-options.php';
$quickstart_steps = get_option('accessibility_quickstart_steps', []);
$quickstart_steps = is_array($quickstart_steps) ? $quickstart_steps : [];

$widget_page_url = admin_url('admin.php?page=accessibility-widget-settings');
$menu_page_url = admin_url('admin.php?page=accessibility-menu-settings');
$language_page_url = admin_url('admin.php?page=accessibility-submenu');
$scanner_page_url = admin_url('admin.php?page=accessibility-scanner');
$analytics_page_url = admin_url('admin.php?page=accessibility-analytics-overview');

$normalized_plan_key = strtolower(trim((string) $current_plan));
$normalized_member_plan = trim((string) $member_plan);

$plan_labels = [
    'free' => __('Free Plan', 'accessibility-assistant'),
    'grow' => __('Growth Plan', 'accessibility-assistant'),
    'growth' => __('Growth Plan', 'accessibility-assistant'),
    'basic' => __('Basic Plan', 'accessibility-assistant'),
    'pro' => __('Pro Plan', 'accessibility-assistant'),
    'premium' => __('Premium Plan', 'accessibility-assistant'),
    'scale' => __('Scale Plan', 'accessibility-assistant'),
    'established' => __('Established Plan', 'accessibility-assistant'),
];

if (!empty($normalized_plan_key) && isset($plan_labels[$normalized_plan_key])) {
    $plan_badge = $plan_labels[$normalized_plan_key];
} elseif (!empty($normalized_member_plan)) {
    $plan_badge = $normalized_member_plan;
} elseif (!empty($normalized_plan_key)) {
    $plan_badge = ucwords(str_replace(['-', '_'], ' ', $normalized_plan_key)) . ' ' . __('Plan', 'accessibility-assistant');
} else {
    $plan_badge = __('Free Plan', 'accessibility-assistant');
}

$quickstart_items = [
    [
        'key' => 'activate_app',
        'label' => __('Activate App', 'accessibility-assistant'),
        'note' => __('Enable our plugin to see it visible on your website.', 'accessibility-assistant'),
        'url' => $widget_page_url,
        'completed' => $widget_status === 1,
    ],
    [
        'key' => 'widget_content',
        'label' => __('Widget Content / Appearance', 'accessibility-assistant'),
        'note' => __('Customize icon, position, and appearance settings.', 'accessibility-assistant'),
        'url' => $widget_page_url,
        'completed' => !empty($quickstart_steps['widget_content']),
    ],
    [
        'key' => 'widget_settings',
        'label' => __('Widget Settings', 'accessibility-assistant'),
        'note' => __('Configure accessibility menu controls and behavior.', 'accessibility-assistant'),
        'url' => $menu_page_url,
        'completed' => !empty($quickstart_steps['widget_settings']),
    ],
    [
        'key' => 'language_settings',
        'label' => __('Language Settings', 'accessibility-assistant'),
        'note' => __('Set up translation visibility and language priorities.', 'accessibility-assistant'),
        'url' => $language_page_url,
        'completed' => !empty($quickstart_steps['language_settings']),
    ],
    [
        'key' => 'accessibility_scanner',
        'label' => __('Accessibility Scanner', 'accessibility-assistant'),
        'note' => __('Run scans and review accessibility findings.', 'accessibility-assistant'),
        'url' => $scanner_page_url,
        'completed' => !empty($quickstart_steps['accessibility_scanner']),
    ],
];

$total_steps = count($quickstart_items);
$completed_steps = 0;
foreach ($quickstart_items as $quickstart_item) {
    if (!empty($quickstart_item['completed'])) {
        $completed_steps++;
    }
}
$progress_percent = ($total_steps > 0) ? (int) round(($completed_steps / $total_steps) * 100) : 0;

$current_user = wp_get_current_user();
$display_name = $current_user instanceof WP_User ? $current_user->display_name : __('Admin', 'accessibility-assistant');
$is_app_active = ($widget_status === 1);
$app_status_label = $is_app_active ? __('Enabled', 'accessibility-assistant') : __('Disabled', 'accessibility-assistant');
?>

<div class="loader" style="display: none;"></div>
<div class="cc-aa-user-admin cc-aa-user-admin-dashboard-settings">
    <div class="cc-aa-user-admin-header d-flex flex-wrap flex-content-space-between">
        <div class="cc-aa-user-admin-header-left d-flex flex-column flex-content-end">
            <h2 class="cc-aa-user-admin-header-name font-bold d-flex flex-wrap">
                <?php echo esc_html(sprintf(__('Hello %s', 'accessibility-assistant'), $display_name)); ?>
                <span class="cc-aa-user-admin-header-plan-info"><?php echo esc_html($plan_badge); ?></span>
            </h2>
            <p class="cc-aa-user-admin-header-welcome-message font-medium"><?php esc_html_e('Welcome to: Accessibility Assistant', 'accessibility-assistant'); ?></p>
            <h2 class="cc-aa-user-admin-page-title"><?php esc_html_e('Dashboard', 'accessibility-assistant'); ?></h2>
        </div>

        <div class="cc-aa-user-admin-header-right">
            <a href="https://accessibilityassistant.com/wordpress-usage-guide/" class="cc-aa-user-admin-squer-button" target="_blank" rel="noopener noreferrer">
                <?php esc_html_e('Usage Guide', 'accessibility-assistant'); ?>
            </a>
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

    <div class="cc-aa-user-admin-content d-flex flex-wrap">
        <div class="cc-aa-user-admin-content-left">
            <div class="cc-aa-user-admin-card-background cc-aa-user-admin-quickstart">
                <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Quickstart', 'accessibility-assistant'); ?></h4>
                <p class="large-text cc-aa-user-admin-card-text"><?php esc_html_e('Use this guide to quickly set up your Accessibility Assistant widget.', 'accessibility-assistant'); ?></p>
                <p class="cc-aa-user-admin-card-text"><?php echo esc_html(sprintf(__('Current Plan: %s', 'accessibility-assistant'), $plan_badge)); ?></p>

                <div class="cc-aa-user-admin-progress-main d-flex flex-item-center flex-wrap">
                    <label class="cc-aa-user-admin-progress-label large-text">
                        <?php echo esc_html("{$completed_steps} / {$total_steps} " . __('Completed', 'accessibility-assistant')); ?>
                    </label>
                    <div class="cc-aa-user-admin-progress-bar">
                        <div class="cc-aa-user-admin-progress" style="width: <?php echo esc_attr($progress_percent); ?>%;"></div>
                    </div>
                </div>

                <div class="cc-aa-user-admin-quickstart-list">
                    <?php foreach ($quickstart_items as $quickstart_item) : ?>
                        <div class="cc-aa-user-admin-quickstart-step <?php echo !empty($quickstart_item['completed']) ? 'is-completed' : ''; ?>">
                            <span class="cc-aa-user-admin-quickstart-step-marker">
                            <svg version="1.2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 128 128" width="128" height="128">
                                <defs>
                                    <image  width="20" height="20" id="img1" href="data:image/png;base64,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"/>
                                </defs>
                                <style>
                                </style>
                                <use id="Background" href="#img1" x="0" y="0"/>
                            </svg>
                            </span>
                            <div class="cc-aa-user-admin-quickstart-step-content">
                                <a href="<?php echo esc_url($quickstart_item['url']); ?>" class="cc-aa-user-admin-quickstart-step-title">
                                    <?php echo esc_html($quickstart_item['label']); ?>
                                </a>
                                <p class="cc-aa-user-admin-quickstart-step-note"><?php echo esc_html($quickstart_item['note']); ?></p>
                            </div>

                            <div class="cc-aa-user-admin-quickstart-step-actions">
                                <?php if ($quickstart_item['key'] === 'activate_app') : ?>
                                    <?php if ($is_app_active) : ?>
                                        <a href="<?php echo esc_url($widget_page_url); ?>" class="cc-aa-user-admin-button"><?php esc_html_e('Enabled', 'accessibility-assistant'); ?></a>
                                    <?php else : ?>
                                        <a href="<?php echo esc_url($widget_page_url); ?>" class="cc-aa-user-admin-button"><?php esc_html_e('Enable', 'accessibility-assistant'); ?></a>
                                    <?php endif; ?>
                                    <a href="<?php echo esc_url(admin_url('admin.php?page=accessibility-assistance')); ?>" class="cc-aa-user-admin-button cc-aa-user-admin-gray-button">
                                        <?php esc_html_e('Refresh', 'accessibility-assistant'); ?>
                                    </a>
                                <?php else : ?>
                                    <a href="<?php echo esc_url($quickstart_item['url']); ?>" class="cc-aa-user-admin-button cc-aa-user-admin-gray-button">
                                        <?php esc_html_e('Open', 'accessibility-assistant'); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="cc-aa-user-admin-card-background cc-aa-user-admin-analytics-overview">
                <div class="cc-aa-user-admin-card-header d-flex flex-content-space-between flex-wrap">
                    <div class="cc-aa-user-admin-card-title-main d-flex flex-item-center">
                        <img src="<?php echo esc_url($this->get_admin_image_url('analytics-overview-icon.webp')); ?>" alt="<?php esc_attr_e('Analytics overview', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-card-title-icon">
                        <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Analytics Overview', 'accessibility-assistant'); ?></h4>
                    </div>
                    <a href="<?php echo esc_url($analytics_page_url); ?>" class="cc-aa-user-admin-button">
                        <?php esc_html_e('View Analytics', 'accessibility-assistant'); ?>
                    </a>
                </div>

                <div class="cc-aa-user-admin-gray-cards d-grid">
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('total-accessibility-scans-icon.webp')); ?>" alt="<?php esc_attr_e('Total Accessibility Scans', 'accessibility-assistant'); ?>" width="30" height="30" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content">
                            <p class="cc-aa-user-admin-gray-card-text font-medium"><?php esc_html_e('Total Accessibility Scans', 'accessibility-assistant'); ?></p>
                            <h5 class="cc-aa-user-admin-gray-card-number font-bold" id="totalCount">0</h5>
                        </div>
                    </div>

                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('widget-engagements-icon.webp')); ?>" alt="<?php esc_attr_e('Widget Engagements', 'accessibility-assistant'); ?>" width="30" height="30" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content">
                            <p class="cc-aa-user-admin-gray-card-text font-medium"><?php esc_html_e('Widget Engagements', 'accessibility-assistant'); ?></p>
                            <h5 class="cc-aa-user-admin-gray-card-number font-bold" id="totalWidgetOpen">0</h5>
                        </div>
                    </div>

                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('accessibility-fixes-applied-icon.webp')); ?>" alt="<?php esc_attr_e('Accessibility Fixes Applied', 'accessibility-assistant'); ?>" width="30" height="30" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content">
                            <p class="cc-aa-user-admin-gray-card-text font-medium"><?php esc_html_e('Accessibility Fixes Applied', 'accessibility-assistant'); ?></p>
                            <h5 class="cc-aa-user-admin-gray-card-number font-bold" id="totalEventsClick">0</h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cc-aa-user-admin-card-background cc-aa-user-admin-multi-language-support">
                <div class="cc-aa-user-admin-card-header d-flex flex-content-space-between flex-wrap">
                    <div class="cc-aa-user-admin-card-title-main d-flex flex-item-center">
                        <img src="<?php echo esc_url($this->get_admin_image_url('multi-language-support.webp')); ?>" alt="<?php esc_attr_e('Multi-Language Support', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-card-title-icon">
                        <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Multi-Language Support', 'accessibility-assistant'); ?></h4>
                    </div>
                    <a href="<?php echo esc_url($language_page_url); ?>" class="cc-aa-user-admin-button"><?php esc_html_e('Manage Languages', 'accessibility-assistant'); ?></a>
                </div>
            </div>

            <div class="cc-aa-user-admin-card-background cc-aa-user-admin-features-overview">
                <div class="cc-aa-user-admin-card-header d-flex flex-content-space-between flex-wrap">
                    <div class="cc-aa-user-admin-card-title-main d-flex flex-item-center">
                        <img src="<?php echo esc_url($this->get_admin_image_url('accessibility-features-overview.webp')); ?>" alt="<?php esc_attr_e('Accessibility Features Overview', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-card-title-icon">
                        <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Accessibility Features Overview', 'accessibility-assistant'); ?></h4>
                    </div>
                    <a href="<?php echo esc_url($menu_page_url); ?>" class="cc-aa-user-admin-button"><?php esc_html_e('Manage Features', 'accessibility-assistant'); ?></a>
                </div>
                <p class="cc-aa-user-admin-card-text large-text"><?php esc_html_e("Enable or disable features that improve your website's accessibility.", 'accessibility-assistant'); ?></p>

                <div class="cc-aa-user-admin-gray-cards cc-aa-user-admin-gray-cards-small d-grid">
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('navigation-Input-icon.webp')); ?>" alt="<?php esc_attr_e('Navigation & Input', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content"><p class="cc-aa-user-admin-gray-card-text font-semibold"><?php esc_html_e('Navigation & Input', 'accessibility-assistant'); ?></p></div>
                    </div>
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('display-controls-icon.webp')); ?>" alt="<?php esc_attr_e('Display & Media Controls', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content"><p class="cc-aa-user-admin-gray-card-text font-semibold"><?php esc_html_e('Display & Media Controls', 'accessibility-assistant'); ?></p></div>
                    </div>
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('content-customization-icon.webp')); ?>" alt="<?php esc_attr_e('Content Customization', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content"><p class="cc-aa-user-admin-gray-card-text font-semibold"><?php esc_html_e('Content Customization', 'accessibility-assistant'); ?></p></div>
                    </div>
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('visual-enhancements-icon.webp')); ?>" alt="<?php esc_attr_e('Visual Enhancements', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content"><p class="cc-aa-user-admin-gray-card-text font-semibold"><?php esc_html_e('Visual Enhancements', 'accessibility-assistant'); ?></p></div>
                    </div>
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('accessibility-profiles-icon.webp')); ?>" alt="<?php esc_attr_e('Accessibility Profiles', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content"><p class="cc-aa-user-admin-gray-card-text font-semibold"><?php esc_html_e('Accessibility Profiles', 'accessibility-assistant'); ?></p></div>
                    </div>
                    <div class="cc-aa-user-admin-gray-card d-flex flex-item-center">
                        <div class="cc-aa-user-admin-gray-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('accessibility-satement-icon.webp')); ?>" alt="<?php esc_attr_e('Accessibility Statement', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-gray-card-icon">
                        </div>
                        <div class="cc-aa-user-admin-gray-card-content"><p class="cc-aa-user-admin-gray-card-text font-semibold"><?php esc_html_e('Accessibility Statement', 'accessibility-assistant'); ?></p></div>
                    </div>
                </div>
            </div>

            <div class="cc-aa-user-admin-card-background cc-aa-user-admin-recommended-apps">
                <div class="cc-aa-user-admin-card-header">
                    <div class="cc-aa-user-admin-card-title-main d-flex flex-item-center">
                        <img src="<?php echo esc_url($this->get_admin_image_url('recommended-apps-icon.webp')); ?>" alt="<?php esc_attr_e('Recommended Apps', 'accessibility-assistant'); ?>" width="20" height="20" class="cc-aa-user-admin-card-title-icon">
                        <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Recommended Apps', 'accessibility-assistant'); ?></h4>
                    </div>
                </div>

                <div class="cc-aa-user-admin-recommended-apps-cards d-grid">
                    <a href="https://apps.shopify.com/ai-size-chart-app" class="cc-aa-user-admin-recommended-apps-card d-flex flex-item-center" target="_blank" rel="noopener noreferrer">
                        <div class="cc-aa-user-admin-recommended-apps-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('ai-fit-finder-size-recommender-icon.webp')); ?>" alt="<?php esc_attr_e('AI Fit Finder', 'accessibility-assistant'); ?>" width="90" height="90" class="cc-aa-user-admin-recommended-apps-icon">
                        </div>
                        <div class="cc-aa-user-admin-recommended-apps-card-content">
                            <h5 class="cc-aa-user-admin-recommended-apps-card-title"><?php esc_html_e('AI Fit Finder Size Recommender', 'accessibility-assistant'); ?></h5>
                            <p class="small-text"><?php esc_html_e('Find your best fit with guided size recommendations.', 'accessibility-assistant'); ?></p>
                        </div>
                    </a>

                    <a href="https://apps.shopify.com/wholesale-b2b" class="cc-aa-user-admin-recommended-apps-card d-flex flex-item-center" target="_blank" rel="noopener noreferrer">
                        <div class="cc-aa-user-admin-recommended-apps-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('wholesale-price-icon.webp')); ?>" alt="<?php esc_attr_e('Wholesale App', 'accessibility-assistant'); ?>" width="90" height="90" class="cc-aa-user-admin-recommended-apps-icon">
                        </div>
                        <div class="cc-aa-user-admin-recommended-apps-card-content">
                            <h5 class="cc-aa-user-admin-recommended-apps-card-title"><?php esc_html_e('Wholesale Price & B2B Solution', 'accessibility-assistant'); ?></h5>
                            <p class="small-text"><?php esc_html_e('Set wholesale rules and simplify B2B pricing.', 'accessibility-assistant'); ?></p>
                        </div>
                    </a>

                    <a href="https://apps.shopify.com/bargain-cartcoders" class="cc-aa-user-admin-recommended-apps-card d-flex flex-item-center" target="_blank" rel="noopener noreferrer">
                        <div class="cc-aa-user-admin-recommended-apps-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('bargain-app-icon.webp')); ?>" alt="<?php esc_attr_e('Bargain App', 'accessibility-assistant'); ?>" width="90" height="90" class="cc-aa-user-admin-recommended-apps-icon">
                        </div>
                        <div class="cc-aa-user-admin-recommended-apps-card-content">
                            <h5 class="cc-aa-user-admin-recommended-apps-card-title"><?php esc_html_e('Bargain App by CartCoders', 'accessibility-assistant'); ?></h5>
                            <p class="small-text"><?php esc_html_e('Collect offers and increase conversions on product pages.', 'accessibility-assistant'); ?></p>
                        </div>
                    </a>

                    <a href="https://apps.shopify.com/llms-generator-cartcoders" class="cc-aa-user-admin-recommended-apps-card d-flex flex-item-center" target="_blank" rel="noopener noreferrer">
                        <div class="cc-aa-user-admin-recommended-apps-card-icon-back">
                            <img src="<?php echo esc_url($this->get_admin_image_url('ai-easy-icon.webp')); ?>" alt="<?php esc_attr_e('LLMs.txt Generator', 'accessibility-assistant'); ?>" width="90" height="90" class="cc-aa-user-admin-recommended-apps-icon">
                        </div>
                        <div class="cc-aa-user-admin-recommended-apps-card-content">
                            <h5 class="cc-aa-user-admin-recommended-apps-card-title"><?php esc_html_e('AI Easy LLMs.txt Generator', 'accessibility-assistant'); ?></h5>
                            <p class="small-text"><?php esc_html_e('Control AI crawler access to low-value and sensitive pages.', 'accessibility-assistant'); ?></p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="cc-aa-user-admin-content-right">
            <div class="cc-aa-user-admin-stickey">
                <div class="cc-aa-user-admin-card-background cc-aa-user-admin-app-status">
                    <div class="cc-aa-user-admin-card-header d-flex flex-content-space-between flex-wrap">
                        <div class="cc-aa-user-admin-card-title-main d-flex flex-item-center flex-wrap">
                            <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('App Status', 'accessibility-assistant'); ?></h4>
                            <span class="cc-aa-user-admin-app-status-info <?php echo $is_app_active ? 'is-active' : 'is-inactive'; ?>">
                                <?php echo esc_html($app_status_label); ?>
                            </span>
                        </div>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=accessibility-assistance')); ?>" class="cc-aa-user-admin-card-link large-text"><?php esc_html_e('Refresh', 'accessibility-assistant'); ?></a>
                    </div>

                    <p class="cc-aa-user-admin-card-text"><?php echo esc_html(sprintf(__('Current Plan: %s', 'accessibility-assistant'), $plan_badge)); ?></p>
                    <?php if (!$is_app_active) : ?>
                        <a href="<?php echo esc_url($widget_page_url); ?>" class="cc-aa-user-admin-button"><?php esc_html_e('Enable', 'accessibility-assistant'); ?></a>
                    <?php endif; ?>
                </div>

                <div class="cc-aa-user-admin-card-background cc-aa-user-admin-need-help">
                    <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Need Any Help?', 'accessibility-assistant'); ?></h4>
                    <div class="cc-aa-user-admin-card-inner">
                        <h5 class="cc-aa-user-admin-card-inner-title"><?php esc_html_e('Get Live Chat Support', 'accessibility-assistant'); ?></h5>
                        <p class="cc-aa-user-admin-card-inner-text"><?php esc_html_e("Chat with our support team for quick help and instant guidance.", 'accessibility-assistant'); ?></p>
                        <a href="https://accessibilityassistant.com/report-a-problem/" target="_blank" rel="noopener noreferrer" class="cc-aa-user-admin-button cc-aa-user-admin-gray-button open-tawk-chat">
                            <?php esc_html_e('Start Live Chat', 'accessibility-assistant'); ?>
                        </a>
                    </div>
                </div>

                <div class="cc-aa-user-admin-card-background cc-aa-user-admin-other-platforms">
                    <h4 class="cc-aa-user-admin-card-title"><?php esc_html_e('Also Available On Other Platforms', 'accessibility-assistant'); ?></h4>
                    <div class="cc-aa-user-admin-multi-button d-flex flex-item-center flex-wrap">
                        <a href="https://apps.shopify.com/accessibility-assistant" class="cc-aa-user-admin-button" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Shopify', 'accessibility-assistant'); ?></a>
                        <a href="https://www.wix.com/app-market/web-solution/accessibility-by-cartcoders" class="cc-aa-user-admin-button" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Wix', 'accessibility-assistant'); ?></a>
                        <a href="https://apps.shopline.com/detail/accessibility_assistant" class="cc-aa-user-admin-button" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Shopline', 'accessibility-assistant'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="cc-aa-user-admin-footer font-medium large-text">
        <?php
        printf(
            esc_html__('Have questions or need assistance? %s', 'accessibility-assistant'),
            '<a href="' . esc_url('https://accessibilityassistant.com/report-a-problem/') . '" target="_blank" rel="noopener noreferrer">' . esc_html__('Contact Us', 'accessibility-assistant') . '</a>'
        );
        ?>
    </div>
</div>
