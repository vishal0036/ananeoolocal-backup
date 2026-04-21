<?php
/**
 * Fix login form compitablity
 *
 * @package olympus
 */

remove_action( 'wp_login', array( Sensei()->teacher, 'teacher_login_redirect') , 10 );