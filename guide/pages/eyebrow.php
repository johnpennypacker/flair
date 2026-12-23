<?php
namespace Flair\Guide;

return [
	'title'         => 'Eyebrow',
	'group'         => 'facts',
	'summary'       => 'A small label that goes above a heading.',
	'lede'          => 'An eyebrow is a small label above a heading that says what kind of thing follows.',
	'when'          => [ 'Use one to name a category, a series or a date without making the heading longer. You may also know it as a kicker or an overline.' ],
	'examples'      => [
		example( 'Above a heading', group( [ flair( 'eyebrow', [ 'content' => 'Case study', 'element' => 'p' ] ), h( 'How a small archive put 4,000 drawings online', 4, [ 'fontSize' => 'x-large' ] ) ], [ 'style' => [ 'spacing' => [ 'blockGap' => '0.5rem' ] ], 'layout' => [ 'type' => 'default' ] ] ) ),
	],
	'guidelines'    => [ 'Keep it to one to three words.', 'Put it directly above the heading it belongs to.', 'Don’t repeat words from the heading.', 'Use the same wording for the same category across the site.' ],
	'settings'      => settings( 'eyebrow', [
		'element' => [ 'Element', 'The HTML tag. Use `p` for an ordinary label. The list also offers heading levels, but an eyebrow is rarely a heading. Without a choice, it’s a `div`.' ],
	], [ 'content' ] ),
	'how'           => 'Add an eyebrow',
	'steps'         => [ 'Place the cursor on an empty line above the heading.', add_step( 'Eyebrow' ), 'Type the label. Pressing Enter at the end starts a new paragraph.', 'Choose an element in the block settings.', SAVE ],
	'accessibility' => [ 'Avoid the heading elements. They add the label to the page’s outline as if it were a section of its own.', 'If you change the color, check that the contrast is still good. Eyebrows are small.' ],
	'theme'         => [ 'The font, color, size and case. By default an eyebrow is small, bold and in capitals.', 'The space between the eyebrow and its heading. To adjust it on a page, put both in a Group and change the group’s block spacing.' ],
	'template'      => 'eyebrow',
	'markup'        => '<p class="flair-eyebrow">Label</p>',
	'authors'       => [ 'The same class labels an [[overlay|overlay]] and dates a [[milestone|milestone]], so one rule styles all three.', 'You can also give the class to an ordinary paragraph.' ],
	'css'           => ".flair-eyebrow {\n\tcolor: var( --wp--preset--color--your-accent-color );\n\tletter-spacing: .08em;\n}",
	'related'       => [ '[[overlay]] and [[milestone]], which have eyebrows built in' ],
];
