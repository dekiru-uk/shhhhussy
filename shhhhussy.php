<?php
/**
 * Plugin Name: Shhhhussy
 * Description: Disables the email notifications WordPress sends after automatic plugin and theme updates.
 * Version:     1.0.0
 * Author:      DEKIRU
 * License:     GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

// These cover both the success and failure emails. Core update emails are untouched.
add_filter( 'auto_plugin_update_send_email', '__return_false' );
add_filter( 'auto_theme_update_send_email', '__return_false' );
