<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://cartcoders.com/
 * @since             1.0.0
 * @package           Accessibility_Assistant
 *
 * @wordpress-plugin
 * Plugin Name:       Accessibility Assistant - EAA ADA WCAG AODA
 * Plugin URI:        https://accessibilityapp.accessibilityassistant.com
 * Description:       ADA, EAA, AODA & WCAG Compliance Widget for Website Accessibility
 * Version:           6.0.3
 * Author:            CartCoder
 * Author URI:        https://cartcoders.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       accessibility-assistant
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
  die;
}
if (!defined('ABSPATH'))
  exit;
/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('ACCESSIBILITY_ASSISTANT_VERSION', '6.0.3');
define('ASSISTANT_URL', 'https://accessibilityapp.accessibilityassistant.com');
define('ASSISTANT_API_URL', ASSISTANT_URL . '/v1');
define('CDN_URL', 'https://cdn.accessibilityassistant.com/');


//API Send function Call through path and data......


/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-accessibility-assistant-activator.php
 */
function activate_accessibility_assistant()
{
  require_once plugin_dir_path(__FILE__) . 'includes/class-accessibility-assistant-activator.php';
  Accessibility_Assistant_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-accessibility-assistant-deactivator.php
 */
function deactivate_accessibility_assistant()
{
  require_once plugin_dir_path(__FILE__) . 'includes/class-accessibility-assistant-deactivator.php';
  Accessibility_Assistant_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_accessibility_assistant');
register_deactivation_hook(__FILE__, 'deactivate_accessibility_assistant');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-accessibility-assistant.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */


function run_accessibility_assistant()
{
  $plugin = new Accessibility_Assistant();
  $plugin->run();
}
run_accessibility_assistant();
