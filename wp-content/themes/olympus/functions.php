<?php

if ( !defined( 'ABSPATH' ) ) {
    die( 'Direct access forbidden.' );
}
/**
 * Fix for proper unyson work on Bitnami.
 */
if ( !defined('WP_CONTENT_DIR') ){
	define( 'WP_CONTENT_DIR', ABSPATH . 'wp-content' );
}

/**
 * Autoload function, that include all theme classes.
 */
load_template( get_template_directory() . '/inc/classes/olympus-class-autoload.php' );

Olympus_Core::get_instance()->init();

require get_template_directory() . '/lib/el/startup.php';