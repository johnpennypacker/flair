<?php
namespace Flair\Guide;

return [
	'title'         => 'Card',
	'group'         => 'link',
	'summary'       => 'A link with a title and some context, all of it clickable.',
	'lede'          => 'A card is a link with context. The whole card leads to one place.',
	'when'          => [
		'Use cards to help people choose where to go next. A card has a title and a link, and can also have an image, a short description, a credit and a button.',
		'Because the whole card is one link, it can’t offer several choices. For that, use a [[boxout|boxout]] with a few links in it.',
	],
	'examples'      => [
		example( 'Image, description, credit and button', grid( 2, [
			card( 'Overlay', '{{url:overlay}}', [ 'excerpt' => 'A close relative of the card, with the text on top of the image.', 'attribution' => 'Photo: public domain', 'button' => 'See the overlay guide' ], [ 'asset' => asset( 'meadow' ), 'orientation' => 'vertical', 'aspect' => '16-9' ] ),
			card( 'Zoomer', '{{url:zoomer}}', [ 'excerpt' => 'Lets people look closely at a detailed image.', 'attribution' => 'Photo: public domain', 'button' => 'See the zoomer guide' ], [ 'asset' => asset( 'lilies' ), 'orientation' => 'vertical', 'aspect' => '16-9' ] ),
		] ) ),
		example( 'Horizontal', card( 'Carousel', '{{url:carousel}}', [ 'excerpt' => 'Shows a set of similar items, one page at a time.', 'button' => 'See the carousel guide' ], [ 'asset' => asset( 'hibiscus' ), 'orientation' => 'horizontal', 'aspect' => '3-2', 'align' => 'wide' ] ) ),
		example( 'Without an image', grid( 2, [
			card( 'Tabs', '{{url:tabs}}', [ 'excerpt' => 'Organize parallel content in one place.', 'button' => 'Read more' ], [ 'orientation' => 'vertical' ] ),
			card( 'Modal', '{{url:modal}}', [ 'excerpt' => 'Holds details until someone asks for them.', 'button' => 'Read more' ], [ 'orientation' => 'vertical' ] + DARK ),
		] ) ),
		example( 'Filled in from other pages',
			'<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"page","order":"asc","orderBy":"title","author":"","search":"","exclude":[],"sticky":"","inherit":false,"parents":[{{id:flair-guide}}]},"align":"wide"} -->' . "\n" .
			'<div class="wp-block-query alignwide"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->' . "\n" .
			flair( 'card', [ 'source' => 'post', 'orientation' => 'vertical', 'aspect' => '3-2', 'asset' => asset( 'buttercup' ) ], [ '<!-- wp:post-excerpt {"className":"excerpt"} /-->' ] ) .
			"\n<!-- /wp:post-template --></div>\n<!-- /wp:query -->",
			'These three cards are a single card inside a Query Loop, with **Use the current post** turned on. Each one takes its title and link from a page. The pages have no featured image, so all three show the card’s own.'
		),
	],
	'guidelines'    => [
		'Write a title that makes sense by itself. “Visiting hours” works, and “Learn more” doesn’t.',
		'Keep the description to two or three lines.',
		'In a row of cards, use the same aspect ratio and orientation for all of them.',
		'Always set a title and a link. A card without them shows a warning on the page.',
		'If you choose a dark background, set the text color as well.',
	],
	'settings'      => settings( 'card', [
		'source'      => [ 'Use the current post', 'For cards in a Query Loop. The card shows each post’s title, link and featured image. If a post has no featured image, the card’s own image is used.', [ 'manual' => 'Off' ] ],
		'orientation' => [ 'Orientation', '**Auto** stacks the image and text, and places them side by side when the card is wider than 600 pixels. **Vertical** always stacks them. **Horizontal** always puts them side by side.', [ 'auto' => 'Auto' ] ],
		'heading'     => [ 'Heading level', 'h1 to h6.' ],
		'aspect'      => [ 'Aspect ratio', 'Crops the image to 3:2, 16:9, 1:1 or 2.4:1. **None** keeps the image’s own shape.', [ 'none' => 'None' ] ],
	], [ 'href', 'target', 'asset', 'title', 'meta', 'excerpt', 'attribution', 'button', 'call' ] ),
	'how'           => 'Add a card',
	'steps'         => [ OPEN, add_step( 'Card' ), 'Type a title, then select the link button in the toolbar and choose where the card goes.', 'Select **Add Image** in the toolbar if you want an image.', 'Fill in the description, credit and button. Leave any of them empty and they won’t appear.', 'Set the orientation, heading level and aspect ratio in the block settings.', SAVE ],
	'how_note'      => 'To show a card for every post, add a Query Loop, place one card inside its Post Template, and turn on **Use the current post**. Add blocks such as Post Excerpt or Post Date inside the card to show more about each post.',
	'accessibility' => [ 'Choose a heading level that fits the page’s outline. Under an h2, use h3.', 'The title is what screen readers announce as the link, so it has to say where the card goes.', 'Write alt text for an image that adds information. Leave it empty if the image is decoration.' ],
	'theme'         => [ 'The background, border and shadow. By default a card has a faint border and nothing else.', 'What happens when someone points at a card. By default it lifts slightly and the image grows a little.', 'How the button line looks. By default it’s plain text below a thin rule.' ],
	'template'      => 'card',
	'markup'        => <<<'HTML'
<div class="flair-card-wrapper orientation-vertical aspect-16-9">
	<div class="flair-card">
		<div class="text">
			<h3 class="title"><a class="link" href="…">Title</a></h3>
			<p class="excerpt">…</p>
			<p class="attribution">…</p>
			<p class="button">…</p>
		</div>
		<div class="media"><img></div>
	</div>
</div>
HTML,
	'authors'       => [
		'Keep `.title a::after`. It stretches the title’s link over the whole card.',
		'Keep `.flair-card::before`. Hang a shadow on it, and use `box-shadow: none` to clear one, never `content: none`.',
		'Text sits above the stretched link so that people can select it. Don’t lower its `z-index`.',
		'On hover, the whole wrapper lifts. To change or stop that, set `transform` on `.flair-card-wrapper:hover`.',
		'The wrapper is a size container named `flair-card`, so you can style a card by its own width.',
		'Don’t set `aspect-ratio: auto` on the image. Lazy-loaded images can lose their shape.',
	],
	'css'           => ".flair-card::before {\n\tbox-shadow: 0 2px 8px rgb( 0 0 0 / .15 );\n}\n\n@container flair-card (width > 600px) {\n\t.flair-card .title { font-size: 2rem; }\n}",
	'related'       => [ '[[overlay]] for a stronger image with text on top of it', '[[carousel]] for more cards than fit in a row', '[[boxout]] for a panel with several links' ],
];
