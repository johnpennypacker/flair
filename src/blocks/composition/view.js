/**
 * Follow the mouse.
 *
 * Publishes where the pointer is over a composition, from -1 to 1 on each
 * axis with 0 in the middle, as --flair-shift-x and --flair-shift-y. The
 * stylesheet turns that into movement. When the pointer leaves, the layers go
 * back to rest. Touch is ignored: a tap would make the layers jump.
 */
( function () {
	const reducedMotion = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	);

	function follow( el ) {
		let frame = 0;
		let point = null;

		function update() {
			frame = 0;
			let x = 0;
			let y = 0;
			if ( point ) {
				// Always measured against the composition. The layer under the
				// pointer changes as it moves, and would make the layers jump.
				const rect = el.getBoundingClientRect();
				x = bias( point.x - rect.left, rect.width );
				y = bias( point.y - rect.top, rect.height );
			}
			el.style.setProperty( '--flair-shift-x', x );
			el.style.setProperty( '--flair-shift-y', y );
		}

		function moveTo( next ) {
			point = next;
			if ( ! frame ) {
				frame = window.requestAnimationFrame( update );
			}
		}

		el.addEventListener( 'pointermove', function ( event ) {
			if ( event.pointerType === 'mouse' && ! reducedMotion.matches ) {
				moveTo( { x: event.clientX, y: event.clientY } );
			}
		} );
		el.addEventListener( 'pointerleave', function () {
			moveTo( null );
		} );
	}

	// Layers can hang over the edge, so the pointer can be past either end.
	function bias( distance, size ) {
		if ( ! size ) {
			return 0;
		}
		const value = ( distance / size ) * 2 - 1;
		return Math.round( Math.min( Math.max( value, -1 ), 1 ) * 1000 ) / 1000;
	}

	function init() {
		document
			.querySelectorAll(
				'.flair-composition-wrapper.motion-mouse > .flair-composition'
			)
			.forEach( follow );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
