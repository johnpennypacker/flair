<?php
namespace Flair\Guide;

return [
	'title'         => 'Stack',
	'group'         => 'motion',
	'summary'       => 'Layers of content that shift with the mouse.',
	'lede'          => 'A stack piles up layers of content that shift with the mouse, for a sense of depth.',
	'when'          => [ 'Use one for a single playful moment, such as a title over an image. It looks best with an image at the back and something small in front.' ],
	'examples'      => [
		example( 'An image and a title', flair( 'stack', [], [
			flair( 'layer', [], [ image( 'lilies' ) ] ),
			flair( 'layer', [], [ group( [ group( [ p( '**Move the mouse over me**' ) ], [ 'style' => [ 'color' => [ 'background' => '#ffffff', 'text' => '#1e1e1e' ], 'spacing' => [ 'padding' => [ 'top' => '1rem', 'right' => '1.5rem', 'bottom' => '1rem', 'left' => '1.5rem' ] ] ] ] ) ], [ 'style' => [ 'spacing' => [ 'padding' => [ 'top' => '28%' ] ] ], 'layout' => [ 'type' => 'flex', 'justifyContent' => 'center' ] ] ) ] ),
		] ), 'The front layer moves farther than the one behind it.' ),
	],
	'guidelines'    => [ 'Two or three layers are enough. Up to four move at different speeds.', 'Leave space around the edges of every layer. A stack is always 3:2, it enlarges its layers slightly, and it crops whatever sticks out.', 'Use an image that’s at least as wide as the stack.', 'Don’t rely on the effect. Phones and tablets have no mouse, so the layers stay still there.' ],
	'settings'      => settings( 'stack', [] ),
	'how'           => 'Add a stack',
	'steps'         => [ OPEN, add_step( 'Stack' ), 'You’ll get three layers. The first is at the back and the last is in front.', 'Add an image to the first layer, and text or another image to the next. Delete any layer you don’t need.', SAVE . ' The layers only move on the page itself, not in the editor.' ],
	'how_note'      => 'The List View makes it easier to select layers, because they sit on top of each other.',
	'accessibility' => [ 'Screen readers go through the layers from back to front.', 'Check that text is readable over every part of the image it might move across.' ],
	'theme'         => [ 'Very little. A stack has no look of its own, so what you see comes from the blocks inside it.' ],
	'template'      => 'stack',
	'markup'        => <<<'HTML'
<div class="flair-wrapper flair-stack-wrapper">
	<div class="flair-stack">
		<div class="flair-layer">…</div>
		<div class="flair-layer">…</div>
	</div>
</div>
HTML,
	'properties'    => [ '--depth' => [ '1', 'How far a layer moves, set on `.flair-layer`. The second, third and fourth layers use 4, 3 and 2.' ] ],
	'authors'       => [ 'Layers move with `transform` and are enlarged with `scale`. Style the blocks inside them instead of the layers.', 'Layers have a template of their own, `layer.php`.' ],
	'css'           => ".flair-stack { aspect-ratio: 16 / 9; }",
	'related'       => [ '[[overlay]] for a still version that’s also a link', '[[zoomer]] for another effect that follows the mouse' ],
];
