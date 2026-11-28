<?php
/**
 * Function Custom meta box for slider link
 * 
 * @package WP Logo Showcase Responsive Slider
 * @since 1.2.8
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $post;

$prefix		= WPLS_META_PREFIX; // Metabox prefix
$logo_link	= get_post_meta( $post->ID, 'wplss_slide_link', true );
wp_nonce_field( 'wpls_save_meta_box_data', 'wpls_meta_box_nonce' );
?>

<table class="form-table wpls-metabox-table">
	<tbody>
		<tr>
			<th>
				<label for="wpls-logo-link"><?php esc_html_e( 'Logo Link', 'wp-logo-showcase-responsive-slider-slider' ); ?></label>
			</th>
			<td>
				<input type="url" value="<?php echo esc_url( $logo_link ); ?>" class="large-text wpls-logo-link" id="wpls-logo-link" name="<?php echo esc_attr( $prefix ); ?>logo_link" /><br/>
				<span class="description"><?php esc_html_e('Enter link URL for logo. i.e.', 'wp-logo-showcase-responsive-slider-slider'); ?> https://example.com/</span>
			</td>
		</tr>
	</tbody>
</table><!-- end .wpls-metabox-table -->