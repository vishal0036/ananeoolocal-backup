<?php
/*
  Plugin Name: WP Sheet Editor - WooCommerce Orders Pro
  Description: View all the orders in a spreadsheet and edit the information easily.
  Version: 1.3.1
  Update URI: https://api.freemius.com
  Author:      WP Sheet Editor
  Author URI:  http://wpsheeteditor.com/?utm_source=wp-admin&utm_medium=plugins-list&utm_campaign=wc-orders
  Plugin URI: https://wpsheeteditor.com/extensions/woocommerce-orders-spreadsheet/?utm_source=wp-admin&utm_medium=plugins-list&utm_campaign=wc-orders
  License:     GPL2
  License URI: https://www.gnu.org/licenses/gpl-2.0.html
  WC requires at least: 3.0
  WC tested up to: 7.1
  Text Domain: vg_sheet_editor_woocommerce_orders
  Domain Path: /lang
  @fs_premium_only /modules/user-path/send-user-path.php, /modules/advanced-filters/, /modules/columns-renaming/, /modules/formulas/, /modules/custom-columns/, /modules/spreadsheet-setup/, /modules/acf/, /modules/universal-sheet/, /modules/columns-manager/,  /modules/wp-sheet-editor/inc/integrations/notifier.php,/modules/wp-sheet-editor/inc/integrations/extensions.json,
 */

if (isset($_GET['wpse_troubleshoot8987'])) {
	return;
}
if (!defined('ABSPATH')) {
	exit;
}
if (function_exists('wpsewco_fs')) {
	wpsewco_fs()->set_basename(true, __FILE__);
}
require_once 'vendor/vg-plugin-sdk/index.php';
require_once 'vendor/freemius/start.php';
require_once 'inc/freemius-init.php';

if (wpsewco_fs()->can_use_premium_code__premium_only()) {
	if (!defined('VGSE_WC_ORDERS_IS_PREMIUM')) {
		define('VGSE_WC_ORDERS_IS_PREMIUM', true);
	}
}
if (!class_exists('WP_Sheet_Editor_WooCommerce_Orders')) {

	/**
	 * Filter rows in the spreadsheet editor.
	 */
	class WP_Sheet_Editor_WooCommerce_Orders {

		static private $instance = false;
		public $plugin_url = null;
		public $plugin_dir = null;
		public $textname = 'vg_sheet_editor_woocommerce_orders';
		public $buy_link = null;
		public $version = '1.2.4';
		var $settings = null;
		public $args = null;
		var $vg_plugin_sdk = null;
		var $post_type = null;

		private function __construct() {
			
		}

		function init_plugin_sdk() {
			$this->args = array(
				'main_plugin_file' => __FILE__,
				'show_welcome_page' => true,
				'welcome_page_file' => $this->plugin_dir . '/views/welcome-page-content.php',
				'logo' => plugins_url('/assets/imgs/logo-248x102.png', __FILE__),
				'buy_link' => $this->buy_link,
				'plugin_name' => 'WooCommerce Orders Spreadsheet',
				'plugin_prefix' => 'wpsewco_',
				'show_whatsnew_page' => true,
				'whatsnew_pages_directory' => $this->plugin_dir . '/views/whats-new/',
				'plugin_version' => $this->version,
				'plugin_options' => $this->settings,
			);
			$this->vg_plugin_sdk = new VG_Freemium_Plugin_SDK($this->args);
		}

		function notify_wrong_core_version() {
			$plugin_data = get_plugin_data(__FILE__, false, false);
			?>
			<div class="notice notice-error">
				<p><?php _e('Please update the WP Sheet Editor plugin and all its extensions to the latest version. The features of the plugin "' . $plugin_data['Name'] . '" will be disabled temporarily because it is the newest version and it conflicts with old versions of other WP Sheet Editor plugins. The features will be enabled automatically after you install the updates.', vgse_woocommerce_orders()->textname); ?></p>
			</div>
			<?php
		}

		function init() {
			$this->post_type = 'shop_order';
			require_once __DIR__ . '/modules/init.php';
			$this->modules_controller = new WP_Sheet_Editor_CORE_Modules_Init(__DIR__, wpsewco_fs());

			$this->plugin_url = plugins_url('/', __FILE__);
			$this->plugin_dir = __DIR__;
			$this->buy_link = wpsewco_fs()->checkout_url();

			$this->init_plugin_sdk();

			// After core has initialized
			add_action('vg_sheet_editor/initialized', array($this, 'after_core_init'));
			add_action('init', array($this, 'after_init'));
		}

		function after_init() {
			load_plugin_textdomain($this->textname, false, basename(dirname(__FILE__)) . '/lang/');
		}

		function after_core_init() {
			if (version_compare(VGSE()->version, '2.24.21-beta.3') < 0 && !wp_doing_ajax() && !wp_doing_cron()) {
				add_action('admin_notices', array($this, 'notify_wrong_core_version'));
				return;
			}

			// Override core buy link with this plugin´s
			VGSE()->buy_link = $this->buy_link;

			// Enable admin pages in case "frontend sheets" addon disabled them
			add_filter('vg_sheet_editor/register_admin_pages', '__return_true', 11);
			add_action('vg_sheet_editor/editor/before_init', array($this, 'register_toolbar_items'));

			$integration_files = glob(__DIR__ . '/inc/integrations/*.php');
			foreach ($integration_files as $file_path) {
				require_once $file_path;
			}
		}

		function register_toolbar_items($editor) {
			if ($editor->args['provider'] !== $this->post_type) {
				return;
			}
			if (!WP_Sheet_Editor_Helpers::current_user_can('install_plugins')) {
				return;
			}
			$editor->args['toolbars']->register_item('wpse_license', array(
				'type' => 'button',
				'content' => __('My license', vgse_woocommerce_orders()->textname),
				'url' => wpsewco_fs()->get_account_url(),
				'toolbar_key' => 'secondary',
				'extra_html_attributes' => ' target="_blank" ',
				'allow_in_frontend' => false,
				'fs_id' => wpsewco_fs()->get_id()
					), $this->post_type);
		}

		/**
		 * Creates or returns an instance of this class.
		 */
		static function get_instance() {
			if (null == WP_Sheet_Editor_WooCommerce_Orders::$instance) {
				WP_Sheet_Editor_WooCommerce_Orders::$instance = new WP_Sheet_Editor_WooCommerce_Orders();
				WP_Sheet_Editor_WooCommerce_Orders::$instance->init();
			}
			return WP_Sheet_Editor_WooCommerce_Orders::$instance;
		}

		function __set($name, $value) {
			$this->$name = $value;
		}

		function __get($name) {
			return $this->$name;
		}

	}

}

if (!function_exists('vgse_woocommerce_orders')) {

	function vgse_woocommerce_orders() {
		return WP_Sheet_Editor_WooCommerce_Orders::get_instance();
	}

	vgse_woocommerce_orders();
}	