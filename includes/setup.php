<?php
/*
	setup - registration of activation/deactivation hooks, actions and
	filters. The admin_post_azrcrv_li_save_settings handler is registered
	directly in functions-settings.php, alongside the functions it calls.

	Compared to the pre-2.0.0 plugin, this file deliberately does NOT
	register:
	  - 'network_admin_menu' / 'network_admin_edit_azrcrv_li_save_network_options'
	    (the multisite "network settings" feature was removed - it never
	    worked: the save handler it pointed at was never defined, and the
	    "Use Network Settings" option it displayed was read under one key
	    but saved under another. See the PRD for details.)
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\LoopInjection;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

// Activation / deactivation.
register_activation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\activate_plugin' );
register_deactivation_hook( PLUGIN_FILE, __NAMESPACE__ . '\\deactivate_plugin' );

// Admin menu.
add_action( 'admin_menu', __NAMESPACE__ . '\\create_admin_menu' );
add_filter( 'plugin_action_links_' . plugin_basename( PLUGIN_FILE ), __NAMESPACE__ . '\\add_plugin_action_link', 10, 2 );

// Update Manager: tell it where to find this plugin's own icon/banner
// images (assets/images) rather than falling back to a generic default.
// Scoped to this plugin's own slug (unlike the pre-2.0.0 plugin, which
// hooked the generic, unscoped codepotent_update_manager_image_path/_url
// filters that fire for every azurecurve plugin's image lookups, relying
// on the strpos() guard inside the callback to filter out other plugins).
$plugin_slug_for_um = plugin_basename( trim( PLUGIN_FILE ) );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_path', __NAMESPACE__ . '\\custom_image_path' );
add_filter( 'codepotent_update_manager_' . $plugin_slug_for_um . '_image_url', __NAMESPACE__ . '\\custom_image_url' );

// Admin assets.
add_action( 'admin_enqueue_scripts', __NAMESPACE__ . '\\enqueue_admin_assets' );

// Language.
add_action( 'plugins_loaded', __NAMESPACE__ . '\\load_languages' );

// Loop injection: before/within/after the main post loop.
//
// inject_advert_within_loop() is registered with $accepted_args = 2 so it
// receives the WP_Query instance the 'the_post' hook actually fired for -
// the pre-2.0.0 plugin left this at the default of 1 and fell back to
// inspecting the global $wp_query instead, which was the root cause of the
// "middle of loop" bug fixed in that function (see functions-loop-injection.php).
add_action( 'loop_start', __NAMESPACE__ . '\\inject_advert_before_loop' );
add_action( 'the_post', __NAMESPACE__ . '\\inject_advert_within_loop', 10, 2 );
add_action( 'loop_end', __NAMESPACE__ . '\\inject_advert_after_loop' );
