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
			track('WA Industry Tab Selected', { tab: anchor });
		}

		tabs.forEach(function (tab, i) {
			tab.addEventListener('click', function () {
				select(tab.getAttribute('data-wa-tab'));
			});
			tab.addEventListener('keydown', function (e) {
				var next = null;
				if (e.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
				if (e.key === 'ArrowLeft') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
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
			burger.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open) { panel.removeAttribute('hidden'); } else { panel.setAttribute('hidden', ''); }
		}
		burger.addEventListener('click', function () {
			setOpen(!header.classList.contains('is-open'));
		});
		panel.addEventListener('click', function (e) {
			if (e.target.closest('a')) { setOpen(false); }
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

		function set(mode) {
			root.setAttribute('data-audience', mode);
			root.querySelectorAll('[data-wa-panel]').forEach(function (p) { p.hidden = p.getAttribute('data-wa-panel') !== mode; });
			tabs.forEach(function (t) { t.setAttribute('aria-selected', t.getAttribute('data-wa-audience') === mode ? 'true' : 'false'); });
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
			if (el) { window.scrollTo({ top: el.getBoundingClientRect().top + window.scrollY - 80, behavior: 'smooth' }); }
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

	// --- tracked clicks ----------------------------------------------------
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
		initDevPortal();
		initClickTracking();
	});
})();
