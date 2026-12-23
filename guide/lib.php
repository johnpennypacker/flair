<?php
/**
 * Helpers for building the guide's pages out of blocks.
 *
 * Everything here returns block markup that matches what the editor would save,
 * using core and Flair blocks only, and no theme's palette or styles. That's
 * what lets the guide be imported into a site running any theme.
 *
 * @package Flair
 */

namespace Flair\Guide;

/** Attribute JSON for a block comment, encoded the way WordPress encodes it. */
function attrs( array $a ): string {
	return $a ? ' ' . serialize_block_attributes( $a ) : '';
}

/**
 * Inline text: `code`, **bold**, and [[slug]] or [[slug|text]] for links to
 * other guide pages. Anything else, including HTML, passes through.
 */
function t( string $s ): string {
	$s = preg_replace_callback( '/`([^`]+)`/', fn( $m ) => '<code>' . esc_html( $m[1] ) . '</code>', $s );
	$s = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $s );
	return preg_replace_callback(
		'/\[\[([a-z-]+)(?:\|([^\]]+))?\]\]/',
		fn( $m ) => '<a href="{{url:' . $m[1] . '}}">' . ( $m[2] ?? '{{title:' . $m[1] . '}}' ) . '</a>',
		$s
	);
}

/** Class and style output shared by the text blocks. */
function props( array $a, array $classes = [] ): string {
	$css = [];
	if ( ! empty( $a['className'] ) ) {
		$classes[] = $a['className'];
	}
	if ( ! empty( $a['fontSize'] ) ) {
		$classes[] = 'has-' . $a['fontSize'] . '-font-size';
	}
	if ( ! empty( $a['style']['color']['text'] ) ) {
		$classes[] = 'has-text-color';
		$css[]     = 'color:' . $a['style']['color']['text'];
	}
	if ( ! empty( $a['style']['color']['background'] ) ) {
		$classes[] = 'has-background';
		$css[]     = 'background-color:' . $a['style']['color']['background'];
	}
	if ( ! empty( $a['style']['dimensions']['minHeight'] ) ) {
		$css[] = 'min-height:' . $a['style']['dimensions']['minHeight'];
	}
	foreach ( [ 'margin', 'padding' ] as $prop ) {
		foreach ( $a['style']['spacing'][ $prop ] ?? [] as $side => $v ) {
			$css[] = "$prop-$side:$v";
		}
	}
	return ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ( $css ? ' style="' . implode( ';', $css ) . '"' : '' );
}

function p( string $text, array $a = [] ): string {
	$c = [];
	if ( ! empty( $a['style']['typography']['textAlign'] ) ) {
		$c[] = 'has-text-align-' . $a['style']['typography']['textAlign'];
	}
	return '<!-- wp:paragraph' . attrs( $a ) . " -->\n<p" . props( $a, $c ) . '>' . t( $text ) . "</p>\n<!-- /wp:paragraph -->";
}

function h( string $text, int $level = 2, array $a = [] ): string {
	if ( 2 !== $level ) {
		$a = [ 'level' => $level ] + $a;
	}
	$c = [ 'wp-block-heading' ];
	if ( ! empty( $a['style']['typography']['textAlign'] ) ) {
		$c[] = 'has-text-align-' . $a['style']['typography']['textAlign'];
	}
	return '<!-- wp:heading' . attrs( $a ) . " -->\n<h$level" . props( $a, $c ) . '>' . t( $text ) . "</h$level>\n<!-- /wp:heading -->";
}

function ul( array $items, array $a = [] ): string {
	$tag = empty( $a['ordered'] ) ? 'ul' : 'ol';
	$li  = array_map( fn( $i ) => "<!-- wp:list-item -->\n<li>" . t( $i ) . "</li>\n<!-- /wp:list-item -->", $items );
	return '<!-- wp:list' . attrs( $a ) . " -->\n<$tag" . props( $a, [ 'wp-block-list' ] ) . '>' . implode( "\n", $li ) . "</$tag>\n<!-- /wp:list -->";
}

function ol( array $items ): string {
	return ul( $items, [ 'ordered' => true ] );
}

function code( string $text ): string {
	$html = str_replace( '[', '&#91;', esc_html( trim( $text ) ) );
	return "<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>$html</code></pre>\n<!-- /wp:code -->";
}

