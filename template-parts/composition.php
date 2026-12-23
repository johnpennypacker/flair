<?php
/**
 * A composition: layers that share one space.
 *
 * The classes on the wrapper carry every setting. `.flair-composition` has to
 * be the layers' direct parent.
 */

$attributes = $args['attributes'];
$motion     = $attributes['motion'] ?? 'none';

$classes = [
	'flair-wrapper',
	'flair-composition-wrapper',
	'shape-' . sanitize_html_class( $attributes['shape'] ?? '3-2' ),
	'edges-' . sanitize_html_class( $attributes['edges'] ?? 'crop' ),
];
if ( 'none' !== $motion ) {
	$classes[] = 'motion-' . sanitize_html_class( $motion );
	$classes[] = 'strength-' . sanitize_html_class( $attributes['strength'] ?? 'medium' );
}
if ( ! empty( $attributes['unstackOnMobile'] ) ) {
	$classes[] = 'is-unstacked-on-mobile';
}

// When the layers slide into place, the site's default entrance animation
// would move their contents a second time, so it's switched off in here.
$animate = 'settle' === $motion ? ' data-flair-animate="none"' : '';

?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => implode( ' ', $classes ) ] ); ?>>
	<div class="flair-composition"<?php echo $animate; ?>>
		<?php echo $args['content']; ?>
	</div>
</div>
