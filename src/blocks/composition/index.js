import { createBlock, registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import './style.scss';
import Edit from './edit';
import icon from './icon';
import metadata from './block.json';

registerBlockType( metadata.name, {
	edit: Edit,
	icon,
	save: () => <InnerBlocks.Content />,
	transforms: {
		from: [
			{
				// A stack's layers all covered it and followed the mouse.
				type: 'block',
				blocks: [ 'flair/stack' ],
				transform: ( { align, className }, layers ) =>
					createBlock(
						metadata.name,
						{
							align: [ 'wide', 'full' ].includes( align )
								? align
								: undefined,
							className,
							motion: 'mouse',
						},
						layers.map( ( layer ) =>
							createBlock(
								'flair/layer',
								{ ...layer.attributes, placement: 'fill' },
								layer.innerBlocks
							)
						)
					),
			},
		],
	},
} );
