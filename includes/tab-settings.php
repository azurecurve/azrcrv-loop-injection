<?php
/*
	settings tab - lets the admin configure the before/within/after-loop
	advert content and, for the within-loop advert, how many posts should
	display before it appears.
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

$settings = get_settings();
?>

<p><?php esc_html_e( 'Loop Injection supports injection of adverts before, within and after the loop. Changes apply immediately after saving.', 'azrcrv-li' ); ?></p>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_save_settings" />
	<?php wp_nonce_field( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ); ?>

	<table class="form-table azrcrv-li-settings" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Activate Before Loop', 'azrcrv-li' ); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><span><?php esc_html_e( 'Activate Before Loop', 'azrcrv-li' ); ?></span></legend>
						<label for="loop_before_active"><input name="loop_before_active" type="checkbox" id="loop_before_active" value="1" <?php checked( 1, $settings['loop_before_active'] ); ?> /><?php esc_html_e( 'Activate advert injection before loop.', 'azrcrv-li' ); ?></label>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Advert Code Before Loop', 'azrcrv-li' ); ?></th>
				<td>
					<textarea name="loop_before_advert" rows="10" cols="100" id="loop_before_advert" class="large-text code"><?php echo esc_textarea( $settings['loop_before_advert'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Advert code to inject before loop.', 'azrcrv-li' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Activate Within Loop', 'azrcrv-li' ); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><span><?php esc_html_e( 'Activate Within Loop', 'azrcrv-li' ); ?></span></legend>
						<label for="loop_within_active"><input name="loop_within_active" type="checkbox" id="loop_within_active" value="1" <?php checked( 1, $settings['loop_within_active'] ); ?> /><?php esc_html_e( 'Activate advert injection within loop.', 'azrcrv-li' ); ?></label>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="loop_within_position"><?php esc_html_e( 'Position Within Loop', 'azrcrv-li' ); ?></label></th>
				<td>
					<input type="text" inputmode="numeric" name="loop_within_position" id="loop_within_position" value="<?php echo esc_attr( $settings['loop_within_position'] ); ?>" class="small-text" />
					<p class="description"><?php esc_html_e( 'How many posts should be displayed before advert injection - e.g. "5" injects the advert immediately after the 5th post.', 'azrcrv-li' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Advert Code Within Loop', 'azrcrv-li' ); ?></th>
				<td>
					<textarea name="loop_within_advert" rows="10" cols="100" id="loop_within_advert" class="large-text code"><?php echo esc_textarea( $settings['loop_within_advert'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Advert code to inject within loop.', 'azrcrv-li' ); ?></p>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Activate After Loop', 'azrcrv-li' ); ?></th>
				<td>
					<fieldset>
						<legend class="screen-reader-text"><span><?php esc_html_e( 'Activate After Loop', 'azrcrv-li' ); ?></span></legend>
						<label for="loop_after_active"><input name="loop_after_active" type="checkbox" id="loop_after_active" value="1" <?php checked( 1, $settings['loop_after_active'] ); ?> /><?php esc_html_e( 'Activate advert injection after loop.', 'azrcrv-li' ); ?></label>
					</fieldset>
				</td>
			</tr>
			<tr>
				<th scope="row"><?php esc_html_e( 'Advert Code After Loop', 'azrcrv-li' ); ?></th>
				<td>
					<textarea name="loop_after_advert" rows="10" cols="100" id="loop_after_advert" class="large-text code"><?php echo esc_textarea( $settings['loop_after_advert'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'Advert code to inject after loop.', 'azrcrv-li' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>

	<?php submit_button( __( 'Save Settings', 'azrcrv-li' ) ); ?>
</form>
