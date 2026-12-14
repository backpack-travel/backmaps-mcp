<?php
/**
 * WordPress Admin Settings page for Backmaps defaults and quick shortcode reference.
 *
 * @package Backmaps
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Backmaps_Settings {

	/**
	 * Hooks admin menu and settings registration.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_menu_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Registers Settings -> Backmaps page.
	 */
	public static function add_menu_page() {
		add_options_page(
			__( 'Backmaps Settings', 'backmaps' ),
			__( 'Backmaps', 'backmaps' ),
			'manage_options',
			'backmaps-settings',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Registers plugin option and fields using the WordPress Settings API.
	 */
	public static function register_settings() {
		register_setting(
			'backmaps_settings_group',
			BACKMAPS_OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				'default'           => array(),
			)
		);

		add_settings_section(
			'backmaps_defaults_section',
			__( 'Default Map Appearance', 'backmaps' ),
			function () {
				echo '<p>' . esc_html__( 'These defaults apply to all new Backmaps blocks and [backmaps] shortcodes unless overridden individually.', 'backmaps' ) . '</p>';
			},
			'backmaps-settings'
		);

		add_settings_field(
			'backmaps_preset',
			__( 'Map Style Preset', 'backmaps' ),
			array( __CLASS__, 'render_preset_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_theme',
			__( 'Color Theme', 'backmaps' ),
			array( __CLASS__, 'render_theme_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_layer',
			__( 'Base Layer', 'backmaps' ),
			array( __CLASS__, 'render_layer_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_lang',
			__( 'Map Language', 'backmaps' ),
			array( __CLASS__, 'render_lang_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_height',
			__( 'Default Height (px)', 'backmaps' ),
			array( __CLASS__, 'render_height_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_radius',
			__( 'Corner Radius (px)', 'backmaps' ),
			array( __CLASS__, 'render_radius_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_flags',
			__( 'Interaction & 3D Options', 'backmaps' ),
			array( __CLASS__, 'render_flags_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);

		add_settings_field(
			'backmaps_show_credit',
			__( 'Optional Attribution Link', 'backmaps' ),
			array( __CLASS__, 'render_credit_field' ),
			'backmaps-settings',
			'backmaps_defaults_section'
		);
	}

	/**
	 * Sanitizes submitted settings values.
	 *
	 * @param mixed $input Raw POST input.
	 * @return array<string, mixed>
	 */
	public static function sanitize_settings( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}

		$presets = array_keys( Backmaps_Renderer::get_allowed_presets() );
		$langs   = array_keys( Backmaps_Renderer::get_allowed_langs() );

		$preset = isset( $input['preset'] ) ? sanitize_text_field( (string) $input['preset'] ) : 'classic';
		$theme  = isset( $input['theme'] ) ? sanitize_text_field( (string) $input['theme'] ) : 'light';
		$layer  = isset( $input['layer'] ) ? sanitize_text_field( (string) $input['layer'] ) : 'vector';
		$lang   = isset( $input['lang'] ) ? sanitize_text_field( (string) $input['lang'] ) : 'auto';

		$height = isset( $input['height'] ) ? absint( $input['height'] ) : 460;
		$height = max( 200, min( 1200, $height ) );

		$radius = isset( $input['radius'] ) ? absint( $input['radius'] ) : 16;
		$radius = min( 40, $radius );

		return array(
			'preset'      => in_array( $preset, $presets, true ) ? $preset : 'classic',
			'theme'       => in_array( $theme, array( 'light', 'dark' ), true ) ? $theme : 'light',
			'layer'       => in_array( $layer, array( 'vector', 'terrain' ), true ) ? $layer : 'vector',
			'lang'        => in_array( $lang, $langs, true ) ? $lang : 'auto',
			'height'      => $height,
			'radius'      => $radius,
			'scroll'      => ! empty( $input['scroll'] ) ? 1 : 0,
			'view3d'      => ! empty( $input['view3d'] ) ? 1 : 0,
			'relief3d'    => ! empty( $input['relief3d'] ) ? 1 : 0,
			'show_credit' => ! empty( $input['show_credit'] ) ? 1 : 0,
		);
	}

	/**
	 * Renders preset dropdown.
	 */
	public static function render_preset_field() {
		$opts = backmaps_get_defaults();
		echo '<select name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[preset]">';
		foreach ( Backmaps_Renderer::get_allowed_presets() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( $opts['preset'], $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select>';
	}

	/**
	 * Renders theme dropdown.
	 */
	public static function render_theme_field() {
		$opts = backmaps_get_defaults();
		echo '<select name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[theme]">';
		echo '<option value="light"' . selected( $opts['theme'], 'light', false ) . '>' . esc_html__( 'Light', 'backmaps' ) . '</option>';
		echo '<option value="dark"' . selected( $opts['theme'], 'dark', false ) . '>' . esc_html__( 'Dark', 'backmaps' ) . '</option>';
		echo '</select>';
	}

	/**
	 * Renders layer dropdown.
	 */
	public static function render_layer_field() {
		$opts = backmaps_get_defaults();
		echo '<select name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[layer]">';
		echo '<option value="vector"' . selected( $opts['layer'], 'vector', false ) . '>' . esc_html__( 'Vector Map', 'backmaps' ) . '</option>';
		echo '<option value="terrain"' . selected( $opts['layer'], 'terrain', false ) . '>' . esc_html__( 'Terrain / Topo', 'backmaps' ) . '</option>';
		echo '</select>';
	}

	/**
	 * Renders language dropdown.
	 */
	public static function render_lang_field() {
		$opts = backmaps_get_defaults();
		echo '<select name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[lang]">';
		foreach ( Backmaps_Renderer::get_allowed_langs() as $key => $label ) {
			echo '<option value="' . esc_attr( $key ) . '"' . selected( $opts['lang'], $key, false ) . '>' . esc_html( $label ) . '</option>';
		}
		echo '</select>';
	}

	/**
	 * Renders height number field.
	 */
	public static function render_height_field() {
		$opts = backmaps_get_defaults();
		echo '<input type="number" min="200" max="1200" step="10" name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[height]" value="' . esc_attr( (string) $opts['height'] ) . '" class="small-text" /> px';
	}

	/**
	 * Renders border radius number field.
	 */
	public static function render_radius_field() {
		$opts = backmaps_get_defaults();
		echo '<input type="number" min="0" max="40" step="2" name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[radius]" value="' . esc_attr( (string) $opts['radius'] ) . '" class="small-text" /> px';
	}

	/**
	 * Renders interaction and 3D checkboxes.
	 */
	public static function render_flags_field() {
		$opts = backmaps_get_defaults();
		echo '<fieldset>';
		echo '<label><input type="checkbox" name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[scroll]" value="1"' . checked( 1, (int) $opts['scroll'], false ) . ' /> ' . esc_html__( 'Enable mouse-wheel zoom inside embeds (off by default for smoother page scrolling)', 'backmaps' ) . '</label><br />';
		echo '<label><input type="checkbox" name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[view3d]" value="1"' . checked( 1, (int) $opts['view3d'], false ) . ' /> ' . esc_html__( 'Enable 3D buildings by default', 'backmaps' ) . '</label><br />';
		echo '<label><input type="checkbox" name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[relief3d]" value="1"' . checked( 1, (int) $opts['relief3d'], false ) . ' /> ' . esc_html__( 'Enable 3D terrain relief by default', 'backmaps' ) . '</label>';
		echo '</fieldset>';
	}

	/**
	 * Renders opt-in credit checkbox (OFF by default).
	 */
	public static function render_credit_field() {
		$opts = backmaps_get_defaults();
		echo '<label><input type="checkbox" name="' . esc_attr( BACKMAPS_OPTION_NAME ) . '[show_credit]" value="1"' . checked( 1, (int) $opts['show_credit'], false ) . ' /> ' . esc_html__( 'Show a small "Map powered by Backmaps" caption below embedded maps (disabled by default)', 'backmaps' ) . '</label>';
	}

	/**
	 * Outputs the Settings -> Backmaps admin page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Backmaps – Interactive Maps & Travel Routes', 'backmaps' ); ?></h1>
			<p><?php echo esc_html__( 'Embed interactive world maps, 3D terrain, custom place markers, and multi-stop routes with zero API keys and zero billing quotas.', 'backmaps' ); ?></p>

			<form method="post" action="options.php">
				<?php
				settings_fields( 'backmaps_settings_group' );
				do_settings_sections( 'backmaps-settings' );
				submit_button();
				?>
			</form>

			<hr />
			<h2><?php echo esc_html__( 'Shortcode Examples', 'backmaps' ); ?></h2>
			<p><?php echo esc_html__( 'You can also use the native "Backmaps Map" block directly inside the Gutenberg Block Editor.', 'backmaps' ); ?></p>
			<table class="widefat striped" style="max-width: 900px;">
				<thead>
					<tr>
						<th><?php echo esc_html__( 'Use Case', 'backmaps' ); ?></th>
						<th><?php echo esc_html__( 'Shortcode', 'backmaps' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td><?php echo esc_html__( 'Single Place Pin', 'backmaps' ); ?></td>
						<td><code>[backmaps lat="13.75335" lng="100.50748" zoom="15" title="Wat Saket" desc="Golden Mount Temple" open="1"]</code></td>
					</tr>
					<tr>
						<td><?php echo esc_html__( 'Point-to-Point Route', 'backmaps' ); ?></td>
						<td><code>[backmaps from="Tbilisi" to="Yerevan" via="Dilijan" profile="car" height="500"]</code></td>
					</tr>
					<tr>
						<td><?php echo esc_html__( '3D Diorama Style', 'backmaps' ); ?></td>
						<td><code>[backmaps lat="41.0082" lng="28.9784" zoom="14" preset="diorama" view3d="1" theme="dark"]</code></td>
					</tr>
					<tr>
						<td><?php echo esc_html__( 'Saved Backmaps Share Link', 'backmaps' ); ?></td>
						<td><code>[backmaps share="YOUR_SHARE_ID" height="520"]</code></td>
					</tr>
				</tbody>
			</table>

			<p style="margin-top: 16px;">
				<a href="<?php echo esc_url( 'https://backmaps.app/api/' ); ?>" target="_blank" rel="noopener noreferrer" class="button button-secondary"><?php echo esc_html__( 'Open Interactive Backmaps Sandbox', 'backmaps' ); ?></a>
				<a href="<?php echo esc_url( 'https://backmaps.app/docs/' ); ?>" target="_blank" rel="noopener noreferrer" class="button button-link"><?php echo esc_html__( 'Documentation', 'backmaps' ); ?></a>
			</p>
		</div>
		<?php
	}
}
