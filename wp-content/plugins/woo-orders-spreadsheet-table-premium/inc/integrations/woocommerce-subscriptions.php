<?php

if (!class_exists('WPSE_Orders_WooCommerce_Subscriptions')) {

	class WPSE_Orders_WooCommerce_Subscriptions extends WPSE_WooCommerce_Orders_Sheet {

		var $post_type = 'shop_subscription';

		function __construct() {
			if (!class_exists('WC_Subscriptions_Admin')) {
				return;
			}

			$allowed_columns = array();

			WPSE_Sheet_Factory::__construct(array(
				'fs_object' => wpsewco_fs(),
				'post_type' => array($this->post_type),
				'post_type_label' => array(__('WooCommerce Subscriptions', 'woocommerce')),
				'serialized_columns' => array(), // column keys
				'columns' => array(),
				'allowed_columns' => $allowed_columns,
				'remove_columns' => array(
					'view_post',
					'post_name',
					'post_content',
					'comment_status',
					'menu_order',
					'post_type',
					'_payment_method_title'
				), // column keys
			));

			$this->set_hooks();
			add_action('vg_sheet_editor/editor/before_init', array($this, 'register_subscription_columns'));
		}

		function register_subscription_columns($editor) {
			$post_type = $this->post_type;
			if (!in_array($editor->args['provider'], array($post_type))) {
				return;
			}

			$date_column_keys = array('_schedule_start', '_schedule_next_payment', '_schedule_end', '_schedule_payment_retry', '_schedule_trial_end');
			foreach ($date_column_keys as $date_column_key) {
				$editor->args['columns']->register_item($date_column_key, $post_type, array(
					'value_type' => 'date'
						), true);
			}
			$editor->args['columns']->register_item('_schedule_next_payment', $post_type, array(
				'save_value_callback' => array($this, 'save_schedule_next_payment'),
					), true);
			$editor->args['columns']->register_item('wpse_parent_order_id', $post_type, array(
				'title' => __('Parent order ID', vgse_woocommerce_orders()->textname),
				'get_value_callback' => array($this, 'get_parent_order_id'),
				'column_width' => 100,
				'allow_to_save' => false,
				'is_locked' => true,
			));
		}

		function get_parent_order_id($post, $column_key, $cell_args) {
			return $post->post_parent;
		}

		function save_schedule_next_payment($post_id, $cell_key, $data_to_save, $post_type, $cell_args, $spreadsheet_columns) {
			$subscription = wcs_get_subscription($post_id);
			$dates = array();
			$dates['start'] = get_post_meta($post_id, '_schedule_start', true);
			$dates['next_payment'] = ( empty($data_to_save)) ? 0 : $data_to_save;

			// update_dates might throw an exception but it's okay because 
			// our save_rows method catches the exceptions
			$subscription->update_dates($dates, 'gmt');
			wp_cache_delete($post_id, 'posts');
		}

		function set_order_statuses($statuses, $post_type) {
			if ($post_type === $this->post_type) {
				$statuses = wcs_get_subscription_statuses();
			}
			return $statuses;
		}

	}

	// We initialize with priority 1 because the factory class initializes with priority 10
	add_action('vg_sheet_editor/initialized', 'vgse_init_wc_subscriptions_sheet', 1);

	function vgse_init_wc_subscriptions_sheet() {
		new WPSE_Orders_WooCommerce_Subscriptions();
	}

}