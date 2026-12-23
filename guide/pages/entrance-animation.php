<?php
namespace Flair\Guide;

return ( function () {
	$presets = [
		'fade' => [ 'Fade', 'Fades in, without moving.', 'Anything' ],
		'rise' => [ 'Rise', 'Fades in while climbing into place, with a slight tilt.', 'Sections, columns and cards' ],
		'zoom' => [ 'Zoom', 'Fades in while growing to full size.', 'Cards and small images' ],
		'wipe' => [ 'Wipe', 'Opens from one side as you scroll, and closes again if you scroll back.', 'Images and covers' ],
		'blur' => [ 'Blur', 'Fades in from a blur.', 'Images and headings' ],
	];
	$images  = [ 'fade' => 'meadow', 'rise' => 'lilies', 'zoom' => 'buttercup', 'wipe' => 'hibiscus', 'blur' => 'meadow' ];
	$shown   = [];
	foreach ( $presets as $key => [ $name, $what ] ) {
		$shown[] = columns( [ [ '40%', [ image( $images[ $key ], [ 'flairAnimation' => $key ] ) ] ], [ '60%', [ h( $name, 4, [ 'fontSize' => 'large' ] ), p( $what ) ] ] ], [ 'flairAnimation' => 'none' ] );
	}
	return [
		'title'         => 'Entrance animation',
		'group'         => 'motion',
		'summary'       => 'How any block appears as it scrolls into view.',
		'lede'          => 'An entrance animation decides how a block appears as it scrolls into view.',
		'when'          => [ 'Some blocks animate without being asked. Unless your theme changes the list, they’re columns, images, covers and overlays. The Entrance animation panel lets you change that for any block, or turn it off.' ],
		'examples'      => [
			example( 'The five presets', $shown, 'Scroll slowly to see each one. Apart from Wipe, they play once, so reload the page to see them again.' ),
			example( 'Which to choose', table( [ 'Preset', 'What it does', 'Works best on' ], array_map( fn( $d ) => [ "**$d[0]**", $d[1], $d[2] ], $presets ) ) ),
		],
		'guidelines'    => [ 'Start with the site default, and change it only when you have a reason.', 'Use one preset for blocks that sit together.', 'Avoid Wipe on text. It cuts through the words as it opens.', 'Avoid Blur on full-width covers. It can make scrolling jerky.', 'Choose **None** for content that people come back to often, or need right away.' ],
		'how'           => 'Set an animation',
		'steps'         => [ 'Select a block.', 'In the block settings, open **Entrance animation**.', 'Choose **Site default**, **None** or a preset.', SAVE . ' The animation doesn’t play in the editor.' ],
		'how_note'      => '**None** also turns off the site default for every block inside the one you selected. A block inside it that has its own preset keeps it.',
		'accessibility' => [ 'For people who’ve asked their device to reduce motion, every preset becomes a plain fade.', 'Whatever is already on the screen when the page loads appears right away, without animating.' ],
		'theme'         => [ 'Which blocks animate by default, and how.', 'The speed, distance and timing of every preset.', 'Extra presets. If your theme adds any, they’re in the same list.' ],
		'markup'        => '<figure class="wp-block-image" data-flair-animate="rise">…</figure>',
		'authors'       => [
			'The `flair_animation_defaults` filter sets which selectors animate and the default preset. Return an empty list of selectors to animate only what an editor chooses.',
			'The `flair_animation_presets` filter adds a preset. Define `@keyframes flair-entrance-` plus its name to go with it.',
			'Set the timing in `theme.json`, under `settings.custom.flair.animation`. It takes `duration`, `delay`, `stagger`, `easing`, `distance`, `rotate`, `scale` and `blur`.',
			'In your own keyframes, animate `translate`, `rotate` and `scale`. `transform` would replace one the element already has.',
		],
		'css'           => <<<'PHP'
add_filter( 'flair_animation_defaults', function ( $defaults ) {
	$defaults['selectors'] = [ '.wp-block-cover', '.wp-block-column' ];
	$defaults['preset']    = 'fade';
	return $defaults;
} );
PHP,
		'related'       => [ '[[kinetic]] for bringing in a sentence word by word', '[[sidler]], [[fadie]] and [[fixie]] for effects that follow the scroll' ],
	];
} )();