function table( array $head, array $rows ): string {
	$th = implode( '', array_map( fn( $x ) => '<th>' . t( $x ) . '</th>', $head ) );
	$tr = '';
	foreach ( $rows as $r ) {
		$tr .= '<tr>' . implode( '', array_map( fn( $x ) => '<td>' . t( $x ) . '</td>', $r ) ) . '</tr>';
	}
	return '<!-- wp:table {"hasFixedLayout":false} -->' . "\n<figure class=\"wp-block-table\"><table><thead><tr>$th</tr></thead><tbody>$tr</tbody></table></figure>\n<!-- /wp:table -->";
}

function group( array $kids, array $a = [] ): string {
	$c = [ 'wp-block-group' ];
	if ( ! empty( $a['align'] ) ) {
		$c[] = 'align' . $a['align'];
	}
	return '<!-- wp:group' . attrs( $a ) . " -->\n<div" . props( $a, $c ) . '>' . implode( "\n\n", $kids ) . "</div>\n<!-- /wp:group -->";
}

/** A row of examples that wraps when there isn't room. */
function grid( int $columns, array $kids, array $a = [] ): string {
	return group( $kids, $a + [
		'align'  => 'wide',
		'layout' => [
			'type'               => 'grid',
			'columnCount'        => $columns,
			'minimumColumnWidth' => 2 === $columns ? '18rem' : '14rem',
		],
	] );
}

function columns( array $cols, array $a = [] ): string {
	$out = '';
	foreach ( $cols as [ $width, $kids ] ) {
		$ca   = $width ? [ 'verticalAlignment' => 'center', 'width' => $width ] : [];
		$out .= '<!-- wp:column' . attrs( $ca ) . ' --><div class="wp-block-column' . ( $width ? ' is-vertically-aligned-center" style="flex-basis:' . $width : '' ) . '">' . implode( "\n", $kids ) . '</div><!-- /wp:column -->';
	}
	$centered = ! empty( $cols[0][0] );
	$a        = $centered ? [ 'verticalAlignment' => 'center' ] + $a : $a;
	return '<!-- wp:columns' . attrs( $a ) . ' --><div class="wp-block-columns' . ( $centered ? ' are-vertically-aligned-center' : '' ) . '">' . $out . '</div><!-- /wp:columns -->';
}

function button( string $text, string $href ): string {
	return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"$href\">$text</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
}

/** An image from images/. The importer uploads it and fills in its ID and URL. */
function asset( string $name ): array {
	return Images::get( $name );
}

function image( string $name, array $a = [] ): string {
	$i = asset( $name );
	$a = [ 'id' => $i['id'], 'sizeSlug' => 'full', 'linkDestination' => 'none' ] + $a;
	$s = empty( $a['aspectRatio'] ) ? '' : ' style="aspect-ratio:' . $a['aspectRatio'] . ';object-fit:' . ( $a['scale'] ?? 'cover' ) . '"';
	$c = 'wp-block-image size-full' . ( empty( $a['className'] ) ? '' : ' ' . $a['className'] );
	return '<!-- wp:image' . attrs( $a ) . " -->\n<figure class=\"$c\"><img src=\"{$i['url']}\" alt=\"" . esc_attr( $i['alt'] ) . "\" class=\"wp-image-{$i['id']}\"$s/></figure>\n<!-- /wp:image -->";
}

/** A full-screen Cover, for the fadie and fixie variations. */
function cover( string $name, string $class, string $title, string $text ): string {
	$i     = asset( $name );
	$white = [ 'style' => [ 'typography' => [ 'textAlign' => 'center' ], 'color' => [ 'text' => '#ffffff' ] ] ];
	$inner = group( [ h( $title, 3, $white ), p( $text, $white ) ], [
		'style'  => [ 'dimensions' => [ 'minHeight' => '150vh' ] ],
		'layout' => [ 'type' => 'flex', 'orientation' => 'vertical', 'verticalAlignment' => 'center', 'justifyContent' => 'center' ],
	] );
	$a     = [
		'url' => $i['url'], 'id' => $i['id'], 'dimRatio' => 60, 'customOverlayColor' => '#000000', 'isUserOverlayColor' => true,
		'minHeight' => 100, 'minHeightUnit' => 'vh', 'sizeSlug' => 'full', 'align' => 'full', 'className' => $class, 'layout' => [ 'type' => 'constrained' ],
	];
	return '<!-- wp:cover' . attrs( $a ) . " -->\n<div class=\"wp-block-cover alignfull $class\" style=\"min-height:100vh\"><img class=\"wp-block-cover__image-background wp-image-{$i['id']} size-full\" alt=\"\" src=\"{$i['url']}\" data-object-fit=\"cover\"/><span aria-hidden=\"true\" class=\"wp-block-cover__background has-background-dim-60 has-background-dim\" style=\"background-color:#000000\"></span><div class=\"wp-block-cover__inner-container\">$inner</div></div>\n<!-- /wp:cover -->";
}

