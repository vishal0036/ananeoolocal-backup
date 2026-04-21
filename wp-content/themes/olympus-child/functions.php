<?php

/* -------------------------------------------------------
 Enqueue CSS from child theme style.css
-------------------------------------------------------- */


function crum_child_css() {
	wp_enqueue_style( 'child-style', get_stylesheet_uri() );
}

add_action( 'wp_enqueue_scripts', 'crum_child_css', 99 );




/* -------------------------------------------------------
 You can add your custom functions below
-------------------------------------------------------- */
// do not delete this progress bar JS

add_action('wp_footer', 'tfccustomJsScript');
function tfccustomJsScript() {
 echo '
<script>
    jQuery(document).ready(function() {
        jQuery("#place_order").addClass("my-place-order");

        jQuery("form.checkout").on("submit", function(event) {
            event.preventDefault();
            setTimeout(function() {
                jQuery(".tfc-pBar").animate({ width: "32%" }, "1000");
            }, 2000);
             jQuery("html, body").scrollTop(0);
            jQuery(".tfc-my-progress-bar").show();
            jQuery(".tfc-nityday ").hide();
            jQuery(".tfc-nConfirm1").addClass("done");
         });
        if (window.location.href.indexOf("thank-you") > -1) {
            setTimeout(function() {
               jQuery(".tfc-nConfirm2").addClass("done");
            }, 1000);
            setTimeout(function() {
                jQuery(".tfc-pBar").animate({ width: "64%" }, "1000");
            }, 1000);
            setTimeout(function() {
                jQuery(".tfc-nConfirm3").addClass("done");
            }, 2000);
            setTimeout(function() {
                jQuery(".tfc-pBar").animate({ width: "96%" }, "1000");
            }, 2000);
           // setTimeout(function() {
              //   window.location.replace("https://www.ananeoowellness.com/members-dashboard/");
           // }, 2500);
        }
    }); 
</script>
 ';
}


add_action('wp_footer', 'add_custom_jquery_script');
function add_custom_jquery_script() {
    ?>
    <script>
        jQuery(document).ready(function($) {
            // Check for immediate shipping
            $('#immediate_shipping').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#delayed_shipping').prop('checked', false);
                }
            });

            // Check for delayed shipping
            $('#delayed_shipping').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#immediate_shipping').prop('checked', false);
                }
            });
        });

        jQuery(document).ready(function() {
            jQuery("#delayed_shipping").click(function(){
        jQuery("#delivery_date_field").toggle();

    });
    jQuery("#immediate_shipping").click(function(){
        jQuery("#delivery_date_field").hide();

    })
});
    </script>
    <?php
}


function delivery_date_settings_page() {
    ?>
    <div class="wrap">
        <h2>Delivery Date Settings</h2>
        <form method="post" action="options.php">
            <?php
            settings_fields('delivery_date_settings');
            do_settings_sections('delivery_date_settings');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}

function enable_delivery_date_field_callback() {
    $option = get_option('enable_delivery_date');
    echo "<input type='checkbox' name='enable_delivery_date' value='1' " . checked(1, $option, false) . " />";
}

function delivery_date_settings_init() {
    register_setting('delivery_date_settings', 'enable_delivery_date');

    add_settings_section(
        'delivery_date_section',
        'Enable Delivery Date',
        'enable_delivery_date_section_callback',
        'delivery_date_settings'
    );

    add_settings_field(
        'enable_delivery_date',
        'Enable Delivery Date',
        'enable_delivery_date_field_callback',
        'delivery_date_settings',
        'delivery_date_section'
    );
}
add_action('admin_init', 'delivery_date_settings_init');

function enable_delivery_date_section_callback() {
    echo 'Enable or disable the delivery date functionality.';
}

// Add a menu item for the settings page
function add_delivery_date_settings_page() {
    add_options_page(
        'Delivery Date Settings',
        'Delivery Date',
        'manage_options',
        'delivery_date_settings',
        'delivery_date_settings_page'
    );
}
add_action('admin_menu', 'add_delivery_date_settings_page');


function add_delivery_date_field() {
    if ( get_option( 'enable_delivery_date' ) ) {
        ?>
        <div id="delivery_date_field">
            <p class="form-row form-row-wide">
                <label for="delivery_date"><?php _e( 'CHOOSE A SHIPPING DATE', 'woocommerce' ); ?>&nbsp;<span class="required">*</span></label>
                <input type="date" class="input-text" name="delivery_date" id="delivery_date" />
            </p>
        </div>
        <?php
    }
}

