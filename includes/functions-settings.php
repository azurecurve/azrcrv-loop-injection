<?php
/*
	settings functions - the before/within/after-loop advert settings are
	stored as a single option, shaped as:

	array(
		'loop_before_active'   => 1,
		'loop_within_active'   => 1,
		'loop_after_active'    => 1,
		'loop_within_position' => 5,
		'loop_before_advert'   => '',
		'loop_within_advert'   => '',
		'loop_after_advert'    => '',
	)

	This is unchanged from the pre-2.0.0 plugin's option shape, so upgrading
	keeps an existing configuration with no migration step. The pre-2.0.0
	'use_network_settings'/'use_network' keys are deliberately no longer
	read or written here - see the PRD for why the (non-functional)
	multisite network-settings feature was removed.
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

/**
 * Render the admin page (Settings/Instructions/Other Plugins, in tabs).
 */
function display_admin_page() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-li' ) );
	}

	echo '<div class="wrap ' . esc_attr( PLUGIN_HYPHEN ) . '-wrap">';
	echo '<h1>';
		echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="' . esc_attr( DEVELOPER_NAME ) . '" /></a>';
		echo esc_html( get_admin_page_title() );
	echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag, not a state-changing action.
	if ( isset( $_GET[ PLUGIN_HYPHEN . '-message' ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$message_key = sanitize_key( wp_unslash( $_GET[ PLUGIN_HYPHEN . '-message' ] ) );
		render_admin_notice( $message_key );
	}

	require_once __DIR__ . '/tabs-output.php';

	echo '</div>';
}

/**
 * Show a dismissible admin notice for a given message key, set via a
 * redirect query arg after a save action.
 */
function render_admin_notice( $message_key ) {

	$messages = array(
		'settings-saved' => array( 'success', __( 'Settings saved.', 'azrcrv-li' ) ),
		'invalid-nonce'  => array( 'error', __( 'Security check failed - please try again.', 'azrcrv-li' ) ),
	);

	if ( ! isset( $messages[ $message_key ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $message_key ];
	$css_class            = 'success' === $type ? 'notice-success' : 'notice-error';

	echo '<div class="notice ' . esc_attr( $css_class ) . ' is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Build a redirect URL back to the admin page with a status message.
 */
function redirect_with_message( $message_key, $extra_args = array() ) {
	$args = array_merge(
		array(
			'page'                      => PLUGIN_HYPHEN,
			PLUGIN_HYPHEN . '-message' => $message_key,
		),
		$extra_args
	);
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * The plugin's built-in default values - unchanged from the pre-2.0.0
 * plugin, so upgrading keeps the same default before/within/after-loop
 * configuration.
 */
function get_builtin_settings() {
	return array(
		'loop_before_active'   => 1,
		'loop_within_active'   => 1,
		'loop_after_active'    => 1,
		'loop_within_position' => 5,
		'loop_before_advert'   => '',
		'loop_within_advert'   => '',
		'loop_after_advert'    => '',
	);
}

/**
 * Get the saved settings, merged over the built-in defaults so every key is
 * always present even for a fresh install - matches the pre-2.0.0 plugin's
 * intent (it also called wp_parse_args()), kept here for consistency with
 * the rest of the azurecurve plugin family's rebuilt settings functions.
 */
function get_settings() {
	$stored = get_option( SETTINGS_OPTION_NAME, array() );

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	return wp_parse_args( $stored, get_builtin_settings() );
}

/**
 * Persist the settings.
 */
function save_settings( $settings ) {
	update_option( SETTINGS_OPTION_NAME, $settings );
}

/**
 * Get the allow-list of HTML tags/attributes permitted in the advert
 * fields, on top of the standard wp_kses_allowed_html() post-content
 * allow-list - unchanged from the pre-2.0.0 plugin, including the
 * <ins data-ad-*> attributes needed for AdSense-style advert markup.
 */
function get_allowed_tags() {

	$allowed_tags = wp_kses_allowed_html();

	$allowed_tags['table']['class']        = 1;
	$allowed_tags['table']['style']        = 1;
	$allowed_tags['tr']['class']           = 1;
	$allowed_tags['tr']['style']           = 1;
	$allowed_tags['th']['class']           = 1;
	$allowed_tags['th']['style']           = 1;
	$allowed_tags['td']['class']           = 1;
	$allowed_tags['td']['style']           = 1;
	$allowed_tags['p']['class']            = 1;
	$allowed_tags['p']['style']            = 1;
	$allowed_tags['ul']['class']           = 1;
	$allowed_tags['ul']['style']           = 1;
	$allowed_tags['ol']['class']           = 1;
	$allowed_tags['ol']['style']           = 1;
	$allowed_tags['li']['class']           = 1;
	$allowed_tags['li']['style']           = 1;
	$allowed_tags['div']['class']          = 1;
	$allowed_tags['div']['style']          = 1;
	$allowed_tags['div']['id']             = 1;
	$allowed_tags['div']['name']           = 1;
	$allowed_tags['span']['class']         = 1;
	$allowed_tags['span']['style']         = 1;
	$allowed_tags['span']['id']            = 1;
	$allowed_tags['span']['name']          = 1;
	$allowed_tags['script']['async']       = 1;
	$allowed_tags['script']['src']         = 1;
	$allowed_tags['ins']['class']          = 1;
	$allowed_tags['ins']['style']          = 1;
	$allowed_tags['ins']['data-ad-client']  = 1;
	$allowed_tags['ins']['data-ad-slot']    = 1;
	$allowed_tags['ins']['data-ad-format']  = 1;

	return $allowed_tags;
}

/**
 * Build a sanitized settings array from a submitted settings form ($_POST).
 */
function sanitize_settings_from_post( $post_data ) {

	$allowed = get_allowed_tags();

	$settings = array(
		'loop_before_active'   => isset( $post_data['loop_before_active'] ) ? 1 : 0,
		'loop_within_active'   => isset( $post_data['loop_within_active'] ) ? 1 : 0,
		'loop_after_active'    => isset( $post_data['loop_after_active'] ) ? 1 : 0,
		'loop_within_position' => isset( $post_data['loop_within_position'] ) ? absint( $post_data['loop_within_position'] ) : get_builtin_settings()['loop_within_position'],
		'loop_before_advert'   => isset( $post_data['loop_before_advert'] ) ? wp_kses( $post_data['loop_before_advert'], $allowed ) : '',
		'loop_within_advert'   => isset( $post_data['loop_within_advert'] ) ? wp_kses( $post_data['loop_within_advert'], $allowed ) : '',
		'loop_after_advert'    => isset( $post_data['loop_after_advert'] ) ? wp_kses( $post_data['loop_after_advert'], $allowed ) : '',
	);

	return $settings;
}

/**
 * Handle the "Save Settings" form on the Settings tab.
 */
function handle_save_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-li' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce already verified above.
	$settings = sanitize_settings_from_post( wp_unslash( $_POST ) );

	save_settings( $settings );

	redirect_with_message( 'settings-saved' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_settings', __NAMESPACE__ . '\\handle_save_settings' );
