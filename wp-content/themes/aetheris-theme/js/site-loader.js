(function () {
	'use strict';

	var loader = document.getElementById('aetheris-site-loader');
	if (!loader) {
		return;
	}

	document.documentElement.classList.add('aetheris-loader-active');

	var minMs = parseInt(loader.getAttribute('data-min-ms'), 10) || 1400;
	var fadeMs = parseInt(loader.getAttribute('data-fade-ms'), 10) || 500;
	var started = Date.now();

	function hideLoader() {
		var elapsed = Date.now() - started;
		var delay = Math.max(0, minMs - elapsed);
		window.setTimeout(function () {
			loader.classList.add('is-hiding');
			window.setTimeout(function () {
				loader.remove();
				document.documentElement.classList.remove('aetheris-loader-active');
			}, fadeMs);
		}, delay);
	}

	if (document.readyState === 'complete') {
		hideLoader();
	} else {
		window.addEventListener('load', hideLoader);
	}
})();