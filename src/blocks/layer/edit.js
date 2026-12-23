import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	ButtonBlockAppender,
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
	store as blockEditorStore,
	__experimentalBlockAlignmentMatrixControl as BlockAlignmentMatrixControl,
} from '@wordpress/block-editor';
import {
	BaseControl,
	PanelBody,
	RangeControl,
	SelectControl,
	__experimentalAlignmentMatrixControl as AlignmentMatrixControl,
	__experimentalToggleGroupControl as ToggleGroupControl,
	__experimentalToggleGroupControlOption as ToggleGroupControlOption,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';

import './editor.scss';
import { layerPlacement } from './placement';

export default function Edit( {
	attributes,
	setAttributes,
	clientId,
	context,
} ) {
	const { placement, position, width, offsetX, offsetY, rotation, depth } =
		attributes;

	const motion = context[ 'flair/compositionMotion' ];
	// Older stacks don't place their layers.
	const inComposition = motion !== undefined;
	const isPlaced = placement !== 'fill';

	const blockCount = useSelect(
		( select ) => select( blockEditorStore ).getBlockCount( clientId ),
		[ clientId ]
	);

	const { className, style } = layerPlacement( attributes );
	const blockProps = useBlockProps( {
		className: `flair-layer ${ className }${
			blockCount === 1 ? ' has-one-block' : ''
		}`,
		style,
	} );
	// Once there's something in the layer, an appender would add to its height.
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		templateLock: false,
		renderAppender: blockCount ? false : ButtonBlockAppender,
	} );

	const setPosition = ( value ) =>
		setAttributes( {
			position: value === 'center' ? 'center center' : value,
		} );

	return (
		<>
			{ inComposition && isPlaced && (
				<BlockControls group="block">
					<BlockAlignmentMatrixControl
						label={ __( 'Change layer position', 'flair' ) }
						value={ position }
						onChange={ setPosition }
					/>
				</BlockControls>
			) }
			{ inComposition && (
				<InspectorControls>
					<PanelBody title={ __( 'Placement', 'flair' ) }>
						<ToggleGroupControl
							__nextHasNoMarginBottom
							__next40pxDefaultSize
							isBlock
							label={ __( 'Size', 'flair' ) }
							value={ placement }
							onChange={ ( value ) =>
								setAttributes( { placement: value } )
							}
							help={
								isPlaced
									? __(
											'The layer sits at a position you choose.',
											'flair'
									  )
									: __(
											'The layer covers the whole composition. An image is cropped to fit.',
											'flair'
									  )
							}
						>
							<ToggleGroupControlOption
								value="place"
								label={ __( 'Placed', 'flair' ) }
							/>
							<ToggleGroupControlOption
								value="fill"
								label={ __( 'Fill', 'flair' ) }
							/>
						</ToggleGroupControl>
						{ isPlaced && (
							<>
								<BaseControl __nextHasNoMarginBottom>
									<BaseControl.VisualLabel>
										{ __( 'Position', 'flair' ) }
									</BaseControl.VisualLabel>
									<AlignmentMatrixControl
										label={ __( 'Position', 'flair' ) }
										value={ position }
										onChange={ setPosition }
									/>
								</BaseControl>
								<RangeControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __( 'Width (%)', 'flair' ) }
									value={ width }
									onChange={ ( value ) =>
										setAttributes( { width: value } )
									}
									min={ 10 }
									max={ 100 }
									allowReset
									resetFallbackValue={ 60 }
								/>
								<RangeControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __(
										'Nudge left or right (%)',
										'flair'
									) }
									value={ offsetX }
									onChange={ ( value ) =>
										setAttributes( { offsetX: value } )
									}
									min={ -50 }
									max={ 50 }
									allowReset
									resetFallbackValue={ 0 }
								/>
								<RangeControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __(
										'Nudge up or down (%)',
										'flair'
									) }
									value={ offsetY }
									onChange={ ( value ) =>
										setAttributes( { offsetY: value } )
									}
									min={ -50 }
									max={ 50 }
									allowReset
									resetFallbackValue={ 0 }
								/>
								<RangeControl
									__nextHasNoMarginBottom
									__next40pxDefaultSize
									label={ __(
										'Rotation (degrees)',
										'flair'
									) }
									value={ rotation }
									onChange={ ( value ) =>
										setAttributes( { rotation: value } )
									}
									min={ -15 }
									max={ 15 }
									allowReset
									resetFallbackValue={ 0 }
								/>
							</>
						) }
					</PanelBody>
					{ motion !== 'none' && (
						<PanelBody title={ __( 'Motion', 'flair' ) }>
							<SelectControl
								__nextHasNoMarginBottom
								__next40pxDefaultSize
								label={ __( 'Depth', 'flair' ) }
								value={ depth }
								onChange={ ( value ) =>
									setAttributes( { depth: value } )
								}
								options={ [
									{
										value: 'auto',
										label: __(
											'From the layer order',
											'flair'
										),
									},
									{
										value: '0',
										label: __( 'Far back', 'flair' ),
									},
									{
										value: '1',
										label: __( 'Back', 'flair' ),
									},
									{
										value: '2',
										label: __( 'Forward', 'flair' ),
									},
									{
										value: '3',
										label: __( 'Closest', 'flair' ),
									},
								] }
								help={ __(
									'Closer layers move more. When layers drift or follow the mouse, one that’s far back holds still.',
									'flair'
								) }
							/>
						</PanelBody>
					) }
				</InspectorControls>
			) }
			<div { ...innerBlocksProps } />
		</>
	);
}