add_action( 'woocommerce_checkout_before_customer_details', 'add_delivery_date_field', 25 );

function save_delivery_date( $order_id ) {
    if ( get_option( 'enable_delivery_date' ) ) {
        $delivery_date = isset( $_POST['delivery_date'] ) ? sanitize_text_field( $_POST['delivery_date'] ) : '';

        if ( ! empty( $delivery_date ) ) {
            update_post_meta( $order_id, 'Delivery Date', $delivery_date );
        }
    }
}

add_action( 'woocommerce_checkout_update_order_meta', 'save_delivery_date' );


function save_delivery_dates( $order_id ) {
    if ( get_option( 'enable_delivery_date' ) ) {
        $delivery_date = get_post_meta( $order_id, 'Delivery Date', true);

        if ( ! empty( $delivery_date ) ) {
            $order = wc_get_order( $order_id );
            $order->update_status( 'wc-on-hold', 'Order placed, waiting for delivery date: ' . $delivery_date );
        }
    }
}

add_action( 'woocommerce_thankyou', 'save_delivery_dates' );



// Check for orders to process each day
if (wp_next_scheduled( 'check_delivery_dates_daily' ) ) {
    //wp_schedule_event( time(), 'daily', 'check_delivery_dates_daily' );
}
add_action( 'check_delivery_dates_daily', 'check_delivery_dates' );

function check_delivery_dates() {
    if ( get_option( 'enable_delivery_date' ) ) {
        $args = array(
            'status' => 'on-hold',
            'return' => 'ids',
        );
        $orders = wc_get_orders( $args );
        foreach ( $orders as $order_id ) {
            $order         = wc_get_order( $order_id );
            $delivery_date = get_post_meta( $order_id, 'Delivery Date', true );
            $current_date = date( 'Y-m-d' );

            if ( ! empty( $delivery_date ) && $delivery_date == $current_date ) {
                $order->update_status( 'processing', 'Order processed, delivery date: ' . $delivery_date );
            }
        }
    }
}



// Save the custom checkbox values to the order
add_action( 'woocommerce_checkout_update_order_meta', 'save_shipping_options' );
function save_shipping_options( $order_id ) {
    if ( isset( $_POST['immediate_shipping'] ) ) {
        update_post_meta( $order_id, '_immediate_shipping', 'yes' );
    } else {
        update_post_meta( $order_id, '_immediate_shipping', 'no' );
    }

    if ( isset( $_POST['delayed_shipping'] ) ) {
        update_post_meta( $order_id, '_delayed_shipping', 'yes' );
    } else {
        update_post_meta( $order_id, '_delayed_shipping', 'no' );
    }

    // Save the delivery date
    if ( isset( $_POST['delivery_date'] ) ) {
        update_post_meta( $order_id, '_delivery_date', sanitize_text_field( $_POST['delivery_date'] ) );
    }
}

// Display the shipping options on the order admin page
add_action( 'woocommerce_admin_order_data_after_shipping_address', 'display_shipping_options_on_order_admin' );
function display_shipping_options_on_order_admin( $order ) {
    $immediate_shipping = get_post_meta( $order->get_id(), '_immediate_shipping', true );
    $delayed_shipping = get_post_meta( $order->get_id(), '_delayed_shipping', true );

    if ( $immediate_shipping === 'yes' ) {
        echo '<p><strong>Shipping Option:</strong> Ship my order immediately</p>';
    }

    if ( $delayed_shipping === 'yes' ) {
        echo '<p><strong>Shipping Option:</strong> Ship my order later, I still have products left</p>';
    }
}

// Custom query to sort orders by delivery date
add_filter( 'woocommerce_my_account_my_orders_query', 'custom_orders_query', 10, 1 );
function custom_orders_query( $args ) {
    $args['meta_query'] = array(
        array(
            'key' => '_delivery_date',
            'compare' => 'EXISTS',
        ),
    );

    $args['meta_key'] = '_delivery_date';
    $args['orderby'] = 'meta_value';
    $args['order'] = 'DESC';

    return $args;
}

