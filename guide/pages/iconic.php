<?php
namespace Flair\Guide;

return ( function () {
	$icons = [ 'map' => 'Map pin', 'phone' => 'Phone', 'email' => 'Email', 'info' => 'Information', 'faq' => 'Question', 'arrow-l' => 'Arrow', 'chevron-l' => 'Chevron', 'check' => 'Check mark' ];
	$all   = array_map( fn( $c, $label ) => p( "$label: `iconic $c`", [ 'className' => "iconic $c" ] ), array_keys( $icons ), $icons );
	return [
		'title'         => 'Iconic',
		'group'         => 'facts',
		'summary'       => 'Small icons in front of text or list items.',
		'lede'          => 'Iconic puts a small icon in front of a paragraph or each item in a list.',
		'when'          => [ 'Use it for contact details, checklists and other short lines that people scan. You turn it on with a CSS class, so it works on the paragraphs and lists you already have.' ],
		'examples'      => [
			example( 'On a list', ul( [ 'Open every day', 'Step-free access', 'Free for members' ], [ 'className' => 'iconic check' ] ) ),
			example( 'On paragraphs', [ p( 'Gallery Street, second floor', [ 'className' => 'iconic map' ] ), p( '555-0134', [ 'className' => 'iconic phone' ] ), p( 'archive@example.com', [ 'className' => 'iconic email' ] ) ] ),
			example( 'All the icons', columns( [ [ null, array_slice( $all, 0, 4 ) ], [ null, array_slice( $all, 4 ) ] ] ) ),
		],
		'guidelines'    => [ 'Use icons to help people scan, not to decorate every line.', 'Use the same icon for the same thing across the site.', 'Use iconic on light backgrounds. The icons are black and don’t change with the text color, so they disappear on a dark one.', 'Give a list one icon. To mix icons, use separate paragraphs.' ],
		'how'           => 'Add an icon',
		'steps'         => [ 'Select a Paragraph or List block. For a list, select the whole list and not a single item.', 'In the block settings, open **Advanced**.', 'Under **Additional CSS class(es)**, type `iconic`, a space, and the name of an icon, such as `iconic phone`.', SAVE ],
		'accessibility' => [ 'Screen readers don’t announce the icons, so the text has to make sense without them. Write “Phone: 555-0134” if the number could be unclear.' ],
		'theme'         => [ 'Where the icon lines up. It’s sized and placed to suit the text around it, so an unusual line height can leave it slightly high or low.', 'Extra icons, if your theme adds any.' ],
		'markup'        => <<<'HTML'
<p class="iconic phone">555-0134</p>
<ul class="iconic check"><li>…</li></ul>
HTML,
		'authors'       => [ 'Icons are background images, sized at .9em with 1.25em of padding to their left.', 'To add one, give it a class and a background image. Target the list items as well as the paragraph:' ],
		'css'           => ":where( .iconic.clock:not( :has( li ) ), .iconic.clock li ) {\n\tbackground-image: url( 'images/clock.svg' );\n}",
		'related'       => [ '[[kinetic]], the other effect that you turn on with a class' ],
	];
} )();
