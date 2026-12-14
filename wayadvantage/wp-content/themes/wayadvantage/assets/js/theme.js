/* Way Advantage front end: tabs, video, mobile nav, cookie consent, lead form.
   No copy lives here - every string comes from the DOM or WA_CONFIG. */
(function () {
	'use strict';

	var config = window.WA_CONFIG || {};

	function ready(fn) {
		if (document.readyState !== 'loading') { fn(); } else { document.addEventListener('DOMContentLoaded', fn); }
	}

	function icons() {
		if (window.lucide && typeof window.lucide.createIcons === 'function') {
			window.lucide.createIcons();
		}
	}

	// --- analytics ---------------------------------------------------------
	var queue = [];
	function track(name, props) {
		queue.push({ name: name, props: props || {}, ts: Date.now() });
		if (window.amplitude && typeof window.amplitude.track === 'function') {
			window.amplitude.track(name, props || {});
		}
		window.waAnalytics = queue;
	}

	function initAnalytics() {
		if (!config.amplitudeKey || window.__waAmplitude) { return; }
		window.__waAmplitude = true;
		var s = document.createElement('script');
		s.src = 'https://cdn.amplitude.com/script/' + config.amplitudeKey + '.js';
		s.async = true;
		s.onload = function () {
			if (window.amplitude && window.amplitude.init) {
				window.amplitude.init(config.amplitudeKey, { autocapture: true });
			}
		};
		document.head.appendChild(s);
	}

	// --- industry tabs -----------------------------------------------------
	function initTabs() {
		var root = document.querySelector('[data-wa-tabs]');
		if (!root) { return; }

		var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-wa-tab]'));
		var panels = Array.prototype.slice.call(root.querySelectorAll('.wa-panel'));

		function select(anchor, focus) {
			tabs.forEach(function (tab) {
				var on = tab.getAttribute('data-wa-tab') === anchor;
				tab.classList.toggle('is-active', on);
				tab.setAttribute('aria-selected', on ? 'true' : 'false');
				if (on && focus) { tab.focus(); }
			});
			panels.forEach(function (panel) {
				var on = panel.id === 'panel-' + anchor;
				panel.classList.toggle('is-active', on);
				if (on) { panel.removeAttribute('hidden'); } else { panel.setAttribute('hidden', ''); }
			});
			root.dispatchEvent(new CustomEvent('wa:tab', { detail: { anchor: anchor } }));
			track('WA Industry Tab Selected', { tab: anchor });
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				select(tab.getAttribute('data-wa-tab'));
			});
			tab.addEventListener('keydown', function (e) {
				var next = null;
				if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { next = tabs[(i + 1) % tabs.length]; }
				if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
				if (next) {
					e.preventDefault();
					select(next.getAttribute('data-wa-tab'), true);
				}
			});
		});

		// Footer links like /#carriers should open the matching tab, not just scroll.
		function fromHash() {
			var hash = (location.hash || '').replace('#', '');
			if (!hash) { return; }
			var match = tabs.filter(function (t) { return t.getAttribute('data-wa-tab') === hash; })[0];
			if (match) { select(hash); }
		}
		window.addEventListener('hashchange', fromHash);
		fromHash();
	}

	// --- videos ------------------------------------------------------------
	function initVideos() {
		document.querySelectorAll('[data-wa-video]').forEach(function (card) {
			var buttons = card.querySelectorAll('[data-wa-video-play]');
			var video = card.querySelector('video');
			if (!buttons.length || !video) { return; }
			buttons.forEach(function (button) {
				button.addEventListener('click', function () {
					buttons.forEach(function (b) { b.setAttribute('hidden', ''); });
					// Set only now, so a video in a closed tab never downloads its poster.
					if (video.dataset.poster && !video.poster) { video.poster = video.dataset.poster; }
					video.removeAttribute('hidden');
					var play = video.play();
					if (play && play.catch) { play.catch(function () {}); }
					track('WA Video Played', { title: (card.querySelector('figcaption strong') || {}).textContent || '' });
				});
			});
		});
	}

	// --- mobile nav --------------------------------------------------------
	function initNav() {
		var burger = document.querySelector('[data-wa-burger]');
		var header = document.querySelector('.wa-header');
		var panel = document.getElementById('wa-mobile-nav');
		if (!burger || !header || !panel) { return; }
		function setOpen(open) {
			header.classList.toggle('is-open', open);
			document.documentElement.classList.toggle('wa-nav-open', open); // dims and locks the page behind (theme.css)
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { panel.removeAttribute('hidden'); } else { panel.setAttribute('hidden', ''); }
		}
		burger.addEventListener('click', function () {
			setOpen(!header.classList.contains('is-open'));
		});
		panel.addEventListener('click', function (e) {
			if (e.target.closest('a')) { setOpen(false); }
		});
		// A tap on the dimmed page (anywhere outside the header) closes the menu.
		document.addEventListener('click', function (e) {
			if (header.classList.contains('is-open') && !header.contains(e.target)) { setOpen(false); }
		});
		// Esc closes the menu and puts focus back on the button that opened it.
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && header.classList.contains('is-open')) {
				setOpen(false);
				burger.focus();
			}
		});
	}

	// --- cookie consent ----------------------------------------------------
	var CONSENT_KEY = 'wa_cookie_consent';

	function readConsent() {
		try { return JSON.parse(localStorage.getItem(CONSENT_KEY) || 'null'); } catch (e) { return null; }
	}
	function writeConsent(value) {
		try { localStorage.setItem(CONSENT_KEY, JSON.stringify(value)); } catch (e) {}
	}

	function initConsent() {
		var bar = document.querySelector('[data-wa-cookiebar]');
		var modal = document.querySelector('[data-wa-cookie-modal]');
		if (!bar && !modal) { return; }

		var boxes = modal ? Array.prototype.slice.call(modal.querySelectorAll('[data-wa-consent]')) : [];
		var stored = readConsent();

		function apply(value) {
			boxes.forEach(function (box) {
				var key = box.getAttribute('data-wa-consent');
				if (box.disabled) { return; }
				box.checked = !!(value && value[key]);
			});
		}

		function collect() {
			var out = {};
			boxes.forEach(function (box) {
				out[box.getAttribute('data-wa-consent')] = box.disabled ? true : box.checked;
			});
			return out;
		}

		function close() {
			if (modal) { modal.setAttribute('hidden', ''); }
		}
		function hideBar() {
			if (bar) { bar.setAttribute('hidden', ''); }
		}

		function save(value, label) {
			writeConsent(value);
			apply(value);
			hideBar();
			close();
			track('WA Cookie Consent Set', { choice: label });
			/* Lets the HubSpot embed load the moment consent is given, without a reload. */
			document.dispatchEvent(new CustomEvent('wa:consent', { detail: value }));
		}

		if (stored) { apply(stored); } else if (bar && config.cookieNoticeOn !== false) { bar.removeAttribute('hidden'); }

		document.querySelectorAll('[data-wa-cookie-open]').forEach(function (el) {
			el.addEventListener('click', function () {
				if (modal) { modal.removeAttribute('hidden'); }
				track('WA Cookie Preferences Opened', {});
			});
		});
		document.querySelectorAll('[data-wa-cookie-close]').forEach(function (el) {
			el.addEventListener('click', close);
		});
		document.querySelectorAll('[data-wa-cookie-accept]').forEach(function (el) {
			el.addEventListener('click', function () {
				var all = {};
				// "Do not sell or share" is an opt-out, not a category - accepting everything
				// leaves it off rather than ticking it (WB-1307).
				boxes.forEach(function (box) {
					var key = box.getAttribute('data-wa-consent');
					all[key] = 'do_not_sell' !== key;
				});
				save(all, 'accept_all');
			});
		});
		document.querySelectorAll('[data-wa-cookie-decline]').forEach(function (el) {
			el.addEventListener('click', function () {
				var none = {};
				boxes.forEach(function (box) { none[box.getAttribute('data-wa-consent')] = !!box.disabled; });
				save(none, 'decline_all');
			});
		});
		boxes.forEach(function (box) {
			box.addEventListener('change', function () { save(collect(), 'custom'); });
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') { close(); }
		});
	}

	// --- lead form ---------------------------------------------------------
	function initLeadForm() {
		var form = document.querySelector('[data-wa-lead-form]');
		if (!form) { return; }

		var status = form.querySelector('[data-wa-form-status]');
		var button = form.querySelector('button[type="submit"]');
		var successField = form.querySelector('[data-wa-success-message]');
		var successMessage = successField ? successField.value : '';
		var originalLabel = button ? button.textContent : '';

		function show(message, ok) {
			if (!status) { return; }
			status.textContent = message;
			status.classList.toggle('is-ok', !!ok);
			status.classList.toggle('is-error', !ok);
			status.removeAttribute('hidden');
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!form.reportValidity()) { return; }

			var data = new FormData(form);
			data.append('action', 'wa_lead');
			data.append('nonce', config.nonce || '');

			if (button) {
				button.disabled = true;
				button.textContent = (config.i18n && config.i18n.sending) || originalLabel;
			}
			track('WA Lead Submitted', { business_type: data.get('biz') || '' });

			fetch(config.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
				.then(function (r) { return r.json().catch(function () { return { success: false }; }); })
				.then(function (json) {
					if (json && json.success) {
						form.reset();
						show(successMessage, true);
					} else {
						show((json && json.data && json.data.message) || form.getAttribute('data-error') || 'Something went wrong.', false);
					}
				})
				.catch(function () {
					show(form.getAttribute('data-error') || 'Something went wrong.', false);
				})
				.finally(function () {
					if (button) {
						button.disabled = false;
						button.textContent = originalLabel;
					}
				});
		});
	}

	// --- HubSpot embed script ----------------------------------------------
	/* One copy of HubSpot's per-portal script renders every .hs-form-frame on the page -
	   the contact form's and the footer sign-up's - so it is added once, by whichever asks
	   first, and wa:hubspot tells the other. Each caller hears about a blocked script
	   through its own onerror; after a failure the next call tries again. */
	var hubspotScript = null;
	var hubspotFailed = false;

	function loadHubSpotScript(src, onerror) {
		if (hubspotFailed) {
			hubspotScript = null;
			hubspotFailed = false;
		}
		if (!hubspotScript) {
			hubspotScript = document.createElement('script');
			hubspotScript.src = src;
			hubspotScript.defer = true;
			hubspotScript.addEventListener('error', function () { hubspotFailed = true; });
			document.head.appendChild(hubspotScript);
			document.dispatchEvent(new CustomEvent('wa:hubspot'));
		}
		if (onerror) { hubspotScript.addEventListener('error', onerror); }
	}

	// --- HubSpot embedded form ---------------------------------------------
	/* HubSpot's current embed is a per-portal script that finds .hs-form-frame elements
	   and renders into them from their data- attributes, so the div is server-rendered in
	   template-parts/contact.php and all this does is fetch the script. WA_CONFIG.hubspot
	   exists only when the form type is the embed and both IDs are set - its absence is
	   the signal to leave the theme form alone. */
	function initHubSpotForm() {
		var hs = config.hubspot;
		var target = document.querySelector('[data-wa-hubspot-form]');
		if (!hs || !hs.script || !target) { return; }

		var themeForm = document.querySelector('[data-wa-lead-form]');
		var gate = document.querySelector('[data-wa-hubspot-gate]');
		var started = false;

		function allowed() {
			if (!hs.consentGate) { return true; }
			var stored = readConsent();
			return !!(stored && stored.analytics);
		}

		function load() {
			if (started) { return; }
			started = true;
			target.removeAttribute('hidden');
			if (gate) { gate.setAttribute('hidden', ''); }
			if (themeForm) { themeForm.setAttribute('hidden', ''); }

			/* Ad blockers and privacy extensions block this host. Put the theme form back
			   rather than leaving an empty card where the form should be. */
			loadHubSpotScript(hs.script, function () {
				started = false;
				target.setAttribute('hidden', '');
				if (themeForm) { themeForm.removeAttribute('hidden'); }
			});
		}

		if (allowed()) {
			load();
		} else if (gate) {
			gate.removeAttribute('hidden');
		}

		document.addEventListener('wa:consent', function () { if (allowed()) { load(); } });
		/* The visitor loaded HubSpot from the footer sign-up's button: show this one too. */
		document.addEventListener('wa:hubspot', load);
		document.querySelectorAll('[data-wa-hubspot-load]').forEach(function (el) {
			el.addEventListener('click', load);
		});

		/* The embedded form submits inside HubSpot's own frame, so the only way Amplitude
		   hears about it is their cross-frame callback. Verify the event name against
		   HubSpot's current docs if submissions stop showing up in Amplitude. The footer
		   sign-up's submissions are not leads; initSignup() counts those. */
		window.addEventListener('message', function (e) {
			if (!e.data || e.data.type !== 'hsFormCallback') { return; }
			if (config.signup && e.data.id === config.signup.formId) { return; }
			if (e.data.eventName === 'onFormSubmitted') {
				track('WA Lead Submitted', { form: 'hubspot' });
			}
		});
	}

	// --- footer email sign-up (WB-1430) ------------------------------------
	/* The same embed for the form in template-parts/footer-signup.php. HubSpot's script is
	   fetched once the footer is near the viewport, so a page nobody scrolls to the end of
	   does not load it for this, and it waits for consent the way the contact form does.
	   There is no theme form behind it: if the script is blocked the block goes away
	   rather than leaving an empty card. WA_CONFIG.signup exists only while the portal and
	   the sign-up form GUID are both set. */
	// --- footer email sign-up, theme form --------------------------------------
	/* The design's own field (Lead form type: Theme form). Posts to WordPress, which
	   forwards the address to HubSpot - see wa_handle_signup() in inc/setup.php. */
	function initSignupNative() {
		var form = document.querySelector('[data-wa-signup-native]');
		if (!form) { return; }
		var status = form.querySelector('[data-wa-form-status]');
		var button = form.querySelector('button[type="submit"]');
		var successField = form.querySelector('[data-wa-success-message]');
		var label = button ? button.textContent : '';

		function show(message, ok) {
			status.textContent = message;
			status.classList.toggle('is-ok', !!ok);
			status.classList.toggle('is-error', !ok);
			status.removeAttribute('hidden');
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (!form.reportValidity()) { return; }
			var data = new FormData(form);
			data.append('action', 'wa_signup');
			data.append('nonce', config.nonce || '');
			button.disabled = true;
			button.textContent = (config.i18n && config.i18n.sending) || label;

			fetch(config.ajaxUrl, { method: 'POST', body: data, credentials: 'same-origin' })
				.then(function (r) { return r.json().catch(function () { return { success: false }; }); })
				.then(function (json) {
					if (json && json.success) {
						form.reset();
						show(successField ? successField.value : '', true);
						track('WA Email Signup Submitted', { form: 'theme' });
					} else {
						show((json && json.data && json.data.message) || 'Something went wrong.', false);
					}
				})
				.catch(function () { show('Something went wrong.', false); })
				.finally(function () {
					button.disabled = false;
					button.textContent = label;
				});
		});
	}

	function initSignup() {
		var hs = config.signup;
		var block = document.querySelector('[data-wa-signup]');
		if (!hs || !hs.script || !block) { return; }

		var gate = block.querySelector('[data-wa-signup-gate]');
		var near = false;
		var started = false;

		function allowed() {
			if (!hs.consentGate) { return true; }
			var stored = readConsent();
			return !!(stored && stored.analytics);
		}

		function load() {
			if (started) { return; }
			started = true;
			if (gate) { gate.setAttribute('hidden', ''); }
			loadHubSpotScript(hs.script, function () {
				started = false;
				block.setAttribute('hidden', '');
			});
		}

		function show() {
			near = true;
			if (allowed()) {
				load();
			} else if (gate) {
				gate.removeAttribute('hidden');
			} else {
				block.setAttribute('hidden', '');
			}
		}

		block.removeAttribute('hidden');
		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				if (entries.some(function (entry) { return entry.isIntersecting; })) {
					observer.disconnect();
					show();
				}
			}, { rootMargin: '600px 0px' });
			observer.observe(block);
		} else {
			show();
		}

		document.addEventListener('wa:consent', function () { if (near && allowed()) { load(); } });
		/* Loaded for the contact form: HubSpot renders this frame as well, so drop the gate. */
		document.addEventListener('wa:hubspot', load);
		block.querySelectorAll('[data-wa-signup-load]').forEach(function (el) {
			el.addEventListener('click', load);
		});

		window.addEventListener('message', function (e) {
			if (!e.data || e.data.type !== 'hsFormCallback' || e.data.id !== hs.formId) { return; }
			if (e.data.eventName === 'onFormSubmitted') {
				track('WA Email Signup Submitted', { form: 'hubspot' });
			}
		});
	}

	// --- hero Companies / Consumers toggle ---------------------------------
	/* Only runs when hero.php rendered the toggle (both tab labels set in the dashboard).
	   Consumers shows the driver panel and hides everything below the hero; #drivers
	   opens Consumers; any other same-page anchor switches back to Companies first. */
	function initAudience() {
		var root = document.querySelector('[data-wa-audience-root]');
		if (!root) { return; }
		var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-wa-audience]'));
		var rest = document.querySelector('[data-wa-companies-only]');
		// The bar rides inside the sticky header (body.wa-has-bar), so it stays put on scroll
		// whatever the page around it does. The tabs keep their listeners when moved.
		var bar = root.querySelector('.wa-audience');
		var headInner = document.querySelector('.wa-header__inner');
		if (bar && headInner && document.body.classList.contains('wa-has-bar')) { headInner.after(bar); }

		function set(mode) {
			root.setAttribute('data-audience', mode);
			root.querySelectorAll('[data-wa-panel]').forEach(function (p) { p.hidden = p.getAttribute('data-wa-panel') !== mode; });
			tabs.forEach(function (t) { t.setAttribute('aria-selected', t.getAttribute('data-wa-audience') === mode ? 'true' : 'false'); });
			root.dispatchEvent(new CustomEvent('wa:audience', { detail: { mode: mode } }));
			if (rest) {
				var wasHidden = rest.hidden;
				rest.hidden = mode === 'consumers';
				// Let anything below (e.g. an embedded form iframe) re-measure after being shown.
				if (wasHidden && !rest.hidden) { window.dispatchEvent(new Event('resize')); }
			}
			icons();
		}
		function scrollToId(id) {
			var el = id && document.getElementById(id);
			var head = document.querySelector('.wa-header');
			if (el) { window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - (head ? head.offsetHeight : 80), behavior: 'smooth' }); }
		}

		tabs.forEach(function (t, i) {
			t.addEventListener('click', function () { set(t.getAttribute('data-wa-audience')); });
			t.addEventListener('keydown', function (e) {
				if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') { return; }
				var next = tabs[(i + (e.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length];
				next.focus();
				set(next.getAttribute('data-wa-audience'));
			});
		});

		document.addEventListener('click', function (e) {
			var a = e.target.closest ? e.target.closest('a[href*="#"]') : null;
			if (!a) { return; }
			var url = new URL(a.href, location.href);
			if (url.pathname !== location.pathname || !url.hash) { return; }
			var id = url.hash.slice(1);
			if (id === 'drivers') {
				e.preventDefault();
				set('consumers');
				scrollToId('top');
				history.replaceState(null, '', '#drivers');
				return;
			}
			if (id !== 'top' && root.getAttribute('data-audience') === 'consumers') {
				e.preventDefault();
				set('companies');
				requestAnimationFrame(function () { scrollToId(id); history.replaceState(null, '', '#' + id); });
			}
		});

		set(location.hash === '#drivers' ? 'consumers' : 'companies');
	}

	// --- developer portal (WB-1412) ----------------------------------------
	function initDevPortal() {
		var root = document.querySelector('[data-wa-dev]');
		if (!root) { return; }
		root.classList.add('is-ready');

		function each(selector, fn) { Array.prototype.forEach.call(root.querySelectorAll(selector), fn); }
		function remember(key, value) { try { localStorage.setItem(key, value); } catch (err) { /* private mode */ } }
		function recall(key) { try { return localStorage.getItem(key); } catch (err) { return null; } }

		// Copy text. The async clipboard API is refused in some contexts (plain http, some
		// embedded browsers), so fall back to a selected textarea.
		function copyText(text) {
			function legacy() {
				var area = document.createElement('textarea');
				area.value = text;
				area.setAttribute('readonly', '');
				area.style.position = 'fixed';
				area.style.opacity = '0';
				document.body.appendChild(area);
				area.select();
				var ok = false;
				try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
				document.body.removeChild(area);
				return ok ? Promise.resolve() : Promise.reject();
			}
			return navigator.clipboard && window.isSecureContext ? navigator.clipboard.writeText(text).catch(legacy) : legacy();
		}
		function flash(btn, done) {
			var label = btn.querySelector('span:not([class])');
			btn.classList.add('is-copied');
			btn.setAttribute('aria-label', btn.getAttribute('data-done'));
			if (label && done) { label.textContent = btn.getAttribute('data-done'); }
			clearTimeout(btn.waTimer);
			btn.waTimer = setTimeout(function () {
				btn.classList.remove('is-copied');
				btn.setAttribute('aria-label', btn.getAttribute('data-label'));
				if (label && done) { label.textContent = btn.getAttribute('data-label'); }
			}, 1600);
		}

		root.addEventListener('click', function (e) {
			// Copy the sample showing in a panel; if the clipboard is refused, select it instead.
			var copy = e.target.closest('[data-wa-copy]');
			if (copy) {
				var pre = Array.prototype.filter.call(copy.closest('[data-wa-code]').querySelectorAll('pre'), function (p) {
					return p.offsetParent !== null;
				})[0];
				if (!pre) { return; }
				copyText(pre.textContent).then(function () { flash(copy, false); }, function () {
					var range = document.createRange();
					range.selectNodeContents(pre);
					var selection = window.getSelection();
					selection.removeAllRanges();
					selection.addRange(range);
				});
				return;
			}

			var link = e.target.closest('[data-wa-copy-link]');
			if (link) {
				copyText(window.location.href.split('#')[0]).then(function () { flash(link, true); }, function () {});
				return;
			}

			// Download the page's OpenAPI spec, embedded as JSON in the page.
			var download = e.target.closest('[data-wa-download-spec]');
			if (download) {
				var source = document.getElementById('wa-openapi-spec');
				if (!source) { return; }
				var url = URL.createObjectURL(new Blob([source.textContent], { type: 'application/json' }));
				var a = document.createElement('a');
				a.href = url;
				a.download = download.getAttribute('data-filename') || 'openapi.json';
				document.body.appendChild(a);
				a.click();
				a.remove();
				setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
				return;
			}

			// Response tabs (200 / 400 ...): show that status's sample.
			var tab = e.target.closest('[data-wa-tab]');
			if (tab) { showTab(tab); }
		});

		// Request language: one choice for every panel, remembered between visits.
		var langs = Array.prototype.slice.call(root.querySelectorAll('[data-wa-lang]'));
		function setLang(lang) {
			each('.wa-code--request', function (panel) { panel.setAttribute('data-lang', lang); });
			langs.forEach(function (select) { select.value = lang; });
		}
		langs.forEach(function (select) {
			select.addEventListener('change', function () {
				setLang(select.value);
				remember('wa-dev-lang', select.value);
			});
		});
		var savedLang = recall('wa-dev-lang');
		if (savedLang && langs.length && langs[0].querySelector('option[value="' + savedLang + '"]')) { setLang(savedLang); }

		// Sandbox / Production: every request sample shows the chosen base URL.
		var servers = Array.prototype.slice.call(root.querySelectorAll('[data-wa-server]'));
		servers.forEach(function (select) {
			select.addEventListener('change', function () {
				each('[data-wa-server-url]', function (el) { el.textContent = select.value; });
				servers.forEach(function (other) { other.value = select.value; });
			});
		});

		function showTab(tab) {
			var panel = tab.closest('[data-wa-code]');
			var key = tab.getAttribute('data-wa-tab');
			Array.prototype.forEach.call(panel.querySelectorAll('[data-wa-tab]'), function (other) {
				var on = other === tab;
				other.classList.toggle('is-active', on);
				other.setAttribute('aria-selected', on ? 'true' : 'false');
			});
			Array.prototype.forEach.call(panel.querySelectorAll('[data-wa-pane]'), function (pane) {
				pane.hidden = pane.getAttribute('data-wa-pane') !== key;
			});
		}
		each('.wa-code__tab.is-active', showTab);

		// Light / dark: the OS setting until the visitor picks one here.
		var themeBtn = root.querySelector('[data-wa-dev-theme]');
		var prefersDark = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
		function theme() { return root.getAttribute('data-theme') || (prefersDark && prefersDark.matches ? 'dark' : 'light'); }
		function syncThemeBtn() { if (themeBtn) { themeBtn.setAttribute('aria-pressed', theme() === 'dark' ? 'true' : 'false'); } }
		if (themeBtn) {
			themeBtn.addEventListener('click', function () {
				var next = theme() === 'dark' ? 'light' : 'dark';
				root.setAttribute('data-theme', next);
				remember('wa-dev-theme', next);
				syncThemeBtn();
			});
			syncThemeBtn();
		}

		// "Find anything": filter the sidebar; "/" focuses it, Esc clears it. A product line or
		// section whose own name matches keeps everything in it.
		var search = root.querySelector('[data-wa-dev-search]');
		var nav = root.querySelector('[data-wa-dev-nav]');
		if (search && nav) {
			var items = Array.prototype.slice.call(nav.querySelectorAll('li')).reverse();
			var groups = Array.prototype.slice.call(nav.querySelectorAll('.wa-dev-nav__group, .wa-dev-nav__sec'));
			var nameOf = function (group) {
				var label = group.querySelector(group.classList.contains('wa-dev-nav__sec') ? '.wa-dev-nav__section' : '.wa-dev-nav__label');
				return label ? label.textContent.toLowerCase() : '';
			};
			search.addEventListener('input', function () {
				var q = search.value.trim().toLowerCase();
				items.forEach(function (li) {
					var own = li.firstElementChild ? li.firstElementChild.textContent.toLowerCase() : '';
					li.hidden = !!q && own.indexOf(q) === -1 && !li.querySelector('li:not([hidden])');
				});
				groups.forEach(function (group) {
					if (q && nameOf(group).indexOf(q) !== -1) {
						Array.prototype.forEach.call(group.querySelectorAll('li'), function (li) { li.hidden = false; });
					}
				});
				groups.forEach(function (group) {
					group.hidden = !!q && !group.querySelector('li:not([hidden])') && nameOf(group).indexOf(q) === -1;
				});
			});
			search.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') { search.value = ''; search.dispatchEvent(new Event('input')); search.blur(); }
			});
			document.addEventListener('keydown', function (e) {
				var t = e.target;
				if (e.key !== '/' || e.metaKey || e.ctrlKey || e.altKey || (t && (t.isContentEditable || /^(input|textarea|select)$/i.test(t.tagName)))) { return; }
				e.preventDefault();
				search.focus();
			});
		}

		// Phones: the sidebar folds behind its button. Without this it simply stays open.
		var toggle = root.querySelector('[data-wa-dev-nav-toggle]');
		if (toggle && nav) {
			root.classList.add('has-nav-toggle');
			var setOpen = function (open) {
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
				root.classList.toggle('is-nav-open', open);
			};
			toggle.addEventListener('click', function () { setOpen(!root.classList.contains('is-nav-open')); });
			nav.addEventListener('click', function (e) {
				if (e.target.closest('a')) { setOpen(false); }
			});
		}

		// Mark the sidebar link of the section being read.
		var links = nav ? Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]')) : [];
		if (!links.length || !('IntersectionObserver' in window)) { return; }
		var byId = {};
		links.forEach(function (a) { byId[a.getAttribute('href').slice(1)] = a; });
		// Several sections can sit in the band at once; of those, mark the highest on the page,
		// not whichever callback happened to run last.
		var current = null;
		var inBand = {};
		var observer = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) { inBand[entry.target.id] = entry.isIntersecting; });
			var top = null;
			Object.keys(inBand).forEach(function (id) {
				var el = inBand[id] ? document.getElementById(id) : null;
				if (el && (!top || el.getBoundingClientRect().top < top.getBoundingClientRect().top)) { top = el; }
			});
			var a = top ? byId[top.id] : null;
			if (!a || a === current) { return; }
			if (current) { current.classList.remove('is-current'); }
			a.classList.add('is-current');
			current = a;
		}, { rootMargin: '-96px 0px -70% 0px' });
		Object.keys(byId).forEach(function (id) {
			var target = document.getElementById(id);
			if (target) { observer.observe(target); }
		});
	}

	// --- How it ships (reskin) ---------------------------------------------
	// Desktop with motion allowed: the stage pins under the header while the cards scroll up
	// and stack (each sticks STACK px below the last); the phone image and the pills follow the
	// card about to stack. Otherwise the cards stay in plain flow (CSS default).
	function initShips() {
		var section = document.querySelector('[data-wa-ships]');
		if (!section) { return; }
		var stage = section.querySelector('.hiw-stage');
		var head = section.querySelector('.hiw-head');
		var cards = Array.prototype.slice.call(section.querySelectorAll('[data-wa-ship-card]'));
		var imgs = Array.prototype.slice.call(section.querySelectorAll('[data-wa-ship-img]'));
		var pills = Array.prototype.slice.call(section.querySelectorAll('[data-wa-ship-pills]'));
		var mq = window.matchMedia('(min-width: 1101px) and (prefers-reduced-motion: no-preference)');
		var STACK = 79, GAP = 42, HOLD = 250; // from the build's frames
		// Pinned scroll before the first move. Going up, the cards fan back out this far before the
		// pin lets go, so the glide finishes while pinned, as HOLD does at the other end.
		var HOLD_IN = 200;
		var geo = null, active = -1, queued = false, step = -1;
		var BUFFER = 60; // px of scroll past a hand-over before the cards switch (see update)
		var BACK = 40; // scrolling up, a step undoes this many px before the point it started at (see update)

		function setActive(next) {
			if (next === active) { return; }
			active = next;
			cards.forEach(function (c, i) { if (i === active) { c.setAttribute('aria-current', 'step'); } else { c.removeAttribute('aria-current'); } });
			imgs.forEach(function (img, i) { img.classList.toggle('is-active', i === active); img.classList.toggle('is-above', i < active); });
			pills.forEach(function (set, i) { set.classList.toggle('is-active', i === active); });
		}

		// Card i's step begins once the scroll into the section passes at(i).
		function at(i) { return HOLD_IN + geo.start + geo.spacing * i - geo.stick - STACK * i - 80; }

		function update() {
			if (!geo || !stage.offsetHeight) { return; }
			var s = Math.min(Math.max(geo.top - section.getBoundingClientRect().top, 0), geo.run);
			// The scroll picks a step; the cards then snap to that step's layout with the same eased
			// delay as the phone (CSS transition). Step -1: before the first card reaches the stack.
			// To move a step the scroll must go BUFFER px past at(i), so small back-and-forth
			// scrolls near it cannot flip cards.
			// Scrolling up mirrors scrolling down: each step undoes at the same point it started, less a
			// small BACK margin so a tiny jiggle cannot flip it, so the cards move back one step at a
			// time with the same pinned pauses as on the way down.
			function from(i) { return at(i) + (i === 0 ? 0 : BUFFER); }
			while (step + 1 < cards.length && s >= from(step + 1)) { step++; }
			while (step >= 0 && s < from(step) - BACK) { step--; }
			cards.forEach(function (card, i) {
				var y = step < 0 ? geo.start + geo.spacing * i
					: i <= step ? geo.stick + STACK * i
					: geo.stick + STACK * step + geo.spacing * (i - step);
				card.style.transform = 'translateY(' + y + 'px)';
				card.classList.toggle('is-open', i === Math.max(step, 0));
			});
			setActive(Math.max(step, 0));
		}

		function measure() {
			var pinned = mq.matches && cards.length > 1;
			section.classList.toggle('hiw--pinned', pinned);
			if (!pinned || !stage.offsetHeight) {
				geo = null;
				section.style.height = '';
				cards.forEach(function (c) { c.style.transform = ''; c.style.height = ''; c.classList.add('is-open'); });
				setActive(0);
				return;
			}
			var stageH = stage.offsetHeight;
			var panelH = section.querySelector('.hiw-inner').offsetHeight || stageH; // the panel inside the stage's inset
			var stick = head.offsetTop + head.offsetHeight + 58;
			var cardH = Math.round(Math.min(310, Math.max(200, panelH - stick - STACK * (cards.length - 1) - 24)));
			var start = Math.min(stick + 172, panelH - 120);
			var next = {
				top: parseFloat(getComputedStyle(stage).top) || 0,
				stick: stick,
				start: start,
				spacing: cardH + GAP,
				run: HOLD_IN + (start - stick) + (cardH + GAP - STACK) * (cards.length - 1) + HOLD
			};
			// Same layout as before (the observer can fire mid-scroll with nothing changed): just
			// update, so the cards keep gliding instead of snapping into place.
			if (geo && ['top', 'stick', 'start', 'spacing', 'run'].every(function (k) { return Math.abs(geo[k] - next[k]) < 1; })) {
				update();
				return;
			}
			cards.forEach(function (c) { c.style.height = cardH + 'px'; });
			geo = next;
			section.style.height = (stageH + geo.run) + 'px';
			update();
			// Animate only from the first real layout on, not from translateY(0) on load or resize.
			section.classList.remove('is-ready');
			window.requestAnimationFrame(function () { section.classList.add('is-ready'); });
		}

		// Clicking a card scrolls to just past where its step begins, so the page lands on that
		// step exactly as scrolling there would. Links and buttons inside a card keep their own job.
		cards.forEach(function (card, i) {
			card.addEventListener('click', function (e) {
				if (!geo || e.target.closest('a, button') || i === step) { return; }
				var s = Math.min(at(i) + (i === 0 ? 0 : BUFFER) + 24, geo.run);
				var y = window.scrollY + section.getBoundingClientRect().top - geo.top + s;
				window.scrollTo({ top: Math.round(y), behavior: 'smooth' });
			});
		});

		window.addEventListener('scroll', function () {
			if (queued) { return; }
			queued = true;
			window.requestAnimationFrame(function () { queued = false; update(); });
		}, { passive: true });
		window.addEventListener('resize', measure);
		if (mq.addEventListener) { mq.addEventListener('change', measure); }
		// Re-measure when the section is shown again (Companies / Consumers toggle) or resized.
		if (window.ResizeObserver) { new ResizeObserver(measure).observe(stage); }
		measure();
	}

	// --- Who we help grow (reskin) -----------------------------------------
	// The bar under the active industry fills as its card scrolls past the sticky list; picking
	// another industry swaps the card without moving the page. The video button loops a
	// muted clip while on screen (not with reduced motion) and opens the full video in a dialog.
	// --- home hero: Consumers heading starts where the Companies heading does -----
	/* Companies centres its copy in the hero's height; Consumers would centre against its taller
	   sign-in card. So measure the Companies heading's distance from the top of its panel while
	   it shows, and shift the Consumers copy column to put its heading at the same distance. */
	function initHeroAlign() {
		var root = document.querySelector('[data-wa-audience-root]');
		if (!root) { return; }
		var biz = root.querySelector('.wa-hero__half--business');
		var drv = root.querySelector('.wa-hero__half--drivers');
		var bizTitle = biz && biz.querySelector('.wa-hero__title');
		var col = drv && drv.querySelector('.wa-hero__col');
		var drvTitle = col && col.querySelector('.wa-hero__title');
		if (!bizTitle || !drvTitle) { return; }
		var target = null;

		// With Consumers showing, swap the panels for one synchronous read (no paint happens between).
		function measure() {
			var swap = biz.hidden;
			if (swap) { drv.hidden = true; biz.hidden = false; }
			if (biz.offsetParent) { target = bizTitle.getBoundingClientRect().top - biz.getBoundingClientRect().top; }
			if (swap) { biz.hidden = true; drv.hidden = false; }
		}
		function apply() {
			if (target === null || drv.hidden) { return; }
			drv.classList.add('is-aligned');
			col.style.marginTop = '0px';
			var now = drvTitle.getBoundingClientRect().top - drv.getBoundingClientRect().top;
			col.style.marginTop = Math.round(target - now) + 'px';
		}
		function update() { measure(); apply(); }
		update();
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(update); }
		window.addEventListener('load', update);
		window.addEventListener('resize', function () { measure(); apply(); });
		root.addEventListener('wa:audience', function () { requestAnimationFrame(update); });
	}

	// --- home hero carousel (reskin) -----------------------------------------
	/* template-parts/hero.php renders the slides, then the first two again as hidden clones
	   so the loop wraps: sliding onto a clone jumps back to the real slide unseen. The active
	   dot fills over 4s (CSS) and the carousel advances when that fill ends, so pausing on
	   hover, focus or a hidden tab freezes the fill and resumes it where it stopped.
	   Under reduced motion nothing moves on its own. */
	function initHeroCarousel() {
		var root = document.querySelector('[data-wa-hero-carousel]');
		if (!root) { return; }
		var track = root.querySelector('.wa-hero__track');
		var slides = Array.prototype.slice.call(track.children);
		var dots = Array.prototype.slice.call(root.querySelectorAll('.wa-hero__dot'));
		var n = dots.length;
		var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var imgs = slides.map(function (s) { return s.querySelector('img'); });
		var i = 0;
		var shown = -1;
		var focus = false;

		function step() { return slides[1].offsetLeft - slides[0].offsetLeft; }
		// Parallax: the photos trail the sliding frame by up to 56px and settle after it stops.
		function lag(dir) {
			imgs.forEach(function (img) {
				if (img && img.animate) {
					img.animate([{ transform: 'translateX(0)' }, { transform: 'translateX(' + (dir * 56) + 'px)', offset: 0.45 }, { transform: 'translateX(0)' }],
						{ duration: 1050, easing: 'cubic-bezier(.45,0,.35,1)' });
				}
			});
		}
		function settle() { if (i >= n) { go(i - n, false); } }
		function go(k, animate) {
			if (animate && !reduce && k !== i) { lag(k > i ? 1 : -1); }
			track.style.transition = animate && !reduce ? 'transform .8s cubic-bezier(.65,0,.35,1)' : 'none';
			track.style.transform = 'translateX(' + (-k * step()) + 'px)';
			i = k;
			var cur = ((k % n) + n) % n;
			if (cur !== shown) {
				// Restart the fill on the new dot (a reflow between remove and add restarts the animation).
				dots.forEach(function (d) { d.classList.remove('is-active'); });
				void dots[cur].offsetWidth;
				dots[cur].classList.add('is-active');
				shown = cur;
			}
			dots.forEach(function (d, j) { d.setAttribute('aria-current', j === cur ? 'true' : 'false'); });
			slides.forEach(function (s, j) {
				if (!s.classList.contains('is-clone')) { s.setAttribute('aria-hidden', j === cur ? 'false' : 'true'); }
				s.classList.toggle('is-next', j === k + 1);
			});
			if (!animate || reduce) { settle(); }
		}
		track.addEventListener('transitionend', function (e) { if (e.target === track) { settle(); } });

		dots.forEach(function (d, j) {
			d.addEventListener('animationend', function (e) {
				if (e.animationName === 'wa-hero-fill' && d.classList.contains('is-active')) { go(i + 1, true); }
			});
			d.addEventListener('click', function () { if (j !== shown) { go(j, true); } });
		});
		// Clicking the peeking next photo advances to it.
		slides.forEach(function (s, j) { s.addEventListener('click', function () { if (j === i + 1) { go(j, true); } }); });

		// Swipe (touch): left for the next slide, right for the previous; it has to be a clear
		// sideways move (40px+, mostly horizontal) so scrolling the page past the hero is untouched.
		var sx = null, sy = null;
		root.addEventListener('touchstart', function (e) {
			if (e.touches.length !== 1) { sx = null; return; }
			sx = e.touches[0].clientX;
			sy = e.touches[0].clientY;
		}, { passive: true });
		root.addEventListener('touchend', function (e) {
			if (sx === null) { return; }
			var t = e.changedTouches[0], dx = t.clientX - sx, dy = t.clientY - sy;
			sx = null;
			if (Math.abs(dx) < 40 || Math.abs(dx) < Math.abs(dy) * 1.2) { return; }
			if (dx < 0) {
				if (i + 1 >= slides.length) { go(i - n, false); } // past the clones: jump back to the real slide first
				go(i + 1, true);
			} else {
				var cur = ((i % n) + n) % n;
				go(0 === cur ? n - 1 : cur - 1, true);
			}
		}, { passive: true });

		// Keeps running under the mouse and after a dot is clicked; pauses only for keyboard focus
		// (so someone tabbing through can read a slide) and while the browser tab is hidden.
		function paused() { root.classList.toggle('is-paused', focus || document.hidden); }
		root.addEventListener('focusin', function (e) {
			var kb = true;
			try { kb = e.target.matches(':focus-visible'); } catch (err) { kb = true; }
			focus = kb; paused();
		});
		root.addEventListener('focusout', function () { focus = false; paused(); });
		document.addEventListener('visibilitychange', paused);
		window.addEventListener('resize', function () { go(i, false); });
		go(0, false);
	}

	function initIndustries() {
		var section = document.querySelector('[data-wa-industries]');
		if (!section) { return; }
		var tabsRoot = section.querySelector('[data-wa-tabs]');
		var list = section.querySelector('.wgg-list');
		var desktop = window.matchMedia('(min-width: 1101px)');
		var calm = window.matchMedia('(prefers-reduced-motion: reduce)');

		function activeCard() { return section.querySelector('.wgg-card:not([hidden])'); }
		function activeTab() { return section.querySelector('.wgg-tab.is-active'); }

		/* Autoplay: the active tab's bar fills over 20s (CSS) and the next industry opens when the
		   fill ends, wrapping after the last. It keeps running under the pointer; it only waits while
		   the section is off screen, the video dialog is open or the browser tab is hidden, then
		   carries on where it stopped. Desktop only (smaller screens show pills, no bar); none
		   under reduced motion. */
		var tabs = Array.prototype.slice.call(section.querySelectorAll('.wgg-tab'));
		var inView = false;
		function restart() {
			tabs.forEach(function (t) { t.classList.remove('is-running'); });
			var t = activeTab();
			if (!t || calm.matches) { return; }
			void t.offsetWidth; // reflow, so the fill starts again from empty
			t.classList.add('is-running');
		}
		function paused() {
			var dialog = section.querySelector('[data-wa-video-modal]');
			section.classList.toggle('is-paused', !inView || document.hidden || !!(dialog && dialog.open));
		}
		tabs.forEach(function (t, i) {
			var bar = t.querySelector('.wgg-tab__bar');
			if (!bar) { return; }
			bar.addEventListener('animationend', function (e) {
				if (e.animationName !== 'wgg-fill' || !t.classList.contains('is-active') || !desktop.matches) { return; }
				tabs[(i + 1) % tabs.length].click();
			});
		});
		document.addEventListener('visibilitychange', paused);
		if (window.IntersectionObserver) {
			new IntersectionObserver(function (entries) { inView = entries[0].isIntersecting; paused(); }, { threshold: 0.25 }).observe(section);
		} else {
			inView = true;
		}

		// Loops: load and play only the active card's clip, and only while it is on screen.
		var loops = Array.prototype.slice.call(section.querySelectorAll('.wgg-video__loop'));
		var seen = {};
		function syncLoops() {
			var card = activeCard();
			loops.forEach(function (v, i) {
				var run = !calm.matches && card && card.contains(v) && seen[i];
				if (run) {
					if (!v.getAttribute('src')) { v.src = v.getAttribute('data-src'); }
					var p = v.play();
					if (p && p.catch) { p.catch(function () {}); }
				} else if (!v.paused) {
					v.pause();
				}
			});
		}
		if (window.IntersectionObserver) {
			var io = new IntersectionObserver(function (entries) {
				entries.forEach(function (e) { seen[loops.indexOf(e.target)] = e.isIntersecting; });
				syncLoops();
			});
			loops.forEach(function (v) { io.observe(v); });
		}

		// Full video in a dialog, with sound and controls.
		var modal = section.querySelector('[data-wa-video-modal]');
		var player = modal && modal.querySelector('video');
		function closeModal() {
			if (!modal || !modal.open) { return; }
			player.pause();
			modal.close();
		}
		if (modal && typeof modal.showModal === 'function') {
			section.addEventListener('click', function (e) {
				var link = e.target.closest('[data-wa-video-open]');
				if (!link) { return; }
				e.preventDefault();
				player.src = link.getAttribute('href');
				modal.showModal();
				paused();
				var p = player.play();
				if (p && p.catch) { p.catch(function () {}); }
				track('WA Video Played', { title: link.getAttribute('data-title') || '' });
			});
			modal.querySelector('[data-wa-video-close]').addEventListener('click', closeModal);
			modal.addEventListener('click', function (e) { if (e.target === modal) { closeModal(); } });
			modal.addEventListener('close', function () { player.pause(); paused(); });
		}

		if (tabsRoot) {
			// Picking an industry only swaps the card: the list stays where it is on screen. If the
			// new card is shorter the page shrinks under the reader, so scroll back by that much.
			var before = null;
			function remember() { before = list.getBoundingClientRect().top; }
			tabsRoot.addEventListener('click', remember, true);
			tabsRoot.addEventListener('keydown', remember, true);
			tabsRoot.addEventListener('wa:tab', function () {
				syncLoops();
				if (before !== null && desktop.matches) {
					var drift = list.getBoundingClientRect().top - before;
					if (Math.abs(drift) > 1) { window.scrollBy(0, drift); }
				}
				before = null;
				// A new card starts at its stuck position, not part-way down where the reader had
				// scrolled the previous one: if its top is above the sticky line, scroll back to it.
				var card = activeCard();
				if (card && desktop.matches) {
					var stick = parseFloat(getComputedStyle(card).top) || 0;
					var over = card.getBoundingClientRect().top - stick;
					if (over < -1) { window.scrollBy(0, over); }
				} else if (card) {
					// Smaller screens: the chips stick under the header, so bring the new card's top
					// back to just below them if it is hidden behind. Measured on .wgg-main, which starts
					// where the card does but has no slide-in offset.
					var hidden = card.parentElement.getBoundingClientRect().top - (list.getBoundingClientRect().bottom + 12);
					if (hidden < -1) { window.scrollBy(0, hidden); }
				}
				restart();
			});
		}
		// The card holds while the heading scrolls away: give it room equal to the heading's height
		// plus the gap above the list (CSS .wgg-main::after).
		var head = section.querySelector('.wgg-head');
		function lead() {
			var gap = parseFloat(getComputedStyle(list).marginTop) || 0;
			section.style.setProperty('--wgg-lead', (head ? head.offsetHeight : 0) + gap + 'px');
		}
		window.addEventListener('resize', lead);
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(lead); }
		lead();
		paused();
		restart();
	}

	// --- tracked clicks ----------------------------------------------------
	/* Sections fade up the first time they scroll into view. The <head> flag ("wa-anim") is only
	   set when motion is welcome; "wa-anim-on" tells theme.css this script is running, which
	   turns off its show-everything fallback. */
	function initReveal() {
		var root = document.documentElement;
		if (!root.classList.contains('wa-anim')) { return; }
		root.classList.add('wa-anim-on');
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
			});
		}, { rootMargin: '0px 0px -8% 0px' });
		// Items inside a section rise one after another; --wa-i is each one's place in its section.
		var items = '.wa-hero__col > *, .wmf-head > *, .wmf-tablist, .wa-proof__eyebrow, .wa-proof__item, .wgg-head > *, .wgg-tab, .hiw-head > *, '
			+ '.wcs-tile, .wcs-head > *, .wcs-services li, .wvt-intro > *, .wvt-card, .wtg-copy > *, .wtg-card, .wft-brand, .wft-col';
		Array.prototype.forEach.call(document.querySelectorAll('#wa-main section, .wft'), function (el) {
			if (el.parentElement.closest('section')) { return; }
			Array.prototype.forEach.call(el.querySelectorAll(items), function (item, i) {
				item.classList.add('wa-item');
				item.style.setProperty('--wa-i', Math.min(i, 12));
			});
			io.observe(el);
		});
	}

	/* Stat numbers (results strip, industry stats; not the hero badges) count up from zero when
	   they come into view: the first number in the text
	   ("Up to 55%", "11M+ drivers", "24 hours") counts, the words around it stay. Text with no
	   number ("Millions") is left alone. Skipped under reduced motion. */
	function initCounters() {
		if (!window.IntersectionObserver || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
		var els = document.querySelectorAll('.wa-proof__item dt, .wgg-stats dt');
		function run(el) {
			var d = el._waCount, start = null;
			function frame(t) {
				if (start === null) { start = t; }
				var p = Math.min((t - start) / 1600, 1), v = d.to * (1 - Math.pow(1 - p, 3));
				var s = v.toFixed(d.dec);
				if (d.comma) { s = s.replace(/\B(?=(\d{3})+(?!\d))/g, ','); }
				d.node.data = d.pre + s + d.post;
				if (p < 1) { window.requestAnimationFrame(frame); }
			}
			window.requestAnimationFrame(frame);
		}
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (e.isIntersecting) { io.unobserve(e.target); run(e.target); }
			});
		}, { threshold: 0.6 });
		Array.prototype.forEach.call(els, function (el) {
			// The text node holding the number: the value may have its words in a span (wa_stat_html).
			var walk = document.createTreeWalker(el, NodeFilter.SHOW_TEXT), node, m = null;
			while (!m && (node = walk.nextNode())) { m = node.data.match(/\d[\d,]*(?:\.\d+)?/); }
			if (!m) { return; }
			var text = node.data, num = m[0];
			el._waCount = {
				node: node,
				pre: text.slice(0, m.index),
				post: text.slice(m.index + num.length),
				to: parseFloat(num.replace(/,/g, '')),
				dec: (num.split('.')[1] || '').length,
				comma: num.indexOf(',') > -1
			};
			node.data = el._waCount.pre + (0).toFixed(el._waCount.dec) + el._waCount.post;
			io.observe(el);
		});
	}

	/* Membership tabs (Peace of Mind / Everyday Savings): click or arrow keys switch the panel. */
	function initMemberTabs() {
		Array.prototype.forEach.call(document.querySelectorAll('[data-wa-mtabs]'), function (root) {
			var tabs = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
			function select(tab, focus) {
				tabs.forEach(function (t) {
					var on = t === tab, panel = document.getElementById(t.getAttribute('aria-controls'));
					t.classList.toggle('is-active', on);
					t.setAttribute('aria-selected', on ? 'true' : 'false');
					t.tabIndex = on ? 0 : -1;
					if (panel) { panel.hidden = !on; }
				});
				if (focus) { tab.focus(); }
				track('WA Membership Tab Selected', { tab: (tab.textContent || '').trim() });
			}
			tabs.forEach(function (tab, i) {
				tab.addEventListener('click', function () { select(tab); });
				tab.addEventListener('keydown', function (e) {
					var step = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
					if (!step) { return; }
					e.preventDefault();
					select(tabs[(i + step + tabs.length) % tabs.length], true);
				});
			});
		});
	}

	/* Quote cards: the prev/next buttons scroll the row one card at a time. They appear only
	   when the row overflows, and each dims at its end. */
	function initQuoteRow() {
		var track = document.querySelector('[data-wvt-track]');
		if (!track) { return; }
		var nav = document.querySelector('.wvt-nav');
		var prev = document.querySelector('[data-wvt-prev]');
		var next = document.querySelector('[data-wvt-next]');
		function step() {
			var card = track.querySelector('.wvt-card');
			return card ? card.getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0) : track.clientWidth;
		}
		function update() {
			var max = track.scrollWidth - track.clientWidth;
			if (nav) { nav.hidden = max <= 2; }
			prev.disabled = track.scrollLeft <= 2;
			next.disabled = track.scrollLeft >= max - 2;
		}
		prev.addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
		next.addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
		track.addEventListener('scroll', update, { passive: true });
		window.addEventListener('resize', update);
		update();
	}

	/* Results cards: where they stack (900px and narrower, no hover on touch), one card at a time
	   gets .is-lit - the same look as hover on desktop - when it crosses the middle of the screen
	   or is tapped. */
	function initProofLight() {
		var items = Array.prototype.slice.call(document.querySelectorAll('.wa-proof__item'));
		if (!items.length || !window.IntersectionObserver) { return; }
		var stacked = window.matchMedia('(max-width: 900px)');
		function light(el) { items.forEach(function (x) { x.classList.toggle('is-lit', x === el); }); }
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (e) {
				if (!stacked.matches) { return; }
				if (e.isIntersecting) { light(e.target); } else { e.target.classList.remove('is-lit'); }
			});
		}, { rootMargin: '-50% 0px -50% 0px' });
		items.forEach(function (el) {
			io.observe(el);
			el.addEventListener('click', function () { if (stacked.matches) { light(el); } });
		});
		function reset() { if (!stacked.matches) { items.forEach(function (el) { el.classList.remove('is-lit'); }); } }
		if (stacked.addEventListener) { stacked.addEventListener('change', reset); }
	}

	/* Who We Help Grow chips (1100px and narrower): pack them into two full rows. The inner row
	   gets the narrowest width that still wraps into two lines (the outer strip scrolls sideways
	   when that is wider than the screen); CSS stretches each chip to fill its row. */
	function initChipPack() {
		var list = document.querySelector('.wgg-list');
		var inner = list && list.querySelector('.wgg-list__inner');
		if (!inner) { return; }
		var small = window.matchMedia('(max-width: 1100px)');
		var tabs = Array.prototype.slice.call(inner.children);
		function rows() {
			var tops = [];
			tabs.forEach(function (t) { if (tops.indexOf(t.offsetTop) < 0) { tops.push(t.offsetTop); } });
			return tops.length;
		}
		function pack() {
			inner.style.width = '';
			if (!small.matches || tabs.length < 2) { return; }
			inner.style.width = 'max-content';
			var full = inner.scrollWidth;
			var w = Math.ceil(full / 2);
			for (var k = 0; k < 400; k++) {
				inner.style.width = w + 'px';
				if (rows() <= 2) { break; }
				w += 4;
			}
		}
		// The selected chip slides to the middle of the strip; near either end the scroll simply
		// stops at the edge, so the first and last chips go as far as there is room.
		var calm = window.matchMedia('(prefers-reduced-motion: reduce)');
		function centre(smooth) {
			var t = small.matches && inner.querySelector('.wgg-tab.is-active');
			if (!t) { return; }
			var lr = list.getBoundingClientRect(), tr = t.getBoundingClientRect();
			var left = list.scrollLeft + (tr.left + tr.width / 2) - (lr.left + lr.width / 2);
			list.scrollTo({ left: left, behavior: smooth && !calm.matches ? 'smooth' : 'auto' });
		}
		var tabsRoot = list.closest('[data-wa-tabs]');
		if (tabsRoot) { tabsRoot.addEventListener('wa:tab', function () { centre(true); }); }
		function refresh() { pack(); centre(false); }
		refresh();
		window.addEventListener('resize', refresh);
		if (document.fonts && document.fonts.ready) { document.fonts.ready.then(refresh); }
	}

	function initClickTracking() {
		document.addEventListener('click', function (e) {
			var el = e.target.closest('[data-amp]');
			if (el) { track(el.getAttribute('data-amp'), { label: (el.textContent || '').trim().slice(0, 60) }); }
		}, true);
	}

	ready(function () {
		icons();
		initAudience();
		initAnalytics();
		initTabs();
		initVideos();
		initNav();
		initConsent();
		initLeadForm();
		initHubSpotForm();
		initSignup();
		initSignupNative();
		initDevPortal();
		initShips();
		initIndustries();
		initHeroCarousel();
		initHeroAlign();
		initClickTracking();
		initMemberTabs();
		initQuoteRow();
		initProofLight();
		initChipPack();
		initReveal();
		initCounters();
	});
})();
