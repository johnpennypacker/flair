<?php
namespace Flair\Guide;

return ( function () {
	$entry   = fn( $date, $title, $text, $a = [] ) => flair( 'milestone', [ 'date' => $date ] + $a + [ 'marker' => 'dot' ], $title ? [ h( $title, 4, [ 'fontSize' => 'large' ] ), p( $text ) ] : [] );
	$across  = [ 'orientation' => 'horizontal' ];
	$no_gap  = [ 'className' => 'no-gap', 'style' => [ 'spacing' => [ 'blockGap' => '0px' ] ] ];
	$markers = [ 'diamond' => 'Diamond, solid', 'diamond-hollow' => 'Diamond, hollow', 'dot' => 'Dot, solid', 'dot-hollow' => 'Dot, hollow', 'square' => 'Square, solid', 'square-hollow' => 'Square, hollow' ];
	return [
		'title'         => 'Milestone',
		'group'         => 'facts',
		'summary'       => 'An entry on a timeline, with a date and a marker.',
		'lede'          => 'A milestone is one entry on a timeline. Stack several to tell a story in order.',
		'when'          => [ 'Use milestones for a history, a project plan or a list of releases. Each has a date, an optional marker, and room for any content.' ],
		'examples'      => [
			example( 'Vertical', [ $entry( '1911', 'The library opens', 'It has two rooms and 900 books.' ), $entry( '1958', 'A new building', 'The collection moves across the square.' ), $entry( '2028', 'The garden wing', 'Work is due to finish in the spring.', [ 'marker' => 'dot-hollow' ] ) ] ),
			example( 'Horizontal', grid( 3, [ $entry( 'Step one', 'Plan', 'Agree on what the page is for.', $across ), $entry( 'Step two', 'Write', 'Draft the words before the layout.', $across ), $entry( 'Step three', 'Publish', 'Check it on a phone first.', $across ) ], $no_gap ) ),
			example( 'Markers', grid( 3, array_map( fn( $m, $label ) => $entry( $label, '', '', [ 'marker' => $m ] + $across ), array_keys( $markers ), $markers ), $no_gap ) ),
		],
		'guidelines'    => [ 'Write every date on a timeline the same way.', 'Keep an entry to a heading and a line or two. Link to longer stories.', 'Pick one marker for the whole timeline. If you use a second, give it a meaning, such as hollow for planned dates.', 'Place vertical milestones directly after one another so the line stays unbroken.' ],
		'settings'      => settings( 'milestone', [
			'marker'      => [ 'Marker', 'A solid or hollow diamond, dot or square, or no marker.' ],
			'orientation' => [ 'Orientation', '**Vertical** runs down the page. **Horizontal** runs across it.', [ 'vertical' => 'Vertical' ] ],
			'layout'      => [ 'Layout', 'For vertical milestones. Places the line at the left, center left, center right or right.', [ 'left' => 'Left' ] ],
		], [ 'date' ] ),
		'how'           => 'Add a timeline',
		'steps'         => [ 'Open the page in the block editor and place the cursor where the timeline should go.', add_step( 'Milestone' ), 'Type the date, then add a heading and text below it.', 'Choose a marker, orientation and layout in the block settings.', 'Duplicate the milestone for each new entry, then change its text.', SAVE ],
		'how_note'      => 'For a horizontal timeline, put the milestones in a Grid block and set the grid’s block spacing to 0, so the line runs through without breaks.',
		'accessibility' => [ 'Screen readers go through a timeline in the order of the blocks, so put them in the order you want them read.', 'A marker’s shape isn’t announced. If it means something, such as “planned”, say so in the text.' ],
		'theme'         => [ 'The color of the line and markers. By default they follow the text color.', 'The fill of hollow markers, which is the theme’s accent color by default.', 'The thickness of the line and the size of the markers.' ],
		'template'      => 'milestone',
		'markup'        => <<<'HTML'
<div class="flair-milestone-wrapper marker-dot layout-left orientation-vertical">
	<div class="flair-milestone">
		<div class="timeline"></div>
		<div class="details">
			<div class="date flair-eyebrow">1911</div>
			…inner blocks…
		</div>
	</div>
</div>
HTML,
		'properties'    => [
			'--timeline_width'        => [ '.125em', 'The thickness of the line and of each marker’s outline.' ],
			'--space_buffer'          => [ 'var(--flair-font-size, 1em)', 'The gap between the line and the text, and the size of the markers.' ],
			'--flair-color-secondary' => [ 'var(--wp--preset--color--accent-1, #9a7500)', 'The fill of hollow markers. Multibuttons use it too.' ],
		],
		'authors'       => [ 'Flair removes the margins between milestones that follow each other. If your theme adds them back, the line breaks.', 'The marker is `.timeline::before`.' ],
		'css'           => ".flair-milestone-wrapper {\n\t--timeline_width: 1px;\n\t--space_buffer: 1.25rem;\n}",
		'related'       => [ '[[metric]] for a single important figure', '[[tabs]] for parallel content that isn’t in order' ],
	];
} )();
