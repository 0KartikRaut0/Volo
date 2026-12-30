(function () {
	"use strict";

	function initMobileNav() {
		var header = document.querySelector(".aetheris-header");
		var toggle = document.querySelector(".aetheris-nav-toggle");
		var wrap = document.querySelector(".aetheris-header-nav");
		var nav = document.getElementById("aetheris-primary-navigation");
		if (!header || !toggle || !wrap || !nav) {
			return;
		}

		var mq = window.matchMedia("(max-width: 900px)");

		function setOpen(open) {
			header.classList.toggle("is-nav-open", open);
			wrap.classList.toggle("is-open", open);
			toggle.setAttribute("aria-expanded", open ? "true" : "false");
			document.body.classList.toggle("aetheris-nav-open", open);
		}

		function close() {
			setOpen(false);
		}

		toggle.addEventListener("click", function () {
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

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", initMobileNav);
	} else {
		initMobileNav();
	}
})();