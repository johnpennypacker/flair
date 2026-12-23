<?php
namespace Flair\Guide;

return [
	'title'         => 'Overlay',
	'group'         => 'link',
	'summary'       => 'A link with its text on top of an image or video.',
	'lede'          => 'An overlay is a link with text on top of an image. It’s a cross between a card and a cover.',
	'when'          => [ 'Use one for a feature that deserves more attention than a [[card|card]], when you have a strong image for it. Like a card, the whole overlay leads to one place.' ],
	'examples'      => [
		example( 'Two overlays', grid( 2, [ overlay( 'Card', '{{url:card}}', 'meadow', [ 'eyebrow' => 'Related' ] ), overlay( 'Carousel', '{{url:carousel}}', 'hibiscus', [ 'eyebrow' => 'Related' ], [ p( 'Overlays make good slides.' ) ] ) ] ) ),
		example( 'Overlay opacity', grid( 3, array_map( fn( $o ) => overlay( "$o%", '{{url:overlay}}', 'lilies', [ 'overlayOpacity' => $o ] ), [ '20', '45', '70' ] ) ), 'At 20%, the title competes with the image. From about 45%, it’s easy to read.' ),
		example( 'Focal point', grid( 2, [ overlay( 'Centered', '{{url:overlay}}', 'lilies', [ 'aspect' => '24-1' ] ), overlay( 'Moved up', '{{url:overlay}}', 'lilies', [ 'aspect' => '24-1', 'focalPoint' => [ 'x' => 0.5, 'y' => 0.05 ] ] ) ] ), 'Overlays always crop the image. The focal point decides which part stays in view.' ),
	],
	'guidelines'    => [
		'Choose an image with a calm area where the text goes, at the bottom left.',
		'Set the overlay color to something dark, at 40% to 60% opacity, and the text color to something light.',
		'Keep the title to one or two lines.',
		'Use images without words in them. Cropping will cut the words off.',
		'Always set a title and a link. An overlay without them shows a warning on the page.',
		'You can use a video in place of the image. It plays silently and loops, and stays still for people who’ve asked their device to reduce motion. Choose one without sudden movement.',
	],
	'settings'      => settings( 'overlay', [
		'overlayColor'   => [ 'Overlay color', 'In the color settings. A color or gradient between the image and the text.' ],
		'overlayOpacity' => [ 'Opacity', 'In the color settings. How strong the overlay color is.', [ '20' => '20%' ] ],
		'source'         => [ 'Use the current post', 'For overlays in a Query Loop. Shows each post’s title, link and featured image.', [ 'manual' => 'Off' ] ],
		'heading'        => [ 'Heading level', 'h1 to h6.' ],
		'aspect'         => [ 'Aspect ratio', 'The shape of the overlay: 3:2, 16:9, 1:1 or 2.4:1. With **None**, it’s only as tall as its text or its minimum height.', [ '3-2' => '3:2' ] ],
		'focalPoint'     => [ 'Focal point', 'The part of the image to keep in view. Appears once there’s an image.', 'Center' ],
	], [ 'href', 'target', 'asset', 'title', 'eyebrow' ] ),
	'how'           => 'Add an overlay',
	'steps'         => [ OPEN, add_step( 'Overlay' ), 'Select **Add Media** in the toolbar and choose an image.', 'Type a title, then add a link from the toolbar. Add an eyebrow and a line of text if you need them.', 'In the color settings, choose a text color and an overlay color, then raise the opacity until the text is easy to read.', 'Set the aspect ratio and focal point.', SAVE ],
	'accessibility' => [ 'Check the contrast over the lightest part of the image, and on a phone, where the crop may differ.', 'Choose a heading level that fits the page’s outline.', 'Write alt text for an image that adds information. Leave it empty if the image is decoration.' ],
	'theme'         => [ 'The color of the text. Flair doesn’t choose one, so it may be dark until you set it.', 'What happens when someone points at an overlay. By default it lifts slightly and the image grows a little.', 'How the eyebrow looks. It matches the [[eyebrow|eyebrow]] block.' ],
	'template'      => 'overlay',
	'markup'        => <<<'HTML'
<div class="flair-overlay-wrapper aspect-3-2">
	<div class="flair-overlay">
		<div class="text">
			<div class="flair-eyebrow">…</div>
			<h3 class="title"><a class="link" href="…">Title</a></h3>
			<div class="misc">…inner blocks…</div>
		</div>
		<div class="overlay"></div>
		<div class="media"><img></div>
	</div>
</div>
HTML,
	'properties'    => [
		'--overlay-color'     => [ 'none', 'The color or gradient over the image. The editor sets it on `.overlay`.' ],
		'--overlay-opacity'   => [ '20', 'Its strength, from 0 to 100. The editor sets it on `.overlay`.' ],
		'--flair-focal-point' => [ '50% 50%', 'The part of the image to keep in view. The editor sets it on the wrapper.' ],
	],
	'authors'       => [ 'Keep `.title a::after`. It stretches the title’s link over the whole overlay.', 'Keep `.flair-overlay::before`, which is there to hang a shadow on.', '`.media` can hold a `video` as well as an `img`. Style both.' ],
	'css'           => ".flair-overlay-wrapper:not( .has-text-color ) {\n\tcolor: #fff;\n}",
	'related'       => [ '[[card]] when the text matters more than the image', '[[fixie]] and [[fadie]] for full-screen images' ],
];
