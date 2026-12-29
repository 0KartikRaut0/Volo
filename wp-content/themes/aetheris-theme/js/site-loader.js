(function () {
	'use strict';

	var loader = document.getElementById('aetheris-site-loader');
	if (!loader) {
		return;
	}

	var when = loader.getAttribute('data-when') || 'session';
	var storageKey = 'aetheris_loader_done';

	function sessionAlreadyShown() {
		if (when === 'every_page') {
			return false;
		}
		try {
			return sessionStorage.getItem(storageKey) === '1';
		} catch (e) {
			return false;
		}
	}

	function markSessionShown() {
		if (when === 'every_page') {
			return;
		}
		try {
			sessionStorage.setItem(storageKey, '1');
		} catch (e) {
			/* ignore */
		}
	}

	if (sessionAlreadyShown()) {
		loader.remove();
		document.documentElement.classList.remove('aetheris-loader-skip');
		return;
	}

	document.documentElement.classList.remove('aetheris-loader-skip');
	document.documentElement.classList.add('aetheris-loader-active');

	var minMs = parseInt(loader.getAttribute('data-min-ms'), 10) || 1400;
	var fadeMs = parseInt(loader.getAttribute('data-fade-ms'), 10) || 500;
	var showPercent = loader.getAttribute('data-show-percent') === '1';
	var percentEl = document.getElementById('aetheris-loader-percent');
	var started = Date.now();
	var endAt = started + minMs;
	var pageReady = false;
	var hiding = false;
	var rafId = 0;

	function setProgress(p) {
		var clamped = Math.min(100, Math.max(0, Math.round(p)));
		loader.style.setProperty('--loader-progress', String(clamped));
		if (showPercent && percentEl) {
			percentEl.textContent = clamped + '%';
		}
	}

	function tick() {
		if (hiding) {
			return;
		}
		var now = Date.now();
		var duration = Math.max(1, endAt - started);
		var p = ((now - started) / duration) * 100;
		if (!pageReady && p > 92) {
			p = 92;
		}
		setProgress(p);
		if (now < endAt || !pageReady) {
			rafId = window.requestAnimationFrame(tick);
		} else if (p >= 100 || now >= endAt) {
			setProgress(100);
			beginHide();
		}
	}

	function beginHide() {
		if (hiding) {
			return;
		}
		hiding = true;
		if (rafId) {
			window.cancelAnimationFrame(rafId);
		}
		setProgress(100);
		markSessionShown();
		loader.classList.add('is-hiding');
		window.setTimeout(function () {
			loader.remove();
			document.documentElement.classList.remove('aetheris-loader-active');
		}, fadeMs);
	}

	function onPageReady() {
		pageReady = true;
		var now = Date.now();
		endAt = Math.max(started + minMs, now);
		if (now >= endAt) {
			setProgress(100);
			beginHide();
		}
	}

	setProgress(0);
	rafId = window.requestAnimationFrame(tick);

	if (document.readyState === 'complete') {
		onPageReady();
	} else {
		window.addEventListener('load', onPageReady);
	}
})();