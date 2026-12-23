<?php
namespace Flair\Guide;

return ( function () {
	$make = fn( $width, $slugs ) => flair( 'multibutton', [ 'width' => $width ], array_map( fn( $s ) => flair( 'multibutton-button', [ 'text' => "Read the $s guide", 'href' => "{{url:$s}}" ] ), $slugs ) );
	return [
		'title'         => 'Multibutton',
		'group'         => 'link',
		'summary'       => 'A button with a menu, for a few related actions.',
		'lede'          => 'A multibutton is a button with a menu attached. It offers one main action and a few alternatives.',
		'when'          => [ 'Use one when most people will want the first choice, but some will want something close to it, such as another format. If the choices are equally likely, show them all as separate buttons or links.' ],
		'examples'      => [
			example( 'Half width', $make( '50%', [ 'card', 'overlay', 'carousel' ] ), 'Select the arrow to see the other options.' ),
			example( 'Full width', $make( '100%', [ 'tabs', 'modal' ] ) ),
		],
		'guidelines'    => [ 'Put the most likely choice first. It becomes the main button.', 'Offer two to five options. For one, use a Button. For more than five, use a list of links.', 'Start each option with a verb, and keep them all about the same task.', 'Don’t put a risky action next to harmless ones. Choosing an option goes straight to its link.' ],
		'settings'      => settings( 'multibutton', [ 'width' => [ 'Width', '25%, 50%, 75% or 100% of the text column, or of the block it’s in.' ] ] ),
		'how'           => 'Add a multibutton',
		'steps'         => [ OPEN, add_step( 'Multibutton' ), 'Select the first option, type its text, and add a link from the toolbar.', 'Do the same for the other options. Press Enter at the end of one to add another, and delete any you don’t need.', 'Choose a width in the block settings.', SAVE ],
		'how_note'      => 'Each option also has its own text color, background color and text alignment.',
		'accessibility' => [ 'The menu works with a keyboard. Tab to the arrow button and press Enter to open it, use the up and down arrow keys to move, and press Escape to close it.', 'The arrow button is labeled “Select an action” for screen readers.' ],
		'theme'         => [ 'The background, which comes from the theme’s accent color. If the text is hard to read on it, choose other colors in the block settings.', 'The corners and font. A multibutton doesn’t copy the look of your theme’s other buttons.' ],
		'template'      => 'multibutton',
		'markup'        => <<<'HTML'
<div class="flair-multibutton flair-width-50">
	<div class="dropdown">
		<div class="select">
			<button class="dropdown-toggle"><span class="flair-sr-only">…</span></button>
			<a class="action button">…</a>
		</div>
		<div class="options">
			<a class="flair-multibutton-button dropdown-item">…</a>
		</div>
	</div>
</div>
HTML,
		'properties'    => [
			'--flair-multibutton-background' => [ 'color-mix(in oklab, var(--flair-color-secondary), white 30%)', 'The background of the button and its menu, when nobody has picked a color in the editor.' ],
			'--flair-toggle-glyph'           => [ '1.25rem', 'The size of the arrow. Set it on `.dropdown-toggle`.' ],
		],
		'authors'       => [ 'While the menu is open, the wrapper has the class `is-open`.', 'Use the property to resize the arrow. A width or height moves it off center.', 'Don’t hide `.flair-sr-only` with `display: none`. The arrow button would lose its name.', 'Options have a template of their own, `multibutton-button.php`.' ],
		'css'           => ".flair-multibutton {\n\t--flair-multibutton-background: var( --wp--preset--color--your-button-color );\n\tcolor: #fff;\n}",
		'related'       => [ '[[card]] when each choice needs some explanation', '[[modal]], which an option can open' ],
	];
} )();
