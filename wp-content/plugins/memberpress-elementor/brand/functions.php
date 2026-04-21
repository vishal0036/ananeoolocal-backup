<?php

defined('ABSPATH') || exit;

use Elementor\Plugin;

/**
 * Adds the brand icon to the content protection settings tab in Elementor.
 *
 * @return void
 */
add_action( 'elementor/common/after_register_scripts', function () {
  $editor = Plugin::$instance->editor;

  if ( $editor->is_edit_mode() ) {
    // Load core plugin font.
    wp_enqueue_style(
      'mepr-fontello-memberpress',
      MEPR_FONTS_URL . '/fontello/css/memberpress.css',
      [],
      MEPR_VERSION
    );

    // Add the brand icon to the content protection settings tab.
    ?>
    <style>
      .elementor-panel .elementor-tab-control-memberpress span:before {
        font-family: memberpress !important;
        content: "\e839";
      }
    </style>
    <?php
  }
} );
