<?php
/**
 * Plugin Name: Shhhhussy
 * Description: Loads Shhhhussy, which disables plugin and theme auto-update emails.
 */

defined( 'ABSPATH' ) || exit;

if ( is_readable( __DIR__ . '/shhhhussy/shhhhussy.php' ) ) {
	require_once __DIR__ . '/shhhhussy/shhhhussy.php';
}
