<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://cartcoders.com/
 * @since      1.0.0
 *
 * @package    Accessibility_Assistant
 * @subpackage Accessibility_Assistant/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Accessibility_Assistant
 * @subpackage Accessibility_Assistant/public
 * @author     CartCoder 
 */
class Accessibility_Assistant_Public
{

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

/**
	 * The API instance.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      Accessibility_Assistant_API    $api    The API instance.
	 */
	private $api;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 * @param      Accessibility_Assistant_API    $api    The API instance.
	 */
	public function __construct($plugin_name, $version, $api )
	{

		$this->plugin_name = $plugin_name;
		$this->version = $version;
		$this->api = $api;
	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Accessibility_Assistant_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Accessibility_Assistant_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style($this->plugin_name, plugin_dir_url(__FILE__) . 'css/accessibility-assistant-public.css', array(), $this->version, 'all');
	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts()
	{

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Accessibility_Assistant_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Accessibility_Assistant_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script($this->plugin_name, plugin_dir_url(__FILE__) . 'js/accessibility-assistant-public.js', array('jquery'), $this->version, false);
	}


	public function accessibility_addjsfooter()
	{
		$base_url = ASSISTANT_API_URL . '/wordpress/script';
		$site_id  = sanitize_text_field(get_option('accessibility_shopid'));

		if (empty($site_id)) {
			return;
		}


		$widgetSettings = [];
		$transient_key = 'accessibility_widget_data_' . $site_id;
		$cached_data = get_transient($transient_key);

		// 1. Try to use cached data
		if ($cached_data !== false && is_array($cached_data) && !empty($cached_data)) {
			$widgetSettings = $cached_data;
		} else {
			// 2. Cache miss or invalid - Fetch from API
			$data = array('shopid' => $site_id);
			
			// Use a short timeout for the frontend to prevent long blocking
			// We can't easily change timeout in the current API class without modifying it, 
			// but the current default is 30s. ideally we'd want shorter here.
			$api_response = $this->api->call('/NewGetShopData', $data, 'get');

			if ($api_response && isset($api_response['data']) && is_array($api_response['data'])) {
				
				// 3. Success - Process and Cache
				$settings_data = $api_response['data'];
				
				$widgetSettings = $this->map_widget_settings($settings_data);

				// Save to Transient (6 hours)
				set_transient($transient_key, $widgetSettings, 6 * HOUR_IN_SECONDS);

				// Save to Backup Option (Permanent)
				update_option('accessibility_widget_backup_' . $site_id, $widgetSettings);

			} else {
				// 4. API Failure - Fallback Strategy

				// A. Try Backup
				$backup_data = get_option('accessibility_widget_backup_' . $site_id);
				
				if ($backup_data && is_array($backup_data) && !empty($backup_data)) {
					$widgetSettings = $backup_data;
				} else {
					// B. No Backup - Fail Gracefully (Empty settings will prevent widget render)
					$widgetSettings = [];
				}

				// Set a short "failure cache" to prevent retrying every request immediately
				// e.g. 5 minutes
				set_transient($transient_key, $widgetSettings, 5 * MINUTE_IN_SECONDS);
			}
		}

		if (empty($widgetSettings) || empty($widgetSettings['status'])) {
			return;
		}



?>
		<script type="text/javascript" class="ada-init-js">
			(function() {
				try {
					var siteId = "<?php echo esc_js($site_id); ?>";
					var widgetSettings = <?php echo wp_json_encode($widgetSettings); ?>;
					let loader = null;
					let style = null;

					function insertLoader() {
						removeLoader();
						if (widgetSettings && widgetSettings.status && !widgetSettings.show_loader && widgetSettings.plan_name) {

							const isMobile = window.matchMedia("(max-width: 767px)").matches;
							const positionClass = isMobile ? widgetSettings.mobile_position : widgetSettings.desktop_position;
							const widgetSVGs = [{
								id: 1,
								name: "icon-1",
								svg: `<span class="aa-cc-iconimg"><svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"viewBox="0 0 1800 1800" style="enable-background:new 0 0 1800 1800;" xml:space="preserve"><linearGradient id="SVGID_1_" gradientUnits="userSpaceOnUse" x1="1536.4125" y1="263.5875" x2="471.6108" y2="1328.3892"><stop  offset="1" style="stop-color:${widgetSettings.widget_outercolor}"/></linearGradient><path d="M900,0c497.1,0,900,402.9,900,900s-402.9,900-900,900S0,1397.1,0,900S402.9,0,900,0z" style="fill:${widgetSettings.widget_innercolor}"/><path d="M900,152.8c412.7,0,747.2,334.5,747.2,747.2s-334.5,747.2-747.2,747.2S152.8,1312.7,152.8,900S487.3,152.8,900,152.8L900,152.8z" style="fill:${widgetSettings.widget_outercolor}"/><path d="M857.1,372.2c-9.6,3.4-23.9,9.6-31.8,14c-7.9,4.3-22.2,15.7-31.8,25.2c-12.2,12.4-20.3,23.7-27.7,38.9c-7,14.4-11.4,28.4-13.6,42.8c-2.6,16.9-2.6,26.3,0,44.2c2.3,16.3,6.2,28.9,13.6,44.2c7.6,15.6,15.4,26.4,28.8,39.8c13.5,13.5,24,21.1,39.8,28.7c12,5.8,29.6,11.6,40.1,13.4c10.9,1.9,26.9,2.5,38.2,1.5c10.7-0.9,26.9-4.4,36.1-7.8c9.2-3.3,22.5-9.3,29.5-13.4c7-4,20.1-14.8,29-24c11-11.2,19.8-23.8,26.8-38.2c7.4-15.3,11.3-27.9,13.7-44.2c2.5-17.9,2.5-27.3,0-44.2c-2.2-14.4-6.7-28.4-13.7-42.8c-7.3-15-15.6-26.7-27.6-38.9c-9.4-9.5-24.3-21.2-33-25.8c-8.8-4.7-23.8-11-33.4-14.1c-12.7-4.1-23.9-5.6-41.5-5.5C881,366.2,869.9,367.8,857.1,372.2z" style="fill:${widgetSettings.widget_innercolor}"/><path d="M531.6,670.7c-7.7,3.8-12.2,7.7-17.8,15.9c-4.1,6-8.9,16-10.6,22.4c-2,7.4-2.8,15.6-2.2,23c0.5,6.4,2.5,14.6,4.4,18.3c2,3.7,7.5,10.5,12.3,15.1c5.1,4.9,15.9,11.8,26.1,16.6c10.7,5.1,52.1,19,108.5,36.5c50.1,15.6,95.1,30.3,99.8,32.7c4.8,2.3,10.2,5.9,12,7.8c1.8,2,4.6,7.1,6.2,11.3c1.6,4.5,2.8,14.8,2.8,25c0.1,9.6-3.3,43.3-7.6,75.8c-5,38.7-18.4,118-39.3,232.9c-17.4,95.9-31.7,175.8-31.7,177.7c0,1.8,1.3,7.9,2.9,13.4c1.8,6.6,5.7,13.2,11,19c5.2,5.7,12.6,11,20.2,14.4c10,4.6,14.6,5.5,27.3,5.5c13.1,0,17.1-0.8,26.5-5.5c6-3,13.5-8.4,16.5-12c3.1-3.6,7.5-10.4,9.9-15.2c2.4-4.7,5.7-13.8,7.3-20.1c1.6-6.4,5.6-26.2,8.9-44.2c3.4-17.9,10.8-55.1,16.6-82.6c5.9-27.4,14.5-65.5,19.3-84.5c4.7-19,12-44.9,16.2-57.6c4.1-12.7,9.5-26.4,11.8-30.5c2.4-4.2,5.8-8.5,7.5-9.7c2.5-1.5,4-1.4,6.5,0.8c1.8,1.6,5.3,6.8,7.7,11.5c2.4,4.8,7.3,17.8,11,28.9c3.7,11,10.6,35.7,15.5,54.7c4.8,19,12.3,50.6,16.7,70.1s12.9,60.6,19.1,91.2c6.1,30.7,12.9,60.5,15.1,66.3c2.2,5.8,7.7,14.7,12.2,19.9c4.9,5.5,12.4,11.1,18.3,13.9c7.8,3.6,13.4,4.6,24.5,4.6c
9.6,0,17.8-1.3,24.5-3.7c5.5-2.1,14-7.1,18.7-11.2c4.8-4.1,10.7-11.7,13.3-16.9c3.1-6.5,4.6-12.8,4.6-20.1c0-5.8-14.4-87.4-31.9-181.5c-21-112.3-34.3-188.7-38.7-222.7c-3.8-28.6-7.3-58.8-8-67.3c-0.7-8.8-0.2-20.2,1-26.9c1.2-6.3,3.9-13.2,5.8-15.3c2-2.1,7.8-6.2,12.9-9c5.2-2.9,53-20.5,106.3-39.1c53.3-18.7,103-37.1,110.4-40.9c7.3-3.9,17.3-10.9,22.1-15.7c6-5.9,9.9-12,12.4-19.2c2.7-8.2,3.2-13.4,2.2-23c-0.7-7.2-3.4-17.3-6.5-23.8c-3.1-6.8-8.9-14.7-14.3-19.7c-5.6-5.1-12.3-9.2-17.3-10.5c-4.5-1.2-11.6-1.7-15.9-1.1c-4.2,0.6-15.4,3.3-24.9,6.1c-9.5,2.7-34.2,9.2-54.7,14.4c-20.6,5.2-51.3,12.4-68.2,16.1c-16.9,3.6-43.7,8.8-59.5,11.5c-15.9,2.7-38.3,6.2-50,7.7c-11.6,1.6-34.9,3.9-51.8,5.1c-17.8,1.4-41.2,1.8-55.7,1.1c-13.7-0.7-36.6-2.6-50.9-4.2c-14.2-1.5-37.1-4.6-50.9-6.8c-13.7-2.2-41.8-7.4-62.4-11.6c-20.6-4.2-56-12.3-78.7-18s-49.9-13-60.5-16.2c-10.6-3.3-22.6-5.9-26.9-5.9C545.2,665.7,537.4,667.9,531.6,670.7L531.6,670.7z" style="fill:${widgetSettings.widget_innercolor}"/></svg></span>`
							}, {
								id: 2,
								name: "icon-2",
								svg: `<span class="aa-cc-iconimg"><svg id="Layer_1" width="159" height="161" viewBox="0 0 159 161" fill="none" xmlns="http://www.w3.org/2000/svg"><ellipse cx="79.3889" cy="80.1058" rx="79.3889" ry="80.1058" fill="${widgetSettings.widget_outercolor}" /><ellipse cx="79.3889" cy="80.1058" rx="79.3889" ry="80.1058" fill="${widgetSettings.widget_outercolor}" /><path d="M80 11.9737C117.819 11.9737 148.5 42.9123 148.5 81.1055C148.5 119.299 117.819 150.237 80 150.237C42.1812 150.237 11.5 119.299 11.5 81.1055C11.5001 42.9123 42.1813 11.9737 80 11.9737Z" stroke="white" stroke-width="3" /><g clip-path="url(#clip0_3908_545)"><path d="M107.952 120.261C108.216 121.078 108.796 121.752 109.565 122.14C110.333 122.527 111.214 122.591 112.031 122.319L118.795 120.065C120.484 119.501 121.394 117.677 120.834 115.993C120.268 114.305 118.445 113.391 116.762 113.954L113.07 115.186L103.519 85.8566C103.007 84.2788 101.366 83.3451 99.746 83.7154L85.0403 87.0513C83.8612 84.8676 82.3699 82.8712 80.6261 81.133C77.4888 77.9944 73.523 75.6659 69.0903 74.4953L68.4177 66.0116C68.2815 66.2954 68.1169 66.5692 67.9097 66.819L62.542 73.3786L62.5604 73.6482H62.5505L62.3149 73.6539L58.376 78.4683C59.7254 78.1987 61.1202 78.054 62.5491 78.054C62.5845 78.054 62.6186 78.0554 62.6526 78.0554C62.6725 78.0554 62.6895 78.054 62.7094 78.054C62.8328 78.054 62.9506 78.0625 63.0712 78.0639C65.3628 78.1022 67.5635 78.5052 69.6209 79.2146C72.6801 80.2732 75.4215 82.0042 77.6691 84.249C78.817 85.3997 79.8329 86.6838 80.6956 88.0715C81.8393 89.9104 82.7034 91.9395 83.2383 94.1005C83.6441 95.7351 83.8626 97.4435 83.8626 99.2044C83.8612 105.053 81.5001 110.324 77.6691 114.16C73.8337 117.991 68.5596 120.352 62.7108 120.356C62.6853 120.356 62.6583 120.352 62.6313 120.352C62.6044 120.352 62.5774 120.356 62.5505 120.356C56.7059 120.352 51.4318 117.991 47.5965 114.16C43.7668 110.324 41.4043 105.052 41.4015 99.2044C41.4029 93.3584 43.7668 88.0843 47.5965 84.249C47.8831 83.9666 48.1768 83.6913 48.4762 83.4246C47.947 82.8229 47.6022 82.0624 47.5184 81.2593C47.4092 80.2277 47.7228 79.1792 48.3755 78.3775L49.1289 77.4594C47.439 78.5038 45.8753 79.7354 44.4805 81.133C39.8634 85.7488 37 92.1538 37 99.2044C37 106.255 39.8634 112.657 44.4848 117.276C49.102 121.897 55.5055 124.763 62.5547 124.762C69.6082 124.763 76.0118 121.899 80.6289 117.276C85.2503 112.657 88.1151 106.254 88.1151 99.2044C88.1151 97.11 87.8569 95.0739 87.3801 93.1229L98.3086 90.6426L107.953 120.261H107.952Z"fill="${widgetSettings.widget_innercolor}" /><path d="M50.7266 49.3918C50.7266 55.8238 55.2686 61.1972 61.316 62.4856L61.5842 62.1592L61.8126 61.8826C62.5448 60.9886 63.6246 60.4693 64.7781 60.4537C65.6919 60.4409 66.5873 60.7559 67.2967 61.3349C67.5862 61.5718 67.8373 61.8442 68.0431 62.1451L68.0729 62.1848C73.5371 60.4977 77.5087 55.4066 77.5087 49.3904C77.5073 41.9964 71.5123 36.0001 64.1155 36.0001C56.7187 36.0001 50.7266 41.9964 50.7266 49.3918Z"fill="${widgetSettings.widget_innercolor}" /><path d="M51.8731 86.0765L49.1317 83.8942C48.9501 83.7551 48.7912 83.5934 48.6394 83.4231C48.3414 83.6913 48.0477 83.9651 47.7625 84.2475C43.93 88.0828 41.5689 93.3569 41.566 99.2029C41.5689 105.052 43.93 110.323 47.7625 114.158C51.5794 117.972 56.8223 120.326 62.6356 120.35C62.6625 120.35 62.6895 120.355 62.715 120.355C68.5638 120.35 73.8394 117.989 77.6733 114.158C81.5044 110.323 83.8654 105.05 83.8669 99.2029C83.8669 97.4406 83.6483 95.7322 83.2425 94.099C82.7076 91.938 81.8421 89.909 80.6998 88.0701C79.8371 86.6824 78.8212 85.3982 77.6733 84.2475C75.4257 82.0028 72.6858 80.2717 69.6252 79.2132C67.5677 78.5037 65.367 78.1007 63.0754 78.0624C62.9548 78.0624 62.8385 78.0525 62.7136 78.0525C62.6952 78.0525 62.6767 78.0539 62.6569 78.0539C61.2479 78.0582 59.8701 78.2015 58.5391 78.4668L57.0748 80.2547L59.8062 82.427C60.7512 82.2638 61.7218 82.173 62.7136 82.173C62.9449 82.173 63.1733 82.183 63.4032 82.1901C65.7515 82.2851 67.9792 82.8541 69.9898 83.8062C72.5297 85.0052 74.7233 86.8172 76.3849 89.0491C77.6931 90.8043 78.6694 92.8206 79.2227 95.0086C79.5633 96.3495 79.7463 97.7542 79.7463 99.2015C79.7463 108.606 72.1225 116.229 62.7164 116.229C53.3104 116.229 45.6894 108.606 45.6894 99.2015C45.6894 93.9203 48.0987 89.1981 51.8759 86.0736L51.8731 86.0765Z"fill="${widgetSettings.widget_innercolor}" /><path d="M66.5703 65.9605C67.4089 64.9361 67.3124 63.4561 66.3915 62.5423L66.2141 62.3806C65.7331 61.9875 65.15 61.7988 64.5739 61.8059C63.8559 61.8159 63.1479 62.128 62.6541 62.7211L62.6342 62.7381L61.5133 64.1088L49.1389 79.2359C48.7089 79.7595 48.506 80.4406 48.5756 81.1146C48.6494 81.7886 48.9885 82.41 49.5234 82.8329L63.9098 94.2892L65.7104 95.7195C66.1872 96.0998 66.7604 96.2814 67.3252 96.2729C68.063 96.2629 68.7895 95.9366 69.2833 95.3151C70.1587 94.2169 69.9757 92.6177 68.8775 91.7408L63.3593 87.3479L54.7053 80.4604L62.095 71.4262L66.5717 65.9591L66.5703 65.9605Z"fill="${widgetSettings.widget_innercolor}" /></g><defs><clipPath id="clip0_3908_545"><rect width="84" height="88.7619" fill="white" transform="translate(37 36)" /></clipPath></defs></svg></span>`
							}, {
								id: 3,
								name: "icon-3",
								svg: `<span class="aa-cc-iconimg"><svg id="Layer_1" width="159" height="161" viewBox="0 0 159 161" fill="none" xmlns="http://www.w3.org/2000/svg"><ellipse cx="79.3889" cy="80.1058" rx="79.3889" ry="80.1058" fill="${widgetSettings.widget_outercolor}" /><ellipse cx="79.3889" cy="80.1058" rx="79.3889" ry="80.1058" fill="${widgetSettings.widget_outercolor}" /><path d="M80 11.9737C117.819 11.9737 148.5 42.9123 148.5 81.1055C148.5 119.299 117.819 150.237 80 150.237C42.1812 150.237 11.5 119.299 11.5 81.1055C11.5001 42.9123 42.1813 11.9737 80 11.9737Z" stroke="white" stroke-width="3" /><path d="M54.5116 56.1481H66.5668L77.1262 80.4346V100.585L67.7987 121H55.5675L72.0225 89.498L54.5116 56.1481ZM103.348 56.1481L85.8376 89.498L102.293 121H90.0613L80.7339 98.7374V78.6747L91.2933 56.1481H103.348Z" fill="${widgetSettings.widget_innercolor}" /><circle cx="79" cy="46.1863" r="10" fill="${widgetSettings.widget_innercolor}" /></svg></span>`
							}, {
								id: 4,
								name: "icon-4",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 112 112" shape-rendering="geometricPrecision" text-rendering="geometricPrecision"><circle r="27.5" transform="matrix(2.03636 0 0 2.01247 56 56)" fill="${widgetSettings.widget_outercolor}"/><circle r="27.5" transform="matrix(1.87325 0 0 1.83482 56 56)" fill="${widgetSettings.widget_innercolor}"/><g transform="matrix(.68062 0 0 .68664 19.927 17.687)" clip-path="url(#a)"><path d="M89.358 105.879a4.03 4.03 0 0 0 2.026 2.36c.964.486 2.07.566 3.097.224l8.494-2.83a4.047 4.047 0 0 0 2.561-5.114c-.711-2.12-3.001-3.268-5.114-2.56l-4.637 1.547-11.994-36.832a4.043 4.043 0 0 0-4.738-2.69l-18.467 4.19a31.9 31.9 0 0 0-5.544-7.432 32.1 32.1 0 0 0-14.487-8.336l-.844-10.654c-.171.356-.378.7-.638 1.014l-6.741 8.238.023.338h-.013l-.295.007-4.947 6.046a26.7 26.7 0 0 1 5.24-.52l.13.002.072-.002c.155 0 .303.01.454.013 2.878.048 5.642.554 8.226 1.445a26.6 26.6 0 0 1 10.107 6.322 27 27 0 0 1 3.8 4.8 26.56 26.56 0 0 1 3.977 13.98c-.001 7.346-2.966 13.966-7.777 18.782-4.817 4.811-11.44 7.776-18.785 7.782-.032 0-.066-.006-.1-.006s-.068.006-.102.006c-7.34-.006-13.963-2.971-18.779-7.782-4.81-4.816-7.776-11.438-7.78-18.781.002-7.341 2.97-13.965 7.78-18.781q.54-.532 1.105-1.035a4.9 4.9 0 0 1-1.203-2.72 4.94 4.94 0 0 1 1.076-3.619l.946-1.153a32 32 0 0 0-5.837 4.614A32.02 32.02 0 0 0 .256 79.436a32 32 0 0 0 9.4 22.694 32 32 0 0 0 22.692 9.402 32 32 0 0 0 22.698-9.402 32.02 32.02 0 0 0 9.401-22.694c0-2.63-.324-5.187-.923-7.637l13.724-3.115 12.112 37.195zM17.494 16.88c0 8.078 5.704 14.826 13.298 16.444l.337-.41.287-.347a4.89 4.89 0 0 1 3.724-1.795 4.91 4.91 0 0 1 4.1 2.124l.037.05c6.863-2.118 11.85-8.512 11.85-16.067C51.125 7.593 43.597.063 34.307.063s-16.813 7.53-16.813 16.818" fill="${widgetSettings.widget_outercolor}"/><path d="m18.934 62.95-3.443-2.74a4.5 4.5 0 0 1-.619-.592q-.563.503-1.1 1.035c-4.814 4.816-7.779 11.44-7.782 18.781.003 7.345 2.968 13.965 7.781 18.781 4.794 4.79 11.378 7.746 18.678 7.776.034 0 .068.006.1.006 7.345-.006 13.97-2.971 18.785-7.782 4.81-4.816 7.776-11.438 7.778-18.78a26.54 26.54 0 0 0-7.778-18.782 26.6 26.6 0 0 0-10.107-6.322 26.6 26.6 0 0 0-8.225-1.445c-.152 0-.298-.013-.455-.013l-.071.002c-1.77.005-3.5.185-5.171.518l-1.84 2.246 3.431 2.728a21.4 21.4 0 0 1 3.651-.32c.29 0 .577.013.866.022 2.95.12 5.747.834 8.272 2.03a21.44 21.44 0 0 1 8.03 6.584 21.2 21.2 0 0 1 3.564 7.484 21.4 21.4 0 0 1 .658 5.265c0 11.81-9.574 21.383-21.386 21.383s-21.383-9.572-21.383-21.383c0-6.632 3.026-12.562 7.769-16.486z" fill="#fff"/><path d="M37.39 37.688a3.197 3.197 0 0 0-.224-4.293l-.223-.203a3.186 3.186 0 0 0-4.47.428l-.026.021-1.407 1.721L15.5 54.36a3.2 3.2 0 0 0-.708 2.36 3.2 3.2 0 0 0 1.19 2.157L34.05 73.263l2.262 1.797a3.17 3.17 0 0 0 2.027.694 3.18 3.18 0 0 0 2.46-1.202 3.196 3.196 0 0 0-.51-4.489l-6.93-5.517-10.868-8.649 9.28-11.345 5.622-6.866z" fill="${widgetSettings.widget_outercolor}"/><clipPath id="a"><rect width="105.488" height="111.468" rx="0" ry="0" transform="translate(.256 .063)" fill="#fff"/></clipPath></g></svg></span>`
							}, {
								id: 5,
								name: "icon-5",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg id="eTE0KcDfaLR1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 110 110" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" project-id="54676ce9d40440118246901377e8ed90" export-id="09f3084f572146989c1787ad62549e8d" cached="false"><circle r="27.5" transform="matrix(2.004505 0 0 1.991976 55 54.77934)" fill="${widgetSettings.widget_innercolor}"/><circle r="27.5" transform="matrix(1.725571 0 0 1.764928 55.000001 55)" fill="${widgetSettings.widget_outercolor}"/><path d="M47.1463,0.512325c.7571.256162,1.8718.747145,2.5027,1.110035.6099.34155,1.7455,1.23812,2.4816,2.00661.9674.98195,1.5983,1.87852,2.1872,3.09529.5468,1.15273.9043,2.26277,1.0725,3.41554.1893,1.3448.1893,2.092,0,3.5222-.1892,1.3022-.4837,2.3055-1.0725,3.5222-.5889,1.2381-1.2198,2.1134-2.2503,3.1807-1.0726,1.0674-1.8928,1.6651-3.1336,2.2628-.9463.4696-2.3344.9392-3.1546,1.0887-.8622.1494-2.1241.1921-3.0074.1067-.8201-.064-2.103-.3415-2.8391-.6191-.715-.2561-1.7455-.7471-2.3134-1.0673-.5468-.3202-1.5562-1.1741-2.2713-1.8999-.8622-.8965-1.5562-1.8998-2.103-3.0526-.5889-1.2167-.8833-2.22-1.0726-3.5222-.1893-1.4302-.1893-2.1774,0-3.5222.1682-1.15277.5258-2.26281,1.0726-3.41554.5678-1.19542,1.2197-2.13468,2.1661-3.09529.7361-.76849,1.9138-1.68641,2.6078-2.07065.673-.3629,1.8507-.87522,2.6078-1.110036C41.6363,0.106734,42.4985,0,43.8866,0c1.388.021347,2.2503.149428,3.2597.512325ZM84.1182,24.4635c.8623.4056,1.346.8539,1.9559,1.7505.4416.6831.9674,1.7931,1.1567,2.4975.2313.8326.3154,1.7291.2523,2.5617-.0631.7044-.2734,1.6223-.4837,2.0279s-.8202,1.1741-1.3459,1.6864c-.5679.5337-1.7456,1.3022-2.8602,1.8358-1.1777.5764-5.6993,2.1134-11.8823,4.0559-5.489,1.7291-10.4102,3.3729-10.936,3.629-.5257.2775-1.1146.6618-1.3039.8752-.2103.2349-.5047.7899-.673,1.2595-.1892.5123-.3154,1.6437-.3364,2.7751c0,1.0673.3785,4.8244.8412,8.432.5468,4.2907,2.0189,13.107,4.3113,25.8938c1.9138,10.652,3.47,19.5322,3.47,19.7462c0,.192-.1472.875-.3154,1.494-.2103.726-.631,1.451-1.2198,2.113-.5468.619-1.367,1.217-2.2082,1.601-1.0726.491-1.5773.598-2.9864.598-1.4301,0-1.8717-.085-2.9022-.619-.652-.32-1.4722-.918-1.8087-1.324-.3364-.405-.8201-1.152-1.0725-1.686-.2734-.534-.6309-1.537-.7992-2.241-.1893-.705-.6309-2.925-.9884-4.9102-.3575-2.0066-1.1777-6.1266-1.8087-9.1792-.6519-3.0526-1.5983-7.2792-2.103-9.3926-.5258-2.1133-1.325-4.9951-1.7876-6.404-.4417-1.4089-1.0305-2.9459-1.3039-3.3942-.2524-.4696-.6099-.9393-.8202-1.0673-.2524-.1708-.4206-.1495-.694.0853-.2103.1708-.5889.7472-.8413,1.2809-.2734.5336-.8202,1.9639-1.2197,3.202-.3996,1.2381-1.1567,3.9705-1.6825,6.0838s-1.367,5.6143-1.8297,7.7917c-.4837,2.1773-1.4301,6.7242-2.103,10.1397-.652,3.3941-1.4091,6.7241-1.6404,7.3651-.2524.64-.8413,1.643-1.346,2.198-.5258.619-1.3459,1.26-2.0189,1.559-.8413.405-1.4511.512-2.6709.512-1.0516,0-1.9559-.149-2.692-.406-.5888-.234-1.5142-.789-2.0399-1.259-.5258-.448-1.1777-1.302-1.4511-1.879-.3365-.704-.5048-1.409-.5048-2.22c0-.64,1.5773-9.7339,3.4911-20.1725c2.2924-12.4879,3.7435-20.9626,4.2482-24.7624.3996-3.1806.7992-6.5321.8623-7.4714.0841-.9819.021-2.2414-.1052-2.9885-.1262-.7045-.4206-1.4729-.6309-1.7078-.2313-.2348-.8623-.6831-1.4301-1.0033-.5468-.3202-5.7834-2.2627-11.63-4.3334-5.8465-2.0706-11.27239-4.1199-12.09258-4.5469-.79917-.4482-1.89276-1.2167-2.41853-1.7504-.65195-.6618-1.093595-1.3235-1.34596-2.1347-.31546-.8966-.357528-1.4943-.252372-2.5616.084121-.7899.378547-1.9212.715042-2.647.33649-.7472.96741-1.6224,1.55627-2.1774.60989-.5764,1.36699-1.0247,1.89277-1.1741.50473-.1281,1.28286-.1921,1.74554-.1281s1.70348.3843,2.73399.6831c1.05152.2989,3.74343,1.0247,5.99373,1.601s5.6152,1.3876,7.4659,1.7932s4.7739.9819,6.5195,1.2808c1.7245.2988,4.2061.6831,5.468.8539c1.2828.1707,3.8275.4269,5.6782.5763c1.9559.1495,4.5216.1922,6.0989.1068c1.5142-.0854,4.0169-.2775,5.5732-.4483c1.5562-.1921,4.0799-.5337,5.5731-.7685c1.5142-.2348,4.5847-.8325,6.835-1.2808c2.2502-.4696,6.1409-1.3662,8.6225-2.0066s5.468-1.4516,6.6247-1.8145s2.4816-.6404,2.9443-.6404c.4837,0,1.3249.2348,1.9558.555Z" transform="matrix(.864899 0 0 0.81192 17.128656 10.630196)" 
fill="${widgetSettings.widget_innercolor}"/></svg></span>`
							}, {
								id: 6,
								name: "icon-6",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg id="epwl3oG5uij1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 99 99" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" project-id="fbb4863837034dcdb819de24ea09395c" export-id="019b909baad94b7c8b98ecae2188ca05" cached="false"><circle r="27.5" transform="matrix(1.8 0 0 1.799992 49.5 49.5)" fill="${widgetSettings.widget_innercolor}"/><circle r="27.5" transform="matrix(1.612989 0 0 1.640231 49.5 49.5)" fill="${widgetSettings.widget_outercolor}"/><g transform="matrix(.854352 0 0 0.757022 18.834197 12.704511)"><path d="M36.5875,20.9982c4.7315-1.9705,6.9697-7.4036,4.9992-12.13511s-7.4036-6.96978-12.1351-4.99926-6.9698,7.40357-4.9993,12.13517c1.9705,4.7315,7.4036,6.9697,12.1352,4.9992Z" fill="${widgetSettings.widget_innercolor}"/><path d="M46.218,82.1415c-3.441,6.7312-10.2852,11.4907-18.3726,11.8926-12.0558.6153-22.34092-8.6651-22.95627-20.7209-.31396-6.1786,1.97162-11.8926,5.88977-16.0745c1.306-1.3939,2.8005-2.6246,4.433-3.6293" fill="none" stroke="${widgetSettings.widget_innercolor}" stroke-width="8.76558" stroke-linecap="round" stroke-linejoin="round"/><path d="M55.0842,63.7187h-24.6893v-32.7391h4.1191l6.0907,31.521" fill="${widgetSettings.widget_innercolor}"/><path d="M55.0842,63.7187h-24.6893v-32.7391h4.1191l6.0907,31.521" fill="none" stroke="${widgetSettings.widget_innercolor}" stroke-width="8.76558" stroke-linecap="round" stroke-linejoin="round"/><path d="M31.6005,44.3289h25.2418" fill="none" stroke="${widgetSettings.widget_innercolor}" stroke-width="8.76558" stroke-linecap="round" stroke-linejoin="round"/><path d="M66.9268,85.6453L55.0845,63.7188" fill="none" stroke="${widgetSettings.widget_innercolor}" stroke-width="8.76558" stroke-linecap="round" stroke-linejoin="round"/></g></svg></span>`
							}, {
								id: 7,
								name: "icon-7",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg id="e30gy7SC2tp1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 146 146" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" project-id="788df3b0abcb4a588388079b704d89a4" export-id="327a97d2cc8f4bf4a8d569598f3261f9" cached="false"><circle r="27.5" transform="matrix(2.654546 0 0 2.654545 73 73)" fill="${widgetSettings.widget_innercolor}"/><circle r="27.5" transform="matrix(2.239841 0 0 2.304456 73 73)" fill="${widgetSettings.widget_outercolor}"/><g transform="translate(34.087814 4.024424)"><path d="M8.24717,36.0895h15.13913L36.6469,66.5887v25.3056L24.9334,117.531h-15.36018L30.2376,77.9707L8.24717,36.0895Zm61.33003,0L47.5868,77.9707L68.2512,117.531h-15.3602L41.1775,89.5737v-25.1951L54.4381,36.0895h15.1391Z" fill="${widgetSettings.widget_innercolor}"/><circle r="12.5581" transform="translate(39 23.37)" fill="${widgetSettings.widget_innercolor}"/></g></svg></span>`
							}, {
								id: 8,
								name: "icon-8",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg id="eIiQXANpBSx1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 109 109" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" project-id="47a4f20b948f416ab7ba3ccac5086912" export-id="270aca76196d46649bc342bc9486a87c" cached="false"><circle r="27.5" transform="matrix(1.981819 0 0 1.981818 54.5 54.5)" fill="${widgetSettings.widget_innercolor}"/><circle r="27.5" transform="matrix(1.733823 0 0 1.750688 54.499702 54.5)" fill="${widgetSettings.widget_outercolor}"/><g transform="matrix(.83351 0 0 0.747498 6.052907 13.738048)" clip-path="url(#eIiQXANpBSx7)"><g><path d="M60.231,0.531372c-5.7278,0-10.3846,4.656848-10.3846,10.384628s4.6568,10.3846,10.3846,10.3846c5.7277,0,10.3846-4.6568,10.3846-10.3846s-4.6569-10.384628-10.3846-10.384628ZM50.8848,25.4544c-5.8413,0-8.5024,1.4928-10.5144,7.5289-1.2494,3.7644-2.9856,9.8329-2.9856,13.7596c0,.4868,0,.8275,0,1.2981-12.0559,4.2999-20.7692,15.8365-20.7692,29.3365c0,17.1509,14.003,31.1535,31.1538,31.1535c17.1509,0,31.1539-14.0026,31.1539-31.1535c0-.4381.0162-.8599,0-1.298.9249.6003,1.6226,1.4927,2.2067,2.5961.6977,1.3305,6.458,13.0619,10.125,18.8221c1.3955,2.2068,3.7807,2.5963,5.7116,1.9471c1.9471-.649,3.3264-3.5697,2.3365-5.8413-3.1154-7.0908-9.979-22.8624-11.2933-25.5721-1.2818-2.6611-3.3912-5.1923-6.8798-5.1923h-11.5529c-4.2674,0-6.0036-1.006-7.1394-4.9327s-1.8173-7.3504-1.8173-10.3846c0-3.8943,1.6875-8.2266,1.6875-12.851c0-4.5108-4.3323-9.2164-11.4231-9.2164ZM38.1637,56.6083c.5679,3.3101,1.4279,6.0361,2.4663,9.0865c1.6388,4.7705,3.586,9.6058,11.8125,9.6058h18.0433c.0811.6653.1298,1.363.1298,2.0769c0,12.6725-10.1737,22.8465-22.8462,22.8465-12.6724,0-22.8461-10.174-22.8461-22.8465c0-9.2488,5.387-17.167,13.2404-20.7692Z" fill="${widgetSettings.widget_innercolor}"/></g><clipPath id="eIiQXANpBSx7"><rect width="108" height="108" rx="0" ry="0" transform="translate(0 0.531372)" fill=""/></clipPath></g></svg></span>`
							}, {
								id: 9,
								name: "icon-9",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg id="eAJlQ2OurCc1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 130 130" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" project-id="5237dd59228d491a8b434fd9a9bb4957" export-id="10eb8b83536b4b998a5a6fef30bf7564" cached="false"><circle r="27.5" transform="matrix(2.363636 0 0 2.363635 65.000003 65)" fill="${widgetSettings.widget_innercolor}"/><circle r="27.5" transform="matrix(2.120154 0 0 2.095327 65 65)" fill="${widgetSettings.widget_outercolor}"/><g transform="matrix(.673926 0 0 0.686341 27.305583 20.587561)" clip-path="url(#eAJlQ2OurCc9)"><g><path d="M56.8235,15.3606C56.8235,7.05051,50.0238,0,41.4628,0s-15.3551,7.05597-15.3551,15.3606s6.7942,15.3498,15.3551,15.3498s15.3607-6.7888,15.3607-15.3498Z" clip-rule="evenodd" fill="${widgetSettings.widget_innercolor}" fill-rule="evenodd"/><path d="M110.196,115.562L94.8405,86.3565c-2.0121-4.5258-7.803-7.2959-12.5906-6.2871l-31.7191.2509v-34.7455c0-5.5455-4.5368-10.0714-9.8206-10.0714-5.5455,0-9.8206,4.5259-9.8206,10.0714v46.8289c0,3.0209,1.2542,6.0472,3.7734,7.8083c2.2738,1.761,5.2893,2.519,8.3101,2.012l33.993-4.5256L92.065,123.37c1.5213,3.785,5.2892,6.048,9.073,6.048c1.249,0,2.52-.251,3.774-1.004c5.044-2.012,7.307-7.808,5.284-12.847v-.005Z" clip-rule="evenodd" fill="${widgetSettings.widget_innercolor}" fill-rule="evenodd"/><path d="M69.9157,107.012c-6.0363,7.296-15.6115,12.083-25.9337,12.083-18.3706,0-33.2296-14.859-33.2296-33.24c0-10.8239,10.066-24.4178,17.8799-30.4595v-11.5764C15.2783,51.115,0.931885,69.4965,0.931885,85.855c0,23.671,19.384815,43.061,43.050115,43.061c15.3606,0,28.7092-8.31,36.2559-20.143.7525-1.51,0-2.775-1.7613-3.533-2.77-2.012-5.5455-1.511-8.5609,1.772Z" clip-rule="evenodd" fill="${widgetSettings.widget_innercolor}" fill-rule="evenodd"/></g><clipPath id="eAJlQ2OurCc9"><rect width="110" height="129.412" rx="0" ry="0" transform="translate(.931885 0)" fill="#fff"/></clipPath></g></svg></span>`
							}, {
								id: 10,
								name: "icon-10",
								svg: `<span class="aa-cc-iconimg no-shadow"><svg id="ecR4mvIWebU1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 92 92" shape-rendering="geometricPrecision" text-rendering="geometricPrecision" project-id="9cf70db957c54382b322d08870b1775a" export-id="8236bdf958e44de3acf5e7f737b39704" cached="false"><circle r="27.5" transform="matrix(1.672727 0 0 1.672728 46 46)" fill="${widgetSettings.widget_innercolor}"/><circle r="27.5" transform="matrix(1.443766 0 0 1.435443 46 46)" fill="${widgetSettings.widget_outercolor}"/><g transform="matrix(.810431 0 0 0.727785 17.633844 12.698232)" clip-path="url(#ecR4mvIWebU9)"><g><path d="M18.4092,84.8117C7.8934,80.608,2.76727,68.6295,6.98414,58.1137C8.7236,53.7782,11.7676,50.273,15.8,47.9537l-2.7409-4.7704C7.94611,46.122,4.07186,50.5892,1.87119,56.0711C-3.46579,69.3938,3.03083,84.5877,16.3667,89.9247c3.1626,1.265,6.4307,1.8712,9.6461,1.8712c10.3313,0,20.1355-6.1935,24.2074-16.3667l-5.1129-2.0425C40.9036,83.9025,28.925,89.0286,18.4092,84.8249v-.0132Z" fill="${widgetSettings.widget_innercolor}"/><path d="M69.5387,75.4819L59.6159,52.5132c-.8829-2.0426-2.3457-3.703-4.151-4.8363h10.7003v-5.4951h-21.0053L39.2563,28.4902c-.7643-2.1875-2.8068-3.6634-5.0866-3.6634h-1.1596c-2.2798,0-4.3091,1.4495-5.0734,3.6239L21.2556,43.7368c-4.5332,10.384,3.0704,22.02,14.4032,22.02h16.2349l7.6826,14.7195c1.2519,2.3456,4.0588,3.5579,6.7734,2.6355c3.0572-1.0542,4.4409-4.6254,3.189-7.6035v-.0264Z" fill="${widgetSettings.widget_innercolor}"/><path d="M33.4846,22.1649c6.1206,0,11.0824-4.9618,11.0824-11.0824C44.567,4.96178,39.6052,0,33.4846,0s-11.0825,4.96178-11.0825,11.0825c0,6.1206,4.9618,11.0824,11.0825,11.0824Z" fill="${widgetSettings.widget_innercolor}"/></g><clipPath id="ecR4mvIWebU9"><rect width="70" height="91.7828" rx="0" ry="0" fill="#fff"/></clipPath></g></svg></span>`
							}];
							let currentIcon = widgetSVGs.find(icon => icon.name === widgetSettings.svg);
							if (currentIcon && currentIcon.svg) {
								loader = document.createElement('a');
								loader.href = "javascript:void(0)";
								loader.className = "aa-cc-fix-icon-body-loader " + positionClass;
								loader.id = "aa-cc-fix-icon-body-loader";
								loader.setAttribute("aria-label", "Web Accessibility Initiative");
								loader.insertAdjacentHTML("beforeend", currentIcon.svg);
								loader.addEventListener("click", function(e) {
									e.preventDefault();
									e.stopPropagation();
								});

								// Make sure to append loader to DOM!
								document.body.appendChild(loader); // 👈 append somewhere visible

								style = document.createElement("style");
								style.id = "aa-cc-fix-icon-styles";
								style.textContent = `
        @media screen and (min-width:769px) {
          .aa-cc-top-left  {top: 6px;}
          .aa-cc-top-left :hover{top:16px;}

          .aa-cc-top-right {top: 6px;right:0px;}
          .aa-cc-top-right :hover{top: 16px;}
          
          .aa-cc-center-right  {top: 45.5%;right: 0;left: auto;}
          .aa-cc-center-right :hover{top: 44.5%;}

          .aa-cc-center-left {left:0px;top: 44.5%;}

          .aa-cc-bottom-left {left:0px; bottom: 15px;}

          .aa-cc-bottom-right :hover {bottom: ${widgetSettings.bottom_padding}px;}
          .aa-cc-bottom-right {right: 0;  bottom: 15px;}
        }
        @media screen and (max-width:768px) {
          .aa-cc-bottom-left {left:0px; bottom: 15px;}
          .aa-mm-cc-top-left  { top: 6px; }
          .aa-mm-cc-top-right  {top: 6px; right: 0; left: auto; }
          .aa-mm-cc-center-left  { left: 0; top: 45.5%; }
          .aa-mm-cc-center-right  { top: 45.5%; right: 0; left: auto; }
          .aa-mm-cc-bottom-left  { left: 0; bottom: 15px; }
          .aa-mm-cc-bottom-right  { right: 0; left: auto; bottom: 15px;}
        }
        #aa-cc-fix-icon-body-loader {
          display: inline-block;
          transition: all 0.5s;
          height:65px;
          position: fixed;
          padding:8px;
          z-index: 9999999;
          bottom:  ${(parseInt(widgetSettings.bottom_padding, 10) || 0) + 15}px;
        }
        #aa-cc-fix-icon-body-loader .aa-cc-iconimg {
          width: ${widgetSettings.size}px;
          height:${widgetSettings.size}px;
          text-align: center;
          display: flex;
          align-items: center;
          justify-content: center;
          border-radius:5px;
        }
        #aa-cc-fix-icon-body-loader svg {
          width: inherit;
          height: inherit;
        }
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
        .aa-cc-visually-hidden {
          position: absolute !important;
          height: 1px; width: 1px;
          overflow: hidden;
          clip: rect(1px, 1px, 1px, 1px);
          white-space: nowrap;
        }
        #aa-cc-fix-icon-body-loader .aa-cc-iconimg::before {
          content: "";
          position: absolute;
          width: calc(${widgetSettings.size}px + 10px);
          height: calc(${widgetSettings.size}px + 10px);
          border-radius: 50%;
          border: 4px solid transparent;
          border-top-color: ${widgetSettings.widget_outercolor};
          border-bottom-color: ${widgetSettings.widget_outercolor};
          animation: spin 1s linear infinite;
          z-index: 9999999;
        }

        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
      `;
								document.head.appendChild(style);


								// ---  Add Tooltip CSS if hover titles are enabled ---

								if (widgetSettings.widget_title_on_hover === 0) {
									let tooltipStyle = document.createElement('style');
									document.head.appendChild(tooltipStyle);

									let tooltipBefore = '';
									let tooltipAfter = '';
									let iconStyle = '';

									switch (widgetSettings.desktop_position) {
										// Tooltip appears on LEFT side (widget on right)
										case 'aa-cc-center-right':
										case 'aa-cc-bottom-right':
										case 'aa-cc-top-right':
											tooltipBefore = `
          top: 55% !important;
          right: unset !important;
          left: 0 !important;
          border-left: 6px solid ${widgetSettings.widget_outercolor} !important;
          border-right: 6px solid transparent !important;
        `;
											tooltipAfter = `
          top: 55% !important;
          right: 100% !important;
          left: unset !important;
        `;
											iconStyle = `.aa-cc-iconimg { margin-left: 8px !important; }`;
											break;

											// Tooltip appears on RIGHT side (widget on left)
										case 'aa-cc-center-left':
										case 'aa-cc-bottom-left':
										case 'aa-cc-top-left':
											tooltipBefore = `
          top: 55% !important;
          left: unset !important;
          right: 0 !important;
          border-right: 6px solid ${widgetSettings.widget_outercolor} !important;
          border-left: 6px solid transparent !important;
        `;
											tooltipAfter = `
          top: 55% !important;
          left: 100% !important;
          right: unset !important;
        `;
											iconStyle = `.aa-cc-iconimg { margin-right: 8px !important; }`;
											break;

											// Default fallback
										default:
											tooltipBefore = `
          top: 55% !important;
          left: -11px !important;
          border-left: 6px solid ${widgetSettings.widget_outercolor} !important;
          border-right: 6px solid transparent !important;
        `;
											tooltipAfter = `
          top: 55% !important;
          right: 85px !important;
        `;
											iconStyle = `.aa-cc-iconimg { margin-left: 8px !important; }`;
									}

									tooltipStyle.innerHTML = `
    @media (min-width: 1025px) {
      ${iconStyle}
      #aa-cc-fix-icon-body-loader {
        width: max-content !important;
        height: max-content !important;
      }
      #aa-cc-fix-icon-body-loader::before {
        content: "" !important;
        display: flex;
        position: absolute;
        transform: translateY(-50%) !important;
        width: 0;
        height: 0;
        opacity: 0;
        border-top: 6px solid transparent;
        border-bottom: 6px solid transparent;
        ${tooltipBefore}
      }
      #aa-cc-fix-icon-body-loader::after {
        content: "Accessibility Assistant";
        position: absolute;
        transform: translateY(-50%) !important;
        color: ${widgetSettings.widget_innercolor};
        background-color: ${widgetSettings.widget_outercolor};
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 13px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease, transform 0.25s ease;
        width: fit-content;
        ${tooltipAfter}
      }
      #aa-cc-fix-icon-body-loader:hover::after,
      #aa-cc-fix-icon-body-loader:hover::before {
        opacity: 1;
      }
  }
    `;
								}

								if (widgetSettings.widget_title_on_hover === 0) {
									// --- Create <style> dynamically ---
									var t = document.createElement('style');
									document.head.appendChild(t);

									let tooltipBefore = '';
									let tooltipAfter = '';
									let iconStyle = '';

									switch (widgetSettings.desktop_position) {
										// Tooltip appears on LEFT side (widget on right)
										case 'aa-cc-center-right':
										case 'aa-cc-bottom-right':
										case 'aa-cc-top-right':
											tooltipBefore = `
      top: 55% !important;
      right: unset !important;
      left: 0 !important;
      border-left: 6px solid ${widgetSettings.widget_outercolor} !important;
      border-right: 6px solid transparent !important;
    `;
											tooltipAfter = `
      top: 55% !important;
       right: 100% !important;
      left: unset !important;
    `;
											// Icon margin for right-side widget (tooltip on left)
											iconStyle = `
      .aa-cc-iconimg {
        margin-left: 8px !important;
      }
    `;
											break;

											// Tooltip appears on RIGHT side (widget on left)
										case 'aa-cc-center-left':
										case 'aa-cc-bottom-left':
										case 'aa-cc-top-left':
											tooltipBefore = `
      top: 55% !important;
      left: unset !important;
      right: 0 !important;
      border-right: 6px solid ${widgetSettings.widget_outercolor} !important;
      border-left: 6px solid transparent !important;
    `;
											tooltipAfter = `
      top: 55% !important;
      left: 100% !important;
      right: unset !important;
    `;
											// Icon margin for left-side widget (tooltip on right)
											iconStyle = `
      .aa-cc-iconimg {
        margin-right: 8px !important;
      }
    `;
											break;

											// Default fallback → tooltip on LEFT
										default:
											tooltipBefore = `
      top: 55% !important;
      left: -11px !important;
      border-left: 6px solid ${widgetSettings.widget_outercolor} !important;
      border-right: 6px solid transparent !important;
    `;
											tooltipAfter = `
      top: 55% !important;
      right: 85px !important;
    `;
											iconStyle = `
      .aa-cc-iconimg {
        margin-left: 8px !important;
      }
    `;
									}

									// --- Inject CSS dynamically ---
									t.innerHTML += `
              @media (min-width: 1025px) {
            ${iconStyle}
.aa-cc-fix-icon-body {
width: max-content !important;
height: max-content !important;
}
  #aa-cc-fix-icon-body::before {
    content: "" !important;
    display: flex;
    position: absolute;
    transform: translateY(-50%) !important;
    width: 0;
    height: 0;
    opacity: 0;
    border-top: 6px solid transparent;
    border-bottom: 6px solid transparent;
    ${tooltipBefore}
  }

  #aa-cc-fix-icon-body::after {
    content: "Accessibility Assistant";
    position: absolute;
    transform: translateY(-50%) !important;
    color: ${widgetSettings.widget_innercolor};
    background-color: ${widgetSettings.widget_outercolor};
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 13px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease, transform 0.25s ease;
    width: fit-content;
    ${tooltipAfter}
  }

  #aa-cc-fix-icon-body:hover::after,
  #aa-cc-fix-icon-body:hover::before {
    opacity: 1;
  }
            }
`;
								}


							}

						}
					}

					function removeLoader() {
						if (loader) {
							loader.remove();
							loader = null;
						}
						if (style) {
							style.remove();
							style = null;
						}
					}

					// Load the main script
					var scriptUrl = "<?php echo esc_url(get_option('accessibility_url')); ?>";
					if (scriptUrl) {
						insertLoader(); // show loader again during script injection
						var script = document.createElement('script');
						script.defer = true;
						script.src = scriptUrl + '?ver=' + Math.floor(Math.random() * 1000000);
						script.className = "ada-js";
						script.onload = function() {
							removeLoader();
						};
						script.onerror = function() {
							removeLoader();
						};
						document.head.appendChild(script);
					} else {
						removeLoader();
					}
				} catch (err) {
					console.error("Accessibility Assistant WP ERROR:", err);
				}
			})();
		</script>

<?php
	}

	public function register_shortcodes()
	{
		add_shortcode('current_admin_name', [$this, 'shortcode_current_admin_name']);
	}

	public function shortcode_current_admin_name()
	{
		$user = wp_get_current_user();
		return esc_html($user->display_name);
	}

	/**
	 * Map raw API data to widget settings format.
	 *
	 * @param array $widget_settings Raw data from API.
	 * @return array Formatted settings.
	 */
	private function map_widget_settings($widget_settings) {
		// Ensure nested indexes exist to prevent warnings
		$widget_settings['shop_text'] = $widget_settings['shop_text'] ?? [];

		// Helper closures for class names (moved from inside accessibility_addjsfooter)
		$get_desktop_class = function($position) {
			switch ($position) {
				case 1: return "aa-cc-top-left";
				case 2: return "aa-cc-top-right";
				case 3: return "aa-cc-center-left";
				case 4: return "aa-cc-center-right";
				case 5: return "aa-cc-bottom-left";
				case 6: return "aa-cc-bottom-right";
				default: return "aa-cc-bottom-right";
			}
		};

		$get_mobile_class = function($position) {
			switch ($position) {
				case 1: return "aa-mm-cc-top-left";
				case 2: return "aa-mm-cc-top-right";
				case 3: return "aa-mm-cc-center-left";
				case 4: return "aa-mm-cc-center-right";
				case 5: return "aa-mm-cc-bottom-left";
				case 6: return "aa-mm-cc-bottom-right";
				default: return "aa-mm-cc-bottom-right";
			}
		};

		return [
			"status"             => !empty($widget_settings['status']),
			"show_loader"        => isset($widget_settings['button_link_status']) && (int)$widget_settings['button_link_status'] === 1,

			"desktop_position"   => $get_desktop_class($widget_settings['position'] ?? 6),
			"mobile_position"    => $get_mobile_class($widget_settings['mobile_position'] ?? 6),

			// SAFE: shop_text exists? widget_size exists? else default 0
			"size"               => isset($widget_settings['shop_text']['widget_size'])
				? (int)$widget_settings['shop_text']['widget_size']
				: 0,

			"bottom_padding"     => $widget_settings['bottom_padding'] ?? 0,
			"widget_outercolor"  => $widget_settings['widget_outer_color'] ?? '#000',
			"widget_innercolor"  => $widget_settings['widget_inner_color'] ?? '#fff',
			"svg"                => $widget_settings['widget_icon'] ?? '',

			// Prevent undefined array key "plan"
			"plan_name"          => $widget_settings['plan'] ?? '',

			// Prevent undefined array key "hover_text"
			"widget_title_on_hover" => isset($widget_settings['shop_text']['hover_text'])
				? $widget_settings['shop_text']['hover_text']
				: ''
		];
	}
}
