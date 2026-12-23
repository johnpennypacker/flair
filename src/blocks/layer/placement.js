/**
 * A layer's settings as class names and custom properties.
 * `flair_layer_placement()` in flair.php does the same for the front end.
 */

export const POSITIONS = [
	'top left',
	'top center',
	'top right',
	'center left',
	'center center',
	'center right',
	'bottom left',
	'bottom center',
	'bottom right',
];

const number = ( value, min, max, fallback ) => {
	const n = parseFloat( value );
	return Number.isFinite( n )
		? Math.min( Math.max( n, min ), max )
		: fallback;
};

/**
 * @param {Object} attributes The layer's attributes.
 * @return {{className: string, style: Object}} Props for the layer's element.
 */
export function layerPlacement( attributes ) {
	const style = {};
	if ( /^[0-3]$/.test( attributes.depth ) ) {
		style[ '--flair-depth' ] = attributes.depth;
	}
	if ( attributes.placement === 'fill' ) {
		return { className: 'is-fill', style };
	}

	const position = POSITIONS.includes( attributes.position )
		? attributes.position
		: 'center center';
	const x = number( attributes.offsetX, -50, 50, 0 );
	const y = number( attributes.offsetY, -50, 50, 0 );
	const rotation = number( attributes.rotation, -15, 15, 0 );

	style[ '--flair-layer-width' ] =
		number( attributes.width, 10, 100, 60 ) + '%';
	if ( x ) {
		style[ '--flair-layer-x' ] = x + '%';
	}
	if ( y ) {
		style[ '--flair-layer-y' ] = y + '%';
	}
	if ( rotation ) {
		style[ '--flair-layer-rotate' ] = rotation + 'deg';
	}
	return {
		className: 'is-position-' + position.replace( ' ', '-' ),
		style,
	};
}
