<div class="ada-cc-popup-main">
    <div class="ada-cc-popup-overlay"></div>
    <div class="ada-cc-popup-background ada-cc-choosing-plan">
        <div class="thankyou-close">
            <svg class="ada-cc-close" width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13 1.04376L1 13.0766M1 1.04376L13 13.0766" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>

        <div class="ada-cc-popup-content">
            <div class="ada-cc-popup-banner-image">
                <img src="<?php echo esc_url( $this->get_admin_image_url("ada-cc-popup-main-image.png") ); ?>" alt="<?php esc_attr_e('Thank You Banner Image', 'accessibility-assistant'); ?>">
                <div class="ada-cc-message">
                    <h2 class="ada-cc-message-title"><?php esc_html_e('Thank You for Choosing a Plan!', 'accessibility-assistant'); ?></h2>
                    <p class="ada-cc-message-text"><?php esc_html_e('Get started with the Accessibility widget by enabling it in our Settings under the Widget Option section.', 'accessibility-assistant'); ?></p>
                </div>
                <div class="ada-cc-navigate-info">
                    <div class="ada-cc-navigate-step">
                        <?php
                        /* translators: %s: Toggle button image HTML */
                        printf(
                            esc_html__('1. Navigate to Settings and switch on the Accessibility widget. %s', 'accessibility-assistant'),
                            '<img class="ada-cc-toggle-image" src="' . esc_url($this->get_admin_image_url("ada-cc-toggle.png")) . '" width="45" height="23" alt="' . esc_attr__('toggle button', 'accessibility-assistant') . '">'
                        );
                        ?>
                    </div>
                    <div class="ada-cc-widget-option-demo">
                        <label class="ada-cc-widget-label"><?php esc_html_e('Widget Option:', 'accessibility-assistant'); ?></label>
                        <div class="ada-cc-widget-enable-disable-demo">
                            <img class="ada-cc-toggle-image" src="<?php echo esc_url( $this->get_admin_image_url("ada-cc-toggle.png") ); ?>" width="45" height="23" alt="<?php esc_attr_e('toggle button', 'accessibility-assistant'); ?>">
                            <p class="ada-cc-widget-enable-disable-text">
                                <?php esc_html_e('Enable', 'accessibility-assistant'); ?>/<span><?php esc_html_e('Disable', 'accessibility-assistant'); ?></span>
                            </p>
                        </div>
                    </div>
                    <div class="ada-cc-navigate-step">
                        <?php
                        /* translators: %s: "Save" button HTML */
                        printf(
                            esc_html__('2. Click Save to apply the changes. %s', 'accessibility-assistant'),
                            '<span class="ada-cc-save-tag">' . esc_html__('Save', 'accessibility-assistant') . '</span>'
                        );
                        ?>
                    </div>
                </div>

                <div class="ada-cc-popup-footer">
                    <button class="thank-you-btn"><?php esc_html_e('Continue', 'accessibility-assistant'); ?></button>
                    <p class="ada-cc-popup-support">
                        <?php
                        /* translators: 1: Support email link, 2: Usage Guide link */
                        printf(
                            esc_html__('If you need further assistance, please contact us at %1$s. You can also check our %2$s for more information.', 'accessibility-assistant'),
                            '<a href="mailto:support@cartcoders.com">support@cartcoders.com</a>',
                            '<a href="https://accessibilityassistant.com/wordpress-usage-guide/" target="_blank">' . esc_html__('Usage Guide', 'accessibility-assistant') . '</a>'
                        );
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.body.classList.add('ada-cc-popup-open');
});
</script>
