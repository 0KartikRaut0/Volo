(function () {
	"use strict";

	function initMobileNav() {
		var header = document.querySelector(".aetheris-header");
		if (!header) {
			return;
		}

		var toggle = header.querySelector(".aetheris-nav-toggle");
		var wrap = header.querySelector(".aetheris-header-nav");
		var nav = header.querySelector("nav.aetheris-nav");
		if (!toggle || !nav) {
			return;
		}

		if (!nav.id) {
			nav.id = "aetheris-primary-navigation";
		}
		toggle.setAttribute("aria-controls", nav.id);

		if (!wrap) {
			wrap = nav.parentElement;
		}

		var mq = window.matchMedia("(max-width: 900px)");

		function setOpen(open) {
			header.classList.toggle("is-nav-open", open);
			if (wrap) {
				wrap.classList.toggle("is-open", open);
			}
			toggle.setAttribute("aria-expanded", open ? "true" : "false");
			document.body.classList.toggle("aetheris-nav-open", open);
			document.dispatchEvent(new CustomEvent("aetheris-nav-toggle"));
		}

		function close() {
			setOpen(false);
		}

		if (toggle.dataset.aetherisNavBound === "1") {
			return;
		}
		toggle.dataset.aetherisNavBound = "1";

		toggle.addEventListener("click", function (e) {
			e.preventDefault();
			if (!mq.matches) {
				return;
			}
			setOpen(!header.classList.contains("is-nav-open"));
		});

		nav.addEventListener("click", function (e) {
			var link = e.target.closest("a");
			if (!link || !mq.matches) {
				return;
			}
			var li = link.closest(".menu-item-has-children");
			var href = link.getAttribute("href") || "";
			if (li && li.querySelector(":scope > a") === link && (href === "#" || href.endsWith("#"))) {
				return;
			}
			close();
		});

		document.addEventListener("keydown", function (e) {
			if (e.key === "Escape") {
				close();
			}
		});

		mq.addEventListener("change", function () {
			if (!mq.matches) {
				close();
			}
		});
	}

	function boot() {
		initMobileNav();
		window.setTimeout(initMobileNav, 120);
	}

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", boot);
	} else {
		boot();
	}
})();