function add_custom_checkboxes_before_billing() {
    ?>
    <div class="custom-checkboxes">
        <?php
        woocommerce_form_field( 'immediate_shipping', array(
            'type'  => 'checkbox',
            'class' => array( 'input-checkbox' ),
            'label' => __('Ship my order immediately'),
            'id'    => 'immediate_shipping', // Add ID to immediate shipping checkbox
        ), WC()->checkout->get_value( 'immediate_shipping' ));

        woocommerce_form_field( 'delayed_shipping', array(
            'type'  => 'checkbox',
            'class' => array( 'input-checkbox' ),
            'label' => __('Ship my order later, I still have products left'),
            'id'    => 'delayed_shipping', // Add ID to delayed shipping checkbox
        ), WC()->checkout->get_value( 'delayed_shipping' ));
        ?>
    </div>

    <?php
}
add_action( 'woocommerce_checkout_before_customer_details', 'add_custom_checkboxes_before_billing', 20 );





function custom_redirect() {
    global $wp;
    if ( $wp->request == 'shop' || $wp->request == 'checkout-page' || $wp->request == 'cart')  {
        // wp_redirect( 'http://localhost/stagingananeoo/', 301 ); 
        // exit;
    }
}
add_action( 'template_redirect', 'custom_redirect' );




  /* Block Unyson GitHub Timeout - Safe */                                      
  add_filter( 'pre_http_request', function( $false, $args, $url ) {             
      // Unyson GitHub block karo                                               
      if ( strpos( $url, 'github-api-cache.unyson.io' ) !== false ) {           
          return new WP_Error( 'http_request_not_executed', 'Blocked for speed' 
  );                                                                            
      }                                                                         
      return $false;                                                            
  }, 10, 3 ); 



 //add_filter( 'pre_http_request', function( $false, $args, $url ) {
      // Youzify block                                                          
     // if ( strpos( $url, 'youzify' ) !== false ) {
       //   return new WP_Error( 'http_request_not_executed', 'Blocked for speed' 
 // );                                                                            
     // }                                                                         
    //  return $false;                                                            
  // }, 10, 3 ); 




// My Dashboard name show in dashborad page
function user_first_name_shortcode() {
    $user = wp_get_current_user();

    if (!empty($user->first_name)) {
        return $user->first_name;
    } else {
        return $user->display_name;
    }
}
add_shortcode('user_first_name', 'user_first_name_shortcode');



// Helper function to check if login is from wp-admin
function is_login_from_wp_admin() {
    // Check GET and POST for redirect_to parameter
    $redirect_to = isset($_REQUEST['redirect_to']) ? $_REQUEST['redirect_to'] : '';

    // URL decode and check for wp-admin
    if (!empty($redirect_to)) {
        $decoded = urldecode($redirect_to);
        if (strpos($decoded, 'wp-admin') !== false) {
            return true;
        }
    }

    // Check HTTP_REFERER as fallback
    if (isset($_SERVER['HTTP_REFERER'])) {
        $referer = urldecode($_SERVER['HTTP_REFERER']);
        if (strpos($referer, 'wp-admin') !== false) {
            return true;
        }
    }

    return false;
}

// WooCommerce login redirect (only after login submit)
function force_dashboard_redirect($redirect, $user) {
    if (!empty($user) && !is_wp_error($user)) {
        // Check if logging in from wp-admin
        if (is_login_from_wp_admin()) {
            return admin_url(); // Stay in wp-admin
        }
        return home_url('/members-dashboard/');
    }
    return $redirect;
}
add_filter('woocommerce_login_redirect', 'force_dashboard_redirect', 99999999, 2);


// Default WP login redirect (only after login submit) - HIGHER PRIORITY than SureMembers
function custom_login_redirect($redirect_to, $request, $user) {
    if (!empty($user) && !is_wp_error($user)) {
        // Check if logging in from wp-admin
        if (is_login_from_wp_admin()) {
            return admin_url(); // Stay in wp-admin
        }
        return home_url('/members-dashboard/');
    }
    return $redirect_to;
}
add_filter('login_redirect', 'custom_login_redirect', 99999999, 3);

// Redirect to home page after logout
function logout_redirect_home() {
    return home_url('/');
}
add_filter('logout_redirect', 'logout_redirect_home', 999);

// Redirect wp-admin to login page (not logged in users)
function wp_admin_to_login_redirect() {
    if (is_admin() && !is_user_logged_in() && !wp_doing_ajax()) {
        $login_url = wp_login_url(admin_url()); // After login → wp-admin
        wp_redirect($login_url);
        exit;
    }
}
add_action('admin_init', 'wp_admin_to_login_redirect');
