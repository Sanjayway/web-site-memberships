/* Auto Benefits — audience tabs + "Book a demo" form.
 * The form posts to the theme's REST endpoint, which forwards to HubSpot server-side.
 */
( function () {
	'use strict';

	/* ---- audience tabs (section 04) ---- */
	var tabs   = document.querySelectorAll( '.ab-tab' );
	var panels = document.querySelectorAll( '.ab-panel' );

	Array.prototype.forEach.call( tabs, function ( tab ) {
		tab.addEventListener( 'click', function () {
			var key = tab.getAttribute( 'data-aud' );
			Array.prototype.forEach.call( tabs, function ( t ) {
				t.classList.toggle( 'is-active', t === tab );
			} );
			Array.prototype.forEach.call( panels, function ( p ) {
				p.hidden = p.getAttribute( 'data-panel' ) !== key;
			} );
		} );
	} );

	/* ---- demo form ---- */
	var form    = document.getElementById( 'ab-demo-form' );
	var success = document.getElementById( 'ab-form-success' );
	var errorEl = document.getElementById( 'ab-form-error' );
	var button  = document.getElementById( 'ab-submit' );

	if ( ! form || ! window.AutoBenefitsForm ) {
		return;
	}

	function showError( message ) {
		errorEl.textContent = message;
		errorEl.hidden = false;
	}

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();
		errorEl.hidden = true;

		var data = {
			firstname: form.firstname.value.trim(),
			company:   form.company.value.trim(),
			email:     form.email.value.trim(),
			jobtitle:  form.jobtitle.value
		};

		if ( ! data.firstname || ! data.company || ! data.email ) {
			showError( 'Please fill in your name, company, and work email.' );
			return;
		}

		if ( ! /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test( data.email ) ) {
			showError( 'That email doesn\u2019t look right \u2014 double-check it.' );
			return;
		}

		button.disabled = true;
		button.textContent = 'Sending\u2026';

		fetch( window.AutoBenefitsForm.endpoint, {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': window.AutoBenefitsForm.nonce
			},
			body: JSON.stringify( data )
		} )
			.then( function ( response ) {
				// A non-JSON reply (e.g. an HTML error page from the host) gets the generic message.
				return response.json().then( function ( body ) {
					return { ok: response.ok, body: body };
				}, function () {
					return { ok: false, body: null };
				} );
			} )
			.then( function ( result ) {
				if ( ! result.ok ) {
					throw new Error( ( result.body && result.body.message ) || 'Request failed' );
				}
				form.hidden = true;
				success.hidden = false;
			} )
			.catch( function ( error ) {
				showError( ( error && error.message !== 'Request failed' && error.message ) || 'Something went wrong sending your request. Please try again.' );
				button.disabled = false;
				button.textContent = 'Book my demo';
			} );
	} );
}() );
