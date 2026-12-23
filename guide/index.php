<?php
/**
 * The guide's front page. Groups components by what someone wants to do, since
 * a newcomer won't know what a sidler is.
 *
 * @package Flair
 */

namespace Flair\Guide;

return function ( array $pages ): string {
	$groups = [
		'link'   => [ 'Link to something', 'Help people choose where to go next.' ],
		'apart'  => [ 'Set something apart', 'Pull a message or a side note out of the main text.' ],
		'facts'  => [ 'Present facts', 'Label, count and order things so they’re quick to scan.' ],
		'space'  => [ 'Save space', 'Fit more in, by showing part of it at a time.' ],
		'motion' => [ 'Add motion and depth', 'Bring a page to life. One effect gets noticed, and five get in the way.' ],
	];
	$out = [
		p( 'Flair adds blocks and effects to the WordPress editor. These guides show what each one does, when to use it, and how to add it.', [ 'fontSize' => 'x-large' ] ),
		p( 'Every example is a real block, shown in this site’s theme. The same blocks take on different colors, type and spacing in another theme, and each guide says what will change.' ),
	];
	$grouped = 0;
	foreach ( $groups as $key => [ $title, $text ] ) {
		$cards = [];
		foreach ( $pages as $slug => $d ) {
			if ( $key === $d['group'] ) {
				$cards[] = card( $d['title'], "{{url:$slug}}", [ 'excerpt' => $d['summary'] ], [ 'orientation' => 'vertical' ] );
			}
		}
		$grouped += count( $cards );
		array_push( $out, h( $title, 2, space_above() ), p( $text ), grid( 3, $cards ) );
	}
	if ( count( $pages ) !== $grouped ) {
		warn( 'A page has a group that the front page doesn’t show.' );
	}
	$links = array_map( fn( $slug ) => "[[$slug]]", array_keys( $pages ) );
	$parts = array_chunk( $links, (int) ceil( count( $links ) / 3 ) );
	array_push(
		$out,
		h( 'A to Z', 2, space_above() ),
		columns( array_map( fn( $l ) => [ null, [ ul( $l ) ] ], $parts ) ),
		h( 'Finding Flair in the editor', 2, space_above() ),
		ul( [
			'Blocks have their own **Flair** group in the block inserter. You can also type `/` and the block’s name on an empty line.',
			'Fadie and Fixie are versions of the Cover block, and Zoomer is a version of the Image block. They have their own names in the inserter.',
			'Iconic and Kinetic are classes. Add them to a block you already have, under **Advanced** in its settings.',
			'Settings are in the sidebar. If you can’t see it, select the settings button at the top right of the editor.',
		] ),
		h( 'For theme authors', 2, space_above() ),
		p( 'Flair takes most of its look from your theme. Set these two colors first. If your palette doesn’t have colors named `contrast` and `accent-1`, Flair falls back to black and a mustard yellow.' ),
		code( ":root {\n\t--flair-color-primary: var( --wp--preset--color--your-dark-color );\n\t--flair-color-secondary: var( --wp--preset--color--your-accent-color );\n}" ),
		ul( [
			'Flair’s decorative styles have no specificity, so a single class in your theme overrides them. You shouldn’t need `!important`.',
			'Each guide lists the markup, the custom properties, and anything that has to stay for the block to work.',
			'The plugin’s `THEMING.md` explains the reasons in more depth.',
		] ),
		p( 'This guide describes Flair ' . get_file_data( dirname( __DIR__ ) . '/flair.php', [ 'v' => 'Version' ] )['v'] . '.' )
	);
	return implode( "\n\n", $out );
};
