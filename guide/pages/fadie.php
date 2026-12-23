<?php
namespace Flair\Guide;

return [
	'title'         => 'Fadie',
	'group'         => 'motion',
	'summary'       => 'A full-screen opening image that blurs on scroll.',
	'lede'          => 'A fadie is a full-screen image that blurs as people scroll, while the text moves over it.',
	'when'          => [ 'Use one at the top of a landing page, to open with an image and then turn attention to the words. It’s a version of the WordPress Cover block.' ],
	'examples'      => [ example( 'An opening image', cover( 'meadow', 'flair-fadie', 'Keep scrolling', 'The picture stays put and softens while these words go by.' ) ) ],
	'guidelines'    => [ 'Put it at the top of the page. The blur follows how far down the whole page someone has scrolled, not how far through the fadie they are. That’s why the example above is already blurred when you reach it.', 'Use one per page.', 'Choose an image that still looks good blurred, with clear shapes and colors.', 'Keep other images out of the fadie. They blur too.', 'Keep the text short, and check that it’s readable both before and after the image blurs.' ],
	'settings'      => [ p( 'A fadie has all the settings of the Cover block, such as focal point, overlay color and opacity. Its minimum height starts at 100% of the screen’s height. The group inside starts at 150%, which is what gives the page room to scroll.' ) ],
	'how'           => 'Add a fadie',
	'steps'         => [ OPEN, add_step( 'Fadie' ), 'Choose a background image, and set its overlay color and opacity.', 'Type your text in the group inside. Add more height to the group for a longer scroll.', 'Set the block’s alignment to **Full width**.', SAVE . ' The effect doesn’t play in the editor.' ],
	'how_note'      => 'In browsers that don’t support scroll-driven animation, the image stays sharp and everything else works the same.',
	'accessibility' => [ 'The blur follows the person’s own scrolling and stops when they stop.', 'Set the overlay dark enough for the text to stand out from the sharp image. Don’t count on the blur.' ],
	'theme'         => [ 'Whether full-width blocks are available. A fadie needs the whole width of the screen.', 'The color of headings. If your theme gives them a dark color, set a light one on the headings inside.' ],
	'markup'        => '<div class="wp-block-cover alignfull flair-fadie">…</div>',
	'authors'       => [ 'The image is held in place with `position: sticky`. An ancestor with `overflow: hidden` stops that from working. Use `overflow: clip` instead.', 'The blur is a scroll-driven animation named `blurify`. Redefine the keyframes to change it.' ],
	'css'           => "@keyframes blurify {\n\tto { filter: blur( 1rem ) grayscale( 1 ); }\n}",
	'related'       => [ '[[fixie]] for a full-screen image that works anywhere on a page', '[[overlay]] for a smaller image that’s also a link' ],
];
