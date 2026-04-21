<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://wppb.me/
 * @since      1.0.0
 *
 * @package    Custom_Eye_Assessment
 * @subpackage Custom_Eye_Assessment/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Custom_Eye_Assessment
 * @subpackage Custom_Eye_Assessment/admin
 * @author     Tech Mirza <talhamirza2@gmail.com>
 */
class Custom_Eye_Assessment_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Custom_Eye_Assessment_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Custom_Eye_Assessment_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/custom-eye-assessment-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Custom_Eye_Assessment_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Custom_Eye_Assessment_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/custom-eye-assessment-admin.js', array( 'jquery' ), $this->version, false );

	}

	public function custom_eye_assessment_plugin_settings() {
		register_setting( 'custom-eye-assessment-settings', 'custom_eye_assessment_settings' );
	}

	public function custom_eye_assessment_plugin_menu() {
		// add_menu_page(
		// 	'All User Records',
		// 	'All User Records',
		// 	'manage_options',
		// 	'custom-eye-assessment-settings',
		// 	array($this, 'plugin_settings_callback')
		// );
	}

	public function plugin_settings_callback() {
		require('partials/custom-eye-assessment-admin-display.php');
	}

	public function custom_eye_assessment_admin_init() {
		// Set UI labels for Custom Post Type
		$labels = array(
			'name'                => _x( 'Eye Assessments', 'Post Type General Name', 'custom-eye-assessment' ),
			'singular_name'       => _x( 'Eye Assessment', 'Post Type Singular Name', 'custom-eye-assessment' ),
			'menu_name'           => __( 'Eye Assessments', 'custom-eye-assessment' ),
			'parent_item_colon'   => __( 'Parent Eye Assessment', 'custom-eye-assessment' ),
			'all_items'           => __( 'All Eye Assessments', 'custom-eye-assessment' ),
			'view_item'           => __( 'View Eye Assessment', 'custom-eye-assessment' ),
			'add_new_item'        => __( 'Add New Eye Assessment', 'custom-eye-assessment' ),
			'add_new'             => __( 'Add New', 'custom-eye-assessment' ),
			'edit_item'           => __( 'Edit Eye Assessment', 'custom-eye-assessment' ),
			'update_item'         => __( 'Update Eye Assessment', 'custom-eye-assessment' ),
			'search_items'        => __( 'Search Eye Assessment', 'custom-eye-assessment' ),
			'not_found'           => __( 'Not Found', 'custom-eye-assessment' ),
			'not_found_in_trash'  => __( 'Not found in Trash', 'custom-eye-assessment' ),
		);
		// Set other options for Custom Post Type
		$args = array(
			'label'               => __( 'Eye Assessments', 'custom-eye-assessment' ),
			'description'         => __( 'Eye Assessments', 'custom-eye-assessment' ),
			'labels'              => $labels,
			// Features this CPT supports in Post Editor
			'supports'            => array( 'title', 'editor', 'thumbnail' ),
			/* A hierarchical CPT is like Pages and can have
			* Parent and child items. A non-hierarchical CPT
			* is like Posts.
			*/ 
			'hierarchical'        => false,
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_nav_menus'   => true,
			'show_in_admin_bar'   => true,
			'menu_position'       => 5,
			'can_export'          => true,
			'has_archive'         => true,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
			'capability_type'     => 'post',
		);
		// Registering your Custom Post Type
		register_post_type( 'cea-post', $args );
	}

	public function cea_post_meta_box() {
		add_meta_box(
            'cea_post_details_metabox',
            __('Eye Assessment Details', 'custom-eye-assessment'),
            array( $this, 'cea_post_meta_box_callback' )
		);
	}

	public function cea_post_meta_box_callback( $post ) {
		include('partials/cea-post-metabox.php');
	}

	public function cea_post_save_details( $post_id, $post, $update ) {
		if( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
		}
		if( defined('DOING_AJAX') && DOING_AJAX ) {
			return;
		}
		// Update Meta Data
		if (isset( $_POST['order'] ) && !empty( $_POST['order'] )) {
			update_post_meta( $post_id, 'order', $_POST['order']);
		}
		if (isset( $_POST['layout'] ) && !empty( $_POST['layout'] )) {
			update_post_meta( $post_id, 'layout', $_POST['layout']);
		}
	}

	public function wpse_hide_cv_media_overlay_view( $args ) {
		// Bail if this is not the admin area.
		if ( ! is_admin() ) {
			return $args;
		}
		// Modify the query.
		$args['meta_query'] = [
			[
				'key'     => 'cea-attachment',
				'compare' => 'NOT EXISTS',
			]
		];
		return $args;
	}

	public function wpse_hide_cv_media_list_view( $query ) {
		// Bail if this is not the admin area.
		if ( ! is_admin() ) {
			return;
		}
		// Bail if this is not the main query.
		if ( ! $query->is_main_query() ) {
			return;
		}
		// Only proceed if this the attachment upload screen.
		$screen = get_current_screen();
		if ( ! $screen || 'upload' !== $screen->id || 'attachment' !== $screen->post_type ) {
			return;
		}
		// Modify the query.
		$query->set( 'meta_query', [
			[
				'key'     => 'cea-attachment',
				'compare' => 'NOT EXISTS',
			]
		]   );
		return;
	}

}
