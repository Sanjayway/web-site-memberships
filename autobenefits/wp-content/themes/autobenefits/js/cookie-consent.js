/* Cookie notice (WB-1307). Stores { analytics, advertising, ts } and tells Google
   Consent Mode about it; the defaults are set in <head> before GTM loads. No copy
   lives here - every string is in the markup the theme renders. */
(function () {
	'use strict';
	var key = (window.CCN_CONFIG || {}).key || 'cookie_consent';
	var YEAR = 31536000000;
	var bar = document.querySelector('[data-ccn-bar]');
	var modal = document.querySelector('[data-ccn-modal]');
	if (!bar || !modal) { return; }
	var boxes = Array.prototype.slice.call(modal.querySelectorAll('[data-ccn-cat]'));
	var opener = null;

	function read() {
		try {
			var v = JSON.parse(localStorage.getItem(key) || 'null');
			return v && v.ts && Date.now() - v.ts < YEAR ? v : null;
		} catch (e) { return null; }
	}
	function save(choice, label) {
		choice.ts = Date.now();
		try { localStorage.setItem(key, JSON.stringify(choice)); } catch (e) {}
		if (typeof window.gtag === 'function' && window.autobenefits_toConsent) {
			window.gtag('consent', 'update', window.autobenefits_toConsent(choice));
			window.dataLayer.push({ event: 'cookie_consent_update', consent_choice: label });
		}
		bar.setAttribute('hidden', '');
		closeModal();
	}
	function fill(choice) {
		boxes.forEach(function (b) { b.checked = !!(choice && choice[b.getAttribute('data-ccn-cat')]); });
	}
	function all(value) {
		var out = {};
		boxes.forEach(function (b) { out[b.getAttribute('data-ccn-cat')] = value; });
		return out;
	}
	function openModal(e) {
		opener = e && e.currentTarget;
		fill(read());
		modal.removeAttribute('hidden');
		(boxes[0] || modal).focus();
	}
	function closeModal() {
		if (modal.hasAttribute('hidden')) { return; }
		modal.setAttribute('hidden', '');
		if (opener && opener.focus) { opener.focus(); }
	}

	if (!read()) { bar.removeAttribute('hidden'); }
	document.querySelectorAll('[data-ccn-open]').forEach(function (el) { el.addEventListener('click', openModal); });
	document.querySelectorAll('[data-ccn-accept]').forEach(function (el) {
		el.addEventListener('click', function () { save(all(true), 'accept_all'); });
	});
	document.querySelectorAll('[data-ccn-reject]').forEach(function (el) {
		el.addEventListener('click', function () { save(all(false), 'reject_all'); });
	});
	modal.querySelector('[data-ccn-save]').addEventListener('click', function () {
		var out = {};
		boxes.forEach(function (b) { out[b.getAttribute('data-ccn-cat')] = b.checked; });
		save(out, 'custom');
	});
	modal.addEventListener('click', function (e) { if (e.target === modal) { closeModal(); } });
	document.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeModal(); } });
})();
