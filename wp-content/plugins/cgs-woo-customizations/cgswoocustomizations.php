<?php
/*
Plugin Name: CGS WooCommerce Customizations
Plugin URI: https://cgscomputer.com
Description: A plugin that adds common modifications to WooCommerce
Author: Sharif Jameel
Version: 1.0
Author URI: https://cgscomputer.com
*/

/* force shipping address on all orders */
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_true', 50 );
/* end force shipping address on all orders */

?>