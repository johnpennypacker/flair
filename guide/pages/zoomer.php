<?php
namespace Flair\Guide;

return [
	'title'         => 'Zoomer',
	'group'         => 'motion',
	'summary'       => 'A magnifying glass for a detailed image.',
	'lede'          => 'A zoomer puts a magnifying glass on an image, and it follows the mouse.',
	'when'          => [ 'Use one when the detail is the point, as with a map, a drawing or a product photo. It’s a version of the WordPress Image block.' ],
	'examples'      => [ example( 'Move the mouse over the image', image( 'lilies', [ 'className' => 'ok-zoomer' ] ) ) ],
	'guidelines'    => [ 'Use a large image. The zoomer shows it at twice its size, so the file should be at least twice as wide as the space it fills.', 'Set the image’s **Resolution** to **Full Size**, so there’s real detail to magnify.', 'Tell people they can zoom. Nothing on the image says so.', 'Offer another way to see the detail, such as a link to the full image. The zoomer needs a mouse.' ],
	'settings'      => [ p( 'A zoomer has no settings of its own. It has all the settings of the Image block, such as alt text, resolution and aspect ratio.' ) ],
	'how'           => 'Add a zoomer',
	'steps'         => [ OPEN, 'Select the **+** button and search for **Zoomer**, or type `/zoomer` on an empty line.', 'Upload an image or choose one from the media library.', 'Write alt text, and set the resolution to **Full Size**.', SAVE . ' The magnifier doesn’t work in the editor.' ],
	'how_note'      => 'To turn an image you already have into a zoomer, select it, open **Advanced**, and add the class `ok-zoomer`.',
	'accessibility' => [ 'The magnifier doesn’t work with a keyboard or on a touch screen. Describe the important details in the text or the caption.' ],
	'theme'         => [ 'How wide images can be. In a narrow column, a moderately sized file has enough detail.' ],
	'markup'        => <<<'HTML'
<figure class="wp-block-image ok-zoomer">
	<img>
	<!-- Added by JavaScript -->
	<img class="zoomer">
</figure>
HTML,
	'runtime'       => [ 'zoomer' ],
	'properties'    => [ '--z' => [ '2', 'The magnification, set on `.zoomer`. The lens gets smaller as it goes up.' ] ],
	'authors'       => [ 'JavaScript sets the mouse’s position on the figure as `--mouse-pct-x` and `--mouse-pct-y`.' ],
	'css'           => ".ok-zoomer .zoomer { --z: 3; }",
	'related'       => [ '[[modal]] for showing a larger version that everyone can open', '[[composition]] for another effect that follows the mouse' ],
];
