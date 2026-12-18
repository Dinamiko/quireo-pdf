/**
 * DataForm field definitions for the `quireo_pdf_settings` option.
 */
import { __ } from '@wordpress/i18n';

import { config, limits } from './config';
import CheckboxListControl from './components/CheckboxListControl';
import LogoControl from './components/LogoControl';

const integer = ( id, label, min, max, description ) => ( {
	id,
	label,
	description,
	type: 'integer',
	isValid: { required: true, min, max },
} );

const slot = ( id, label ) => ( { id, label, type: 'text' } );

export const fields = [
	{
		id: 'post_types',
		label: __( 'Show button on', 'quireo-pdf' ),
		type: 'array',
		elements: config.postTypes || [],
		Edit: CheckboxListControl,
	},
	{
		id: 'button_action',
		label: __( 'Button action', 'quireo-pdf' ),
		description: __(
			'The shortcode can override this with action="download" or action="view".',
			'quireo-pdf'
		),
		type: 'text',
		Edit: 'radio',
		elements: [
			{
				value: 'download',
				label: __( 'Download the PDF', 'quireo-pdf' ),
			},
			{
				value: 'view',
				label: __( 'Open the PDF in a new tab', 'quireo-pdf' ),
			},
		],
		isValid: { required: true, elements: true },
	},
	{
		id: 'button_label',
		label: __( 'Button text', 'quireo-pdf' ),
		description: __(
			'Used by every button, including the PDF Button block and the shortcode when they have no text of their own. Leave empty to use "Download PDF", or "View PDF" when the button opens the PDF in a new tab.',
			'quireo-pdf'
		),
		type: 'text',
	},
	{
		id: 'button_position',
		label: __( 'Button position', 'quireo-pdf' ),
		description: __(
			'Where the automatic button goes. The shortcode places it wherever you put it.',
			'quireo-pdf'
		),
		type: 'text',
		Edit: 'radio',
		elements: [
			{
				value: 'before',
				label: __( 'Before the content', 'quireo-pdf' ),
			},
			{
				value: 'after',
				label: __( 'After the content', 'quireo-pdf' ),
			},
		],
		isValid: { required: true, elements: true },
	},
	{
		id: 'paper',
		label: __( 'Paper size', 'quireo-pdf' ),
		type: 'text',
		Edit: 'select',
		elements: config.papers || [],
		isValid: { required: true, elements: true },
	},
	integer(
		'margin_mm',
		__( 'Page margins (mm)', 'quireo-pdf' ),
		0,
		limits.marginMax
	),
	{
		id: 'show_title',
		label: __( 'Show the post title', 'quireo-pdf' ),
		type: 'boolean',
		Edit: 'toggle',
	},
	{
		id: 'show_featured_image',
		label: __( 'Show the featured image', 'quireo-pdf' ),
		description: __(
			'Printed below the title, at the full content width.',
			'quireo-pdf'
		),
		type: 'boolean',
		Edit: 'toggle',
	},
	{
		id: 'font_body',
		label: __( 'PDF font', 'quireo-pdf' ),
		description: __(
			'Used for all text. Fonts uploaded to the Font Library (Appearance → Editor → Styles → Typography) are listed here when they include TTF files; WOFF and WOFF2 files are not supported.',
			'quireo-pdf'
		),
		type: 'text',
		Edit: 'select',
		elements: config.fonts || [],
		isValid: { required: true, elements: true },
	},
	{
		id: 'font_heading',
		label: __( 'Heading font', 'quireo-pdf' ),
		description: __(
			'Used for the post title and headings.',
			'quireo-pdf'
		),
		type: 'text',
		Edit: 'select',
		elements: [
			{ value: '', label: __( 'Same as the PDF font', 'quireo-pdf' ) },
			...( config.fonts || [] ),
		],
	},
	{
		id: 'header_logo_id',
		label: __( 'Header logo', 'quireo-pdf' ),
		description: __(
			'PNG or JPEG. Drawn at the left of the header; it is scaled down if it does not fit in the top margin.',
			'quireo-pdf'
		),
		type: 'integer',
		Edit: LogoControl,
	},
	integer(
		'header_logo_height',
		__( 'Logo height (px)', 'quireo-pdf' ),
		limits.logoHeightMin,
		limits.logoHeightMax
	),
	slot( 'header_left', __( 'Header left', 'quireo-pdf' ) ),
	slot( 'header_center', __( 'Header center', 'quireo-pdf' ) ),
	slot( 'header_right', __( 'Header right', 'quireo-pdf' ) ),
	slot( 'footer_left', __( 'Footer left', 'quireo-pdf' ) ),
	slot( 'footer_center', __( 'Footer center', 'quireo-pdf' ) ),
	slot( 'footer_right', __( 'Footer right', 'quireo-pdf' ) ),
	integer(
		'header_spacing_mm',
		__( 'Header spacing (mm)', 'quireo-pdf' ),
		0,
		limits.headerSpacingMax,
		__(
			'Extra height added to the header, on top of the page margin. The logo and text stay vertically centered; the content starts lower by the same amount.',
			'quireo-pdf'
		)
	),
	integer(
		'header_font_size',
		__( 'Header font size (px)', 'quireo-pdf' ),
		limits.fontSizeMin,
		limits.fontSizeMax
	),
	integer(
		'footer_font_size',
		__( 'Footer font size (px)', 'quireo-pdf' ),
		limits.fontSizeMin,
		limits.fontSizeMax
	),
	{
		id: 'hf_color',
		label: __( 'Text color', 'quireo-pdf' ),
		type: 'color',
		isValid: { required: true, pattern: '^#([0-9a-fA-F]{3}){1,2}$' },
	},
	{
		id: 'hf_skip_first_page',
		label: __(
			'Hide the header and footer on the first page',
			'quireo-pdf'
		),
		type: 'boolean',
		Edit: 'toggle',
	},
];
