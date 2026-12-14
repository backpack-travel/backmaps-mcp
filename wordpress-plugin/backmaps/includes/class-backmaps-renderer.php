<?php
/**
 * Safe Backmaps iframe renderer for Gutenberg block and [backmaps] shortcode.
 *
 * @package Backmaps
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Backmaps_Renderer {

	/**
	 * Base Backmaps embed URL.
	 */
	const EMBED_BASE_URL = 'https://backmaps.app/map/';

	/**
	 * Allowed Backmaps visual presets.
	 *
	 * @return array<string, string>
	 */
	public static function get_allowed_presets() {
		return array(
			'classic'   => __( 'Classic', 'backmaps' ),
			'diorama'   => __( 'Diorama (3D)', 'backmaps' ),
			'atlas70'   => __( 'Atlas 70s', 'backmaps' ),
			'blueprint' => __( 'Blueprint', 'backmaps' ),
			'eco'       => __( 'Eco / Nature', 'backmaps' ),
			'retro'     => __( 'Retro', 'backmaps' ),
			'mono'      => __( 'Monochrome', 'backmaps' ),
			'comic'     => __( 'Comic', 'backmaps' ),
			'medieval'  => __( 'Medieval', 'backmaps' ),
			'pirate'    => __( 'Pirate', 'backmaps' ),
			'ribbon'    => __( 'Ribbon', 'backmaps' ),
			'starship'  => __( 'Starship', 'backmaps' ),
		);
	}

	/**
	 * Allowed routing profiles.
	 *
	 * @return array<string, string>
	 */
	public static function get_allowed_profiles() {
		return array(
			'car'     => __( 'Driving (Car)', 'backmaps' ),
			'foot'    => __( 'Walking (Foot)', 'backmaps' ),
			'bike'    => __( 'Cycling (Bike)', 'backmaps' ),
			'scooter' => __( 'Scooter / Moto', 'backmaps' ),
		);
	}

	/**
	 * Allowed map interface languages.
	 *
	 * @return array<string, string>
	 */
	public static function get_allowed_langs() {
		return array(
			'auto' => __( 'Auto (WordPress Site Language)', 'backmaps' ),
			'en'   => 'English (en)',
			'ru'   => 'Русский (ru)',
			'de'   => 'Deutsch (de)',
			'es'   => 'Español (es)',
			'fr'   => 'Français (fr)',
			'it'   => 'Italiano (it)',
			'pt'   => 'Português (pt)',
			'tr'   => 'Türkçe (tr)',
			'zh'   => '中文 (zh)',
			'ja'   => '日本語 (ja)',
			'ko'   => '한국어 (ko)',
			'ar'   => 'العربية (ar)',
			'fa'   => 'فارسی (fa)',
			'hi'   => 'हिन्दी (hi)',
		);
	}

	/**
	 * Normalizes a truthy/falsy flag from shortcode or block attributes.
	 *
	 * @param mixed $value Raw attribute value.
	 * @return bool
	 */
	private static function to_bool( $value ) {
		if ( is_bool( $value ) ) {
			return $value;
		}
		$str = strtolower( trim( (string) $value ) );
		return in_array( $str, array( '1', 'true', 'yes', 'on' ), true );
	}

	/**
	 * Extracts a Backmaps short share ID from either a raw ID or full backmaps.app URL.
	 *
	 * @param string $raw Raw share input.
	 * @return string
	 */
	private static function extract_share_id( $raw ) {
		$raw = trim( (string) $raw );
		if ( '' === $raw ) {
			return '';
		}

		if ( false !== strpos( $raw, '://' ) ) {
			$parsed = wp_parse_url( $raw );
			if ( ! empty( $parsed['query'] ) ) {
				parse_str( $parsed['query'], $qs );
				if ( ! empty( $qs['s'] ) && is_string( $qs['s'] ) ) {
					$raw = trim( $qs['s'] );
				}
			} elseif ( ! empty( $parsed['path'] ) ) {
				$segments = array_values( array_filter( explode( '/', trim( $parsed['path'], '/' ) ) ) );
				if ( ! empty( $segments ) ) {
					$last = end( $segments );
					if ( 'map' !== $last ) {
						$raw = $last;
					}
				}
			}
		}

		$clean = preg_replace( '/[^A-Za-z0-9_-]/', '', $raw );
		return is_string( $clean ) ? substr( $clean, 0, 64 ) : '';
	}

	/**
	 * Resolves effective 2-letter language code.
	 *
	 * @param string $lang Requested language or 'auto'.
	 * @return string
	 */
	private static function resolve_lang( $lang ) {
		$lang    = strtolower( trim( (string) $lang ) );
		$allowed = array_keys( self::get_allowed_langs() );

		if ( '' === $lang || 'auto' === $lang ) {
			$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
			$code   = strtolower( substr( (string) $locale, 0, 2 ) );
			return in_array( $code, $allowed, true ) && 'auto' !== $code ? $code : 'en';
		}

		return in_array( $lang, $allowed, true ) ? $lang : 'en';
	}

	/**
	 * Builds the validated Backmaps iframe URL from attributes.
	 *
	 * @param array<string, mixed> $atts Map attributes.
	 * @return string
	 */
	public static function build_embed_url( $atts ) {
		$defaults = backmaps_get_defaults();
		$params   = array( 'embed' => '1' );
		$mode     = isset( $atts['mode'] ) ? strtolower( trim( (string) $atts['mode'] ) ) : '';

		// Shared Backmaps short link/ID (takes precedence for saved multi-day maps).
		$share_raw = ! empty( $atts['share'] ) ? $atts['share'] : ( ! empty( $atts['s'] ) ? $atts['s'] : '' );
		$share_id  = self::extract_share_id( (string) $share_raw );

		// Point-to-point / multi-stop routing.
		$from = isset( $atts['from'] ) ? sanitize_text_field( (string) $atts['from'] ) : '';
		$to   = isset( $atts['to'] ) ? sanitize_text_field( (string) $atts['to'] ) : '';
		$via  = isset( $atts['via'] ) ? sanitize_text_field( (string) $atts['via'] ) : '';

		if ( 'share' === $mode || ( '' === $mode && '' !== $share_id ) ) {
			if ( '' !== $share_id ) {
				$params['s'] = $share_id;
			}
		} elseif ( 'route' === $mode || ( '' === $mode && '' !== $from && '' !== $to ) ) {
			if ( '' !== $from && '' !== $to ) {
				$params['from'] = substr( $from, 0, 120 );
				$params['to']   = substr( $to, 0, 120 );
				if ( '' !== $via ) {
					$params['via'] = substr( $via, 0, 240 );
				}
				$profile = isset( $atts['profile'] ) ? strtolower( trim( (string) $atts['profile'] ) ) : 'car';
				if ( array_key_exists( $profile, self::get_allowed_profiles() ) ) {
					$params['profile'] = $profile;
				}
			}
		} else {
			// Coordinates & single place pin mode.
			$lat_raw = isset( $atts['lat'] ) ? trim( (string) $atts['lat'] ) : '';
			$lng_raw = isset( $atts['lng'] ) && '' !== trim( (string) $atts['lng'] )
				? trim( (string) $atts['lng'] )
				: ( isset( $atts['lon'] ) ? trim( (string) $atts['lon'] ) : '' );

			if ( '' !== $lat_raw && '' !== $lng_raw && is_numeric( $lat_raw ) && is_numeric( $lng_raw ) ) {
				$lat = (float) $lat_raw;
				$lng = (float) $lng_raw;
				if ( $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180 ) {
					$params['lat'] = (string) round( $lat, 6 );
					$params['lng'] = (string) round( $lng, 6 );
				}
			}

			// Zoom.
			$zoom_raw = isset( $atts['z'] ) && '' !== trim( (string) $atts['z'] )
				? trim( (string) $atts['z'] )
				: ( isset( $atts['zoom'] ) ? trim( (string) $atts['zoom'] ) : '' );
			if ( '' !== $zoom_raw && is_numeric( $zoom_raw ) ) {
				$zoom        = max( 1.0, min( 20.0, (float) $zoom_raw ) );
				$params['z'] = (string) round( $zoom, 2 );
			} elseif ( isset( $params['lat'], $params['lng'] ) ) {
				$params['z'] = '14';
			}

			// Marker popup title / description / auto-open.
			$title = isset( $atts['title'] ) ? sanitize_text_field( (string) $atts['title'] ) : '';
			if ( '' !== $title ) {
				$params['title'] = substr( $title, 0, 140 );
			}

			$desc = isset( $atts['desc'] ) ? sanitize_text_field( (string) $atts['desc'] ) : '';
			if ( '' !== $desc ) {
				$params['desc'] = substr( $desc, 0, 320 );
			}

			if ( isset( $atts['open'] ) && self::to_bool( $atts['open'] ) ) {
				$params['open'] = '1';
			}

			// Place search query (optional).
			$q = isset( $atts['q'] ) ? sanitize_text_field( (string) $atts['q'] ) : '';
			if ( '' !== $q ) {
				$params['q'] = substr( $q, 0, 180 );
			}
		}

		// Visual style options.
		$theme = isset( $atts['theme'] ) ? strtolower( trim( (string) $atts['theme'] ) ) : (string) $defaults['theme'];
		if ( in_array( $theme, array( 'light', 'dark' ), true ) ) {
			$params['theme'] = $theme;
		}

		$preset = isset( $atts['preset'] ) ? strtolower( trim( (string) $atts['preset'] ) ) : (string) $defaults['preset'];
		if ( array_key_exists( $preset, self::get_allowed_presets() ) ) {
			$params['preset'] = $preset;
		}

		$layer = isset( $atts['layer'] ) ? strtolower( trim( (string) $atts['layer'] ) ) : (string) $defaults['layer'];
		if ( in_array( $layer, array( 'vector', 'terrain' ), true ) ) {
			$params['layer'] = $layer;
		}

		$lang_input     = isset( $atts['lang'] ) ? (string) $atts['lang'] : (string) $defaults['lang'];
		$params['lang'] = self::resolve_lang( $lang_input );

		$scroll           = isset( $atts['scroll'] ) ? self::to_bool( $atts['scroll'] ) : (bool) $defaults['scroll'];
		$params['scroll'] = $scroll ? '1' : '0';

		$view3d = isset( $atts['view3d'] ) ? self::to_bool( $atts['view3d'] ) : (bool) $defaults['view3d'];
		if ( $view3d ) {
			$params['view3d'] = '1';
		}

		$relief3d = isset( $atts['relief3d'] ) ? self::to_bool( $atts['relief3d'] ) : (bool) $defaults['relief3d'];
		if ( $relief3d ) {
			$params['relief3d'] = '1';
		}

		// Optional toolbar button allowlist (e.g., "qr,route,zoom,fullscreen" or "none").
		if ( ! empty( $atts['buttons'] ) ) {
			$raw_btns = strtolower( trim( (string) $atts['buttons'] ) );
			if ( 'none' === $raw_btns ) {
				$params['buttons'] = 'none';
			} else {
				$allowed_btns = array( 'qr', 'route', 'zoom', 'fullscreen', 'layers', 'locate' );
				$parts        = array_map( 'trim', explode( ',', $raw_btns ) );
				$valid_btns   = array_values( array_intersect( $parts, $allowed_btns ) );
				if ( ! empty( $valid_btns ) ) {
					$params['buttons'] = implode( ',', $valid_btns );
				}
			}
		}

		return add_query_arg( $params, self::EMBED_BASE_URL );
	}

	/**
	 * Renders the complete map container and lazy-loaded iframe HTML.
	 *
	 * @param array<string, mixed> $atts Map attributes.
	 * @return string
	 */
	public static function render( $atts ) {
		wp_enqueue_style( 'backmaps-style' );

		$defaults = backmaps_get_defaults();
		$src      = self::build_embed_url( $atts );

		$height = isset( $atts['height'] ) && '' !== trim( (string) $atts['height'] )
			? absint( $atts['height'] )
			: absint( $defaults['height'] );
		$height = max( 200, min( 1200, $height ) );

		$radius = isset( $atts['radius'] ) && '' !== trim( (string) $atts['radius'] )
			? absint( $atts['radius'] )
			: absint( $defaults['radius'] );
		$radius = min( 40, $radius );

		$iframe_title = ! empty( $atts['title'] )
			? sanitize_text_field( (string) $atts['title'] )
			: __( 'Interactive Backmaps map', 'backmaps' );

		$extra_class = '';
		if ( ! empty( $atts['className'] ) ) {
			$extra_class = ' ' . sanitize_html_class( (string) $atts['className'] );
		} elseif ( ! empty( $atts['classname'] ) ) {
			$extra_class = ' ' . sanitize_html_class( (string) $atts['classname'] );
		}

		$show_credit = isset( $atts['credit'] )
			? self::to_bool( $atts['credit'] )
			: (bool) $defaults['show_credit'];

		$wrapper_style = sprintf( 'border-radius: %dpx;', $radius );
		$iframe_style  = sprintf( 'height: %dpx; border-radius: %dpx;', $height, $radius );

		$html  = '<div class="backmaps-embed-wrap' . esc_attr( $extra_class ) . '" style="' . esc_attr( $wrapper_style ) . '">';
		$html .= '<iframe';
		$html .= ' class="backmaps-embed-iframe"';
		$html .= ' src="' . esc_url( $src ) . '"';
		$html .= ' width="100%"';
		$html .= ' height="' . esc_attr( (string) $height ) . '"';
		$html .= ' style="' . esc_attr( $iframe_style ) . '"';
		$html .= ' loading="lazy"';
		$html .= ' allow="fullscreen; geolocation; clipboard-write"';
		$html .= ' title="' . esc_attr( $iframe_title ) . '"';
		$html .= '></iframe>';

		// Strictly opt-in credit link (disabled by default per WordPress.org Guideline 10).
		if ( $show_credit ) {
			$html .= '<p class="backmaps-embed-credit">';
			$html .= esc_html__( 'Map powered by', 'backmaps' ) . ' ';
			$html .= '<a href="' . esc_url( 'https://backmaps.app/' ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Backmaps', 'backmaps' ) . '</a>';
			$html .= '</p>';
		}

		$html .= '</div>';

		return $html;
	}
}
