<?php
/**
 * Creates or updates the Flair guide on the current site:
 *
 *     wp eval-file wp-content/plugins/flair/guide/import.php
 *
 * Run it again after changing the source or updating Flair. It only touches
 * pages and images it created, and reports anything in the source that no
 * longer matches the plugin.
 *
 * @package Flair
 */

namespace Flair\Guide;

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

require_once __DIR__ . '/lib.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

const META = '_flair_guide';
const ROOT = 'flair-guide';

function warn( string $message ): void {
	\WP_CLI::warning( $message );
}

/** Uploads the images in images/ once each. */
class Images {
	const ALT = [
		'meadow'    => 'A tree standing in a field of wildflowers.',
		'lilies'    => 'White arum lilies with broad green leaves.',
		'buttercup' => 'A yellow buttercup, close up.',
		'hibiscus'  => 'A red hibiscus flower against a dark background.',
	];
	private static $cache = [];

	public static function get( string $name ): array {
		return self::$cache[ $name ] ??= self::load( $name );
	}

	private static function load( string $name ): array {
		$found = get_posts( [ 'post_type' => 'attachment', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => META, 'meta_value' => $name ] );
		$id    = $found[0] ?? 0;
		if ( ! $id ) {
			$tmp = wp_tempnam( $name );
			copy( __DIR__ . "/images/$name.webp", $tmp );
			$id = media_handle_sideload( [ 'name' => "flair-guide-$name.webp", 'tmp_name' => $tmp ], 0, ucfirst( $name ) );
			if ( is_wp_error( $id ) ) {
				\WP_CLI::error( "$name: " . $id->get_error_message() );
			}
			update_post_meta( $id, META, $name );
			update_post_meta( $id, '_wp_attachment_image_alt', self::ALT[ $name ] );
		}
		return [ 'id' => $id, 'url' => wp_make_link_relative( wp_get_attachment_url( $id ) ), 'alt' => self::ALT[ $name ] ];
	}
}

if ( ! class_exists( 'WP_Block_Type_Registry' ) || ! \WP_Block_Type_Registry::get_instance()->is_registered( 'flair/card' ) ) {
	\WP_CLI::error( 'Activate Flair first.' );
}
if ( ! current_user_can( 'unfiltered_html' ) ) {
	$admins = get_users( [ 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ] );
	wp_set_current_user( $admins[0] ?? 0 );
}

// 1. Read the source. Each file returns its page as an array.
$pages = [];
foreach ( glob( __DIR__ . '/pages/*.php' ) as $file ) {
	$pages[ basename( $file, '.php' ) ] = require $file;
}
uasort( $pages, fn( $a, $b ) => strcasecmp( $a['title'], $b['title'] ) );

// 2. Make sure every page exists, so that they can link to each other.
$ids  = [];
$find = function ( string $slug ) {
	$path  = ROOT === $slug ? ROOT : ROOT . "/$slug";
	$found = get_page_by_path( $path );
	if ( $found && ! get_post_meta( $found->ID, META, true ) ) {
		\WP_CLI::error( "/$path/ already exists and isn't part of the guide. Rename it and try again." );
	}
	return $found ? $found->ID : 0;
};
foreach ( array_merge( [ ROOT ], array_keys( $pages ) ) as $slug ) {
	$ids[ $slug ] = $find( $slug );
	if ( ! $ids[ $slug ] ) {
		$ids[ $slug ] = wp_insert_post( [
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_title'     => $slug,
			'post_name'      => $slug,
			'post_parent'    => ROOT === $slug ? 0 : $ids[ ROOT ],
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'meta_input'     => [ META => $slug ],
		] );
	}
}

// 3. Write the pages.
$titles = array_map( fn( $d ) => $d['title'], $pages ) + [ ROOT => 'Flair guide' ];
$save   = function ( string $slug, string $title, string $excerpt, string $content ) use ( $ids, $titles ) {
	$content = preg_replace_callback( '/\{\{(url|title|id):([a-z-]+)\}\}/', function ( $m ) use ( $ids, $titles, $slug ) {
		if ( ! isset( $ids[ $m[2] ] ) ) {
			warn( "$slug links to \"{$m[2]}\", which isn't a page in the guide." );
			return '#';
		}
		return 'url' === $m[1] ? wp_make_link_relative( get_permalink( $ids[ $m[2] ] ) ) : ( 'id' === $m[1] ? $ids[ $m[2] ] : $titles[ $m[2] ] );
	}, $content );
	$result  = wp_update_post( wp_slash( [
		'ID'           => $ids[ $slug ],
		'post_title'   => $title,
		'post_excerpt' => $excerpt,
		'post_content' => serialize_blocks( parse_blocks( $content ) ),
	] ), true );
	if ( is_wp_error( $result ) ) {
		warn( "$slug: " . $result->get_error_message() );
	}
};
$styles = '';
foreach ( new \RecursiveIteratorIterator( new \RecursiveDirectoryIterator( dirname( __DIR__ ) . '/build' ) ) as $f ) {
	if ( 'css' === $f->getExtension() ) {
		$styles .= file_get_contents( $f );
	}
}
foreach ( $pages as $slug => $d ) {
	$content = page( $d );
	$save( $slug, $d['title'], $d['summary'], $content );

	// The theme author notes name classes and properties. Check they're real.
	$rendered = do_blocks( get_post( $ids[ $slug ] )->post_content );
	preg_match_all( '/class="([^"]+)"/', $d['markup'] ?? '', $m );
	foreach ( array_unique( explode( ' ', implode( ' ', $m[1] ) ) ) as $class ) {
		if ( $class && ! preg_match( '/class="[^"]*(?<![\w-])' . preg_quote( $class, '/' ) . '(?![\w-])/', $rendered ) && ! in_array( $class, $d['runtime'] ?? [], true ) ) {
			warn( "$slug: the examples don't output the class \"$class\"." );
		}
	}
	foreach ( array_keys( $d['properties'] ?? [] ) as $property ) {
		if ( ! str_contains( $styles, $property ) ) {
			warn( "$slug: Flair's styles don't use $property." );
		}
	}
}
$index = require __DIR__ . '/index.php';
$save( ROOT, 'Flair guide', 'How to use every Flair block and effect.', $index( $pages ) );

// Pages whose source has gone are reported, not deleted.
foreach ( get_posts( [ 'post_type' => 'page', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => META ] ) as $old ) {
	if ( ! in_array( $old->ID, $ids, true ) ) {
		warn( "\"$old->post_title\" (page $old->ID) is no longer in the guide. Delete it if you don't need it." );
	}
}
\WP_CLI::success( count( $ids ) . ' pages: ' . get_permalink( $ids[ ROOT ] ) );
