<?php
namespace Flair\Guide;

$panel   = [ 'style' => [ 'color' => [ 'background' => '#ffffff', 'text' => '#1e1e1e' ], 'spacing' => [ 'padding' => [ 'top' => '1.5rem', 'right' => '1.5rem', 'bottom' => '1.5rem', 'left' => '1.5rem' ] ] ] ];
$cropped = fn( string $name, string $ratio ) => image( $name, [ 'aspectRatio' => $ratio, 'scale' => 'cover' ] );
$layer   = fn( array $a, array $kids ) => flair( 'layer', $a, $kids );

return [
	'title'         => 'Composition',
	'group'         => 'motion',
	'summary'       => 'Images and text that overlap on purpose, with optional motion.',
	'lede'          => 'A composition overlaps images, text and other blocks. Each layer has its own position and size, and the layers can move for a sense of depth.',
	'when'          => [ 'Use one when you want things to overlap: a collage of photos, a caption that hangs off the corner of an image, or a headline that floats above its background.', 'If you only need text on top of one image, WordPress’s Cover block is simpler. If the whole thing is a link, use an [[overlay|overlay]].' ],
	'examples'      => [
		example( 'Photo collage', flair( 'composition', [ 'edges' => 'visible' ], [
			$layer( [ 'position' => 'top left', 'width' => 62, 'rotation' => -2 ], [ $cropped( 'meadow', '4/3' ) ] ),
			$layer( [ 'position' => 'center right', 'width' => 46, 'rotation' => 3 ], [ $cropped( 'hibiscus', '1' ) ] ),
			$layer( [ 'position' => 'bottom center', 'width' => 42, 'offsetX' => -8 ], [ $cropped( 'buttercup', '4/3' ) ] ),
		] ), 'Three layers, two of them turned a few degrees.' ),
		example( 'Photo with a caption card', flair( 'composition', [ 'unstackOnMobile' => true ], [
			$layer( [ 'position' => 'top left', 'width' => 85 ], [ $cropped( 'lilies', '3/2' ) ] ),
			$layer( [ 'position' => 'bottom right', 'width' => 45 ] + $panel, [ h( 'Arum lilies', 4 ), p( 'They grow at the edge of ponds and flower in early summer.' ) ] ),
		] ), 'On a phone, the card goes below the photo.' ),
		example( 'Drift on scroll', flair( 'composition', [ 'shape' => '16-9', 'motion' => 'scroll', 'strength' => 'strong' ], [
			$layer( [ 'placement' => 'fill', 'depth' => '1' ], [ image( 'meadow' ) ] ),
			$layer( [ 'width' => 60, 'depth' => '3' ] + $panel, [ p( '**Scroll the page**', [ 'style' => [ 'typography' => [ 'textAlign' => 'center' ] ] ] ) ] ),
		] ), 'The text is closer, so it moves faster than the photo.' ),
		example( 'Follow the mouse', flair( 'composition', [ 'motion' => 'mouse', 'strength' => 'strong' ], [
			$layer( [ 'placement' => 'fill', 'depth' => '1' ], [ image( 'lilies' ) ] ),
			$layer( [ 'position' => 'center right', 'width' => 38, 'offsetX' => -6, 'depth' => '2' ], [ $cropped( 'hibiscus', '3/4' ) ] ),
			$layer( [ 'position' => 'bottom left', 'width' => 45, 'offsetX' => 6, 'offsetY' => -10, 'depth' => '3' ] + $panel, [ p( '**Move the mouse over me**' ) ] ),
		] ) ),
		example( 'Slide into place', flair( 'composition', [ 'motion' => 'settle', 'strength' => 'strong' ], [
			$layer( [ 'position' => 'center left', 'width' => 55 ], [ $cropped( 'buttercup', '1' ) ] ),
			$layer( [ 'position' => 'center right', 'width' => 55 ], [ $cropped( 'hibiscus', '3/2' ) ] ),
		] ), 'The layers arrive from their own sides, once. Reload the page to see it again.' ),
	],
	'guidelines'    => [
		'Two or three layers are usually enough.',
		'Make one thing clearly the biggest. Layers of the same size compete with each other.',
		'Give text a background color, or a calm part of an image to sit on.',
		'Check it on a phone. Layers shrink with the composition, but text doesn’t. Turn on **Unstack on phones** if the text gets cramped.',
		'Use motion once on a page, and start with **Subtle**.',
		'A layer that hangs over the edge can cover what’s next to it. Leave room around the composition with a margin.',
	],
	'settings'      => array_merge(
		[ p( 'For the whole composition:' ) ],
		settings( 'composition', [
			'shape'           => [ 'Shape', '3:2, 16:9, 1:1, 2:3, or as tall as the content. It gets taller if a layer needs more room.', [ '3-2' => 'Landscape (3:2)' ] ],
			'edges'           => [ 'Edges', 'Whether a layer that sticks out is cropped or hangs over.', [ 'crop' => 'Crop' ] ],
			'unstackOnMobile' => [ 'Unstack on phones', 'Shows the layers one after another at full width on small screens, without overlap or motion.' ],
			'motion'          => [ 'Motion', '**Drift on scroll** moves closer layers faster as the page scrolls. **Follow the mouse** shifts them with the pointer. **Slide into place** brings them in from their own sides, once.', [ 'none' => 'None' ] ],
			'strength'        => [ 'Strength', 'How far the layers move. Appears once there’s motion.', [ 'medium' => 'Medium' ] ],
		] ),
		[ p( 'For each layer:' ) ],
		settings( 'layer', [
			'placement' => [ 'Size', '**Placed** puts the layer at a position. **Fill** covers the whole composition, and crops an image to fit.', [ 'place' => 'Placed' ] ],
			'position'  => [ 'Position', 'One of nine places. It’s also in the toolbar.', 'Center' ],
			'width'     => [ 'Width', 'A percentage of the composition’s width.', '60%' ],
			'offsetX'   => [ 'Nudge left or right', 'Moves the layer from its position, by a percentage of the composition’s width.' ],
			'offsetY'   => [ 'Nudge up or down', 'The same, by a percentage of its height.' ],
			'rotation'  => [ 'Rotation', 'Up to 15 degrees either way.' ],
			'depth'     => [ 'Depth', 'How much the layer moves. Appears once the composition has motion.', [ 'auto' => 'From the layer order' ] ],
		] )
	),
	'how'           => 'Add a composition',
	'steps'         => [ OPEN, add_step( 'Composition' ), 'Choose a layout to start from: a photo collage, a photo with a caption card, a headline over a photo, a depth scene, or blank.', 'Add your images and text.', 'Select a layer to change its position, width and rotation.', 'Select the composition to change its shape or add motion.', SAVE . ' Motion only plays on the page itself, not in the editor.' ],
	'how_note'      => 'The List View makes it easier to select layers that are behind others. The first layer in the list is at the back. Drag them to change the order.',
	'accessibility' => [ 'Screen readers go through the layers from back to front, so put them in an order that makes sense when read aloud.', 'Check that text is readable over every part of the image it might move across.', 'The layers don’t drift, follow the mouse or slide for people who’ve asked their device to reduce motion.', 'Don’t rely on the motion to say something. Phones have no mouse, and some browsers don’t support drifting.' ],
	'theme'         => [ 'Very little. A composition has no look of its own, so what you see comes from the blocks inside it.', 'The space between layers when they’re unstacked on a phone. It’s your theme’s block spacing.' ],
	'template'      => 'composition',
	'markup'        => <<<'HTML'
<div class="flair-composition-wrapper shape-16-9 edges-crop motion-scroll strength-strong">
	<div class="flair-composition">
		<div class="flair-layer is-fill has-one-block">…</div>
		<div class="flair-layer is-position-center-center">…</div>
	</div>
</div>
HTML,
	'properties'    => [
		'--flair-composition-travel' => [ 'min(1rem, 2vw)', 'How far a layer moves for each step of depth. Set it on `.flair-composition`. The strength setting picks from three values.' ],
		'--flair-depth'              => [ 'none', 'A layer’s depth, from 0 to 3. The editor sets it on `.flair-layer` when it isn’t taken from the order.' ],
		'--flair-layer-width'        => [ '60%', 'A layer’s width. The editor sets it on `.flair-layer`.' ],
	],
	'authors'       => [ 'Keep `.flair-layer` as a direct child of `.flair-composition`.', 'Layers move with `translate` and turn with `rotate`. Use `transform` for effects of your own.', 'Layers have a template of their own, `layer.php`.', 'The Stack block that came before this one still works on pages that have it. It’s no longer in the inserter, and its toolbar has a button to convert it.' ],
	'css'           => ".flair-composition-wrapper.strength-strong > .flair-composition {\n\t--flair-composition-travel: 3rem;\n}",
	'related'       => [ '[[overlay]] for text on an image that’s also a link', '[[zoomer]] for another effect that follows the mouse', '[[entrance-animation]] for bringing in any block as the page scrolls' ],
];
