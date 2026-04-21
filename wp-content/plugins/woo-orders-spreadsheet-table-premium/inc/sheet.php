<?php
if (!class_exists('WPSE_WooCommerce_Orders_Sheet')) {

	class WPSE_WooCommerce_Orders_Sheet extends WPSE_Sheet_Factory {

		var $post_type = 'shop_order';
		var $columns = array();

		function __construct() {

			$allowed_columns = array();

			if (!wpsewco_fs()->can_use_premium_code__premium_only()) {
				$allowed_columns = array(
					'ID',
					'post_title',
					'post_status',
				);
			}

			parent::__construct(array(
				'fs_object' => wpsewco_fs(),
				'post_type' => array($this->post_type),
				'post_type_label' => array(__('Orders', 'woocommerce')),
				'serialized_columns' => array(), // column keys
				'columns' => array(),
				'allowed_columns' => $allowed_columns,
				'remove_columns' => array(
					'view_post',
					'post_name',
					'post_content',
					'comment_status',
					'menu_order',
					'post_type'
				), // column keys
			));
			$this->set_hooks();
		}

		function set_hooks() {
			add_filter('vg_sheet_editor/provider/post/statuses', array($this, 'set_order_statuses'), 10, 2);
			add_action('vg_sheet_editor/editor/before_init', array($this, 'register_columns'));
			add_filter('posts_clauses', array($this, 'search_by_product_id'), 10, 2);
			add_filter('posts_clauses', array($this, 'search_by_order_notes'), 10, 2);
			add_filter('vg_sheet_editor/filters/after_fields', array($this, 'add_filters_fields'), 10, 2);
			add_filter('vg_sheet_editor/load_rows/wp_query_args', array($this, 'filter_posts'), 11, 2);
			add_filter('vg_sheet_editor/filters/sanitize_request_filters', array($this, 'register_custom_filters'), 10, 2);
			add_action('vg_sheet_editor/editor/before_init', array($this, 'register_toolbars'));
			add_filter('vg_sheet_editor/handsontable/custom_args', array($this, 'handsontable_settings'), 10, 2);
			add_action('vg_sheet_editor/editor_page/after_content', array($this, 'render_js'));
			add_filter('vg_sheet_editor/advanced_filters/all_fields_groups', array($this, 'add_line_item_meta_to_advanced_filters'), 10, 2);
			add_filter('posts_clauses', array($this, 'add_advanced_line_item_meta_search_query'), 10, 2);
// Run WC webhooks
			add_action('vg_sheet_editor/save_rows/after_saving_post', array($this, 'after_save_order'), 10, 4);
			add_action('vg_sheet_editor/formulas/execute_formula/after_execution_on_field', array($this, 'after_save_order_formula'), 10, 6);
			add_filter('vg_sheet_editor/formulas/quick_actions', array($this, 'add_quick_bulk_actions'), 10, 2);
			add_filter('vg_sheet_editor/formulas/form_settings', array($this, 'formulas_add_custom_edit_types'), 10, 2);
			add_filter('vg_sheet_editor/formulas/sql_execution/can_execute', array($this, 'disable_sql_formulas_for_custom_bulk_actions'), 10, 6);
			add_filter('vg_sheet_editor/formulas/execute_formula/custom_formula_handler_executed', array($this, 'execute_formula_recalculate_taxes'), 10, 7);
			add_filter('vg_sheet_editor/formulas/execute_formula/custom_formula_handler_executed', array($this, 'execute_formula_regenerate_download_permissions'), 10, 7);
			add_filter('vg_sheet_editor/formulas/execute_formula/custom_formula_handler_executed', array($this, 'execute_formula_order_notes'), 10, 7);
			add_filter('vg_sheet_editor/formulas/execute_formula/custom_formula_handler_executed', array($this, 'execute_formula_price_edits'), 10, 7);
			add_action('vg_sheet_editor/export/before_response', array($this, 'render_extra_export_options'));
			add_filter('vg_sheet_editor/load_rows/full_output', array($this, 'separate_line_items_after_export'), 20, 4);
		}

		function separate_line_items_after_export($out, $wp_query_args, $spreadsheet_columns, $clean_data) {
			if (empty($out['export_complete']) || $wp_query_args['post_type'] !== $this->post_type || empty($clean_data['line_items_separate_rows'])) {
				return $out;
			}

			$file_path = WPSE_CSV_API_Obj()->exports_dir . $out['export_file_name'] . '.csv';
			if (!file_exists($file_path)) {
				return $out;
			}

			$first_lines = WPSE_CSV_API_Obj()->get_rows($file_path, ',', false, 1);
			if (empty($first_lines['rows'])) {
				return $out;
			}
			// Exit if the export doesn't include the line items column
			$sorted_column_keys = array_map('trim', explode(',', $clean_data['custom_enabled_columns']));
			if (!in_array('wpse_order_line_items', $sorted_column_keys, true)) {
				return $out;
			}

			$new_file_path = WPSE_CSV_API_Obj()->exports_dir . $out['export_file_name'] . '-sorted.csv';

			// Modify the CSV data using a while loop in batches of 100 rows to prevent memory leaks
			$position = 0;
			$csv_data = WPSE_CSV_API_Obj()->get_rows($file_path, ',', false, 100, $position);
			$all_column_keys = array();
			while ($csv_data['rows']) {
				if (empty($csv_data['rows'])) {
					break;
				}
				$new_data = array();
				foreach ($csv_data['rows'] as $row_index => $row) {
					$line_items_parts = explode('==json:line_items==', $row[__('Line items', vgse_woocommerce_orders()->textname)]);
					$row[__('Line items', vgse_woocommerce_orders()->textname)] = current($line_items_parts);
					$line_items = json_decode(end($line_items_parts), true);
					foreach ($line_items as $line_item) {
						$row[__('Product title', vgse_woocommerce_orders()->textname)] = trim($line_item['name']);
						$row[__('Quantity', vgse_woocommerce_orders()->textname)] = (int) $line_item['quantity'];
						$row[__('Sku', vgse_woocommerce_orders()->textname)] = trim($line_item['sku']);
						$row[__('Price', vgse_woocommerce_orders()->textname)] = trim($line_item['subtotal']);
						$row[__('Product ID', vgse_woocommerce_orders()->textname)] = intval($line_item['product_id']);
						$row[__('Variation ID', vgse_woocommerce_orders()->textname)] = trim($line_item['variation_id']);

						foreach ($line_item['meta'] as $label => $value) {
							$row[__('Product', 'woocommerce') . ': ' . $label] = $value;
						}

						$all_column_keys = array_merge($all_column_keys, array_keys($row));
						$base_columns = array_fill_keys($all_column_keys, '');
						$row = array_merge($base_columns, $row);
						$new_data[] = $row;
					}
				}

				WPSE_CSV_API_Obj()->_array_to_csv($new_data, $new_file_path, implode(',', array_keys($row)));
				$position = $csv_data['file_position'];
				$csv_data = WPSE_CSV_API_Obj()->get_rows($file_path, ',', false, 100, $position);
			}


			// If the csv data was sorted successfully, replace the old file with the new file
			unlink($file_path);
			rename($new_file_path, $file_path);

			return $out;
		}

		function render_extra_export_options($post_type) {
			if ($post_type !== $this->post_type) {
				return;
			}
			?>
			<div class="field-wrap">
				<label><input type="checkbox" name="wpse_line_items_separate_rows" class="wpse_line_items_separate_rows"/> <?php _e('Export every product (line item) as separate rows?', 'vg_sheet_editor' ); ?></label>
			</div>
			<?php
		}

		function execute_formula_recalculate_taxes($results, $post_id, $spreadsheet_column, $formula, $post_type, $spreadsheet_columns, $raw_form_data) {

			if ($post_type !== $this->post_type || $raw_form_data['action_name'] !== 'wc_orders_recalculate_taxes') {
				return $results;
			}

			$this->recalculate_taxes($post_id);

// Return any modified value so the progress text shows the number of updated orders
			$out = array(
				'initial_data' => 'before',
				'modified_data' => 'after'
			);
			return $out;
		}
		
		function execute_formula_regenerate_download_permissions($results, $post_id, $spreadsheet_column, $formula, $post_type, $spreadsheet_columns, $raw_form_data) {

			if ($post_type !== $this->post_type || $raw_form_data['action_name'] !== 'wc_orders_regenerate_download_permissions') {
				return $results;
			}

			$data_store = WC_Data_Store::load( 'customer-download' );
			$data_store->delete_by_order_id( $post_id );
			wc_downloadable_product_permissions( $post_id, true );

// Return any modified value so the progress text shows the number of updated orders
			$out = array(
				'initial_data' => 'before',
				'modified_data' => 'after'
			);
			return $out;
		}

		function execute_formula_order_notes($results, $post_id, $spreadsheet_column, $formula, $post_type, $spreadsheet_columns, $raw_form_data) {
			global $wpdb;

			if ($post_type !== $this->post_type || !in_array($raw_form_data['action_name'], array('clear_value', 'wc_orders_add_note'), true)) {
				return $results;
			}
			$out = array(
				'initial_data' => false,
				'modified_data' => true
			);
			if ($raw_form_data['action_name'] === 'wc_orders_add_note') {
				$note = wp_kses_post(trim(wp_unslash($raw_form_data['formula_data'][0])));
				$note_type = wc_clean(wp_unslash($raw_form_data['formula_data'][1]));
				$is_customer_note = ( 'customer' === $note_type ) ? 1 : 0;

				$placeholders_regex = '/\$([a-zA-Z0-9_\-]+)\$/';
				$placeholders_found = preg_match_all($placeholders_regex, $note, $columns_matched);
				if ($placeholders_found && method_exists(vgse_formulas_init(), '_replace_placeholders')) {
					$note = vgse_formulas_init()->_replace_placeholders($note, '', $post_id, $post_type, $spreadsheet_column);
				}
				if ($note) {
					$order = wc_get_order($post_id);
					$order->add_order_note($note, $is_customer_note, true);
				} else {
					$out['modified_data'] = false;
				}
			} elseif ($raw_form_data['action_name'] === 'clear_value') {
				$notes = $wpdb->get_col($wpdb->prepare("SELECT comment_ID FROM $wpdb->comments WHERE comment_post_ID = %d AND comment_type = 'order_note' ", $post_id));
				if ($notes) {
					foreach ($notes as $note_id) {
						wp_delete_comment($note_id, true);
					}
				} else {
					$out['modified_data'] = false;
				}
			}
			return $out;
		}

		function execute_formula_price_edits($results, $post_id, $spreadsheet_column, $formula, $post_type, $spreadsheet_columns, $raw_form_data) {
			global $wpdb;

			if ($post_type !== $this->post_type || !in_array($raw_form_data['action_name'], array('wc_orders_increase_product_prices_by_percentage', 'wc_orders_increase_product_prices_by_number', 'wc_orders_decrease_product_prices_by_percentage', 'wc_orders_decrease_product_prices_by_number'), true)) {
				return $results;
			}
			$out = array(
				'initial_data' => false,
				'modified_data' => true
			);
			$order = wc_get_order($post_id);
			if ($order->is_editable()) {
				$change = (float) $raw_form_data['formula_data'][0];
				$action_name = $raw_form_data['action_name'];
				$was_updated = false;

				foreach ($order->get_items() as $item_id => $item) {
					// The new line item price
					$current_subtotal = $item->get_subtotal();
					$current_total = $item->get_total();

					if ($action_name === 'wc_orders_increase_product_prices_by_percentage') {
						$new_subtotal = $current_subtotal + ($current_subtotal * $change / 100);
						$new_total = $current_total + ($current_total * $change / 100);
					} elseif ($action_name === 'wc_orders_decrease_product_prices_by_percentage') {
						$new_subtotal = $current_subtotal - ($current_subtotal * $change / 100);
						$new_total = $current_total - ($current_total * $change / 100);
					} elseif ($action_name === 'wc_orders_increase_product_prices_by_number') {
						$new_subtotal = $current_subtotal + $change;
						$new_total = $current_total + $change;
					} elseif ($action_name === 'wc_orders_decrease_product_prices_by_number') {
						$new_subtotal = $current_subtotal - $change;
						$new_total = $current_total - $change;
					}
					// Set the new price
					if ($new_subtotal !== $current_subtotal && $new_total !== $current_total) {
						$item->set_subtotal($new_subtotal);
						$item->set_total($new_total);
						$item->calculate_taxes();
						$item->save();
						$was_updated = true;
					}
				}
				if ($was_updated) {
					$order->calculate_totals();
				} else {
					$out['modified_data'] = false;
				}
			} else {
				$out['modified_data'] = false;
			}
			return $out;
		}

		function disable_sql_formulas_for_custom_bulk_actions($allowed, $formula, $column, $post_type, $spreadsheet_columns, $raw_form_data) {
			if ($post_type === $this->post_type && in_array($raw_form_data['action_name'], array('wc_orders_recalculate_taxes', 'wc_orders_add_note', 'wc_orders_regenerate_download_permissions'), true)) {
				$allowed = false;
			}

			return $allowed;
		}

		function formulas_add_custom_edit_types($form_builder_args, $post_type) {
			if ($post_type !== $this->post_type) {
				return $form_builder_args;
			}


			$form_builder_args['columns_actions']['text']['wc_orders_regenerate_download_permissions'] = 'default';
			$form_builder_args['default_actions']['wc_orders_regenerate_download_permissions'] = array(
				'label' => __('Regenerate download permissions', vgse_woocommerce_orders()->textname),
				'description' => '',
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseWcAdvancedOrdersActionsFormula',
				'allowed_column_keys' => array('post_title'),
				'input_fields' =>
				array(
					array(
						'tag' => 'textarea',
					),
				),
			);

			$form_builder_args['columns_actions']['text']['wc_orders_recalculate_taxes'] = 'default';
			$form_builder_args['default_actions']['wc_orders_recalculate_taxes'] = array(
				'label' => __('Recalculate taxes', vgse_woocommerce_orders()->textname),
				'description' => '',
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseWcAdvancedOrdersActionsFormula',
				'allowed_column_keys' => array('post_title'),
				'input_fields' =>
				array(
					array(
						'tag' => 'textarea',
					),
				),
			);
			$form_builder_args['columns_actions']['text']['wc_orders_increase_product_prices_by_percentage'] = 'default';
			$form_builder_args['default_actions']['wc_orders_increase_product_prices_by_percentage'] = array(
				'label' => __('Increase product prices by percentage', 'vg_sheet_editor' ),
				'description' => __('Increase the existing value by a percentage.<br>The result is rounded to the 2 nearest decimals. I.e. 3.845602 becomes 3.85', 'vg_sheet_editor' ),
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseGenerateIncreasePercentageFormula',
				'allowed_column_keys' => array('post_title'),
				'disallowed_column_keys' => array(),
				'input_fields' =>
				array(
					array(
						'tag' => 'input',
						'html_attrs' => array(
							'type' => 'number',
							'step' => '0.01'
						),
						'label' => __('Increase by', 'vg_sheet_editor' ),
						'description' => __('Enter the percentage number.', 'vg_sheet_editor' ),
					),
				),
			);
			$form_builder_args['columns_actions']['text']['wc_orders_increase_product_prices_by_number'] = 'default';
			$form_builder_args['default_actions']['wc_orders_increase_product_prices_by_number'] = array(
				'label' => __('Increase product prices by number', 'vg_sheet_editor' ),
				'description' => __('Increase the existing value by a number.<br>The result is rounded to the 2 nearest decimals. I.e. 3.845602 becomes 3.85', 'vg_sheet_editor' ),
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseGenerateIncreaseFormula',
				'allowed_column_keys' => array('post_title'),
				'disallowed_column_keys' => array(),
				'input_fields' =>
				array(
					array(
						'tag' => 'input',
						'html_attrs' => array(
							'type' => 'number',
							'step' => '0.01'
						),
						'label' => __('Increase by', 'vg_sheet_editor' ),
						'description' => __('Enter the number.', 'vg_sheet_editor' ),
					),
				),
			);
			$form_builder_args['columns_actions']['text']['wc_orders_decrease_product_prices_by_percentage'] = 'default';
			$form_builder_args['default_actions']['wc_orders_decrease_product_prices_by_percentage'] = array(
				'label' => __('Decrease product prices by percentage', 'vg_sheet_editor' ),
				'description' => __('Decrease the existing value by a percentage.<br>The result is rounded to the 2 nearest decimals. I.e. 3.845602 becomes 3.85', 'vg_sheet_editor' ),
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseGenerateDecreasePercentageFormula',
				'allowed_column_keys' => array('post_title'),
				'disallowed_column_keys' => array(),
				'input_fields' =>
				array(
					array(
						'tag' => 'input',
						'html_attrs' => array(
							'type' => 'number',
							'step' => '0.01'
						),
						'label' => __('Decrease by', 'vg_sheet_editor' ),
						'description' => __('Enter the percentage number.', 'vg_sheet_editor' ),
					),
				),
			);
			$form_builder_args['columns_actions']['text']['wc_orders_decrease_product_prices_by_number'] = 'default';
			$form_builder_args['default_actions']['wc_orders_decrease_product_prices_by_number'] = array(
				'label' => __('Decrease product prices by number', 'vg_sheet_editor' ),
				'description' => __('Decrease the existing value by a number.<br>The result is rounded to the 2 nearest decimals. I.e. 3.845602 becomes 3.85', 'vg_sheet_editor' ),
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseGenerateDecreaseFormula',
				'allowed_column_keys' => array('post_title'),
				'disallowed_column_keys' => array(),
				'input_fields' =>
				array(
					array(
						'tag' => 'input',
						'html_attrs' => array(
							'type' => 'number',
							'step' => '0.01'
						),
						'label' => __('Decrease by', 'vg_sheet_editor' ),
						'description' => __('Enter the number.', 'vg_sheet_editor' ),
					),
				),
			);

			$form_builder_args['columns_actions']['text']['wc_orders_add_note'] = 'default';
			$form_builder_args['default_actions']['wc_orders_add_note'] = array(
				'label' => __('Add note', vgse_woocommerce_orders()->textname),
				'description' => '',
				'fields_relationship' => 'AND',
				'jsCallback' => 'vgseWcAdvancedOrdersActionsFormula',
				'allowed_column_keys' => array('wpse_order_notes'),
				'input_fields' =>
				array(
					array(
						'label' => __('Add note', 'woocommerce'),
						'tag' => 'textarea',
					),
					array(
						'label' => __('Note type', 'woocommerce'),
						'tag' => 'select',
						'options' => '<option value="">' . __('Private note', 'woocommerce') . '</option>' . '<option value="customer">' . __('Note to customer', 'woocommerce') . '</option>',
					),
				),
			);

			return $form_builder_args;
		}

		function recalculate_taxes($order_id) {
			$order = wc_get_order($order_id);
			$order->calculate_totals(true);

			/* $tax_based_on = get_option('woocommerce_tax_based_on');
			  if ('base' === $tax_based_on) {
			  $country = WC()->countries->get_base_country();
			  $state = WC()->countries->get_base_state();
			  $postcode = WC()->countries->get_base_postcode();
			  $city = WC()->countries->get_base_city();
			  } elseif ('billing' === $tax_based_on) {
			  $country = $order->get_billing_country();
			  $state = $order->get_billing_state();
			  $postcode = $order->get_billing_postcode();
			  $city = $order->get_billing_city();
			  } else {
			  $country = $order->get_shipping_country();
			  $state = $order->get_shipping_state();
			  $postcode = $order->get_shipping_postcode();
			  $city = $order->get_shipping_city();
			  }

			  $calculate_tax_args = array(
			  'country' => $country,
			  'state' => $state,
			  'postcode' => $postcode,
			  'city' => $city
			  );
			  $order->calculate_taxes($calculate_tax_args); */
		}

		function add_quick_bulk_actions($actions, $post_type) {
			if ($post_type !== $this->post_type) {
				return $actions;
			}

			$actions['increase_product_prices_by_percent'] = array(
				'label' => __('Increase product prices by percentage', vgse_woocommerce_orders()->textname),
				'columns' => array('post_title'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_increase_product_prices_by_percentage',
				'wp_handler' => false,
				'hide_slow_execution_field' => true,
			);
			$actions['increase_product_prices_by_number'] = array(
				'label' => __('Increase product prices by number', vgse_woocommerce_orders()->textname),
				'columns' => array('post_title'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_increase_product_prices_by_number',
				'wp_handler' => false,
				'hide_slow_execution_field' => true,
			);
			$actions['wc_orders_decrease_product_prices_by_percentage'] = array(
				'label' => __('Decrease product prices by percentage', vgse_woocommerce_orders()->textname),
				'columns' => array('post_title'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_decrease_product_prices_by_percentage',
				'wp_handler' => false,
				'hide_slow_execution_field' => true,
			);
			$actions['decrease_product_prices_by_number'] = array(
				'label' => __('Decrease product prices by number', vgse_woocommerce_orders()->textname),
				'columns' => array('post_title'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_decrease_product_prices_by_number',
				'wp_handler' => false,
				'hide_slow_execution_field' => true,
			);
			$actions['recalculate_taxes'] = array(
				'label' => __('Recalculate taxes', vgse_woocommerce_orders()->textname),
				'columns' => array('post_title'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_recalculate_taxes',
				'values' => array('.'),
				'wp_handler' => false,
			);
			$actions['regenerate_download_permissions'] = array(
				'label' => __('Regenerate download permissions', vgse_woocommerce_orders()->textname),
				'columns' => array('post_title'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_regenerate_download_permissions',
				'values' => array('.'),
				'wp_handler' => false,
			);
			$actions['add_note'] = array(
				'label' => __('Add note', vgse_woocommerce_orders()->textname),
				'columns' => array('wpse_order_notes'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'wc_orders_add_note',
				'hide_slow_execution_field' => true,
				'wp_handler' => false,
			);
			$actions['delete_notes'] = array(
				'label' => __('Delete all the notes from the selected orders', vgse_woocommerce_orders()->textname),
				'columns' => array('wpse_order_notes'),
				'allow_to_select_column' => false,
				'type_of_edit' => 'clear_value',
				'values' => array('.'),
				'hide_slow_execution_field' => true,
				'wp_handler' => false,
			);

			return $actions;
		}

		function after_save_order_formula($post_id, $initial_data, $modified_data, $column, $formula, $post_type) {
			if ($post_type !== $this->post_type) {
				return;
			}

			$this->after_save_order($post_id, null, null, $post_type);
		}

		function after_save_order($post_id, $item, $data, $post_type) {
			if ($post_type !== $this->post_type) {
				return;
			}

			$order = wc_get_order($post_id);
			if (!$order) {
				return;
			}
			do_action('woocommerce_update_order', $order->get_id(), $order);
		}

		function add_advanced_line_item_meta_search_query($clauses, $wp_query) {
			global $wpdb;
			if (empty($wp_query->query['wpse_original_filters']) || empty($wp_query->query['wpse_original_filters']['meta_query']) || !is_array($wp_query->query['wpse_original_filters']['meta_query'])) {
				return $clauses;
			}
			$line_meta_query = WP_Sheet_Editor_Advanced_Filters::get_instance()->_parse_meta_query_args($wp_query->query['wpse_original_filters']['meta_query'], 'line_item_meta');
			if (empty($line_meta_query)) {
				return $clauses;
			}

			$query_args = array('meta_query' => $line_meta_query);
			$meta_query = new WP_Meta_Query();
			$meta_query->parse_query_vars($query_args);
			$mq_sql = $meta_query->get_sql(
					'order_item', $wpdb->prefix . 'woocommerce_order_items', 'order_item_id', null
			);

			$items_table = "{$wpdb->prefix}woocommerce_order_items";
			$sql = "SELECT order_id FROM $items_table " . $mq_sql['join'] . " WHERE order_item_type = 'line_item'  " . $mq_sql['where'];

			$clauses['where'] .= " AND $wpdb->posts.ID IN ($sql) ";

			return $clauses;
		}

		function add_line_item_meta_to_advanced_filters($all_fields, $post_type) {
			if ($post_type !== $this->post_type) {
				return $all_fields;
			}
			$line_item_fields = $this->get_custom_line_item_meta();
			if (!empty($line_item_fields)) {
				$all_fields['line_item_meta'] = $line_item_fields;
			}

			return $all_fields;
		}

		function get_custom_line_item_meta() {
			global $wpdb;
			$transient_key = 'vgse_orders_line_items_meta';
			$meta = get_transient($transient_key);

			if (empty($meta) || method_exists(VGSE()->helpers, 'can_rescan_db_fields') && VGSE()->helpers->can_rescan_db_fields($this->post_type)) {
				$wc_core_meta = array_merge(wc_get_attribute_taxonomy_names(), array(
					'_billing_address_1',
					'_billing_address_2',
					'_billing_city',
					'_billing_company',
					'_billing_country',
					'_billing_email',
					'_billing_first_name',
					'_billing_last_name',
					'_billing_phone',
					'_billing_postcode',
					'_billing_state',
					'_line_subtotal',
					'_line_subtotal_tax',
					'_line_tax',
					'_line_tax_data',
					'_line_total',
					'_payment_method',
					'_product_id',
					'_qty',
					'_shipping_address_1',
					'_shipping_address_2',
					'_shipping_city',
					'_shipping_company',
					'_shipping_country',
					'_shipping_first_name',
					'_shipping_last_name',
					'_shipping_postcode',
					'_shipping_state',
					'_tax_class',
					'_variation_id'
				));

				$custom_keys = $wpdb->get_col("SELECT meta.meta_key FROM {$wpdb->prefix}woocommerce_order_itemmeta meta LEFT JOIN {$wpdb->prefix}woocommerce_order_items item ON item.order_item_id = meta.order_item_id WHERE item.order_item_type = 'line_item' GROUP BY meta.meta_key LIMIT 200; ");
				$meta = array_diff($custom_keys, $wc_core_meta);
				set_transient($transient_key, $meta, WEEK_IN_SECONDS);
			}
			return $meta;
		}

		function render_js($post_type) {
			if ($post_type !== $this->post_type) {
				return;
			}
			?>
			<script>
				jQuery(document).ready(function () {
					jQuery('#enable_edition').change(function (e) {
						hot.updateSettings({
							readOnly: !hot.getSettings().readOnly
						});
					});
				});
				function vgseWcAdvancedOrdersActionsFormula(data) {
					console.log(data);
					if (!data.actionSettings.fields_relationship) {
						data.actionSettings.fields_relationship = 'AND';
					}
					if (!data.firstFieldValue) {
						return false;
					}
					return '=REPLACE(""$current_value$"",""' + data.firstFieldValue + '"")';
				}
			</script>
			<?php
		}

		function handsontable_settings($handsontable_settings, $post_type) {
			if ($post_type === $this->post_type) {
				$handsontable_settings['readOnly'] = true;
			}
			return $handsontable_settings;
		}

		function set_order_statuses($statuses, $post_type) {
			if ($post_type === $this->post_type) {
				$wc_statuses = wc_get_order_statuses();
				$original_statuses = isset($statuses['trash']) ? array(
					'trash' => $statuses['trash'],
						) : array();
				$statuses = array_merge($wc_statuses, $original_statuses);
			}
			return $statuses;
		}

		function get_sql_query_by_product($product_ids, $operator = 'AND') {
			global $wpdb;
			$t_order_items = $wpdb->prefix . "woocommerce_order_items";
			$t_order_itemmeta = $wpdb->prefix . "woocommerce_order_itemmeta";

// Build join query, select meta_value
			$query = "SELECT $t_order_items.order_id FROM";
			$query .= " $t_order_items LEFT JOIN $t_order_itemmeta";
			$query .= " on $t_order_itemmeta.order_item_id=$t_order_items.order_item_id";

// Build where clause, where order_id = $t_posts.ID
			$query .= " WHERE $t_order_items.order_item_type='line_item'";
			$query .= " AND $t_order_itemmeta.meta_key='_product_id'";
			$query .= " AND $t_order_itemmeta.meta_value IN (" . implode(',', $product_ids) . ") ";

			return $query;
		}

		function search_by_order_notes($clauses, $wp_query) {
			global $wpdb;
			if (!empty($wp_query->query['wpse_order_notes'])) {
				$keywords = array_map('trim', explode(';', $wp_query->query['wpse_order_notes']));
				$checks = array();
				foreach ($keywords as $single_keyword) {
					$checks[] = "comment_content LIKE '%" . esc_sql($single_keyword) . "%' ";
				}
				$clauses['where'] .= " AND $wpdb->posts.ID IN (SELECT comment_post_ID FROM $wpdb->comments WHERE comment_type = 'order_note' AND (" . implode(' OR ', $checks) . ") ) ";
			}
			if (!empty($wp_query->query['wpse_order_notes_not'])) {
				$keywords = array_map('trim', explode(';', $wp_query->query['wpse_order_notes_not']));
				$checks = array();
				foreach ($keywords as $single_keyword) {
					$checks[] = "comment_content LIKE '%" . esc_sql($single_keyword) . "%' ";
				}
				$clauses['where'] .= " AND $wpdb->posts.ID NOT IN (SELECT comment_post_ID FROM $wpdb->comments WHERE comment_type = 'order_note' AND (" . implode(' OR ', $checks) . ") ) ";
			}
			return $clauses;
		}

		function search_by_product_id($clauses, $wp_query) {
			global $wpdb;
			if (!empty($wp_query->query['wpse_order_products'])) {
				$product_id_sql = $this->get_sql_query_by_product($wp_query->query['wpse_order_products']['product_ids'], $wp_query->query['wpse_order_products']['operator']);
				$clauses['where'] .= " AND $wpdb->posts.ID IN ($product_id_sql) ";
			}
			return $clauses;
		}

		function register_custom_filters($sanitized_filters, $dirty_filters) {

			if (isset($dirty_filters['products'])) {
				$sanitized_filters['products'] = array_map('sanitize_text_field', $dirty_filters['products']);
			}
			if (isset($dirty_filters['customers'])) {
				$sanitized_filters['customers'] = array_map('intval', $dirty_filters['customers']);
			}
			if (isset($dirty_filters['order_notes'])) {
				$sanitized_filters['order_notes'] = sanitize_text_field($dirty_filters['order_notes']);
			}
			if (isset($dirty_filters['order_notes_not'])) {
				$sanitized_filters['order_notes_not'] = sanitize_text_field($dirty_filters['order_notes_not']);
			}
			return $sanitized_filters;
		}

		/**
		 * Apply filters to wp-query args
		 * @param array $query_args
		 * @param array $data
		 * @return array
		 */
		function filter_posts($query_args, $data) {
			if ($query_args['post_type'] !== $this->post_type) {
				return $query_args;
			}

			if (!empty($data['filters'])) {
				$filters = WP_Sheet_Editor_Filters::get_instance()->get_raw_filters($data);

				if (!empty($filters['products']) && !empty($filters['products_operator'])) {
					$product_ids = array_map(array(VGSE()->helpers, '_get_post_id_from_search'), array_map('sanitize_text_field', $filters['products']));
					$query_args['wpse_order_products'] = array(
						'operator' => $filters['products_operator'] === 'AND' ? 'AND' : 'OR',
						'product_ids' => $product_ids
					);
				}
				if (!empty($filters['order_notes'])) {
					$query_args['wpse_order_notes'] = $filters['order_notes'];
				}
				if (!empty($filters['order_notes_not'])) {
					$query_args['wpse_order_notes_not'] = $filters['order_notes_not'];
				}

				if (!empty($filters['customers'])) {
					if (empty($query_args['meta_query'])) {
						$query_args['meta_query'] = array();
					}
					$query_args['meta_query'][] = array(
						'compare' => 'IN',
						'key' => '_customer_user',
						'value' => array_map('intval', $filters['customers'])
					);
				}
				if (!empty($query_args['meta_query']) && is_array($query_args['meta_query'])) {
					$all_meta_query = json_encode($query_args['meta_query']);
					if (strpos($all_meta_query, '_customer_user') !== false) {
						foreach ($query_args['meta_query'] as $index => $meta) {
							if (isset($meta[0]) && $meta[0]['key'] === '_customer_user' && $meta[0]['value'] === '') {
								$query_args['meta_query'][$index][0]['value'] = '0';
							}
						}
					}
				}
			}

			return $query_args;
		}

		function add_filters_fields($current_post_type, $filters) {
			if ($current_post_type !== $this->post_type) {
				return;
			}

			$nonce = wp_create_nonce('bep-nonce');
			?>
			<li>
				<label><?php _e('Find orders containing these products', vgse_woocommerce_orders()->textname); ?></label>
				<select name="products_operator">
					<option value="AND"><?php _e('It must contain all the products selected', vgse_woocommerce_orders()->textname); ?></option>
					<option value="OR"><?php _e('It must contain at lest one product selected', vgse_woocommerce_orders()->textname); ?></option>
				</select>
				<select name="products[]" data-remote="true" data-min-input-length="4" data-action="vgse_find_post_by_name" data-post-type="<?php echo apply_filters('vg_sheet_editor/woocommerce/product_post_type_key', 'product'); ?>" data-nonce="<?php echo esc_attr($nonce); ?>"  data-placeholder="<?php _e('Select product(s)...', vgse_woocommerce_orders()->textname); ?> " class="select2 individual-product-selector" multiple>
					<option></option>
				</select>
			</li>
			<li>
				<label><?php _e('Registered customer', vgse_woocommerce_orders()->textname); ?> <a href="#" data-wpse-tooltip="right" aria-label="<?php echo esc_attr(__('Find orders made by specific customers')); ?>">( ? )</a></label>
				<select name="customers[]" multiple data-placeholder="<?php _e('Select...', vgse_woocommerce_orders()->textname); ?>" class="select2">
					<?php
					$authors = VGSE()->data_helpers->get_authors_list(null, true);
					if (!empty($authors) && is_array($authors)) {
						foreach ($authors as $item => $value) {
							echo '<option value="' . esc_attr($item) . '" ';
							echo '>' . esc_html($value) . '</option>';
						}
					}
					?>
				</select>
			</li>
			<li>
				<label><?php _e('Order notes', vgse_woocommerce_orders()->textname); ?> <a href="#" data-wpse-tooltip="right" aria-label="<?php echo esc_attr(__('Search by order notes.<br/>Search by multiple keywords separating keywords with a semicolon (;)')); ?>">( ? )</a></label>
				<input type="text" name="order_notes" />
			</li>
			<li>
				<label><?php _e('Order notes don\'t contains these keywords', vgse_woocommerce_orders()->textname); ?> <a href="#" data-wpse-tooltip="right" aria-label="<?php echo esc_attr(__('Search orders where notes dont contains these keywords.<br/>Search by multiple keywords separating keywords with a semicolon (;)')); ?>">( ? )</a></label>
				<input type="text" name="order_notes_not" />
			</li>
			<?php
		}

		function get_registered_customer_emails() {
			global $wpdb;
			$transient_key = 'vg_sheet_editor_users_emails';
			$emails = get_transient($transient_key);
			if (!$emails) {
				$emails = $wpdb->get_col("SELECT user_email 
FROM $wpdb->users INNER JOIN $wpdb->usermeta 
ON $wpdb->users.ID = $wpdb->usermeta.user_id 
WHERE $wpdb->usermeta.meta_key = '{$wpdb->prefix}capabilities' 
AND $wpdb->usermeta.meta_value <> '' 
ORDER BY $wpdb->users.user_email ASC");
				set_transient($transient_key, $emails, WEEK_IN_SECONDS);
			}
			return $emails;
		}

		/**
		 * Register toolbar items
		 */
		function register_columns($editor) {
			global $wpdb;
			$post_type = $this->post_type;
			if (!in_array($editor->args['provider'], array($post_type))) {
				return;
			}


			$editor->args['columns']->register_item('post_status', $post_type, array(
				'save_value_callback' => array($this, 'save_order_status'),
					), true);
			$editor->args['columns']->register_item('_customer_user', $post_type, array(
				'get_value_callback' => array($this, 'get_customer_user'),
				'save_value_callback' => array($this, 'save_customer_user'),
				'formatted' => array('editor' => 'select', 'selectOptions' => $this->get_registered_customer_emails()),
					), true);
			$editor->args['columns']->register_item('post_date', $post_type, array(
				'is_locked' => true,
				'lock_template_key' => 'enable_lock_cell_template',
				'column_width' => 160,
					), true);
			$editor->args['columns']->register_item('wpse_order_subtotal', $post_type, array(
				'title' => __('Subtotal', vgse_woocommerce_orders()->textname),
				'is_locked' => true,
				'get_value_callback' => array($this, 'get_order_subtotal'),
					), true);
			$editor->args['columns']->register_item('wpse_order_number', $post_type, array(
				'title' => __('Order number', vgse_woocommerce_orders()->textname),
				'is_locked' => true,
				'get_value_callback' => array($this, 'get_order_number'),
					), true);
			$editor->args['columns']->register_item('wpse_order_total', $post_type, array(
				'title' => __('Total', vgse_woocommerce_orders()->textname),
				'is_locked' => true,
				'get_value_callback' => array($this, 'get_order_total'),
					), true);
			$editor->args['columns']->register_item('post_excerpt', $post_type, array(
				'title' => __('Order note', vgse_woocommerce_orders()->textname),
					), true);

			$editor->args['columns']->register_item('_shipping_country', $post_type, array(
				'formatted' => array('editor' => 'select', 'selectOptions' => WC()->countries->countries),
					), true);
			$editor->args['columns']->register_item('_billing_country', $post_type, array(
				'formatted' => array('editor' => 'select', 'selectOptions' => WC()->countries->countries),
					), true);

			$editor->args['columns']->register_item('_shipping_method_title', $post_type, array(
				'formatted' => array('editor' => 'select', 'selectOptions' => array_values($this->get_shipping_methods())),
				'is_locked' => true,
				'get_value_callback' => array($this, 'get_shipping_method'),
					), true);
			$editor->args['columns']->remove_item("_shipping_method", $post_type);

			$editor->args['columns']->register_item('_payment_method_title', $post_type, array(
				'data_type' => 'meta_data',
				'formatted' => array('editor' => 'select', 'selectOptions' => array_values($this->get_payment_gateways())),
				'save_value_callback' => array($this, 'save_payment_gateway'),
					), true);
			$editor->args['columns']->remove_item("_payment_method", $post_type);

			$editor->args['columns']->register_item('_created_via', $post_type, array(
				'formatted' => array('editor' => 'select', 'selectOptions' => array(
						'checkout',
						'rest-api',
					)),
					), true);
			$editor->args['columns']->remove_item("_billing_title", $post_type);
			$editor->args['columns']->remove_item("_shipping_title", $post_type);
			$editor->args['columns']->remove_item("_cart_hash", $post_type);
			$editor->args['columns']->remove_item("_recorded_sales", $post_type);
			$editor->args['columns']->remove_item("_recorded_coupon_usage_counts", $post_type);
			$editor->args['columns']->remove_item("_order_stock_reduced", $post_type);
			$editor->args['columns']->remove_item("_date_completed", $post_type);
			$editor->args['columns']->remove_item("_date_paid", $post_type);
			$editor->args['columns']->remove_item("_billing_address_index", $post_type);
			$editor->args['columns']->remove_item("_order_version", $post_type);
			$editor->args['columns']->remove_item("_shipping_address_index", $post_type);
			$editor->args['columns']->remove_item("_order_number", $post_type);

			$editor->args['columns']->register_item('is_vat_exempt', $post_type, array(
				'formatted' => array(
					'data' => 'comment_status',
					'type' => 'checkbox',
					'checkedTemplate' => 'yes',
					'uncheckedTemplate' => 'no',
				),
					), true);
			$editor->args['columns']->register_item('_prices_include_tax', $post_type, array(
				'formatted' => array(
					'data' => 'comment_status',
					'type' => 'checkbox',
					'checkedTemplate' => 'yes',
					'uncheckedTemplate' => 'no',
				),
					), true);
			$editor->args['columns']->register_item('_order_currency', $post_type, array(
				'formatted' => array('editor' => 'select', 'selectOptions' => get_woocommerce_currencies()),
					), true);

			$editor->args['columns']->register_item('open_wp_editor', $post_type, array(
				'title' => __('Order Details', vgse_woocommerce_orders()->textname),
				'column_width' => 130,
					), true);

// Add tax columns
			$tax_rates = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}woocommerce_tax_rates LIMIT 100", ARRAY_A);
			foreach ($tax_rates as $tax_rate) {
				$editor->args['columns']->register_item('tax_rate' . $tax_rate['tax_rate_name'], $post_type, array(
					'title' => sprintf(__('Tax rate: %s', vgse_woocommerce_orders()->textname), $tax_rate['tax_rate_name']),
					'get_value_callback' => array($this, 'get_tax_rate'),
					'allow_to_save' => false,
				));
			}
			$editor->args['columns']->register_item('wpse_order_line_items', $post_type, array(
				'title' => __('Line items', vgse_woocommerce_orders()->textname),
				'get_value_callback' => array($this, 'get_order_line_items'),
				'column_width' => 500,
				'allow_to_save' => false,
				'is_locked' => true,
			));
			$editor->args['columns']->register_item('wpse_order_notes', $post_type, array(
				'title' => __('Order notes', vgse_woocommerce_orders()->textname),
				'get_value_callback' => array($this, 'get_order_notes'),
				'column_width' => 500,
				'allow_to_save' => false,
				'is_locked' => true,
				'supports_formulas' => true,
				'supports_sql_formulas' => false,
				'supported_formula_types' => array('wc_orders_add_note', 'clear_value')
			));
		}

		function get_shipping_methods() {

			$shipping_methods = WC()->shipping()->get_shipping_methods();
			$active_methods = array();
			foreach ($shipping_methods as $id => $shipping_method) {
				$active_methods[$id] = $shipping_method->method_title;
			}
			return $active_methods;
		}

		function get_payment_gateways() {

			$payment_gateways = WC()->payment_gateways->payment_gateways();
			$payment_gateway_titles = array();
			foreach ($payment_gateways as $key => $gateway) {
				if ($gateway->is_available()) {
					$payment_gateway_titles[$key] = $gateway->get_title();
				}
			}
			return $payment_gateway_titles;
		}

		function save_payment_gateway($post_id, $cell_key, $data_to_save, $post_type, $cell_args, $spreadsheet_columns) {
			$payment_gateways = $this->get_payment_gateways();
			$key = isset($payment_gateways[$data_to_save]) ? $data_to_save : array_search($data_to_save, $payment_gateways);

			if ($key !== false) {
				update_post_meta($post_id, "_payment_method_title", $payment_gateways[$key]);
				update_post_meta($post_id, "_payment_method", $key);
			}
		}

		function save_order_status($post_id, $cell_key, $data_to_save, $post_type, $cell_args, $spreadsheet_columns) {
			if (strpos($data_to_save, 'wc-') === 0) {
				$order = wc_get_order($post_id);
				$wc_status = str_replace('wc-', '', $data_to_save);
				$order->update_status($wc_status, '', true);
			} else {
				VGSE()->helpers->get_current_provider()->update_item_data(array(
					'ID' => $post_id,
					'post_status' => $data_to_save
				));
			}
		}

		function save_customer_user($post_id, $cell_key, $data_to_save, $post_type, $cell_args, $spreadsheet_columns) {
			$user_id = email_exists($data_to_save);
			update_post_meta($post_id, '_customer_user', $user_id);
		}

		function get_shipping_method($post, $column_key, $cell_args) {
			$order = wc_get_order($post->ID);
			$value = '';
			$shipping = $order->get_items('shipping');

			if (!empty($shipping)) {
				foreach ($shipping as $item_id => $shipping_item_obj) {
					$value = $shipping_item_obj->get_method_title();
					break;
				}
			}
			return $value;
		}

		function get_order_notes($post, $column_key, $cell_args) {

			$notes = wc_get_order_notes(array('order_id' => $post->ID));
			$values = array();

			foreach ($notes as $note) {
				$values[] = sprintf(__('Note: %s (Added by %s on %s, Visibility: %s)', vgse_woocommerce_orders()->textname), wptexturize(wp_kses_post($note->content)), $note->added_by, esc_html(sprintf(__('%1$s at %2$s', 'woocommerce'), $note->date_created->date_i18n(wc_date_format()), $note->date_created->date_i18n(wc_time_format()))), $note->customer_note ? 'customer-note' : 'private-note');
			}

			$out = implode('. ', $values);
			return $out;
		}

		function _get_line_items($order) {
			$out = array();
			$items = $order->get_items();
			foreach ($items as $item_id => $item) :
				$out[$item_id] = array(
					'sku' => '',
					'name' => '',
					'quantity' => 0,
					'purchase_note' => '',
					'subtotal' => '',
					'meta' => array(),
					'product_id' => 0,
					'variation_id' => 0,
				);
				if (apply_filters('woocommerce_order_item_visible', true, $item)) {
					$product = $item->get_product();

					if (is_object($product)) {
						$out[$item_id]['sku'] = $product->get_sku();
						$out[$item_id]['purchase_note'] = $product->get_purchase_note();
					}
					$out[$item_id]['name'] = wp_kses_post(apply_filters('woocommerce_order_item_name', $item->get_name(), $item, false));
					$out[$item_id]['quantity'] = apply_filters('woocommerce_email_order_item_quantity', $item->get_quantity(), $item);
					$out[$item_id]['subtotal'] = html_entity_decode(wp_strip_all_tags($order->get_formatted_line_subtotal($item)));
					$out[$item_id]['product_id'] = intval($item->get_product_id());
					$out[$item_id]['variation_id'] = intval($item->get_variation_id());

					foreach ($item->get_formatted_meta_data() as $meta_id => $meta) {
						$out[$item_id]['meta'][wp_kses_post($meta->display_key)] = html_entity_decode(wp_strip_all_tags(trim($meta->display_value)));
					}
				}
			endforeach;
			return $out;
		}

		function get_order_line_items($post, $column_key, $cell_args) {
			$order = wc_get_order($post->ID);
			if (!$order) {
				return '';
			}
			$lines = array_filter(explode("\n", html_entity_decode(wp_strip_all_tags(wc_get_email_order_items($order, array(
				'show_sku' => true,
				'show_image' => false,
				'plain_text' => true,
				'sent_to_admin' => true,
			))))));
			$out = '';
			foreach ($lines as $line) {
				$out .= __('Product', 'woocommerce') . ': ' . $line . '. ';
			}

			if (!empty($_REQUEST['line_items_separate_rows'])) {
				$line_items = $this->_get_line_items($order);
				$out .= '==json:line_items==' . json_encode($line_items);
			}
			return $out;
		}

		function get_tax_rate($post, $column_key, $cell_args) {
			global $wpdb;
			$tax_name = esc_sql(str_replace('tax_rate', '', $column_key));
			$value = (float) $wpdb->get_var($wpdb->prepare("SELECT SUM(m.meta_value) FROM {$wpdb->prefix}woocommerce_order_items i
INNER JOIN {$wpdb->prefix}woocommerce_order_itemmeta m 
ON i.order_item_id = m.order_item_id
WHERE i.order_item_type = 'tax' 
AND i.order_id = %d AND i.order_item_name LIKE %s 
AND m.meta_key = 'tax_amount'", $post->ID, '%' . $wpdb->esc_like($tax_name) . '%'));

			return $value;
		}

		function get_customer_user($post, $column_key) {
			$user_id = (int) get_post_meta($post->ID, '_customer_user', true);
			$value = '';
			if ($user_id) {
				$user = get_userdata($user_id);
				$value = $user->user_email;
			}
			return $value;
		}

		function get_order_total($post, $column_key) {
			$order = wc_get_order($post->ID);
			$value = $order->get_total();
			return $value;
		}

		function get_order_subtotal($post, $column_key) {
			$order = wc_get_order($post->ID);
			$value = $order->get_subtotal();
			return $value;
		}

		function get_order_number($post, $column_key) {
			$order = wc_get_order($post->ID);
			$value = $order->get_order_number();
			return $value;
		}

		function register_toolbars($editor) {
			$post_type = $this->post_type;
			if (!in_array($editor->args['provider'], array($post_type))) {
				return;
			}
			if (WP_Sheet_Editor_Helpers::current_user_can('edit_shop_orders')) {
				$editor->args['toolbars']->register_item('enable_edition', array(
					'type' => 'switch', // html | switch | button
					'content' => __('Enable editing', vgse_woocommerce_orders()->textname),
					'id' => 'enable_edition',
					'toolbar_key' => 'primary',
					'help_tooltip' => __('By default all the cells are readonly for safety reasons, click here if you want to edit information.', vgse_woocommerce_orders()->textname),
					'default_value' => false,
						), $post_type);
				$editor->args['toolbars']->register_item('add_rows', array(
					'type' => 'button', // html | switch | button
					'icon' => 'fa fa-upload',
					'url' => admin_url('post-new.php?post_type=shop_order'),
					'content' => __('Create order', vgse_woocommerce_orders()->textname),
					'extra_html_attributes' => ' target="_blank" ',
					'allow_in_frontend' => false,
						), $post_type);
			}
		}

		function __set($name, $value) {
			$this->$name = $value;
		}

		function __get($name) {
			return $this->$name;
		}

	}

	new WPSE_WooCommerce_Orders_Sheet();
}
