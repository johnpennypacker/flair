import { __ } from '@wordpress/i18n';
import { createBlocksFromInnerBlocksTemplate } from '@wordpress/blocks';
import {
	BlockIcon,
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
	store as blockEditorStore,
	__experimentalBlockVariationPicker as BlockVariationPicker,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	SelectControl,
	ToggleControl,
	__experimentalToggleGroupControl as ToggleGroupControl,
	__experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';

import './editor.scss';
import icon from './icon';
import variations from './variations';

const MOTION_HELP = {
	none: __( 'The layers hold still.', 'flair' ),
	scroll: __(
		'Closer layers move faster as the page scrolls. Works on phones. A few browsers don’t support it, and show the layers still.',
		'flair'
	),
	mouse: __(
		'The layers shift as the mouse moves over them. Phones and tablets show them still.',
		'flair'
	),
	settle: __(
		'The layers slide in from their own sides, once, when they scroll into view.',
		'flair'
	),
};

function Picker( { clientId, setAttributes } ) {
	const { replaceInnerBlocks } = useDispatch( blockEditorStore );
	return (
		<div { ...useBlockProps() }>
			<BlockVariationPicker
				icon={ <BlockIcon icon={ icon } /> }
				label={ __( 'Composition', 'flair' ) }
				instructions={ __(
					'Choose a layout to start from. You can change everything about it later.',
					'flair'
				) }
				variations={ variations }
				onSelect={ ( variation ) => {
					setAttributes( variation.attributes || {} );
					replaceInnerBlocks(
						clientId,
						createBlocksFromInnerBlocksTemplate(
							variation.innerBlocks
						),
						true
					);
				} }
			/>
		</div>
	);
}

function Composition( { attributes, setAttributes, clientId } ) {
	const { shape, edges, motion, strength, unstackOnMobile } = attributes;
	const { insertBlocks } = useDispatch( blockEditorStore );

	const classes = [
		'flair-wrapper flair-composition-wrapper',
		'shape-' + shape,
		'edges-' + edges,
	];
	if ( unstackOnMobile ) {
		classes.push( 'is-unstacked-on-mobile' );
	}

	const blockProps = useBlockProps( { className: classes.join( ' ' ) } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'flair-composition' },
		{ templateLock: false, renderAppender: false }
	);

	const addLayer = () =>
		insertBlocks(
			createBlocksFromInnerBlocksTemplate( [ [ 'flair/layer' ] ] ),
			undefined,
			clientId
		);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Composition', 'flair' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Shape', 'flair' ) }
						value={ shape }
						onChange={ ( value ) =>
							setAttributes( { shape: value } )
						}
						options={ [
							{
								value: '3-2',
								label: __( 'Landscape (3:2)', 'flair' ),
							},
							{
								value: '16-9',
								label: __( 'Wide (16:9)', 'flair' ),
							},
							{
								value: '1-1',
								label: __( 'Square (1:1)', 'flair' ),
							},
							{
								value: '2-3',
								label: __( 'Tall (2:3)', 'flair' ),
							},
							{
								value: 'auto',
								label: __( 'Fit the content', 'flair' ),
							},
						] }
						help={ __(
							'It gets taller if a layer needs more room.',
							'flair'
						) }
					/>
					<ToggleGroupControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						isBlock
						label={ __( 'Edges', 'flair' ) }
						value={ edges }
						onChange={ ( value ) =>
							setAttributes( { edges: value } )
						}
						help={ __(
							'What happens to a layer that sticks out.',
							'flair'
						) }
					>
						<ToggleGroupControlOption
							value="crop"
							label={ __( 'Crop', 'flair' ) }
						/>
						<ToggleGroupControlOption
							value="visible"
							label={ __( 'Hang over', 'flair' ) }
						/>
					</ToggleGroupControl>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __( 'Unstack on phones', 'flair' ) }
						checked={ unstackOnMobile }
						onChange={ ( value ) =>
							setAttributes( { unstackOnMobile: value } )
						}
						help={ __(
							'Shows the layers one after another at full width, without overlap or motion.',
							'flair'
						) }
					/>
					<Button
						__next40pxDefaultSize
						variant="secondary"
						onClick={ addLayer }
					>
						{ __( 'Add a layer', 'flair' ) }
					</Button>
				</PanelBody>
				<PanelBody title={ __( 'Motion', 'flair' ) }>
					<SelectControl
						__nextHasNoMarginBottom
						__next40pxDefaultSize
						label={ __( 'Motion', 'flair' ) }
						value={ motion }
						onChange={ ( value ) =>
							setAttributes( { motion: value } )
						}
						options={ [
							{ value: 'none', label: __( 'None', 'flair' ) },
							{
								value: 'scroll',
								label: __( 'Drift on scroll', 'flair' ),
							},
							{
								value: 'mouse',
								label: __( 'Follow the mouse', 'flair' ),
							},
							{
								value: 'settle',
								label: __( 'Slide into place', 'flair' ),
							},
						] }
						help={ MOTION_HELP[ motion ] }
					/>
					{ motion !== 'none' && (
						<>
							<ToggleGroupControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								isBlock
								label={ __( 'Strength', 'flair' ) }
								value={ strength }
								onChange={ ( value ) =>
									setAttributes( { strength: value } )
								}
							>
								<ToggleGroupControlOption
									value="subtle"
									label={ __( 'Subtle', 'flair' ) }
								/>
								<ToggleGroupControlOption
									value="medium"
									label={ __( 'Medium', 'flair' ) }
								/>
								<ToggleGroupControlOption
									value="strong"
									label={ __( 'Strong', 'flair' ) }
								/>
							</ToggleGroupControl>
							<p className="components-base-control__help">
								{ __(
									'Motion plays on the page itself, not in the editor. It’s switched off for people who’ve asked their device to reduce motion.',
									'flair'
								) }
							</p>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}

export default function Edit( props ) {
	const hasLayers = useSelect(
		( select ) =>
			select( blockEditorStore ).getBlockCount( props.clientId ) > 0,
		[ props.clientId ]
	);
	return hasLayers ? <Composition { ...props } /> : <Picker { ...props } />;
}
