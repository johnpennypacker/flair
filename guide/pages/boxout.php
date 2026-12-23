<?php
namespace Flair\Guide;

return [
	'title'         => 'Boxout',
	'group'         => 'apart',
	'summary'       => 'A panel for a tip, some background or further reading.',
	'lede'          => 'A boxout is a panel that sets related content apart from the main text.',
	'when'          => [ 'Use one for background, a tip, contact details or further reading. The page should still make sense to someone who skips it.' ],
	'examples'      => [
		example( 'Default', flair( 'boxout', [], [ h( 'Plan for about two hours', 4, [ 'fontSize' => 'large' ] ), p( 'The collection fills three floors. The top floor is quietest before noon.' ) ] ) ),
		example( 'With background colors', grid( 2, [
			flair( 'boxout', LIGHT, [ h( 'Source note', 4, [ 'fontSize' => 'large' ] ), p( 'The drawings were scanned from the originals and haven’t been retouched.' ) ] ),
			flair( 'boxout', DARK, [ h( 'Ask the archive', 4, [ 'fontSize' => 'large' ] ), p( 'Staff answer research questions by email within three working days.' ) ] ),
		] ) ),
	],
	'guidelines'    => [
		'Keep it short. A long boxout is usually a section that needs its own heading.',
		'Start with a heading or a bold phrase, so people can decide whether to read it.',
		'Use one dark or bright boxout per page at most.',
		'Don’t put a boxout inside a card or another boxout.',
		'If you choose a dark background, set the text color as well.',
	],
	'settings'      => settings( 'boxout', [
		'element' => [ 'HTML element', '`aside` suits side information. Choose `section` when the content is part of the page’s main structure, or `div` when the box is only visual.' ],
	] ),
	'how'           => 'Add a boxout',
	'steps'         => [ OPEN, add_step( 'Boxout' ), 'Add content. A boxout can hold paragraphs, headings, lists, images and buttons.', 'Choose a background color in the block settings if you want one.', 'If the text looks indented in a wide boxout, open **Layout** and turn off **Inner blocks use content width**.', SAVE ],
	'accessibility' => [ 'Screen readers can present an `aside` as a landmark that people jump to. Several on one page make that list less useful, so choose `div` for boxes that are only decorative.' ],
	'theme'         => [ 'The background. By default it’s a pale tint of the theme’s main color.', 'The space inside, which follows the theme’s block spacing.', 'Whether headings follow the boxout’s text color. If they don’t, set their color separately.' ],
	'template'      => 'boxout',
	'markup'        => <<<'HTML'
<aside class="flair-wrapper flair-boxout-wrapper">
	<div class="flair-boxout">…inner blocks…</div>
</aside>
HTML,
	'properties'    => [ '--flair-color-primary' => [ 'var(--wp--preset--color--contrast, #000)', 'The background, mixed down to a 15% tint. Alerts use it too.' ] ],
	'authors'       => [ 'If your theme gives headings a color of their own, they’ll keep it on a dark boxout. Let them inherit:' ],
	'css'           => ".flair-boxout-wrapper.has-text-color :where( h1, h2, h3, h4, h5, h6 ) {\n\tcolor: inherit;\n}",
	'related'       => [ '[[alert]] for a message that’s urgent', '[[card]] for a panel that links to one place' ],
];
