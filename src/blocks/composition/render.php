<?php

	// Without layers there's only a shape, which would leave a gap on the page.
	if ( '' === trim( $content ) ) {
		return;
	}

	$template_name = 'composition';

	flair_use_template( $template_name, $attributes, $block, $content );
