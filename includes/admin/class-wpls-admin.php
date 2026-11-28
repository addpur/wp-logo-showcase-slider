<?php
/**
 * Admin Class
 *
 * Handles the Admin side functionality of plugin
 *
 * @package WP Logo Showcase Responsive Slider
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Wpls_Admin {

	function __construct() {

		// Action to add admin menu
		add_action( 'admin_menu', array($this, 'wpls_register_menu') );

		// Action to add metabox
		add_action( 'add_meta_boxes', array($this, 'wpls_post_sett_metabox'), 10, 2 );

		// Action to save metabox value
		add_action( 'save_post_'.WPLS_POST_TYPE, array($this, 'wpls_save_meta_box_data') );
		
		// Action to add custom column to Logo listing
		add_filter('manage_'.WPLS_CAT_TYPE.'_custom_column', array($this, 'wplss_logoshowcase_cat_columns'), 10, 3);
		
		// Action to add custom column data to Logo listing
		add_filter('manage_edit-'.WPLS_CAT_TYPE.'_columns', array($this, 'wplss_logoshowcase_cat_manage_columns') ); 
	}

	/**
	 * Function to add menu
	 * 
	 * @since 1.0.0
	 */
	function wpls_register_menu() {

		// How it Work Page
		add_submenu_page( 'edit.php?post_type='.WPLS_POST_TYPE, __( 'How It Works', 'wp-logo-showcase-responsive-slider-slider' ), __( 'How It Works', 'wp-logo-showcase-responsive-slider-slider' ), 'manage_options', 'wpls-designs', array( $this, 'wpls_designs_page' ) );
	}

	/**
	 * How It Work Page Html
	 * 
	 * @since 1.0
	 */
	function wpls_designs_page() {
		include_once( WPLS_DIR . '/includes/admin/settings/how-it-work.php' );
	}

	/**
	 * Post Settings Metabox
	 * 
	 * @since 2.5
	 */
	function wpls_post_sett_metabox( $post_type, $post ) {
		
		// Plugin Setting Metabox
		add_meta_box( 'wpls-post-metabox', __( 'Logo Showcase Slider - Settings', 'wp-logo-showcase-responsive-slider-slider' ), array( $this, 'wpls_post_sett_box_callback' ), WPLS_POST_TYPE, 'normal', 'high' );
	}

	/**
	 * Function to handle 'Add Link URL' metabox HTML
	 * 
	 * @since 2.5
	 */
	function wpls_post_sett_box_callback( $post ) {
		include_once( WPLS_DIR .'/includes/admin/metabox/wpls-post-setting-metabox.php');		
	}

	/**
	 * Function to save metabox values
	 * 
	 * @since 2.5
	 */
	function wpls_save_meta_box_data( $post_id ) {

		global $post_type;

		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )                	// Check Autosave
		|| ( ! isset( $_POST['post_ID'] ) || $post_id != absint( $_POST['post_ID'] ) )  	// Check Revision
		|| ( $post_type != WPLS_POST_TYPE )              				// Check if current post type is supported.
		|| ( ! isset( $_POST['wpls_meta_box_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpls_meta_box_nonce'] ) ), 'wpls_save_meta_box_data' ) )
		|| ( ! current_user_can( 'edit_post', $post_id ) ) ) {
			return $post_id;
		}

		$prefix		= WPLS_META_PREFIX; // Taking metabox prefix
		$logo_link 	= isset( $_POST[$prefix.'logo_link'] ) ? wpls_clean_url( wp_unslash( $_POST[$prefix.'logo_link'] ) ) : '';

		// Updating Post Meta
		update_post_meta( $post_id, 'wplss_slide_link', $logo_link );
	}

	/**
	 * Add custom column to Logo listing page
	 * 
	 * @since 1.0.0
	 */
	function wplss_logoshowcase_cat_columns($ouput, $column_name, $tax_id) {

		if( 'wpls_logo_shortcode' == $column_name ) {
			$ouput .= '[logoshowcase cat_id="' . esc_attr( $tax_id ). '"]';
		}

		return $ouput;
	}

	/**
	 * Add custom column data to Logo listing page
	 * 
	 * @since 1.0.0
	 */
	function wplss_logoshowcase_cat_manage_columns($columns) {

		$new_columns = array(
							'wpls_logo_shortcode' => esc_html__( 'Category Shortcode', 'wp-logo-showcase-responsive-slider-slider' )
						);

		$columns = wpls_logo_add_array( $columns, $new_columns, 2 );
		
		return $columns;
	}
}

$wpls_Admin = new Wpls_Admin();