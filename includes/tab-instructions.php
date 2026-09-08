<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-li' ); ?></h2>

<p><?php esc_html_e( 'This plugin injects admin-defined content before, within, and after the main post loop on your site (archive pages, the blog index, search results, and so on) - useful for adverts, but any shortcode-enabled content can be used.', 'azrcrv-li' ); ?></p>

<ol>
	<li><?php esc_html_e( 'Open the Settings tab and tick "Activate" for each injection point you want to use.', 'azrcrv-li' ); ?></li>
	<li><?php esc_html_e( 'Enter the content to inject into the matching "Advert Code" field. Shortcodes are expanded, and a limited set of HTML tags/attributes is allowed (including script and ins tags, for advert network embed codes).', 'azrcrv-li' ); ?></li>
	<li><?php esc_html_e( 'For the within-loop advert, set "Position Within Loop" to how many posts should appear before it. For example, a value of 5 injects the advert immediately after the 5th post in the loop.', 'azrcrv-li' ); ?></li>
	<li><?php esc_html_e( 'Save the settings and view the front end of your site to confirm the content appears where expected.', 'azrcrv-li' ); ?></li>
</ol>

<h3><?php esc_html_e( 'Where does injection happen?', 'azrcrv-li' ); ?></h3>
<p>
	<?php esc_html_e( 'All three injection points only apply to the main query on a page (for example, the primary list of posts on an archive or search results page) - they will not appear inside secondary loops such as "related posts" sections or sidebar widgets.', 'azrcrv-li' ); ?>
</p>

<h3><?php esc_html_e( 'Multisite', 'azrcrv-li' ); ?></h3>
<p>
	<?php esc_html_e( 'On a multisite network, each site has its own independent Settings tab; there is no network-wide configuration - every site needs its own before/within/after-loop content configured separately.', 'azrcrv-li' ); ?>
</p>
