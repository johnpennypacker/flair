<?php
/**
 * One layer of a composition, or of an older stack.
 *
 * `flair_layer_placement()` turns the settings into classes and custom
 * properties. A stack ignores them.
 */

$placement = flair_layer_placement( $args['attributes'] );
$classes   = array_merge( [ 'flair-layer' ], $placement['classes'] );

// An image that's alone in a layer set to Fill covers it. See the stylesheet.
if ( 1 === count( $args['block']->inner_blocks ) ) {
	$classes[] = 'has-one-block';
}

$wrapper = [
	'class' => implode( ' ', $classes ),
	'style' => $placement['style'],
];

// Sliding into place is an entrance animation, run by flair.js. A layer that
// chose an entrance of its own gets that instead (see flair_entrance_render()).
if ( 'settle' === ( $args['block']->context['flair/compositionMotion'] ?? '' ) ) {
	$wrapper['data-flair-animate'] = 'settle';
}

?>
<div <?php echo get_block_wrapper_attributes( $wrapper ); ?>>
	<?php echo $args['content']; ?>
</div>
