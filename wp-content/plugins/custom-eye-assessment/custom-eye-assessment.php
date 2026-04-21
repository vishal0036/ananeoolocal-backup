<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://wppb.me/
 * @since             1.0.12
 * @package           Custom_Eye_Assessment
 *
 * @wordpress-plugin
 * Plugin Name:       Custom Eye Assessment
 * Plugin URI:        https://wppb.me/
 * Description:       This is a short description of what the plugin does. It's displayed in the WordPress admin area.
 * Version:           1.0.12
 * Author:            Tech Mirza
 * Author URI:        https://wppb.me/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       custom-eye-assessment
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.12 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'CUSTOM_EYE_ASSESSMENT_VERSION', '1.0.12' );
define( 'CUSTOM_EYE_ASSESSMENT_PATH', plugin_dir_path( __FILE__ ) );
define( 'CUSTOM_EYE_ASSESSMENT_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-custom-eye-assessment-activator.php
 */
function activate_custom_eye_assessment() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-custom-eye-assessment-activator.php';
	Custom_Eye_Assessment_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-custom-eye-assessment-deactivator.php
 */
function deactivate_custom_eye_assessment() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-custom-eye-assessment-deactivator.php';
	Custom_Eye_Assessment_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_custom_eye_assessment' );
register_deactivation_hook( __FILE__, 'deactivate_custom_eye_assessment' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-custom-eye-assessment.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.12
 */
function run_custom_eye_assessment() {

	$plugin = new Custom_Eye_Assessment();
	$plugin->run();

}
run_custom_eye_assessment();
