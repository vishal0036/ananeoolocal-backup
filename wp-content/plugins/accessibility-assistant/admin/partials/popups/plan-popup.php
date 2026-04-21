<div class="ada-cc-welcome-popup-main ada-cc-plan-popup">
    <div class="ada-cc-popup-overlay"></div>
    <div class="ada-cc-popup-background ada-cc-welcome-popup">
        <div class="ada-cc-plan-popup-close">
            <svg class="ada-cc-close" width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13 1.04376L1 13.0766M1 1.04376L13 13.0766" stroke="#667085" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </div>

        <div class="ada-cc-popup-content">
            <div class="ada-cc-welcome-popup-banner-image">
                <img src="<?php echo esc_url( $this->get_admin_image_url("choose-plan-bg.png") ); ?>" alt="<?php esc_attr_e('Welcome Banner Image', 'accessibility-assistant'); ?>">
            </div>
            <div class="ada-cc-welcome-message">
                <h2 class="ada-cc-welcome-message-title"><?php esc_html_e('Unlock Full Accessibility Features', 'accessibility-assistant'); ?></h2>
                <p class="ada-cc-welcome-message-text"><?php esc_html_e('To enable all accessibility widgets and features, you need to purchase a plan. Choose the perfect plan for your website needs.', 'accessibility-assistant'); ?></p>
            </div>

            <div class="ada-cc-popup-offer-part">
                <p class="ada-cc-popup-offer-text"><?php esc_html_e('Get started with a plan that matches your requirements:', 'accessibility-assistant'); ?></p>
                <?php /* translators: %1$s: opening span tag, %2$s: closing span tag for highlighting */ ?>
                <p class="ada-cc-popup-offer-text">
                    <?php echo sprintf(
                        esc_html__('Start with a %1$s7-day free trial%2$s to experience all features:', 'accessibility-assistant'),
                        '<span>',
                        '</span>'
                    ); ?>
                </p>

                <h2 class="ada-cc-popup-offer-heading"><?php esc_html_e('Start Your Accessibility Journey:', 'accessibility-assistant'); ?></h2>

                <ul class="ada-cc-popup-offer-list">
                    <?php /* translators: %1$s: opening bold tag, %2$s: closing bold tag */ ?>

                    <li><?php echo sprintf(esc_html__('Full access to %1$sall accessibility widgets%2$s and features', 'accessibility-assistant'), '<b>', '</b>'); ?></li>
                    <li><?php echo sprintf(esc_html__('Priority support and regular updates', 'accessibility-assistant')); ?></li>
                    <li class="ada-cc-popup-plan-notice plan-popup-notice">
                        <?php echo sprintf(
                            esc_html__('All widgets and advanced features require an active plan. %1$sCompare plans%2$s to find your perfect fit.', 'accessibility-assistant'),
                            '<a href="' . esc_url(admin_url('admin.php?page=accessibility-plan')) . '">',
                            '</a>'
                        ); ?>
                    </li>
                </ul>


            </div>

            <div class="ada-cc-welcome-popup-footer">
                <a href="<?php echo esc_url(admin_url('admin.php?page=accessibility-plan')); ?>" class="ada-cc-plan-popup-button"><?php esc_html_e('View Plans & Pricing', 'accessibility-assistant'); ?></a>
                <?php
                /* translators: 1: Support email link, 2: Usage Guide link */
                ?>
                <p class="ada-cc-welcome-popup-support"><?php
                                                        /* translators: %1$s: email link, %2$s: usage guide link */
                                                        printf(
                                                            esc_html__('Need help deciding? Contact us at %1$s or check our %2$s for detailed feature comparisons.', 'accessibility-assistant'),
                                                            '<a href="mailto:support@cartcoders.com">support@cartcoders.com</a>',
                                                            '<a href="' . esc_url(admin_url('admin.php?page=user-guide')) . '">' . esc_html__('Usage Guide', 'accessibility-assistant') . '</a>'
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

    /***Plan popup close Start***/
    jQuery(document).on("click", ".ada-cc-plan-popup-close", function() {
        jQuery(".ada-cc-plan-popup").fadeOut();
        jQuery("body").removeClass("ada-cc-popup-open");
    });
    /***Plan popup close End***/

</script>