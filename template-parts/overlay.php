<?php

$attributes = $args['attributes'];

$classes = ['flair-overlay-wrapper'];

if( isset( $attributes['aspect'] ) ) {
	$classes[] = 'aspect-' . $attributes['aspect'] ;
}

//  echo '<pre>', print_r($args, TRUE), '</pre>';

$overlay_styles = [];

$overlay_background = flair_overlay_background( $attributes['overlayColor'] ?? '' );
if( '' !== $overlay_background ) {
	$overlay_styles[] = '--overlay-color: ' . $overlay_background;
}

// Opacity is a plain number between 0 and 1.
if( isset( $attributes['overlayOpacity'] ) && is_numeric( $attributes['overlayOpacity'] ) ) {
	$overlay_styles[] = '--overlay-opacity: ' . (float) $attributes['overlayOpacity'];
}

$overlay_properties = ! empty( $overlay_styles ) ? 'style="' . esc_attr( implode( '; ', $overlay_styles ) ) . '"' : '';

// The focal point is only written when it isn't the center
$wrapper_attributes = [ 'class' => implode( ' ', $classes ) ];
$focal_point = flair_focal_point_position( $attributes['focalPoint'] ?? null );

if ( '50% 50%' !== $focal_point ) {
	$wrapper_attributes['style'] = '--flair-focal-point: ' . $focal_point . ';';
}

$heading = in_array( $attributes['heading'] ?? 'h3', ['h1','h2','h3','h4','h5','h6'], true ) ? $attributes['heading'] : 'h3';

?>

<div <?php echo get_block_wrapper_attributes( $wrapper_attributes ); ?>>
	<div class="flair-overlay">
		<div class="text">

			<?php if( ! empty( $attributes['eyebrow'] ) ): ?>
			<div class="flair-eyebrow"><?php echo flair_inline_text( $attributes['eyebrow'] ); ?></div>
			<?php endif; ?>

			<?php if( isset( $attributes['title'] ) && isset( $attributes['href'] ) ): ?>
			<<?php echo $heading ?> class="title">
				<a href="<?php echo esc_url( $attributes['href'] ); ?>" class="link"<?php echo flair_link_target( $attributes ); ?>><?php echo flair_inline_text( $attributes['title'] ); ?></a>
			</<?php echo $heading ?>>
			<?php else: ?>
				<div class="flair-warning"><p><strong>Warning:</strong> overlay is missing a title and link.</p></div>
			<?php endif; ?>

			<?php if( ! empty( $args['content'] ) ): ?>
			<div class="misc"><?php echo $args['content']; ?></div>
			<?php endif; ?>

		</div>
		<div class="overlay" <?php echo $overlay_properties; ?>></div>
		<div class="media">
			<?php
			// Attachments get a srcset, same as the card; a lazy-loaded one also gets sizes="auto".
			$image = '';
			$is_video = ! empty( $attributes['asset']['url'] ) && flair_asset_is_video( $attributes['asset'] );
			if( ! $is_video && ! empty( $attributes['asset']['id'] ) ) {
				$image = wp_get_attachment_image( (int) $attributes['asset']['id'], 'large', false, [
					'alt' => $attributes['asset']['alt'] ?? '',
				] );
			}
			if( $is_video ) {
				// Decoration, like a Cover block's video: silent and looping.
				// flair.js holds it still for anyone who prefers less motion.
				?>
				<video src="<?php echo esc_url( $attributes['asset']['url'] ); ?>" autoplay muted loop playsinline<?php if( ! empty( $attributes['asset']['alt'] ) ) echo ' aria-label="' . esc_attr( $attributes['asset']['alt'] ) . '"'; ?>></video>
				<?php
			} elseif( $image ) {
				echo $image;
			} elseif( ! empty( $attributes['asset']['url'] ) ) {
				?>
				<img src="<?php echo esc_attr( $attributes['asset']['url'] ); ?>" alt="<?php echo esc_attr( $attributes['asset']['alt'] ?? '' ); ?>">
				<?php
			}
			?>
		</div>
	</div>
</div>
