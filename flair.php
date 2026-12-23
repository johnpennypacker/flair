<?php
/**
 * Plugin Name:       Flair
 * Description:       Fanciful add-ons.  Take two.
 * Version:           2.5.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            John Pennypacker
 * Text Domain:       flair
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'FLAIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'FLAIR_URL', plugin_dir_url( __FILE__ ) );


include_once( 'build/entrance/entrance.php' );
include_once( 'build/fadie/index.php' );
include_once( 'build/fixie/index.php' );
include_once( 'build/iconic/iconic.php' );
include_once( 'build/kinetic/kinetic.php' );
include_once( 'build/zoomer/zoomer.php' );


/**
 * Makes sure that the handle exists for inlining.
 *
 * Stylesheets have no asset file, so the file's modification time versions it.
 */
function flair_initialize_style() {
	wp_register_style( 'flair', FLAIR_URL . 'build/flair-core/frontend.css', [], filemtime( FLAIR_PATH . 'build/flair-core/frontend.css' ) );
	wp_style_add_data( 'flair', 'path', FLAIR_PATH . 'build/flair-core/frontend.css' );
}
add_action( 'init', 'flair_initialize_style' );

/**
 * Add the main flair script and stylesheet
 */
function flair_enqueues() {
	$asset = include FLAIR_PATH . 'build/flair-core/flair.asset.php';

	wp_enqueue_script( 'flair', FLAIR_URL . 'build/flair-core/flair.js', $asset['dependencies'], $asset['version'], array( 'in_footer' => true, 'strategy'  => 'defer') );
	wp_enqueue_style( 'flair' );
}
add_action( 'wp_enqueue_scripts', 'flair_enqueues' );

/**
 * Put the front-end stylesheet in the editor canvas.
 *
 * `enqueue_block_assets` reaches the canvas iframe, but it fires on the front
 * end too -- where flair_enqueues() has already done this -- so only styles
 * belong here.
 */
function flair_enqueue_block_assets() {
	wp_enqueue_style( 'flair' );
}
add_action( 'enqueue_block_assets', 'flair_enqueue_block_assets' );

/**
 * Editor-only script: block filters and the like.
 */
function flair_enqueue_editor_assets() {
	$asset = include FLAIR_PATH . 'build/flair-core/flair-editor.asset.php';
	wp_enqueue_script( 'flair-editor', FLAIR_URL . 'build/flair-core/flair-editor.js', $asset['dependencies'], $asset['version'], true );
}
add_action( 'enqueue_block_editor_assets', 'flair_enqueue_editor_assets' );


/**
 * Registers the block using a `blocks-manifest.php` file, which improves the performance of block type registration.
 * Behind the scenes, it also registers all assets so they can be enqueued
 * through the block editor in the corresponding context.
 *
 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
 */
