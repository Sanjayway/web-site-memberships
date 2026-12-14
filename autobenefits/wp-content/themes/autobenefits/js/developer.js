/* Auto Benefits - developer portal (WB-1413, from wayadvantage WB-1412).
 * Copy buttons, response tabs, request language and server switches, light/dark,
 * sidebar search and the "on this page" highlight. Loaded on the portal templates only.
 */
(function () {
	'use strict';

	function initDevPortal() {
		var root = document.querySelector('[data-ab-dev]');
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
			clearTimeout(btn.abTimer);
			btn.abTimer = setTimeout(function () {
				btn.classList.remove('is-copied');
				btn.setAttribute('aria-label', btn.getAttribute('data-label'));
				if (label && done) { label.textContent = btn.getAttribute('data-label'); }
			}, 1600);
		}

		root.addEventListener('click', function (e) {
			// Copy the sample showing in a panel; if the clipboard is refused, select it instead.
			var copy = e.target.closest('[data-ab-copy]');
			if (copy) {
				var pre = Array.prototype.filter.call(copy.closest('[data-ab-code]').querySelectorAll('pre'), function (p) {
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

			var link = e.target.closest('[data-ab-copy-link]');
			if (link) {
				copyText(window.location.href.split('#')[0]).then(function () { flash(link, true); }, function () {});
				return;
			}

			// Download the page's OpenAPI spec, embedded as JSON in the page.
			var download = e.target.closest('[data-ab-download-spec]');
			if (download) {
				var source = document.getElementById('ab-openapi-spec');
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
			var tab = e.target.closest('[data-ab-tab]');
			if (tab) { showTab(tab); }
		});

		// Request language: one choice for every panel, remembered between visits.
		var langs = Array.prototype.slice.call(root.querySelectorAll('[data-ab-lang]'));
		function setLang(lang) {
			each('.ab-code--request', function (panel) { panel.setAttribute('data-lang', lang); });
			langs.forEach(function (select) { select.value = lang; });
		}
		langs.forEach(function (select) {
			select.addEventListener('change', function () {
				setLang(select.value);
				remember('ab-dev-lang', select.value);
			});
		});
		var savedLang = recall('ab-dev-lang');
		if (savedLang && langs.length && langs[0].querySelector('option[value="' + savedLang + '"]')) { setLang(savedLang); }

		// Sandbox / Production: every request sample shows the chosen base URL.
		var servers = Array.prototype.slice.call(root.querySelectorAll('[data-ab-server]'));
		servers.forEach(function (select) {
			select.addEventListener('change', function () {
				each('[data-ab-server-url]', function (el) { el.textContent = select.value; });
				servers.forEach(function (other) { other.value = select.value; });
			});
		});

		function showTab(tab) {
			var panel = tab.closest('[data-ab-code]');
			var key = tab.getAttribute('data-ab-tab');
			Array.prototype.forEach.call(panel.querySelectorAll('[data-ab-tab]'), function (other) {
				var on = other === tab;
				other.classList.toggle('is-active', on);
				other.setAttribute('aria-selected', on ? 'true' : 'false');
			});
			Array.prototype.forEach.call(panel.querySelectorAll('[data-ab-pane]'), function (pane) {
				pane.hidden = pane.getAttribute('data-ab-pane') !== key;
			});
		}
		each('.ab-code__tab.is-active', showTab);

		// Light / dark: the OS setting until the visitor picks one here.
		var themeBtn = root.querySelector('[data-ab-dev-theme]');
		var prefersDark = window.matchMedia ? window.matchMedia('(prefers-color-scheme: dark)') : null;
		function theme() { return root.getAttribute('data-theme') || (prefersDark && prefersDark.matches ? 'dark' : 'light'); }
		function syncThemeBtn() { if (themeBtn) { themeBtn.setAttribute('aria-pressed', theme() === 'dark' ? 'true' : 'false'); } }
		if (themeBtn) {
			themeBtn.addEventListener('click', function () {
				var next = theme() === 'dark' ? 'light' : 'dark';
				root.setAttribute('data-theme', next);
				remember('ab-dev-theme', next);
				syncThemeBtn();
			});
			syncThemeBtn();
		}

		// "Find anything": filter the sidebar; "/" focuses it, Esc clears it. A product line or
		// section whose own name matches keeps everything in it.
		var search = root.querySelector('[data-ab-dev-search]');
		var nav = root.querySelector('[data-ab-dev-nav]');
		if (search && nav) {
			var items = Array.prototype.slice.call(nav.querySelectorAll('li')).reverse();
			var groups = Array.prototype.slice.call(nav.querySelectorAll('.ab-dev-nav__group, .ab-dev-nav__sec'));
			var nameOf = function (group) {
				var label = group.querySelector(group.classList.contains('ab-dev-nav__sec') ? '.ab-dev-nav__section' : '.ab-dev-nav__label');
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
		var toggle = root.querySelector('[data-ab-dev-nav-toggle]');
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

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initDevPortal);
	} else {
		initDevPortal();
	}
})();
