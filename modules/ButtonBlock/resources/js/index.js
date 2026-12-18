/**
 * Quireo PDF — "PDF Button" block (editor).
 *
 * A dynamic block: PHP renders the same markup as the [quireo_pdf_button] shortcode.
 * The editor shows a button with the theme's button styles and an editable label.
 */
import { registerBlockType } from '@wordpress/blocks';
import {
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from '../../block.json';

const settingAction = window.quireoPdfBlock?.action || 'download';
const settingLabel = ( window.quireoPdfBlock?.label || '' ).trim();

function defaultLabel( action ) {
	if ( settingLabel ) {
		return settingLabel;
	}
	return 'view' === ( action || settingAction )
		? __( 'View PDF', 'quireo-pdf' )
		: __( 'Download PDF', 'quireo-pdf' );
}

function Edit( { attributes, setAttributes } ) {
	const { label, action, postId } = attributes;
	const blockProps = useBlockProps( { className: 'wp-block-buttons' } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'quireo-pdf' ) }>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Button text', 'quireo-pdf' ) }
						help={ __(
							'Leave empty to use the text from Settings → Quireo PDF.',
							'quireo-pdf'
						) }
						placeholder={ defaultLabel( action ) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __( 'Button action', 'quireo-pdf' ) }
						value={ action }
						options={ [
							{
								label: __(
									'Use the plugin setting',
									'quireo-pdf'
								),
								value: '',
							},
							{
								label: __( 'Download the PDF', 'quireo-pdf' ),
								value: 'download',
							},
							{
								label: __(
									'Open the PDF in a new tab',
									'quireo-pdf'
								),
								value: 'view',
							},
						] }
						onChange={ ( value ) =>
							setAttributes( { action: value } )
						}
					/>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						type="number"
						min={ 0 }
						label={ __( 'Post ID', 'quireo-pdf' ) }
						help={ __(
							'Leave empty to export the current post.',
							'quireo-pdf'
						) }
						value={ postId ? String( postId ) : '' }
						onChange={ ( value ) =>
							setAttributes( {
								postId: Math.max( 0, parseInt( value, 10 ) || 0 ),
							} )
						}
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="wp-block-button">
					<RichText
						tagName="span"
						className="wp-block-button__link wp-element-button"
						aria-label={ __( 'Button text', 'quireo-pdf' ) }
						placeholder={ defaultLabel( action ) }
						value={ label }
						onChange={ ( value ) =>
							setAttributes( { label: value } )
						}
						allowedFormats={ [] }
						withoutInteractiveFormatting
					/>
				</div>
			</div>
		</>
	);
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
