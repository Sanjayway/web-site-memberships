/* Auto Benefits — swaps the theme's "Book a demo" form for HubSpot's embedded form.
 *
 * The form markup lives in the front page's content, not in a template, so this
 * works from the one thing that is guaranteed to be there: the #ab-demo-form id
 * that demo-form.js already depends on. The embed container is inserted next to
 * that form and the form is hidden - nothing in the page content is rewritten.
 *
 * If HubSpot's script is blocked (ad blockers block this host), the theme form is
 * put back, so a blocked script costs nothing.
 */
( function () {
	'use strict';

	var config = window.AutoBenefitsHubSpot;
	if ( ! config || ! config.script || ! config.portalId || ! config.formId ) {
		return;
	}

	function start() {
		var form = document.getElementById( 'ab-demo-form' );
		// Guard on our own marker, not on .hs-form-frame: the shortcode may have put
		// one of those elsewhere on the page, which must not block this swap.
		if ( ! form || document.querySelector( '[data-autobenefits-embed]' ) ) {
			return;
		}

		// HubSpot's embed script looks for .hs-form-frame and reads these attributes.
		var frame = document.createElement( 'div' );
		frame.className = 'hs-form-frame';
		frame.setAttribute( 'data-autobenefits-embed', '' );
		frame.setAttribute( 'data-region', config.region );
		frame.setAttribute( 'data-portal-id', config.portalId );
		frame.setAttribute( 'data-form-id', config.formId );
		form.parentNode.insertBefore( frame, form.nextSibling );
		// The hidden attribute alone is not enough: this theme inline-styles its layout,
		// and an inline display beats the [hidden] rule in the UA stylesheet.
		form.hidden = true;
		form.style.display = 'none';

		// The shortcode enqueues the same script, so do not add it a second time.
		if ( document.querySelector( 'script[src="' + config.script + '"]' ) ) {
			return;
		}

		var script = document.createElement( 'script' );
		script.src = config.script;
		script.defer = true;
		script.onerror = function () {
			frame.parentNode.removeChild( frame );
			form.hidden = false;
			form.style.display = '';
		};
		document.head.appendChild( script );
	}

	if ( document.readyState !== 'loading' ) {
		start();
	} else {
		document.addEventListener( 'DOMContentLoaded', start );
	}
}() );
