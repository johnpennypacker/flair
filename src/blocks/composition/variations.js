/**
 * The layouts offered when a composition is first added. "Blank" is the same
 * as adding layers by hand.
 */
import { __ } from '@wordpress/i18n';

const image = ( aspectRatio ) => [
	'core/image',
	aspectRatio ? { aspectRatio, scale: 'cover' } : {},
];

const padding = ( size ) => ( {
	top: size,
	right: size,
	bottom: size,
	left: size,
} );

const PANEL = {
	color: { background: '#ffffff', text: '#1e1e1e' },
	spacing: { padding: padding( '1.5rem' ) },
};

const heading = [
	'core/heading',
	{ placeholder: __( 'Add a heading', 'flair' ) },
];
const text = [
	'core/paragraph',
	{ placeholder: __( 'Add a sentence or two', 'flair' ) },
];

// Previews: each box is [ x, y, width, height, opacity ].
const icon = ( boxes ) => (
	<svg
		xmlns="http://www.w3.org/2000/svg"
		width="48"
		height="48"
		viewBox="0 0 48 48"
		aria-hidden="true"
		focusable="false"
	>
		{ boxes.map( ( [ x, y, width, height, opacity ], i ) => (
			<rect
				key={ i }
				x={ x }
				y={ y }
				width={ width }
				height={ height }
				fill="currentColor"
				fillOpacity={ opacity }
			/>
		) ) }
	</svg>
);

export default [
	{
		name: 'collage',
		title: __( 'Photo collage', 'flair' ),
		description: __( 'Three overlapping photos.', 'flair' ),
		icon: icon( [
			[ 2, 6, 28, 21, 0.35 ],
			[ 26, 12, 20, 20, 0.6 ],
			[ 13, 25, 22, 17, 1 ],
		] ),
		scope: [ 'block' ],
		attributes: { edges: 'visible' },
		innerBlocks: [
			[
				'flair/layer',
				{ position: 'top left', width: 62, rotation: -2 },
				[ image( '4/3' ) ],
			],
			[
				'flair/layer',
				{ position: 'center right', width: 46, rotation: 3 },
				[ image( '1' ) ],
			],
			[
				'flair/layer',
				{ position: 'bottom center', width: 42, offsetX: -8 },
				[ image( '4/3' ) ],
			],
		],
	},
	{
		name: 'caption-card',
		title: __( 'Photo with a caption card', 'flair' ),
		description: __(
			'Text that hangs off the corner of a photo.',
			'flair'
		),
		icon: icon( [
			[ 2, 6, 36, 28, 0.35 ],
			[ 24, 24, 22, 18, 1 ],
		] ),
		scope: [ 'block' ],
		attributes: { unstackOnMobile: true },
		innerBlocks: [
			[
				'flair/layer',
				{ position: 'top left', width: 85 },
				[ image( '3/2' ) ],
			],
			[
				'flair/layer',
				{
					position: 'bottom right',
					width: 45,
					style: { ...PANEL, shadow: '0 4px 24px rgba(0,0,0,0.15)' },
				},
				[ heading, text ],
			],
		],
	},
	{
		name: 'headline',
		title: __( 'Headline over a photo', 'flair' ),
		description: __(
			'The headline and photo drift as you scroll.',
			'flair'
		),
		icon: icon( [
			[ 2, 8, 44, 32, 0.35 ],
			[ 10, 19, 28, 4, 1 ],
			[ 15, 26, 18, 4, 1 ],
		] ),
		scope: [ 'block' ],
		attributes: { shape: '16-9', motion: 'scroll' },
		innerBlocks: [
			[ 'flair/layer', { placement: 'fill', depth: '1' }, [ image() ] ],
			[
				'flair/layer',
				{ width: 70, depth: '3', style: PANEL },
				[ heading ],
			],
		],
	},
	{
		name: 'depth',
		title: __( 'Depth scene', 'flair' ),
		description: __(
			'A background, a cutout and text that follow the mouse.',
			'flair'
		),
		icon: icon( [
			[ 2, 8, 44, 32, 0.25 ],
			[ 17, 14, 14, 26, 0.6 ],
			[ 6, 31, 22, 5, 1 ],
		] ),
		scope: [ 'block' ],
		attributes: { motion: 'mouse' },
		innerBlocks: [
			[ 'flair/layer', { placement: 'fill', depth: '1' }, [ image() ] ],
			[
				'flair/layer',
				{ position: 'bottom center', width: 40, depth: '2' },
				[ image() ],
			],
			[
				'flair/layer',
				{
					position: 'bottom left',
					width: 50,
					offsetX: 5,
					offsetY: -8,
					depth: '3',
					style: PANEL,
				},
				[ heading ],
			],
		],
	},
	{
		name: 'blank',
		title: __( 'Blank', 'flair' ),
		description: __( 'Two empty layers.', 'flair' ),
		icon: icon( [
			[ 2, 6, 30, 24, 0.35 ],
			[ 16, 18, 30, 24, 0.6 ],
		] ),
		scope: [ 'block' ],
		innerBlocks: [
			[ 'flair/layer', { position: 'top left' } ],
			[ 'flair/layer', { position: 'bottom right' } ],
		],
	},
];
