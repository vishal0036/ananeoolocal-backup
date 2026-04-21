<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://wppb.me/
 * @since      1.0.0
 *
 * @package    Custom_Eye_Assessment
 * @subpackage Custom_Eye_Assessment/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Custom_Eye_Assessment
 * @subpackage Custom_Eye_Assessment/public
 * @author     Tech Mirza <talhamirza2@gmail.com>
 */
class Custom_Eye_Assessment_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style( $this->plugin_name . '-bootstrap-css', plugin_dir_url( __FILE__ ) . 'css/bootstrap.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( $this->plugin_name . '-fontawesome-css', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css', array(), $this->version, 'all' );
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/custom-eye-assessment-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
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

		wp_enqueue_script( $this->plugin_name . '-bootstrap-js', plugin_dir_url( __FILE__ ) . 'js/bootstrap.bundle.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name . '-atrament-js', plugin_dir_url( __FILE__ ) . 'js/atrament.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name . '-html2canvas-js', plugin_dir_url( __FILE__ ) . 'js/html2canvas.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name . '-loadingoverlay-js', plugin_dir_url( __FILE__ ) . 'js/loadingoverlay.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name . '-sweetalert2-js', plugin_dir_url( __FILE__ ) . 'js/sweetalert2.min.js', array( 'jquery' ), $this->version, false );
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/custom-eye-assessment-public.js', array( 'jquery' ), $this->version, false );
		wp_localize_script( $this->plugin_name, 'my_ajax_object', array( 'site_url' => site_url(), 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );

	}

	public function add_shortcodes() {
		add_shortcode( 'custom-eye-assessment', array($this, 'custom_eye_assessment_shortcode') );
	}

	public function custom_eye_assessment_shortcode() {
		ob_start();
        include_once 'partials/custom-eye-assessment-public-display.php';
        $output = ob_get_contents();
        ob_end_clean();
        return $output;
	}

	public function save_image( $base64_img, $title ) {
		$upload_dir = wp_upload_dir();
		// @new
		$upload_path = str_replace( '/', DIRECTORY_SEPARATOR, $upload_dir['path'] ) . DIRECTORY_SEPARATOR;
		$image = 
		base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64_img));
		$decoded = $image;
		$filename = $title . '.png';
		$hashed_filename = md5( $filename . microtime() ) . '_' . $filename;
		// @new
		$image_upload = file_put_contents( $upload_path . $hashed_filename, $decoded );
		//HANDLE UPLOADED FILE
		if ( !function_exists( 'wp_handle_sideload' ) ) {
			require_once( ABSPATH . 'wp-admin/includes/file.php' );
		}
		// Without that I'm getting a debug error!?
		if ( !function_exists( 'wp_get_current_user' ) ) {
			require_once( ABSPATH . 'wp-includes/pluggable.php' );
		}
		// @new
		$file             = array();
		$file['error']    = '';
		$file['tmp_name'] = $upload_path . $hashed_filename;
		$file['name']     = $hashed_filename;
		$file['type']     = 'image/png';
		$file['size']     = filesize( $upload_path . $hashed_filename );
		// upload file to server
		// @new use $file instead of $image_upload
		$file_return = wp_handle_sideload( $file, array( 'test_form' => false ) );
		$filename = $file_return['file'];
		$attachment = array(
			'post_mime_type' => $file_return['type'],
			'post_title' => preg_replace('/\.[^.]+$/', '', basename($filename)),
			'post_content' => '',
			'post_status' => 'inherit',
			'guid' => $wp_upload_dir['url'] . '/' . basename($filename)
		);
		$attach_id = wp_insert_attachment( $attachment, $filename );
		update_post_meta( $attach_id, 'cea-attachment', 'TRUE' );
		return wp_get_attachment_url($attach_id);
	}

	// public function cea_send_assessment_data() {
	// 	$result = $_POST['result'];
	// 	$user = wp_get_current_user();
	// 	ob_start();
	// 	include CUSTOM_EYE_ASSESSMENT_PATH . 'public/partials/custom-eye-assessment-email-public-display.php';
	// 	$emailTemplate = ob_get_clean();
	// 	wp_mail($user->user_email, 'Assessment Report', $emailTemplate);
	// 	wp_mail(get_option('admin_email'), 'Assessment Report', $emailTemplate);
	// 	wp_die();
	// }

	public function generateRandomString($length = 10) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$charactersLength = strlen($characters);
		$randomString = '';
		for ($i = 0; $i < $length; $i++) {
			$randomString .= $characters[rand(0, $charactersLength - 1)];
		}
		return $randomString;
	}

	public function sendAssessmentDataMail() {
		$user = wp_get_current_user();
		$firstAssessments = get_posts([
			'post_type' => 'cea-user-post',
			'post_status' => array('publish', 'pending', 'draft', 'auto-draft', 'future', 'private', 'inherit', 'trash'),
			'author' => $user->ID,
			'numberposts' => 1,
			'order'    => 'ASC',
			// 'date_query' => array (
			// 	array (
			// 		'year' => date('Y')
			// 	),
			// ),
		]);
		$lastAssessments = get_posts([
			'post_type' => 'cea-user-post',
			'post_status' => array('publish', 'pending', 'draft', 'auto-draft', 'future', 'private', 'inherit', 'trash'),
			'author' => $user->ID,
			'numberposts' => 1,
			'order'    => 'DESC',
			// 'date_query' => array (
			// 	array (
			// 		'year' => date('Y')
			// 	),
			// ),
		]);
		ob_start();
		include CUSTOM_EYE_ASSESSMENT_PATH . 'public/partials/custom-eye-assessment-email-public-display.php';
		$emailTemplate = ob_get_clean();
		wp_mail($user->user_email, 'Assessment Report', $emailTemplate);
		wp_mail(get_option('admin_email'), 'Assessment Report', $emailTemplate);
	}

	public function cea_send_assessment_data() {
		$result = $_POST['result'];
		$user = wp_get_current_user();
		$new_post = array(
			'post_title' => $this->generateRandomString(),
			'post_content' => '',
			'post_status' => 'publish',
			'post_date' => date('Y-m-d H:i:s'),
			'post_author' => $user->ID,
			'post_type' => 'cea-user-post',
		);
		$post_id = wp_insert_post($new_post);
		$resultArray = array();
		foreach ($result as $singleResult) {
			$singleResultObj = new stdClass();
			$singleResultObj->title = $singleResult['title'];
			$singleResultObj->screenshot = $this->save_image($singleResult['screenshot'], rand(100000000000,999999999999));
			array_push($resultArray, $singleResultObj);
		}
		update_post_meta( $post_id, 'cae_assessment_data', $resultArray );
		$this->sendAssessmentDataMail();
		wp_die();
	}

	public function wpse27856_set_content_type() {
		return "text/html";
	}

}
