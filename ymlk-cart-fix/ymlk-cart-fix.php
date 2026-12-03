<?php
/**
 * Plugin Name: YMLK Cart Fix
 * Description: Stops items disappearing from the cart when several add-to-cart requests happen at once. Each shopper's cart changes are processed one at a time. Developed by YMLK Technologies.
 * Version: 1.1.0
 * Author: YMLK Technologies
 * Author URI: https://ymlktechnologies.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/includes/class-updater.php';
YMLK_CF_GH_Updater::init( __FILE__, '1.1.0' );

/**
 * Is this request one that can change the cart?
 */
function ymlk_cart_fix_is_cart_request() {
	if ( isset( $_GET['wc-ajax'] ) ) {
		return true;
	}
	if ( isset( $_REQUEST['add-to-cart'] ) ) {
		return true;
	}
	if ( wp_doing_ajax() && isset( $_REQUEST['action'] ) && false !== stripos( (string) $_REQUEST['action'], 'cart' ) ) {
		return true;
	}
	if ( isset( $_SERVER['REQUEST_METHOD'] ) && 'POST' === $_SERVER['REQUEST_METHOD'] && ! is_admin() ) {
		return true;
	}
	return false;
}

/**
 * Take a per-shopper lock before WooCommerce loads the session (it does so on init, priority 0).
 */
add_action( 'plugins_loaded', function () {
	if ( defined( 'WP_CLI' ) || ( is_admin() && ! wp_doing_ajax() ) ) {
		return;
	}
	if ( ! ymlk_cart_fix_is_cart_request() ) {
		return;
	}
	$session = '';
	foreach ( $_COOKIE as $name => $value ) {
		if ( 0 === strpos( $name, 'wp_woocommerce_session_' ) ) {
			$parts   = explode( '|', (string) $value );
			$session = $parts[0];
			break;
		}
	}
	if ( '' === $session ) {
		return;
	}
	global $wpdb;
	$lock = 'ymlk_cart_' . md5( $session );
	$got  = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 10)', $lock ) );
	if ( '1' === (string) $got ) {
		$GLOBALS['ymlk_cart_fix_lock'] = $lock;
	}
}, 1 );

/**
 * Release the lock after WooCommerce has saved the session (it saves on shutdown, priority 20).
 */
add_action( 'shutdown', function () {
	if ( empty( $GLOBALS['ymlk_cart_fix_lock'] ) ) {
		return;
	}
	global $wpdb;
	$wpdb->query( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $GLOBALS['ymlk_cart_fix_lock'] ) );
	unset( $GLOBALS['ymlk_cart_fix_lock'] );
}, 1000 );