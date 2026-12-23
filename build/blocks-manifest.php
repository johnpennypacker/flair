<?php
// This file is generated. Do not modify it manually.
return array(
	'alert' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/alert',
		'version' => '2.5.0',
		'title' => 'Alert',
		'category' => 'flair',
		'description' => 'A notice or banner, optionally dismissible by the visitor.',
		'keywords' => array(
			'alert',
			'notice',
			'banner',
			'dismiss'
		),
		'textdomain' => 'flair',
		'attributes' => array(
			'dismissible' => array(
				'type' => 'boolean',
				'default' => false
			),
			'alertId' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'align' => true,
			'anchor' => true,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'html' => false,
			'layout' => array(
				'default' => array(
					'type' => 'constrained'
				)
			),
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => false
			)
		),
		'example' => array(
			'attributes' => array(
				
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'An important update would go here.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'boxout' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/boxout',
		'version' => '2.5.0',
		'title' => 'Boxout',
		'category' => 'flair',
		'description' => 'Display related content',
		'keywords' => array(
			'boxout',
			'sidebar',
			'aside'
		),
		'textdomain' => 'flair',
		'attributes' => array(
			'element' => array(
				'type' => 'string',
				'default' => 'aside'
			)
		),
		'supports' => array(
			'align' => true,
			'anchor' => true,
			'color' => array(
				'text' => true,
				'link' => true,
				'background' => true
			),
			'html' => false,
			'layout' => array(
				'default' => array(
					'type' => 'constrained'
				)
			),
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => false
			),
			'typography' => array(
				'textAlign' => true
			)
		),
		'example' => array(
			'attributes' => array(
				
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent et eros eu felis.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'card' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/card',
		'version' => '2.5.0',
		'title' => 'Card',
		'category' => 'flair',
		'usesContext' => array(
			'postId',
			'postType'
		),
		'description' => 'It\'s like a link with tons of context.',
		'supports' => array(
			'align' => array(
				'left',
				'right',
				'center',
				'wide'
			),
			'anchor' => true,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'html' => false,
			'layout' => array(
				'allowSwitching' => true
			),
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => false
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'manual',
					'post'
				),
				'default' => 'manual'
			),
			'href' => array(
				'type' => 'string',
				'default' => '#'
			),
			'target' => array(
				'type' => 'string'
			),
			'asset' => array(
				'type' => 'object',
				'default' => array(
					'url' => null
				),
				'id' => array(
					'type' => 'number'
				),
				'url' => array(
					'type' => 'string'
				),
				'alt' => array(
					'type' => 'string'
				)
			),
			'title' => array(
				'type' => 'string'
			),
			'meta' => array(
				'type' => 'string',
				'source' => 'html',
				'selector' => '.meta'
			),
			'excerpt' => array(
				'type' => 'string'
			),
			'attribution' => array(
				'type' => 'string'
			),
			'button' => array(
				'type' => 'string'
			),
			'orientation' => array(
				'type' => 'string',
				'default' => 'auto'
			),
			'aspect' => array(
				'type' => 'string',
				'default' => 'none'
			),
			'heading' => array(
				'type' => 'string',
				'default' => 'h3'
			),
			'call' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.call'
			)
		),
		'example' => array(
			'attributes' => array(
				'asset' => array(
					'url' => 'https://pd.w.org/2023/03/8636413c9dfe23357.98014051-768x512.jpg'
				),
				'title' => 'Faciamo così',
				'excerpt' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent et eros eu felis.',
				'button' => 'Explore',
				'orientation' => 'vertical',
				'aspect' => '16-9'
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'carousel' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/carousel',
		'version' => '2.5.0',
		'title' => 'Carousel',
		'category' => 'flair',
		'description' => 'A slider.',
		'icon' => 'format-gallery',
		'supports' => array(
			'align' => true,
			'html' => false,
			'layout' => null,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'textAlign' => true
			)
		),
		'attributes' => array(
			'perpage' => array(
				'type' => 'string',
				'default' => '1'
			),
			'showArrows' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showDots' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			
		),
		'textdomain' => 'flair',
		'editorStyle' => 'file:./index.css',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'carousel-slide' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/carousel-slide',
		'version' => '2.5.0',
		'title' => 'Carousel slide',
		'category' => 'flair',
		'description' => 'The individual slides within a carousel.',
		'icon' => 'carrot',
		'parent' => array(
			'flair/carousel'
		),
		'supports' => array(
			'html' => false,
			'layout' => null,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			)
		),
		'attributes' => array(
			
		),
		'example' => array(
			'text' => 'Save'
		),
		'textdomain' => 'flair',
		'editorStyle' => 'file:./index.css',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'composition' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/composition',
		'version' => '2.5.0',
		'title' => 'Composition',
		'category' => 'flair',
		'allowedBlocks' => array(
			'flair/layer'
		),
		'description' => 'Overlap images, text and other blocks on purpose, with optional motion.',
		'keywords' => array(
			'stack',
			'collage',
			'layers',
			'overlap',
			'parallax'
		),
		'attributes' => array(
			'shape' => array(
				'type' => 'string',
				'enum' => array(
					'3-2',
					'16-9',
					'1-1',
					'2-3',
					'auto'
				),
				'default' => '3-2'
			),
			'edges' => array(
				'type' => 'string',
				'enum' => array(
					'crop',
					'visible'
				),
				'default' => 'crop'
			),
			'motion' => array(
				'type' => 'string',
				'enum' => array(
					'none',
					'scroll',
					'mouse',
					'settle'
				),
				'default' => 'none'
			),
			'strength' => array(
				'type' => 'string',
				'enum' => array(
					'subtle',
					'medium',
					'strong'
				),
				'default' => 'medium'
			),
			'unstackOnMobile' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'providesContext' => array(
			'flair/compositionMotion' => 'motion'
		),
		'supports' => array(
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'gradients' => true,
				'text' => true
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'flair/layer',
					'attributes' => array(
						'position' => 'top left',
						'width' => 75
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/image',
							'attributes' => array(
								'url' => 'https://pd.w.org/2026/03/36669bbe96800c4c4.81439497-768x960.jpg',
								'aspectRatio' => '3/2',
								'scale' => 'cover'
							)
						)
					)
				),
				array(
					'name' => 'flair/layer',
					'attributes' => array(
						'position' => 'bottom right',
						'width' => 50,
						'style' => array(
							'color' => array(
								'background' => '#ffffff',
								'text' => '#1e1e1e'
							),
							'spacing' => array(
								'padding' => array(
									'top' => '1.5rem',
									'right' => '1.5rem',
									'bottom' => '1.5rem',
									'left' => '1.5rem'
								)
							)
						)
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'Faciamo così'
							)
						)
					)
				)
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'eyebrow' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/eyebrow',
		'version' => '2.5.0',
		'title' => 'Eyebrow',
		'category' => 'flair',
		'description' => 'Creates a pre-header, kicker, or overline',
		'keywords' => array(
			'overline',
			'kicker',
			'header',
			'eyebrow'
		),
		'attributes' => array(
			'content' => array(
				'type' => 'string'
			),
			'element' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'align' => true,
			'html' => false,
			'splitting' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontFamily' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'content' => 'Let\'s do this'
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'layer' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/layer',
		'version' => '2.5.0',
		'title' => 'Layer',
		'category' => 'flair',
		'description' => 'One layer of a composition. Later layers are in front.',
		'parent' => array(
			'flair/composition',
			'flair/stack'
		),
		'usesContext' => array(
			'flair/compositionMotion'
		),
		'attributes' => array(
			'placement' => array(
				'type' => 'string',
				'enum' => array(
					'place',
					'fill'
				),
				'default' => 'place'
			),
			'position' => array(
				'type' => 'string',
				'default' => 'center center'
			),
			'width' => array(
				'type' => 'number',
				'default' => 60
			),
			'offsetX' => array(
				'type' => 'number',
				'default' => 0
			),
			'offsetY' => array(
				'type' => 'number',
				'default' => 0
			),
			'rotation' => array(
				'type' => 'number',
				'default' => 0
			),
			'depth' => array(
				'type' => 'string',
				'enum' => array(
					'auto',
					'0',
					'1',
					'2',
					'3'
				),
				'default' => 'auto'
			)
		),
		'supports' => array(
			'__experimentalBorder' => array(
				'color' => true,
				'radius' => true,
				'style' => true,
				'width' => true
			),
			'color' => array(
				'background' => true,
				'gradients' => true,
				'text' => true
			),
			'html' => false,
			'layout' => array(
				'allowEditing' => false,
				'default' => array(
					'type' => 'default'
				)
			),
			'shadow' => true,
			'spacing' => array(
				'padding' => true
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'render' => 'file:./render.php'
	),
	'metric' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/metric',
		'version' => '2.5.0',
		'title' => 'Metric',
		'category' => 'flair',
		'description' => 'Display stats in style',
		'keywords' => array(
			'number',
			'percentage',
			'metric',
			'data'
		),
		'textdomain' => 'flair',
		'attributes' => array(
			'number' => array(
				'type' => 'string'
			),
			'qualifier' => array(
				'type' => 'string'
			),
			'href' => array(
				'type' => 'string'
			),
			'target' => array(
				'type' => 'string'
			),
			'attribution' => array(
				'type' => 'string'
			),
			'alignment' => array(
				'type' => 'string',
				'default' => 'center'
			)
		),
		'example' => array(
			'attributes' => array(
				'number' => '100%',
				'qualifier' => 'awesome'
			)
		),
		'supports' => array(
			'align' => array(
				'left',
				'right',
				'center'
			),
			'anchor' => true,
			'color' => array(
				'background' => true,
				'link' => true,
				'text' => true
			),
			'html' => false,
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => false
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'milestone' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/milestone',
		'version' => '2.5.0',
		'title' => 'Milestone',
		'category' => 'flair',
		'description' => 'Creates an entry on a timeline',
		'keywords' => array(
			'date',
			'milestone',
			'timeline'
		),
		'supports' => array(
			'color' => true,
			'html' => false
		),
		'textdomain' => 'flair',
		'attributes' => array(
			'date' => array(
				'type' => 'string'
			),
			'layout' => array(
				'type' => 'string',
				'default' => 'left'
			),
			'marker' => array(
				'type' => 'string'
			),
			'orientation' => array(
				'type' => 'string',
				'default' => 'vertical'
			)
		),
		'example' => array(
			'date' => 'Apr 30',
			'marker' => 'dot-hollow',
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent et eros eu felis.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'modal' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/modal',
		'version' => '2.5.0',
		'title' => 'Modal',
		'category' => 'flair',
		'description' => 'Content that opens in a dialog when a link or button pointing at it is clicked.',
		'keywords' => array(
			'modal',
			'dialog',
			'lightbox',
			'popup'
		),
		'textdomain' => 'flair',
		'attributes' => array(
			'modalId' => array(
				'type' => 'string',
				'default' => ''
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'align' => false,
			'anchor' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'gradients' => true,
				'link' => true
			),
			'html' => false,
			'shadow' => true,
			'spacing' => array(
				'margin' => false,
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'label' => 'More information'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'The content of the dialog would go here.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'multibutton' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/multibutton',
		'version' => '2.5.0',
		'title' => 'Multibutton',
		'category' => 'flair',
		'description' => 'A hybrid button/dropdown.',
		'allowedBlocks' => array(
			'flair/multibutton-button'
		),
		'supports' => array(
			'anchor' => true,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'__experimentalExposeControlsToChildren' => true,
			'layout' => null,
			'typography' => array(
				'fontSize' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'width' => array(
				'type' => 'string',
				'default' => '100%'
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'flair/multibutton-button',
					'attributes' => array(
						'text' => 'Save'
					)
				),
				array(
					'name' => 'flair/multibutton-button',
					'attributes' => array(
						'text' => 'Save & Close'
					)
				)
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'multibutton-button' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/multibutton-button',
		'version' => '2.5.0',
		'title' => 'Multibutton Button',
		'category' => 'flair',
		'description' => 'The individual buttons that go inside a multibutton.',
		'parent' => array(
			'flair/multibutton'
		),
		'supports' => array(
			'color' => array(
				'background' => true,
				'text' => true
			),
			'html' => false,
			'layout' => null,
			'typography' => array(
				'textAlign' => true
			)
		),
		'attributes' => array(
			'href' => array(
				'type' => 'string',
				'default' => '#'
			),
			'target' => array(
				'type' => 'string'
			),
			'text' => array(
				'type' => 'string'
			)
		),
		'example' => array(
			'text' => 'Save'
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'overlay' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/overlay',
		'version' => '2.5.0',
		'title' => 'Overlay',
		'category' => 'flair',
		'usesContext' => array(
			'postId',
			'postType'
		),
		'description' => 'It\'s a cross between a card and a cover.',
		'supports' => array(
			'align' => array(
				'left',
				'right',
				'center',
				'wide'
			),
			'anchor' => true,
			'color' => array(
				'background' => true,
				'gradients' => true,
				'text' => true
			),
			'dimensions' => array(
				'minHeight' => true
			),
			'html' => false,
			'shadow' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => false
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'attributes' => array(
			'source' => array(
				'type' => 'string',
				'enum' => array(
					'manual',
					'post'
				),
				'default' => 'manual'
			),
			'href' => array(
				'type' => 'string',
				'default' => '#'
			),
			'overlayColor' => array(
				'type' => 'string'
			),
			'overlayOpacity' => array(
				'type' => 'string',
				'default' => '20'
			),
			'target' => array(
				'type' => 'string'
			),
			'asset' => array(
				'type' => 'object',
				'default' => array(
					'url' => null
				),
				'id' => array(
					'type' => 'number'
				),
				'url' => array(
					'type' => 'string'
				),
				'alt' => array(
					'type' => 'string'
				)
			),
			'title' => array(
				'type' => 'string'
			),
			'eyebrow' => array(
				'type' => 'string'
			),
			'aspect' => array(
				'type' => 'string',
				'default' => '3-2'
			),
			'focalPoint' => array(
				'type' => 'object',
				'default' => array(
					'x' => 0.5,
					'y' => 0.5
				)
			),
			'heading' => array(
				'type' => 'string',
				'default' => 'h3'
			)
		),
		'example' => array(
			'attributes' => array(
				'asset' => array(
					'url' => 'https://pd.w.org/2026/03/36669bbe96800c4c4.81439497-768x960.jpg'
				),
				'eyebrow' => 'Your overlay',
				'title' => 'Faciamo così',
				'aspect' => '3-2'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Praesent et eros eu felis.'
					)
				)
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'sidler' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/sidler',
		'version' => '2.5.0',
		'title' => 'Sidler',
		'category' => 'flair',
		'icon' => 'smiley',
		'description' => 'It\'s like a marquee for Gen alpha.',
		'attributes' => array(
			'content' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'color' => array(
				'background' => 'true',
				'gradients' => 'true',
				'text' => 'true'
			),
			'html' => false,
			'splitting' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'textAlign' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'content' => 'Lorem ipsum dolor sit amet.'
			)
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'stack' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/stack',
		'version' => '2.5.0',
		'title' => 'Stack (old)',
		'category' => 'flair',
		'allowedBlocks' => array(
			'flair/layer'
		),
		'description' => 'Replaced by Composition. Convert this block to get its settings.',
		'supports' => array(
			'align' => true,
			'html' => false,
			'inserter' => false
		),
		'textdomain' => 'flair',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScript' => 'file:./view.js'
	),
	'tab' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/tab',
		'version' => '2.5.0',
		'title' => 'Tab',
		'category' => 'flair',
		'description' => 'An individual tab and its panel within a tabs block.',
		'icon' => 'table-row-after',
		'parent' => array(
			'flair/tabs'
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'layout' => null,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			)
		),
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'anchor' => array(
				'type' => 'string'
			)
		),
		'example' => array(
			
		),
		'textdomain' => 'flair',
		'editorStyle' => 'file:./index.css',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'tabs' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'flair/tabs',
		'version' => '2.5.0',
		'title' => 'Tabs',
		'category' => 'flair',
		'description' => 'An accessible tabbed interface.',
		'icon' => 'table-row-after',
		'supports' => array(
			'align' => true,
			'html' => false,
			'layout' => null,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'textAlign' => true
			)
		),
		'attributes' => array(
			
		),
		'example' => array(
			
		),
		'textdomain' => 'flair',
		'editorStyle' => 'file:./index.css',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	)
);
