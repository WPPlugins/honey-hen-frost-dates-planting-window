/**
 * Honey Hen Frost Dates & Planting Window - block editor.
 */
( function ( blocks, element, blockEditor, components, ServerSideRender, i18n ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var zoneOptions = [ { label: __( 'None (visitors enter a ZIP code)', 'honey-hen-frost-dates-planting-window' ), value: '' } ];
	for ( var n = 1; n <= 13; n++ ) {
		zoneOptions.push( { label: n + 'a', value: n + 'a' } );
		zoneOptions.push( { label: n + 'b', value: n + 'b' } );
	}

	blocks.registerBlockType( 'honey-hen-frost-dates-planting-window/frost-dates', {
		edit: function ( props ) {
			var a = props.attributes;
			var blockProps = blockEditor.useBlockProps();
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Settings', 'honey-hen-frost-dates-planting-window' ) },
						el( components.TextControl, {
							label: __( 'Heading', 'honey-hen-frost-dates-planting-window' ),
							value: a.title,
							onChange: function ( v ) {
								props.setAttributes( { title: v } );
							}
						} ),
						el( components.SelectControl, {
							label: __( 'Always show this zone', 'honey-hen-frost-dates-planting-window' ),
							help: __( 'Optional. Hides the ZIP box and shows one zone only.', 'honey-hen-frost-dates-planting-window' ),
							value: a.zone,
							options: zoneOptions,
							onChange: function ( v ) {
								props.setAttributes( { zone: v } );
							}
						} ),
						el( components.ToggleControl, {
							label: __( 'Show "what to plant now"', 'honey-hen-frost-dates-planting-window' ),
							checked: !! a.showTasks,
							onChange: function ( v ) {
								props.setAttributes( { showTasks: v } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'honey-hen-frost-dates-planting-window/frost-dates',
						attributes: a
					} )
				)
			);
		},
		save: function () {
			return null;
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components, window.wp.serverSideRender, window.wp.i18n );
