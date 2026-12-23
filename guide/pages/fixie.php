<?php
namespace Flair\Guide;

return [
	'title'         => 'Fixie',
	'group'         => 'motion',
	'summary'       => 'Full-screen images that stay still while text scrolls.',
	'lede'          => 'A fixie is a full-screen image that stays still while the text scrolls over it.',
	'when'          => [ 'Use fixies to tell a story in scenes. Place two or more in a row and each image gives way to the next. It’s a version of the WordPress Cover block.' ],
	'examples'      => [ example( 'Two scenes', group( [ cover( 'hibiscus', 'flair-fixie flair-io', 'The first scene', 'The image holds still while the words move.' ), cover( 'buttercup', 'flair-fixie flair-io', 'The second scene', 'A new fixie brings a new image.' ) ], [ 'align' => 'full', 'style' => [ 'spacing' => [ 'blockGap' => '0px' ] ], 'layout' => [ 'type' => 'default' ] ] ) ) ],
	'guidelines'    => [ 'Give each scene one idea and a sentence or two.', 'Place fixies directly after one another, so there’s no gap between scenes. If your theme adds one, put them in a Group and set its block spacing to 0.', 'Use a few at most. Each one takes more than a full screen of scrolling.', 'Choose large, simple images. They have to work on both wide and tall screens.' ],
	'settings'      => [ p( 'A fixie has all the settings of the Cover block, such as focal point, overlay color and opacity. If you leave out the image, the background color does the same job. Its minimum height starts at 100% of the screen’s height, and the group inside starts at 150%. A taller group keeps the scene on the screen for longer.' ) ],
	'how'           => 'Add a fixie',
	'steps'         => [ OPEN, add_step( 'Fixie' ), 'Choose a background image, and set its overlay color and opacity.', 'Type your text in the group inside.', 'Set the block’s alignment to **Full width**.', 'Duplicate the fixie to add another scene, then change its image and text.', SAVE . ' The effect doesn’t play in the editor.' ],
	'how_note'      => 'If you add or change classes under **Advanced**, keep `flair-fixie` and `flair-io`. The effect depends on them.',
	'accessibility' => [ 'Set the overlay dark enough for the text to be readable over every part of the image.', 'If the image carries information, describe it in the text as well.' ],
	'theme'         => [ 'Whether full-width blocks are available. A fixie needs the whole width of the screen.', 'Whether there’s a gap between one block and the next.', 'The color of headings. If your theme gives them a dark color, set a light one on the headings inside.' ],
	'markup'        => '<div class="wp-block-cover alignfull flair-fixie flair-io">…</div>',
	'properties'    => [ '--minIntersection' => [ '.4', 'How much of the fixie has to be on screen before its image starts to fade in. It’s 0 between fixies in a row, so one gives way to the next.' ] ],
	'authors'       => [ 'While a fixie is on screen, its image is fixed at `z-index: -1`. A background on an element around it will cover the image.', 'An ancestor with `transform`, `filter` or `contain` stops the image from staying still.' ],
	'related'       => [ '[[fadie]] for an opening image that blurs', '[[sidler]] for a lighter break between sections' ],
];