/** A Flair block. They're rendered on the server, so only inner blocks are saved. */
function flair( string $name, array $a = [], array $kids = [] ): string {
	if ( ! $kids ) {
		return "<!-- wp:flair/$name" . attrs( $a ) . ' /-->';
	}
	return "<!-- wp:flair/$name" . attrs( $a ) . " -->\n" . implode( "\n", $kids ) . "\n<!-- /wp:flair/$name -->";
}

/** Dark with light text, in colors that don't come from any palette. */
const DARK  = [ 'style' => [ 'color' => [ 'background' => '#1e1e1e', 'text' => '#ffffff' ] ] ];
const LIGHT = [ 'style' => [ 'color' => [ 'background' => '#eeeeee', 'text' => '#1e1e1e' ] ] ];

/** A card. $body takes excerpt, attribution and button. */
function card( string $title, string $href, array $body = [], array $a = [] ): string {
	$kids = [];
	foreach ( [ 'excerpt', 'attribution', 'button' ] as $part ) {
		if ( ! empty( $body[ $part ] ) ) {
			$kids[] = p( $body[ $part ], [ 'className' => $part, 'metadata' => [ 'name' => "Paragraph - $part" ] ] );
		}
	}
	return flair( 'card', [ 'title' => $title, 'href' => $href ] + $a, $kids );
}

function overlay( string $title, string $href, string $image, array $a = [], array $kids = [] ): string {
	return flair( 'overlay', [ 'title' => $title, 'href' => $href, 'asset' => asset( $image ) ] + $a + [
		'overlayColor'   => '#000000',
		'overlayOpacity' => '50',
		'style'          => [ 'color' => [ 'text' => '#ffffff' ] ],
	], $kids );
}

/** Room above a heading, so that sections are easy to tell apart in any theme. */
function space_above( string $size = '4rem' ): array {
	return [ 'style' => [ 'spacing' => [ 'margin' => [ 'top' => $size ] ] ] ];
}

/** One example: a label, the blocks, and an optional note. */
function example( string $label, $blocks, string $note = '' ): array {
	return array_merge( [ h( $label, 3, space_above( '2.5rem' ) ) ], (array) $blocks, $note ? [ p( $note ) ] : [] );
}

/** Steps that most of the pages share. */
function add_step( string $name ): string {
	return "Select the **+** button and choose **$name** from the Flair group, or type `/" . strtolower( $name ) . '` on an empty line.';
}
const OPEN = 'Open the page in the block editor and place the cursor where it should go.';
const SAVE = 'Select **Save** and view the page to check your work.';

/**
 * The settings table for a block, read from its block.json so the defaults
 * can't fall out of date. $rows is attribute => [ label, description, labels
 * for values, or a label for the default ]. An attribute that's in neither $rows nor $content is reported.
 */
function settings( string $block, array $rows, array $content = [] ): array {
	$json    = json_decode( file_get_contents( dirname( __DIR__ ) . "/build/blocks/$block/block.json" ), true );
	$defined = $json['attributes'] ?? [];
	foreach ( array_diff( array_keys( $defined ), array_keys( $rows ), $content ) as $missing ) {
		warn( "$block: the \"$missing\" attribute isn't documented." );
	}
	$table = [];
	foreach ( $rows as $name => $row ) {
		if ( ! isset( $defined[ $name ] ) ) {
			warn( "$block: the guide documents \"$name\", which block.json doesn't define." );
			continue;
		}
		$v = $defined[ $name ]['default'] ?? null;
		if ( is_string( $row[2] ?? null ) ) {
			$v = $row[2];
		} elseif ( isset( $row[2] ) && is_scalar( $v ?? '' ) && isset( $row[2][ (string) $v ] ) ) {
			$v = $row[2][ (string) $v ];
		} elseif ( is_bool( $v ) ) {
			$v = $v ? 'On' : 'Off';
		}
		$table[] = [ "**{$row[0]}**", $row[1], is_scalar( $v ) && '' !== $v ? (string) $v : 'None' ];
	}
	return array_filter( [ $table ? table( [ 'Setting', 'What it does', 'Default' ], $table ) : '', p( panels( $json['supports'] ?? [] ) ) ] );
}

