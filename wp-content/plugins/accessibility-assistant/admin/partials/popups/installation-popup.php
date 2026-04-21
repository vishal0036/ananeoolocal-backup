<div class="ada-cc-welcome-popup-main">
    <div class="ada-cc-popup-overlay"></div>
    <div class="ada-cc-popup-background ada-cc-welcome-popup">
        <div class="ada-cc-popup-close">
            <svg class="ada-cc-close" width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13 1.04376L1 13.0766M1 1.04376L13 13.0766" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>

        <div class="ada-cc-popup-content">
            <div class="ada-cc-welcome-popup-banner-image">
                <img src="<?php echo esc_url( $this->get_admin_image_url("ada-cc-popup-main-image-welcome.png") ); ?>" alt="<?php esc_attr_e('Welcome Banner Image', 'accessibility-assistant'); ?>">
            </div>
            <div class="ada-cc-welcome-message text-center">
                <h2 class="ada-cc-welcome-message-title"><?php esc_html_e('Welcome to Accessibility Assistant', 'accessibility-assistant'); ?></h2>
                <p class="ada-cc-welcome-message-text"><?php esc_html_e('Thanks for choosing our app! We\'re here to help make your website accessible to everyone.', 'accessibility-assistant'); ?></p>
                <h3 class="ada-cc-welcome-message-title-strong"><?php esc_html_e('Unlimited impressions on any plans and unrestricted widget visibility', 'accessibility-assistant'); ?></h3>
            </div>

            <div class="ada-cc-popup-offer-part">
                <p class="ada-cc-popup-offer-text"><?php esc_html_e('Let\'s start by choosing a plan that fits your needs.', 'accessibility-assistant'); ?></p>
                <?php /* translators: %1$s: opening span tag, %2$s: closing span tag for highlighting */ ?>
                <p class="ada-cc-popup-offer-text">
                    <?php echo sprintf(
                        esc_html__('Enjoy a %1$s7-day free trial%2$s with access to the selected plan\'s features:', 'accessibility-assistant'),
                        '<span class="highlight">',
                        '</span>'
                    ); ?>
                </p>

                <h2 class="ada-cc-popup-offer-heading"><?php esc_html_e('We have an Exciting Offer for you:', 'accessibility-assistant'); ?></h2>

                <ul class="ada-cc-popup-offer-list">
                    <li><?php echo sprintf(esc_html__('Get a %1$s15%% discount%2$s on a yearly subscription when you select the %1$s%3$s Plan.%2$s', 'accessibility-assistant'), '<b>', '</b>', 'Growth'); ?></li>
                    <li><?php echo sprintf(esc_html__('Get a %1$s20%% discount%2$s on a yearly subscription when you select the %1$s%3$s Plan.%2$s', 'accessibility-assistant'), '<b>', '</b>', 'Scale'); ?></li>
                    <li><?php echo sprintf(esc_html__('Get a %1$s25%% discount%2$s on a yearly subscription when you select the %1$s%3$s Plan.%2$s', 'accessibility-assistant'), '<b>', '</b>', 'Established'); ?></li>
                </ul>
            </div>

            <div class="ada-cc-welcome-popup-footer">
                <button class="ada-cc-welcome-popup-button cc-aa-user-admin-primary-color-button"><?php esc_html_e('Let\'s Go', 'accessibility-assistant'); ?></button>
                <p class="ada-cc-welcome-popup-support"><?php
                                                        /* translators: %1$s: email link, %2$s: usage guide link */
                                                        printf(
                                                            esc_html__('If you need further assistance, please contact us at %1$s. You can also check our %2$s for more information.', 'accessibility-assistant'),
                                                            '<a href="mailto:support@cartcoders.com">support@cartcoders.com</a>',
                                                            '<a href="https://accessibilityassistant.com/wordpress-usage-guide/" target=_blank>' . esc_html__('Usage Guide', 'accessibility-assistant') . '</a>'
                                                        );
                                                        ?></p>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.body.classList.add('ada-cc-popup-open');
});
</script>
