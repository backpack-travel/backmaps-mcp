( function ( wp ) {
	'use strict';

	var registerBlockType = wp.blocks.registerBlockType;
	var el                = wp.element.createElement;
	var Fragment          = wp.element.Fragment;
	var __                = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps     = wp.blockEditor.useBlockProps;
	var PanelBody         = wp.components.PanelBody;
	var TextControl       = wp.components.TextControl;
	var SelectControl     = wp.components.SelectControl;
	var ToggleControl     = wp.components.ToggleControl;
	var RangeControl      = wp.components.RangeControl;
	var Notice            = wp.components.Notice;

	var config = window.backmapsBlockConfig || {};

	function mapToOptions( obj, fallback ) {
		var src = obj || fallback || {};
		return Object.keys( src ).map( function ( key ) {
			return { value: key, label: src[ key ] };
		} );
	}

	function extractShareId( raw ) {
		if ( ! raw ) {
			return '';
		}
		var trimmed = String( raw ).trim();
		if ( trimmed.indexOf( '://' ) !== -1 ) {
			try {
				var parsed = new URL( trimmed );
				var s = parsed.searchParams.get( 's' );
				if ( s ) {
					trimmed = s;
				} else {
					var segs = parsed.pathname.split( '/' ).filter( Boolean );
					if ( segs.length && segs[ segs.length - 1 ] !== 'map' ) {
						trimmed = segs[ segs.length - 1 ];
					}
				}
			} catch ( e ) {
				// Keep raw value for sanitization below.
			}
		}
		return trimmed.replace( /[^A-Za-z0-9_-]/g, '' ).slice( 0, 64 );
	}

	function buildPreviewUrl( attrs ) {
		var url = new URL( 'https://backmaps.app/map/' );
		url.searchParams.set( 'embed', '1' );

		if ( attrs.mode === 'share' ) {
			var shareId = extractShareId( attrs.share );
			if ( shareId ) {
				url.searchParams.set( 's', shareId );
			}
		} else if ( attrs.mode === 'route' ) {
			if ( attrs.from && attrs.to ) {
				url.searchParams.set( 'from', attrs.from.trim() );
				url.searchParams.set( 'to', attrs.to.trim() );
				if ( attrs.via && attrs.via.trim() ) {
					url.searchParams.set( 'via', attrs.via.trim() );
				}
				url.searchParams.set( 'profile', attrs.profile || 'car' );
			}
		} else {
			if ( attrs.lat && attrs.lng ) {
				url.searchParams.set( 'lat', String( attrs.lat ).trim() );
				url.searchParams.set( 'lng', String( attrs.lng ).trim() );
			}
			if ( attrs.zoom ) {
				url.searchParams.set( 'z', String( attrs.zoom ).trim() );
			}
			if ( attrs.title && attrs.title.trim() ) {
				url.searchParams.set( 'title', attrs.title.trim() );
			}
			if ( attrs.desc && attrs.desc.trim() ) {
				url.searchParams.set( 'desc', attrs.desc.trim() );
			}
			if ( attrs.open ) {
				url.searchParams.set( 'open', '1' );
			}
		}

		url.searchParams.set( 'theme', attrs.theme || 'light' );
		url.searchParams.set( 'preset', attrs.preset || 'classic' );
		url.searchParams.set( 'layer', attrs.layer || 'vector' );
		if ( attrs.lang && attrs.lang !== 'auto' ) {
			url.searchParams.set( 'lang', attrs.lang );
		}
		url.searchParams.set( 'scroll', attrs.scroll ? '1' : '0' );
		if ( attrs.view3d ) {
			url.searchParams.set( 'view3d', '1' );
		}
		if ( attrs.relief3d ) {
			url.searchParams.set( 'relief3d', '1' );
		}

		return url.toString();
	}

	registerBlockType( 'backmaps/map', {
		edit: function ( props ) {
			var attrs      = props.attributes;
			var setAttrs   = props.setAttributes;
			var blockProps = useBlockProps( { className: 'backmaps-editor-block' } );
			var previewUrl = buildPreviewUrl( attrs );
			var height     = Number( attrs.height ) || 460;
			var radius     = Number( attrs.radius ) >= 0 ? Number( attrs.radius ) : 16;

			var presetOptions = mapToOptions( config.presets, {
				classic: 'Classic',
				diorama: 'Diorama (3D)',
				atlas70: 'Atlas 70s',
				blueprint: 'Blueprint',
				eco: 'Eco / Nature',
				retro: 'Retro',
				mono: 'Monochrome',
				comic: 'Comic',
				medieval: 'Medieval',
				pirate: 'Pirate',
				ribbon: 'Ribbon',
				starship: 'Starship'
			} );

			var profileOptions = mapToOptions( config.profiles, {
				car: 'Driving (Car)',
				foot: 'Walking (Foot)',
				bike: 'Cycling (Bike)',
				scooter: 'Scooter / Moto'
			} );

			var langOptions = mapToOptions( config.langs, {
				auto: 'Auto (Site Language)',
				en: 'English (en)',
				ru: 'Русский (ru)'
			} );

			var modeControls = [];
			if ( attrs.mode === 'route' ) {
				modeControls.push(
					el( TextControl, {
						key: 'from',
						label: __( 'From (Origin)', 'backmaps' ),
						value: attrs.from,
						placeholder: 'Tbilisi',
						onChange: function ( val ) { setAttrs( { from: val } ); }
					} ),
					el( TextControl, {
						key: 'to',
						label: __( 'To (Destination)', 'backmaps' ),
						value: attrs.to,
						placeholder: 'Yerevan',
						onChange: function ( val ) { setAttrs( { to: val } ); }
					} ),
					el( TextControl, {
						key: 'via',
						label: __( 'Via Waypoints (optional, | separated)', 'backmaps' ),
						value: attrs.via,
						placeholder: 'Dilijan|Sevan',
						onChange: function ( val ) { setAttrs( { via: val } ); }
					} ),
					el( SelectControl, {
						key: 'profile',
						label: __( 'Travel Mode', 'backmaps' ),
						value: attrs.profile,
						options: profileOptions,
						onChange: function ( val ) { setAttrs( { profile: val } ); }
					} )
				);
			} else if ( attrs.mode === 'share' ) {
				modeControls.push(
					el( TextControl, {
						key: 'share',
						label: __( 'Backmaps Share Link or Short ID', 'backmaps' ),
						help: __( 'Paste a saved map link from backmaps.app or its short ID.', 'backmaps' ),
						value: attrs.share,
						placeholder: 'https://backmaps.app/map/?s=abc123',
						onChange: function ( val ) { setAttrs( { share: val } ); }
					} )
				);
			} else {
				modeControls.push(
					el( TextControl, {
						key: 'lat',
						label: __( 'Latitude', 'backmaps' ),
						value: attrs.lat,
						placeholder: '41.0082',
						onChange: function ( val ) { setAttrs( { lat: val } ); }
					} ),
					el( TextControl, {
						key: 'lng',
						label: __( 'Longitude', 'backmaps' ),
						value: attrs.lng,
						placeholder: '28.9784',
						onChange: function ( val ) { setAttrs( { lng: val } ); }
					} ),
					el( TextControl, {
						key: 'zoom',
						label: __( 'Zoom (1–20)', 'backmaps' ),
						value: attrs.zoom,
						placeholder: '13',
						onChange: function ( val ) { setAttrs( { zoom: val } ); }
					} ),
					el( TextControl, {
						key: 'title',
						label: __( 'Marker Title (optional)', 'backmaps' ),
						value: attrs.title,
						placeholder: 'Historic Center',
						onChange: function ( val ) { setAttrs( { title: val } ); }
					} ),
					el( TextControl, {
						key: 'desc',
						label: __( 'Popup Description (optional)', 'backmaps' ),
						value: attrs.desc,
						onChange: function ( val ) { setAttrs( { desc: val } ); }
					} ),
					el( ToggleControl, {
						key: 'open',
						label: __( 'Open marker popup automatically', 'backmaps' ),
						checked: !! attrs.open,
						onChange: function ( val ) { setAttrs( { open: val } ); }
					} )
				);
			}

			var needsSetupNotice =
				( attrs.mode === 'route' && ( ! attrs.from || ! attrs.to ) ) ||
				( attrs.mode === 'share' && ! extractShareId( attrs.share ) );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: __( 'Map Source', 'backmaps' ), initialOpen: true },
						el( SelectControl, {
							label: __( 'Embed Mode', 'backmaps' ),
							value: attrs.mode,
							options: [
								{ value: 'place', label: __( 'Coordinates & Place Pin', 'backmaps' ) },
								{ value: 'route', label: __( 'Point-to-Point Route', 'backmaps' ) },
								{ value: 'share', label: __( 'Saved Backmaps Link / ID', 'backmaps' ) }
							],
							onChange: function ( val ) { setAttrs( { mode: val } ); }
						} ),
						modeControls
					),
					el(
						PanelBody,
						{ title: __( 'Style & Display', 'backmaps' ), initialOpen: false },
						el( SelectControl, {
							label: __( 'Map Style Preset', 'backmaps' ),
							value: attrs.preset,
							options: presetOptions,
							onChange: function ( val ) { setAttrs( { preset: val } ); }
						} ),
						el( SelectControl, {
							label: __( 'Theme', 'backmaps' ),
							value: attrs.theme,
							options: [
								{ value: 'light', label: __( 'Light', 'backmaps' ) },
								{ value: 'dark', label: __( 'Dark', 'backmaps' ) }
							],
							onChange: function ( val ) { setAttrs( { theme: val } ); }
						} ),
						el( SelectControl, {
							label: __( 'Layer', 'backmaps' ),
							value: attrs.layer,
							options: [
								{ value: 'vector', label: __( 'Vector Map', 'backmaps' ) },
								{ value: 'terrain', label: __( 'Terrain / Topo', 'backmaps' ) }
							],
							onChange: function ( val ) { setAttrs( { layer: val } ); }
						} ),
						el( SelectControl, {
							label: __( 'Language', 'backmaps' ),
							value: attrs.lang,
							options: langOptions,
							onChange: function ( val ) { setAttrs( { lang: val } ); }
						} ),
						el( RangeControl, {
							label: __( 'Height (px)', 'backmaps' ),
							value: height,
							min: 240,
							max: 900,
							step: 20,
							onChange: function ( val ) { setAttrs( { height: val } ); }
						} ),
						el( RangeControl, {
							label: __( 'Border Radius (px)', 'backmaps' ),
							value: radius,
							min: 0,
							max: 32,
							step: 2,
							onChange: function ( val ) { setAttrs( { radius: val } ); }
						} ),
						el( ToggleControl, {
							label: __( '3D Buildings', 'backmaps' ),
							checked: !! attrs.view3d,
							onChange: function ( val ) { setAttrs( { view3d: val } ); }
						} ),
						el( ToggleControl, {
							label: __( '3D Terrain Relief', 'backmaps' ),
							checked: !! attrs.relief3d,
							onChange: function ( val ) { setAttrs( { relief3d: val } ); }
						} ),
						el( ToggleControl, {
							label: __( 'Allow scroll-wheel zoom', 'backmaps' ),
							checked: !! attrs.scroll,
							onChange: function ( val ) { setAttrs( { scroll: val } ); }
						} ),
						el( ToggleControl, {
							label: __( 'Show optional "Powered by Backmaps" caption', 'backmaps' ),
							checked: !! attrs.credit,
							onChange: function ( val ) { setAttrs( { credit: val } ); }
						} )
					)
				),
				el(
					'div',
					blockProps,
					needsSetupNotice
						? el(
							Notice,
							{ status: 'info', isDismissible: false },
							attrs.mode === 'route'
								? __( 'Enter "From" and "To" locations in the Backmaps sidebar to preview your route.', 'backmaps' )
								: __( 'Paste a Backmaps share URL or ID in the sidebar to preview your saved map.', 'backmaps' )
						)
						: el(
							'div',
							{
								className: 'backmaps-embed-wrap',
								style: { borderRadius: radius + 'px' }
							},
							el( 'iframe', {
								className: 'backmaps-embed-iframe',
								src: previewUrl,
								width: '100%',
								height: height,
								style: {
									height: height + 'px',
									borderRadius: radius + 'px',
									pointerEvents: 'none'
								},
								title: attrs.title || __( 'Backmaps preview', 'backmaps' )
							} )
						)
				)
			);
		},
		save: function () {
			// Dynamic PHP render via Backmaps_Renderer::render().
			return null;
		}
	} );
} )( window.wp );
