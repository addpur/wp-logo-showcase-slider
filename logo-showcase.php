<?php
/**
 * Plugin Name: Logo Showcase Slider
 * Plugin URI: https://github.com/addpur/wp-logo-showcase-responsive-slider
 * Description: Responsive logo showcase slider and carousel for WordPress with shortcode and Gutenberg block support.
 * Author: addpur
 * Text Domain: wp-logo-showcase-responsive-slider-slider
 * Domain Path: /languages/
 * Version: 1.0.1
 * Author URI: https://github.com/addpur
 * Update URI: https://github.com/addpur/wp-logo-showcase-responsive-slider
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires at least: 5.8
 * Requires PHP: 7.4
 *
 * @package Logo Showcase Slider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if( ! defined( 'WPLS_VERSION' ) ) {
	define( 'WPLS_VERSION', '1.0.1' ); // Version of plugin
}
if ( ! defined( 'WPLS_SLUG' ) ) {
	define( 'WPLS_SLUG', 'wp-logo-showcase-responsive-slider' ); // Slug of plugin
}

if( ! defined( 'WPLS_DIR' ) ) {
	define( 'WPLS_DIR', dirname( __FILE__ ) ); // Plugin dir
}

if( ! defined( 'WPLS_URL' ) ) {
	define( 'WPLS_URL', plugin_dir_url( __FILE__ ) ); // Plugin url
}

if( ! defined( 'WPLS_PLUGIN_BASENAME' ) ) {
	define( 'WPLS_PLUGIN_BASENAME', plugin_basename( __FILE__ ) ); // plugin base name
}

if( ! defined( 'WPLS_POST_TYPE' ) ) {
	define( 'WPLS_POST_TYPE', 'logoshowcase' ); // Plugin Post Type
}

if( ! defined( 'WPLS_CAT_TYPE' ) ) {
	define( 'WPLS_CAT_TYPE', 'wplss_logo_showcase_cat' ); // Plugin Post Type
}

if( ! defined( 'WPLS_META_PREFIX' ) ) {
	define( 'WPLS_META_PREFIX', '_wpls_' ); // Plugin metabox prefix
}

/**
 * Load Text Domain
 * This gets the plugin ready for translation
 * 
 * @since 1.0.0
 */
function wpls_load_textdomain() {

	global $wp_version;

	// Set filter for plugin's languages directory
	$wpls_lang_dir = dirname( plugin_basename( __FILE__ ) ) . '/languages/';
	$wpls_lang_dir = apply_filters( 'wpls_languages_directory', $wpls_lang_dir );

	// Traditional WordPress plugin locale filter.
	$get_locale = get_locale();

	if ( $wp_version >= 4.7 ) {
		$get_locale = get_user_locale();
	}

	// Traditional WordPress plugin locale filter
	$locale = apply_filters( 'plugin_locale',  $get_locale, 'wp-logo-showcase-responsive-slider-slider' );
	$mofile = sprintf( '%1$s-%2$s.mo', 'wp-logo-showcase-responsive-slider-slider', $locale );

	// Setup paths to current locale file
	$mofile_global  = WP_LANG_DIR . '/plugins/' . basename( WPLS_DIR ) . '/' . $mofile;

	if ( file_exists( $mofile_global ) ) { // Look in global /wp-content/languages/plugin-name folder
		load_textdomain( 'wp-logo-showcase-responsive-slider-slider', $mofile_global );
	} else { // Load the default language files
		load_plugin_textdomain( 'wp-logo-showcase-responsive-slider-slider', false, $wpls_lang_dir );
	}
}
add_action('plugins_loaded', 'wpls_load_textdomain');

/**
 * Activation Hook
 * Register plugin activation hook.
 * 
 * @since 1.0.0
 */
register_activation_hook( __FILE__, 'wpls_install' );

/**
 * Deactivation Hook
 * Register plugin deactivation hook.
 * 
 * @since 1.0.0
 */
register_deactivation_hook( __FILE__, 'wpls_uninstall');

/**
 * Plugin Activation Function
 * Does the initial setup, sets the default values for the plugin options
 * 
 * @since 1.0.0
 */
function wpls_install() {

	// Register post type function
	wplss_logo_showcase_post_types();
	wplss_logo_showcase_taxonomies();

	// IMP need to flush rules for custom registered post type
	flush_rewrite_rules();
}

/**
 * Plugin Deactivation Function
 * Delete  plugin options
 * 
 * @since 1.0.0
 */
function wpls_uninstall() {
	
	// IMP need to flush rules for custom registered post type
	flush_rewrite_rules();
}

// Functions file
require_once( WPLS_DIR . '/includes/wpls-functions.php' );

// Post type file
require_once( WPLS_DIR . '/includes/wpls-post-types.php' );

// Admin file for pro vs free
require_once( WPLS_DIR . '/includes/admin/class-wpls-admin.php' );

// Script file
require_once( WPLS_DIR . '/includes/class-wpls-script.php' );

// Shortcode File
require_once( WPLS_DIR . '/includes/shortcode/wpls-logo-slider.php' );

// Gutenberg Block Initializer
if ( function_exists( 'register_block_type' ) ) {
	require_once( WPLS_DIR . '/includes/admin/supports/blocks/gutenberg-block.php' );
}

// GitHub Plugin Update Checker
if ( file_exists( WPLS_DIR . '/includes/plugin-update-checker/plugin-update-checker.php' ) ) {
	require_once WPLS_DIR . '/includes/plugin-update-checker/plugin-update-checker.php';
	$wpls_update_checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
		'https://github.com/addpur/wp-logo-showcase-responsive-slider/',
		__FILE__,
		'wp-logo-showcase-responsive-slider'
	);
	$wpls_update_checker->setBranch( 'main' );
	$wpls_update_checker->getVcsApi()->enableReleaseAssets();
}