function flair_blocks_init() {

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` and registers the block type(s)
	 * based on the registered block metadata.
	 * Added in WordPress 6.8 to simplify the block metadata registration process added in WordPress 6.7.
	 *
	 * @see https://make.wordpress.org/core/2025/03/13/more-efficient-block-type-registration-in-6-8/
	 */
	if ( function_exists( 'wp_register_block_types_from_metadata_collection' ) ) {
		wp_register_block_types_from_metadata_collection( __DIR__ . '/build/blocks', __DIR__ . '/build/blocks-manifest.php' );
		return;
	}

	/**
	 * Registers the block(s) metadata from the `blocks-manifest.php` file.
	 * Added to WordPress 6.7 to improve the performance of block type registration.
	 *
	 * @see https://make.wordpress.org/core/2024/10/17/new-block-type-registration-apis-to-improve-performance-in-wordpress-6-7/
	 */
	if ( function_exists( 'wp_register_block_metadata_collection' ) ) {
		wp_register_block_metadata_collection( __DIR__ . '/build/blocks', __DIR__ . '/build/blocks-manifest.php' );
	}
	/**
	 * Registers the block type(s) in the `blocks-manifest.php` file.
	 *
	 * @see https://developer.wordpress.org/reference/functions/register_block_type/
	 */
	$manifest_data = require __DIR__ . '/build/blocks-manifest.php';
	foreach ( array_keys( $manifest_data ) as $block_type ) {
		register_block_type( __DIR__ . "/build/blocks/{$block_type}" );
	}
}
add_action( 'init', 'flair_blocks_init' );


function flair_add_block_category( $categories ) {
	$flair_category = array(
		array(
			'slug'  => 'flair',
			'title' => __( 'Flair', 'flair' ),
			'icon'  => null,
		),
	);

	return array_merge( $categories, $flair_category );
}
add_filter( 'block_categories_all', 'flair_add_block_category', 10, 2 );

// @todo: consolidate js and css https://developer.wordpress.org/news/2024/09/how-to-build-a-multi-block-plugin/


/**
 * Check for a theme template, if none, use flair's default.
 *
 * @param str $template_name is the name of the component / template to look for
 * @param arr $attributes the typical template variables
 * @param obj $block the block instance
 * @param str $content the block content
 * @return bool
 */
function flair_use_template( $template_name, $attributes, $block, $content ) {

	$templates = [
		'flair/' . $template_name . '.php',
// 			'flair/' . $template_name . '.html',
		'template-parts/flair/' . $template_name . '.php',
// 			'template-parts/flair/' . $template_name . '.html',
	];


	// First, search for PHP templates, which block themes can also use.
	$template = locate_template( $templates );
// 		echo '<pre>template: ', print_r( $template, TRUE ), '</pre>';

	// Pass the result into the block template locator and let it figure
	// out whether block templates are supported and this template exists.
	$template = locate_block_template( $template, 'flair-' . $template_name, $templates );
// 		echo '<pre>block template: ', print_r( $template, TRUE ), '</pre>';

	// if we couldn't find a template in the theme, use the one from the plugin
	if( empty( $template ) ) {
		$template = FLAIR_PATH . 'template-parts/' . $template_name . '.php';
	}

	return load_template( $template, FALSE, ['attributes' => $attributes, 'block' => $block, 'content' => $content ] );

}


/**
 * Fill a block's attributes from the post it's showing, for blocks set to
 * use the current post (`source: post`) -- a card or overlay in a Query Loop.
 *
 * The post comes from block context, so this is whatever post the Query Loop
 * is on, or the page itself outside one, the same as core's Post Title block.
 * Post values only replace the typed ones when the post has them, so a block's
 * own image is the fallback for a post without a featured image. Templates get
 * the result as ordinary attributes and need no changes. Everything else about
 * the post -- its excerpt, date, terms -- is for blocks inside the card or
 * overlay, which get the same post from context.
 *
 * @param arr $attributes the block attributes
 * @param obj $block the block instance
 * @return arr the attributes, filled in where the post has the data
 */
function flair_post_source_attributes( $attributes, $block ) {

	if ( 'post' !== ( $attributes['source'] ?? 'manual' ) ) {
		return $attributes;
	}

	$post = get_post( $block->context['postId'] ?? 0 );
	if ( ! $post ) {
		return $attributes;
	}

	// Templates escape the title, so markup in it would show as text.
	$title = wp_strip_all_tags( get_the_title( $post ) );
	if ( '' !== trim( $title ) ) {
		$attributes['title'] = $title;
	}

	$attributes['href'] = get_permalink( $post );

	// "Open in new tab" belonged to the typed link. The editor doesn't offer it
	// for a post's link, so it doesn't carry over unseen.
	unset( $attributes['target'] );

	$image_id = get_post_thumbnail_id( $post );
	if ( $image_id ) {
		$attributes['asset'] = [
			'id'  => $image_id,
			'url' => wp_get_attachment_image_url( $image_id, 'large' ),
			'alt' => get_post_meta( $image_id, '_wp_attachment_image_alt', true ),
		];
	}

	return $attributes;

}







function flair_add_list_option_to_columns() {
	register_block_style( 'core/columns', array(
		'name'         => 'list',
		'label'        => __( 'List', 'flair' ),
		'inline_style' => '.wp-block-image.is-style-hand-drawn img {
			border: 2px solid currentColor;
			overflow: hidden;
			box-shadow: 0 4px  10px 0 rgba( 0, 0, 0, 0.3 );
			border-radius: 255px 15px 225px 15px/15px 225px 15px 255px !important;
		}'
    ) );
}
add_action( 'init', 'flair_add_list_option_to_columns' );


function flair_columns_to_list( $block_content, $block ) {

	if( isset( $block['attrs']['className'] ) && 'is-style-list' == $block['attrs']['className'] ) {

		$dom = new DOMDocument();

		libxml_use_internal_errors( TRUE ); // suppresses warnings about svg elements, etc.
		@$dom->loadHTML( '<?xml encoding="utf-8" ?>' . $block_content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD );
		$xpath = new DOMXPath( $dom );

    $col = $xpath->query("//*[contains(@class, 'wp-block-column')]");
		foreach ($col as $div) {
			$ul = flair_change_tag_name( $div, 'li' );
		}

    $cols = $xpath->query("//*[contains(@class, 'wp-block-columns')]");
		foreach ($cols as $div) {
			$ul = flair_change_tag_name( $div, 'ul' );
		}

		$block_content = $dom->saveHTML();

	}
	return $block_content;
}
add_filter( 'render_block_core/columns', 'flair_columns_to_list', 10, 2 );

function flair_change_tag_name( $node, $name ) {
	$childnodes = array();
	foreach ($node->childNodes as $child){
		$childnodes[] = $child;
	}
	$newnode = $node->ownerDocument->createElement($name);
	foreach ($childnodes as $child){
		$child2 = $node->ownerDocument->importNode($child, true);
		$newnode->appendChild($child2);
	}
	foreach ($node->attributes as $attrName => $attrNode) {
		$attrName = $attrNode->nodeName;
		$attrValue = $attrNode->nodeValue;
		$newnode->setAttribute($attrName, $attrValue);
	}
	$node->parentNode->replaceChild($newnode, $node);
	return $newnode;
}

/**
 * The attributes that open a block's link in a new tab, when its author asked.
 *
 * @param array $attributes the block attributes
 * @return string ` target="_blank" rel="noopener"`, or nothing
 */
function flair_link_target( $attributes ) {
	return '_blank' === ( $attributes['target'] ?? '' ) ? ' target="_blank" rel="noopener"' : '';
}

/**
 * Escape a block's short text field, such as a title, keeping the inline
 * formatting its RichText offers. Anything else is stripped, links included:
 * most of these fields sit inside a link already.
 *
 * Keep the list in step with `allowedFormats` in the blocks' edit.js files.
 *
 * @param string $text the attribute, as RichText saved it
 * @return string HTML that's safe to print
 */
function flair_inline_text( $text ) {
	return wp_kses( (string) $text, [
		'strong' => [],
		'b'      => [],
		'em'     => [],
		'i'      => [],
		'sub'    => [],
		'sup'    => [],
		's'      => [],
	] );
}

/**
 * Whether a block's media is a video.
 *
 * An attachment says so itself. Without one, the file's extension decides,
 * which is what `isVideo()` in the overlay's `edit.js` goes by.
 *
 * @param array $asset the asset attribute
 * @return bool
 */
function flair_asset_is_video( $asset ) {
	if ( ! empty( $asset['id'] ) && get_post( (int) $asset['id'] ) ) {
		return wp_attachment_is( 'video', (int) $asset['id'] );
	}
	$path = wp_parse_url( $asset['url'] ?? '', PHP_URL_PATH );
	$type = $path ? wp_check_filetype( $path )['type'] : '';
	return $type && 0 === strpos( $type, 'video/' );
}

/**
 * Check an overlay's colour or gradient before it goes into a style attribute.
 *
 * @param mixed $value the overlayColor attribute
 * @return string the value, or nothing if it isn't one
 */
function flair_overlay_background( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';

	// hex, named, rgb(a), hsl(a)
	if ( preg_match( '/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]+|(?:rgb|rgba|hsl|hsla)\([0-9.,%\s\/]+\))$/', $value ) ) {
		return $value;
	}

	// A gradient: its stops can hold colour functions and var(), but nothing
	// that could end the declaration or fetch a file.
	if ( preg_match( '/^(?:repeating-)?(?:linear|radial|conic)-gradient\([a-zA-Z0-9#.,%()\s\/+*-]+\)$/', $value ) && false === stripos( $value, 'url(' ) ) {
		return $value;
	}

	return '';
}

/**
 * Turn a block's focal-point attribute into a CSS `object-position` pair.
 *
 * The picker in the editor stores { x, y } as fractions in the 0-1 range;
 * templates set the result on `--flair-focal-point`, which the block's
 * stylesheet reads. Values are clamped and cast, so an attribute hand-edited
 * in the block markup can't inject anything into the style attribute.
 * `focalPointToPosition()` in the block's `edit.js` does the same arithmetic.
 *
 * @param mixed $point The focalPoint attribute, or anything at all.
 * @return string A CSS position pair, e.g. `50% 25%`.
 */
function flair_focal_point_position( $point ) {
	$percent = function( $value ) {
		if ( ! is_numeric( $value ) ) {
			return 50.0;
		}
		return round( min( max( (float) $value, 0 ), 1 ) * 100, 2 );
	};
	$x = $percent( is_array( $point ) && isset( $point['x'] ) ? $point['x'] : null );
	$y = $percent( is_array( $point ) && isset( $point['y'] ) ? $point['y'] : null );
	return $x . '% ' . $y . '%';
}

/**
 * A layer's settings as class names and custom properties.
 *
 * Numbers are cast and clamped, and the position is checked against the nine
 * there are, so nothing hand-edited in the block markup reaches the style
 * attribute. `layerPlacement()` in the layer's `placement.js` does the same for
 * the editor.
 *
 * @param array $attributes the layer's attributes
 * @return array { classes: string[], style: string }
 */
function flair_layer_placement( $attributes ) {
	$number = function( $name, $min, $max, $fallback ) use ( $attributes ) {
		$value = $attributes[ $name ] ?? null;
		return is_numeric( $value ) ? min( max( (float) $value, $min ), $max ) : $fallback;
	};

	$style = [];
	$depth = (string) ( $attributes['depth'] ?? 'auto' );
	if ( in_array( $depth, [ '0', '1', '2', '3' ], true ) ) {
		$style[] = '--flair-depth:' . $depth;
	}
	if ( 'fill' === ( $attributes['placement'] ?? 'place' ) ) {
		return [ 'classes' => [ 'is-fill' ], 'style' => implode( ';', $style ) ];
	}

	$position = $attributes['position'] ?? '';
	if ( ! is_string( $position ) || ! preg_match( '/^(top|center|bottom) (left|center|right)$/D', $position ) ) {
		$position = 'center center';
	}

	$style[] = '--flair-layer-width:' . $number( 'width', 10, 100, 60 ) . '%';
	foreach ( [ 'x' => 'offsetX', 'y' => 'offsetY' ] as $axis => $name ) {
		$offset = $number( $name, -50, 50, 0 );
		if ( $offset ) {
			$style[] = "--flair-layer-$axis:$offset%";
		}
	}
	$rotation = $number( 'rotation', -15, 15, 0 );
	if ( $rotation ) {
		$style[] = '--flair-layer-rotate:' . $rotation . 'deg';
	}

	return [
		'classes' => [ 'is-position-' . str_replace( ' ', '-', $position ) ],
		'style'   => implode( ';', $style ),
	];
}
