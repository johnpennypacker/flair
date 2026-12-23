<?php
namespace Flair\Guide;

return [
	'title'         => 'Carousel',
	'group'         => 'space',
	'summary'       => 'A set of similar items, shown one page at a time.',
	'lede'          => 'A carousel shows a set of similar items, one page at a time.',
	'when'          => [ 'Use one when the items are equally important and their order doesn’t matter, like a set of photos or related projects. Many people never go past the first page, so don’t put anything essential in a carousel.' ],
	'examples'      => [
		example( 'Three per page', flair( 'carousel', [ 'perpage' => '3', 'align' => 'wide' ], array_map(
			fn( $s ) => flair( 'carousel-slide', [], [ card( "{{title:$s[0]}}", "{{url:$s[0]}}", [ 'excerpt' => $s[1] ], [ 'orientation' => 'vertical' ] ) ] ),
			[ [ 'alert', 'A short, timely notice.' ], [ 'boxout', 'Related content, set apart.' ], [ 'eyebrow', 'A small label above a heading.' ], [ 'metric', 'One number, with room to breathe.' ], [ 'milestone', 'An entry on a timeline.' ], [ 'tabs', 'Parallel content in one place.' ] ]
		) ) ),
		example( 'One per page', flair( 'carousel', [ 'perpage' => '1' ], array_map(
			fn( $s ) => flair( 'carousel-slide', [], [ overlay( "{{title:$s[0]}}", "{{url:$s[0]}}", $s[1], [ 'aspect' => '16-9' ] ) ] ),
			[ [ 'overlay', 'meadow' ], [ 'composition', 'lilies' ], [ 'zoomer', 'buttercup' ] ]
		) ) ),
	],
	'guidelines'    => [ 'Use four to eight slides. Show fewer in a row of [[card|cards]], and give a longer list its own page.', 'Give every slide the same kind of content, at about the same length.', 'Keep the arrows or the dots on so people can tell there’s more to see.' ],
	'settings'      => settings( 'carousel', [
		'showArrows' => [ 'Show Arrow Buttons', 'Adds previous and next buttons.' ],
		'showDots'   => [ 'Show Dots', 'Adds a dot for each page of slides.' ],
		'perpage'    => [ 'Slides per page', 'One, two or three. If there isn’t room, the carousel shows fewer.', [ '1' => 'One' ] ],
	] ),
	'how'           => 'Add a carousel',
	'steps'         => [ OPEN, add_step( 'Carousel' ), 'You’ll get three empty slides. Add any blocks you like to each one.', 'To add a slide, select the carousel and use its **+** button, or duplicate a slide.', 'Choose the number of slides per page, and whether to show arrows and dots.', SAVE ],
	'accessibility' => [ 'The carousel never moves by itself. It moves when someone uses the arrows or dots, scrolls or swipes.', 'The arrows and dots are buttons that work with a keyboard, and they’re labeled for screen readers (“Next”, “Page 2 of 3”).', 'People using a keyboard can also reach links on slides that are out of view, so keep the number of slides reasonable.' ],
	'theme'         => [ 'The color of the arrows and dots. By default they follow the text color.', 'The space between slides. By default there isn’t any.' ],
	'template'      => 'carousel',
	'markup'        => <<<'HTML'
<div class="flair-carousel-wrapper has-arrows has-dots triple">
	<div class="flair-carousel">
		<div class="flair-carousel-slide slide">…</div>
	</div>
	<!-- Added by JavaScript -->
	<button class="previous">…</button>
	<button class="next">…</button>
	<div class="dots"><button class="dot">…</button></div>
</div>
HTML,
	'runtime'       => [ 'previous', 'next', 'dots', 'dot' ],
	'authors'       => [ 'The number of slides per page adds `single`, `double` or `triple` to the wrapper. When there isn’t room for them all, `data-xer` holds the number showing now.', 'To put space between slides, use padding on `.flair-carousel-slide`. A `gap` would push the last slide in each page out of view.', 'The selected dot has `data-is-selected="1"`.' ],
	'css'           => ".triple .flair-carousel-slide {\n\tpadding-inline: .5rem;\n}",
	'related'       => [ '[[card]] and [[overlay]], which both work well as slides', '[[tabs]] for content people will want to choose by name' ],
];
