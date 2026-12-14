<?php
/**
 * Plugin Name:       Backmaps – Interactive Maps & Travel Routes
 * Plugin URI:        https://backmaps.app/api/
 * Description:       Embed free, zero-API-key interactive world maps, 3D buildings, terrain, custom markers, and travel routes from Backmaps via Gutenberg block or shortcode.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Backpack.travel
 * Author URI:        https://backpack.travel/
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       backmaps
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BACKMAPS_VERSION', '1.0.0' );
define( 'BACKMAPS_PLUGIN_FILE', __FILE__ );
define( 'BACKMAPS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'BACKMAPS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'BACKMAPS_OPTION_NAME', 'backmaps_settings' );

require_once BACKMAPS_PLUGIN_DIR . 'includes/class-backmaps-renderer.php';
require_once BACKMAPS_PLUGIN_DIR . 'includes/class-backmaps-settings.php';

/**
 * Returns saved plugin default settings merged with fallback defaults.
 *
 * @return array<string, mixed>
 */
function backmaps_get_defaults() {
	$defaults = array(
		'theme'       => 'light',
		'preset'      => 'classic',
		'layer'       => 'vector',
		'lang'        => 'auto',
		'height'      => 460,
		'radius'      => 16,
		'scroll'      => 0,
		'view3d'      => 0,
		'relief3d'    => 0,
		'show_credit' => 0,
	);

	$saved = get_option( BACKMAPS_OPTION_NAME, array() );
	if ( ! is_array( $saved ) ) {
		return $defaults;
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Registers frontend stylesheet and Gutenberg block.
 */
function backmaps_init() {
	wp_register_style(
		'backmaps-style',
		BACKMAPS_PLUGIN_URL . 'assets/css/backmaps.css',
		array(),
		BACKMAPS_VERSION
	);

	wp_register_script(
		'backmaps-block-editor',
		BACKMAPS_PLUGIN_URL . 'blocks/map/editor.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		BACKMAPS_VERSION,
		true
	);

	wp_localize_script(
		'backmaps-block-editor',
		'backmapsBlockConfig',
		array(
			'defaults' => backmaps_get_defaults(),
			'presets'  => Backmaps_Renderer::get_allowed_presets(),
			'profiles' => Backmaps_Renderer::get_allowed_profiles(),
			'langs'    => Backmaps_Renderer::get_allowed_langs(),
		)
	);

	if ( function_exists( 'register_block_type' ) ) {
		register_block_type(
			BACKMAPS_PLUGIN_DIR . 'blocks/map',
			array(
				'render_callback' => 'backmaps_render_block',
			)
		);
	}

	add_shortcode( 'backmaps', 'backmaps_shortcode_handler' );
}
add_action( 'init', 'backmaps_init' );

/**
 * Renders the Gutenberg block on the frontend.
 *
 * @param array<string, mixed> $attributes Block attributes.
 * @return string
 */
function backmaps_render_block( $attributes ) {
	if ( ! is_array( $attributes ) ) {
		$attributes = array();
	}

	return Backmaps_Renderer::render( $attributes );
}

/**
 * Handles the [backmaps] shortcode.
 *
 * @param array<string, mixed>|string $atts Shortcode attributes.
 * @return string
 */
function backmaps_shortcode_handler( $atts ) {
	$defaults = backmaps_get_defaults();

	$pairs = array(
		'lat'       => '',
		'lng'       => '',
		'lon'       => '',
		'zoom'      => '',
		'z'         => '',
		'title'     => '',
		'desc'      => '',
		'open'      => '0',
		'from'      => '',
		'to'        => '',
		'via'       => '',
		'profile'   => 'car',
		'share'     => '',
		's'         => '',
		'q'         => '',
		'theme'     => $defaults['theme'],
		'preset'    => $defaults['preset'],
		'layer'     => $defaults['layer'],
		'lang'      => $defaults['lang'],
		'height'    => (string) $defaults['height'],
		'radius'    => (string) $defaults['radius'],
		'scroll'    => (string) $defaults['scroll'],
		'view3d'    => (string) $defaults['view3d'],
		'relief3d'  => (string) $defaults['relief3d'],
		'buttons'   => '',
		'credit'    => (string) $defaults['show_credit'],
		'classname' => '',
	);

	$merged = shortcode_atts( $pairs, is_array( $atts ) ? $atts : array(), 'backmaps' );

	return Backmaps_Renderer::render( $merged );
}

/**
 * Adds a quick Settings link on the Installed Plugins screen.
 *
 * @param array<int, string> $links Existing plugin action links.
 * @return array<int, string>
 */
function backmaps_plugin_action_links( $links ) {
	$settings_url  = admin_url( 'options-general.php?page=backmaps-settings' );
	$settings_link = '<a href="' . esc_url( $settings_url ) . '">' . esc_html__( 'Settings', 'backmaps' ) . '</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'backmaps_plugin_action_links' );

if ( is_admin() ) {
	Backmaps_Settings::init();
}
