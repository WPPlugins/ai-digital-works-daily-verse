/**
 * Daily Verse block (editor). Plain JavaScript, no build step required.
 * The front end is rendered in PHP (aidwdv_render_block).
 *
 * @package AIDigitalWorksDailyVerse
 */

( function ( wp ) {
	'use strict';

	var el                = wp.element.createElement;
	var __                = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps     = wp.blockEditor.useBlockProps;
	var PanelBody         = wp.components.PanelBody;
	var SelectControl     = wp.components.SelectControl;
	var TextControl       = wp.components.TextControl;
	var ServerSideRender  = wp.serverSideRender;

	wp.blocks.registerBlockType(
		'ai-digital-works-daily-verse/verse',
		{
			edit: function ( props ) {
				var a   = props.attributes;
				var set = props.setAttributes;

				return el(
					'div',
					useBlockProps(),
					el(
						InspectorControls,
						null,
						el(
							PanelBody,
							{ title: __( 'Verse settings', 'ai-digital-works-daily-verse' ) },
							el(
								TextControl,
								{
									label: __( 'Heading (optional)', 'ai-digital-works-daily-verse' ),
									value: a.title,
									onChange: function ( v ) {
										set( { title: v } );
									}
								}
							),
							el(
								SelectControl,
								{
									label: __( 'Heading level', 'ai-digital-works-daily-verse' ),
									value: String( a.headingLevel ),
									options: [ 2, 3, 4, 5, 6 ].map(
										function ( n ) {
											return { label: 'H' + n, value: String( n ) };
										}
									),
								onChange: function ( v ) {
									set( { headingLevel: parseInt( v, 10 ) } );
								}
								}
							),
							el(
								SelectControl,
								{
									label: __( 'Translation', 'ai-digital-works-daily-verse' ),
									value: a.translation,
									options: [
									{ label: __( 'Site default', 'ai-digital-works-daily-verse' ), value: '' },
									{ label: 'King James Version (KJV)', value: 'kjv' },
									{ label: 'World English Bible (WEB)', value: 'web' }
									],
									onChange: function ( v ) {
										set( { translation: v } );
									}
								}
							),
							el(
								SelectControl,
								{
									label: __( 'Display style', 'ai-digital-works-daily-verse' ),
									value: a.displayStyle,
									options: [
									{ label: __( 'Site default', 'ai-digital-works-daily-verse' ), value: '' },
									{ label: __( 'Light', 'ai-digital-works-daily-verse' ), value: 'light' },
									{ label: __( 'Dark', 'ai-digital-works-daily-verse' ), value: 'dark' },
									{ label: __( 'Inherit from theme', 'ai-digital-works-daily-verse' ), value: 'inherit' }
									],
									onChange: function ( v ) {
										set( { displayStyle: v } );
									}
								}
							),
							el(
								SelectControl,
								{
									label: __( 'Reference', 'ai-digital-works-daily-verse' ),
									value: a.showReference,
									options: [
									{ label: __( 'Site default', 'ai-digital-works-daily-verse' ), value: '' },
									{ label: __( 'Show', 'ai-digital-works-daily-verse' ), value: 'yes' },
									{ label: __( 'Hide', 'ai-digital-works-daily-verse' ), value: 'no' }
									],
									onChange: function ( v ) {
										set( { showReference: v } );
									}
								}
							)
						)
					),
					el(
						ServerSideRender,
						{
							block: 'ai-digital-works-daily-verse/verse',
							attributes: a
						}
					)
				);
			},
			save: function () {
				return null;
			}
		}
	);
}( window.wp ) );
