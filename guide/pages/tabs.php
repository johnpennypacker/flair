<?php
namespace Flair\Guide;

return [
	'title'         => 'Tabs',
	'group'         => 'space',
	'summary'       => 'Parallel content in one place, chosen by name.',
	'lede'          => 'Tabs organize parallel content in one place, and show one part at a time.',
	'when'          => [ 'Use them when people will want one of the parts and can tell which from its name. If people need to read or compare everything, leave it all on the page under headings. When you’re not sure, choose headings.' ],
	'examples'      => [
		example( 'Three tabs', flair( 'tabs', [], [
			flair( 'tab', [ 'label' => 'Card', 'anchor' => 'choose-card' ], [ p( 'A [[card|card]] is a link with context. Choose it when the words matter as much as the picture.' ) ] ),
			flair( 'tab', [ 'label' => 'Overlay', 'anchor' => 'choose-overlay' ], [ p( 'An [[overlay|overlay]] puts the words on top of the picture. Choose it when you have one strong image.' ) ] ),
			flair( 'tab', [ 'label' => 'Boxout', 'anchor' => 'choose-boxout' ], [ p( 'A [[boxout|boxout]] is a panel in the page. Choose it for related content, or when you need several links.' ) ] ),
		] ), 'Each tab has its own address. <a href="#choose-boxout">This link opens the Boxout tab</a>.' ),
	],
	'guidelines'    => [ 'Use two to five tabs, with names of one or two words.', 'Put the tab that most people want first.', 'Don’t use tabs for steps. People need to see that there’s a next one.', 'Keep the tabs to a similar length, so the page doesn’t jump when people switch.', 'Don’t put anything everyone needs to see behind a tab.' ],
	'settings'      => array_merge( settings( 'tabs', [] ), [ p( 'Each tab also has an **HTML anchor**, under **Advanced**. It sets the address that opens the tab. If you leave it empty, Flair makes one from the tab’s name.' ) ] ),
	'how'           => 'Add tabs',
	'steps'         => [ OPEN, add_step( 'Tabs' ), 'You’ll get three empty tabs, one above the other so you can edit them all. Type a title for each one, then add its content.', 'Select the tabs block and use its **+** button to add another tab.', SAVE ],
	'how_note'      => 'To link to a tab from another page, add its anchor to the end of the page’s address, as in `/visit/#parking`.',
	'accessibility' => [ 'With a keyboard, the left and right arrow keys move between tabs, Home and End go to the first and last, and the down arrow moves into the content.', 'If JavaScript doesn’t load, people see a list of links followed by every section in full.', 'Each tab’s title is an h3 in that fallback, so tabs fit best under an h2.' ],
	'theme'         => [ 'How the selected tab looks. By default it has a thick underline in the text color.', 'The font and size of the tab names, which follow the page’s text by default.' ],
	'template'      => 'tabs',
	'markup'        => <<<'HTML'
<div class="flair-tabs">
	<ul class="flair-tabs-list">
		<li><a href="#card">Card</a></li>
	</ul>
	<section class="flair-tab" id="card">
		<h3 class="flair-tab-label">Card</h3>
		…inner blocks…
	</section>
</div>
HTML,
	'authors'       => [ 'The selected tab has `aria-selected="true"`. Style that and not a class.', 'JavaScript hides panels with the `hidden` attribute. Don’t give `.flair-tab` a `display` that overrides it.', 'Each tab has a template of its own, `tab.php`.' ],
	'css'           => ".flair-tabs-list a[aria-selected=\"true\"] {\n\tborder-block-end-color: var( --wp--preset--color--your-accent-color );\n}",
	'related'       => [ '[[carousel]] for items that people browse', '[[modal]] for one piece of optional detail' ],
];
