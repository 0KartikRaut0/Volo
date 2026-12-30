(function () {
	"use strict";

	var KEY = "aetheris_ad_dismissed";

	function readDismissed() {
		try {
			var raw = window.localStorage.getItem(KEY);
			return raw ? JSON.parse(raw) : {};
		} catch (e) {
			return {};
		}
	}

	function writeDismissed(map) {
		try {
			window.localStorage.setItem(KEY, JSON.stringify(map));
		} catch (e) {
			/* ignore */
		}
	}

	function applyDismissed() {
		var dismissed = readDismissed();
		document.querySelectorAll("[data-aetheris-ad]").forEach(function (el) {
			var id = el.getAttribute("data-aetheris-ad");
			if (id && dismissed[id]) {
				el.classList.add("is-hidden");
			}
		});
	}

	document.addEventListener("click", function (ev) {
		var btn = ev.target.closest("[data-dismiss-ad]");
		if (!btn) {
			return;
		}
		var id = btn.getAttribute("data-dismiss-ad");
		var root = btn.closest("[data-aetheris-ad]");
		if (root) {
			root.classList.add("is-hidden");
		}
		if (id) {
			var map = readDismissed();
			map[id] = 1;
			writeDismissed(map);
		}
	});

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", applyDismissed);
	} else {
		applyDismissed();
	}
})();