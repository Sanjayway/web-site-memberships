/* Auto Benefits — footer email sign-up (WB-1430).
 *
 * template-parts/footer-signup.php renders HubSpot's .hs-form-frame div, hidden. This
 * shows it and fetches HubSpot's script once the footer is near the viewport, so a page
 * nobody scrolls to the end of never loads it for this.
 *
 * If HubSpot never renders the form (ad blockers block this host) the block hides again,
 * rather than leaving a heading over an empty space.
 */
( function () {
	'use strict';

	var config = window.AutoBenefitsSignup;
	if ( ! config || ! config.script ) {
		return;
	}

	function start() {
		var block = document.querySelector( '[data-autobenefits-signup]' );
		var frame = block && block.querySelector( '.hs-form-frame' );
		if ( ! frame ) {
			return;
		}

		function rendered() {
			return !! frame.querySelector( 'iframe' );
		}

		function load() {
			// The demo form's embed or the shortcode may have added the same script: one
			// copy renders every .hs-form-frame on the page, so do not add a second.
			var script = document.querySelector( 'script[src="' + config.script + '"]' );
			if ( ! script ) {
				script = document.createElement( 'script' );
				script.src = config.script;
				script.defer = true;
				document.head.appendChild( script );
			}
			script.addEventListener( 'error', function () {
				block.hidden = true;
			} );

			// An existing script may already have failed, and its error event is gone, so
			// also give up if nothing has rendered after a while - and come back if it does.
			var timer = setTimeout( function () {
				if ( ! rendered() ) {
					block.hidden = true;
				}
			}, 10000 );
			new MutationObserver( function () {
				if ( rendered() ) {
					clearTimeout( timer );
					block.hidden = false;
				}
			} ).observe( frame, { childList: true } );
		}

		block.hidden = false;
		if ( rendered() ) {
			return;
		}
		if ( 'IntersectionObserver' in window ) {
			var observer = new IntersectionObserver( function ( entries ) {
				if ( entries.some( function ( entry ) { return entry.isIntersecting; } ) ) {
					observer.disconnect();
					load();
				}
			}, { rootMargin: '600px 0px' } );
			observer.observe( block );
		} else {
			load();
		}
	}

	if ( document.readyState !== 'loading' ) {
		start();
	} else {
		document.addEventListener( 'DOMContentLoaded', start );
	}
}() );