/** The standard WordPress panels a block opts into, as a sentence. */
function panels( array $s ): string {
	$has = function ( $group, $key ) use ( $s ) {
		$g = $s[ $group ] ?? false;
		return true === $g ? in_array( $key, [ 'text', 'background' ], true ) : ! empty( $g[ $key ] );
	};
	$out = [];
	foreach ( [
		[ 'color', 'text', 'text color' ], [ 'color', 'background', 'background color' ], [ 'color', 'gradients', 'gradient' ], [ 'color', 'link', 'link color' ],
		[ 'typography', '__experimentalFontFamily', 'font' ], [ 'typography', 'fontSize', 'font size' ], [ 'typography', 'lineHeight', 'line height' ], [ 'typography', 'textAlign', 'text alignment' ],
		[ 'spacing', 'padding', 'padding' ], [ 'spacing', 'margin', 'margin' ], [ 'spacing', 'blockGap', 'block spacing' ], [ 'dimensions', 'minHeight', 'minimum height' ],
	] as [ $group, $key, $label ] ) {
		if ( $has( $group, $key ) ) {
			$out[] = $label;
		}
	}
	foreach ( [ 'shadow' => 'shadow', 'align' => 'block alignment', 'anchor' => 'HTML anchor' ] as $key => $label ) {
		if ( ! empty( $s[ $key ] ) ) {
			$out[] = $label;
		}
	}
	$animation = 'Like every block, it also has Flair’s [[entrance-animation|Entrance animation]] panel.';
	if ( ! $out ) {
		return $animation;
	}
	$last = array_pop( $out );
	return 'Standard WordPress settings: ' . ( $out ? implode( ', ', $out ) . ' and ' : '' ) . $last . '. Your theme decides which of these appear, and which colors and sizes they offer. ' . $animation;
}

/** Puts one page's parts in order. Every page has the same outline. */
function page( array $d ): string {
	$out = [ p( '[[flair-guide|← All components]]' ), p( $d['lede'], [ 'fontSize' => 'x-large' ] ) ];
	foreach ( $d['when'] as $w ) {
		$out[] = p( $w );
	}
	$out[] = h( 'Examples', 2, space_above() );
	foreach ( $d['examples'] as $e ) {
		$out = array_merge( $out, $e );
	}
	$out[] = h( 'Guidelines', 2, space_above() );
	$out[] = ul( $d['guidelines'] );
	if ( ! empty( $d['settings'] ) ) {
		$out[] = h( 'Settings', 2, space_above() );
		$out   = array_merge( $out, $d['settings'] );
	}
	$out[] = h( $d['how'], 2, space_above() );
	$out[] = ol( $d['steps'] );
	if ( ! empty( $d['how_note'] ) ) {
		$out[] = p( $d['how_note'] );
	}
	$out[] = h( 'Accessibility', 2, space_above() );
	$out[] = ul( $d['accessibility'] );
	$out[] = h( 'What depends on your theme', 2, space_above() );
	$out[] = ul( $d['theme'] );
	$out[] = h( 'For theme authors', 2, space_above() );
	if ( ! empty( $d['template'] ) ) {
		$out[] = p( "To change the markup, copy `template-parts/{$d['template']}.php` from the plugin to `template-parts/flair/{$d['template']}.php` in your theme." );
	}
	if ( ! empty( $d['markup'] ) ) {
		$out[] = code( $d['markup'] );
	}
	if ( ! empty( $d['properties'] ) ) {
		$rows = [];
		foreach ( $d['properties'] as $name => [ $default, $what ] ) {
			$rows[] = [ "`$name`", $what, "`$default`" ];
		}
		$out[] = table( [ 'Custom property', 'What it controls', 'Default' ], $rows );
	}
	if ( ! empty( $d['authors'] ) ) {
		$out[] = ul( $d['authors'] );
	}
	if ( ! empty( $d['css'] ) ) {
		$out[] = code( $d['css'] );
	}
	$out[] = h( 'Related', 2, space_above() );
	$out[] = ul( $d['related'] );
	return implode( "\n\n", $out );
}
