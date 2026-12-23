/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

import {
	BlockControls,
	ButtonBlockAppender,
	InnerBlocks,
	store as blockEditorStore
} from '@wordpress/block-editor';

import { switchToBlockType } from '@wordpress/blocks';

import {
	ToolbarButton,
	ToolbarGroup
} from '@wordpress/components';

import { useDispatch, useSelect } from '@wordpress/data';


/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps } from '@wordpress/block-editor';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';


const calculateClassName = () => {
	let c = ['flair-wrapper flair-stack-wrapper'];
	return c.join(' ');
}

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit(props) {

	// Composition replaced this block. Stacks already on a page keep working.
	const { replaceBlocks } = useDispatch( blockEditorStore );
	const { getBlock } = useSelect( blockEditorStore );
	const convert = () => replaceBlocks(
		props.clientId,
		switchToBlockType( getBlock( props.clientId ), 'flair/composition' )
	);

	const STACK_TEMPLATE = [
		[ 'flair/layer', {} ],
		[ 'flair/layer', {} ],
		[ 'flair/layer', {} ]
	];

	return (
		<>
			<BlockControls>
				<ToolbarGroup>
					<ToolbarButton onClick={ convert }>
						{ __( 'Convert to Composition', 'flair' ) }
					</ToolbarButton>
				</ToolbarGroup>
			</BlockControls>
			<div { ...useBlockProps({ className:calculateClassName() }) }>
				<div class="flair-stack">
					<InnerBlocks
						template={STACK_TEMPLATE}
						templateLock={false}
					/>
					<ButtonBlockAppender rootClientId={ props.clientId } />
				</div>
			</div>
		</>
	);


}
