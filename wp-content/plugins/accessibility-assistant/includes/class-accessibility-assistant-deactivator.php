<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://cartcoders.com/
 * @since      1.0.0
 *
 * @package    Accessibility_Assistant
 * @subpackage Accessibility_Assistant/includes
 */

/**
 * Fired during plugin deactivation.
 *
 * This class defines all code necessary to run during the plugin's deactivation.
 *
 * @since      1.0.0
 * @package    Accessibility_Assistant
 * @subpackage Accessibility_Assistant/includes
 * @author     CartCoder 
 */
class Accessibility_Assistant_Deactivator
{

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate()
	{
		$shopid = get_option('accessibility_shopid');
		$deactivate_reason = get_option('ada_uninstall_reason');
		$deactive_data = array(
			'shopid' => $shopid,
			'deactivate_reason' => $deactivate_reason,
		);

		require_once plugin_dir_path(__FILE__) . 'class-accessibility-assistant-api.php';
		$version = defined( 'ACCESSIBILITY_ASSISTANT_VERSION' ) ? ACCESSIBILITY_ASSISTANT_VERSION : '1.0.0';
		$api = new Accessibility_Assistant_API( 'accessibility-assistant', $version );
		$body = $api->call('/uninstallShopData', $deactive_data, 'get');
		update_option('accessibility_install', 0);
		delete_option('accessibility_plan');
		delete_option('accessibility_primaryid');
		delete_option('accessibility_url');
	}
}
