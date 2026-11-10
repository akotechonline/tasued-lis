<?php
/**
 * Site footer: the Elementor "Site footer" template when published, otherwise the built-in one.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;
?>
</main>
<?php
if ( ! tl_render_site_part( 'footer' ) ) {
	echo tl_footer_html(); // phpcs:ignore WordPress.Security.EscapeOutput
}
wp_footer();
?>
</body>
</html>
