<?php
/*
	loop injection functions - these are the callbacks that actually echo
	the configured advert content before, within and after the main post
	loop, run through do_shortcode() so shortcodes in the advert fields are
	expanded.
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
 * Advert injection before the loop.
 */
function inject_advert_before_loop( $query ) {

	$settings = get_settings();

	if ( 1 !== (int) $settings['loop_before_active'] ) {
		return;
	}

	if ( ! $query->is_main_query() ) {
		return;
	}

	echo do_shortcode( $settings['loop_before_advert'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-configured, wp_kses()'d on save; shortcode output is not further escapable without breaking intentional markup, matching the pre-2.0.0 plugin's behaviour.
}

/**
 * Advert injection within the loop.
 *
 * Fixes two bugs present in the pre-2.0.0 plugin:
 *
 * 1. Off-by-one position: WP_Query::$current_post is zero-indexed (0 for
 *    the first post), but "Position Within Loop" is a 1-indexed, human
 *    facing count ("how many posts before the advert"). The pre-2.0.0
 *    plugin compared the setting directly against the zero-indexed
 *    current_post, so a setting of "5" injected after the 6th post, not
 *    the 5th. Comparing against ($query->current_post + 1) fixes this.
 *
 * 2. Missing is_main_query() check: the pre-2.0.0 plugin hooked this onto
 *    'the_post' with the default $accepted_args (1), so it never received
 *    the WP_Query instance the hook actually fired for, and instead
 *    guarded itself by comparing the global $wp_query's current post
 *    against the post passed into the hook - a comparison that happens to
 *    usually (but not reliably) reject secondary/custom-query loops, since
 *    'the_post' fires for every WP_Query::the_post() call on the page, not
 *    just the main query. Accepting the real $query argument and checking
 *    is_main_query() directly (matching the before/after loop hooks below)
 *    removes that fragility.
 */
function inject_advert_within_loop( $post, $query ) {

	$settings = get_settings();

	if ( 1 !== (int) $settings['loop_within_active'] ) {
		return;
	}

	if ( ! $query->is_main_query() ) {
		return;
	}

	$one_indexed_post_number = $query->current_post + 1;

	if ( $one_indexed_post_number !== (int) $settings['loop_within_position'] ) {
		return;
	}

	echo do_shortcode( $settings['loop_within_advert'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-configured, wp_kses()'d on save; shortcode output is not further escapable without breaking intentional markup, matching the pre-2.0.0 plugin's behaviour.
}

/**
 * Advert injection after the loop.
 */
function inject_advert_after_loop( $query ) {

	$settings = get_settings();

	if ( 1 !== (int) $settings['loop_after_active'] ) {
		return;
	}

	if ( ! $query->is_main_query() ) {
		return;
	}

	echo do_shortcode( $settings['loop_after_advert'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- admin-configured, wp_kses()'d on save; shortcode output is not further escapable without breaking intentional markup, matching the pre-2.0.0 plugin's behaviour.
}
