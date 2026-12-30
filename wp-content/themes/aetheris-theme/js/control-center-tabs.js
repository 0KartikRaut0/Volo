(function ($) {
	"use strict";

	function activateTab($carousel, tabId) {
		var $nav = $carousel.children(".aetheris-cc-tabnav");
		$nav.children(".aetheris-cc-tab").each(function () {
			var $btn = $(this);
			var isActive = $btn.data("tab") === tabId;
			$btn.toggleClass("is-active", isActive).attr("aria-selected", isActive ? "true" : "false");
		});
		$carousel.children(".aetheris-cc-tabpanels").children(".aetheris-cc-panel").each(function () {
			var $panel = $(this);
			var match = $panel.attr("id") === "aetheris-cc-panel-" + tabId;
			$panel.toggleClass("is-active", match);
			if (match) {
				$panel.removeAttr("hidden");
			} else {
				$panel.attr("hidden", "hidden");
			}
		});
		$carousel.attr("data-active", tabId);
	}

	function initCarousel($carousel) {
		var param = $carousel.data("url-param") || "cc_tab";
		var initial = $carousel.attr("data-active") || "experience";

		if (window.location.search) {
			var params = new URLSearchParams(window.location.search);
			if (params.get(param)) {
				initial = params.get(param);
			}
		}

		$carousel.on("click", ".aetheris-cc-tab", function () {
			var tabId = $(this).data("tab");
			activateTab($carousel, tabId);
			if (window.history && window.history.replaceState) {
				var url = new URL(window.location.href);
				url.searchParams.set(param, tabId);
				if ($carousel.data("group") === "main") {
					url.hash = "aetheris-control-top";
				}
				if ($carousel.data("group") === "appearance") {
					url.hash = "aetheris-site-appearance";
				}
				window.history.replaceState({}, "", url.toString());
			}
		});

		activateTab($carousel, initial);
	}

	var CARD_STATE_KEY = "aetheris_cc_card_state";

	function readCardState() {
		try {
			var raw = window.localStorage.getItem(CARD_STATE_KEY);
			return raw ? JSON.parse(raw) : {};
		} catch (e) {
			return {};
		}
	}

	function writeCardState(map) {
		try {
			window.localStorage.setItem(CARD_STATE_KEY, JSON.stringify(map));
		} catch (e) {
			/* ignore */
		}
	}

	function setCardExpanded($card, expanded, persist) {
		$card.toggleClass("is-expanded", expanded).toggleClass("is-collapsed", !expanded);
		var $btn = $card.find(".aetheris-cc-card-toggle").first();
		$btn.attr("aria-expanded", expanded ? "true" : "false");
		var id = $card.attr("id");
		if (persist && id) {
			var map = readCardState();
			map[id] = expanded ? 1 : 0;
			writeCardState(map);
		}
	}

	function initCardCollapse() {
		var map = readCardState();
		$("[data-cc-card]").each(function () {
			var $card = $(this);
			var id = $card.attr("id");
			if (id && Object.prototype.hasOwnProperty.call(map, id)) {
				setCardExpanded($card, !!map[id], false);
			}
		});

		$(document).on("click", ".aetheris-cc-card-toggle", function () {
			var $card = $(this).closest("[data-cc-card]");
			var expanded = !$card.hasClass("is-expanded");
			setCardExpanded($card, expanded, true);
		});

		$("#aetheris-cc-expand-all").on("click", function () {
			$("[data-cc-card]").each(function () {
				setCardExpanded($(this), true, true);
			});
		});

		$("#aetheris-cc-collapse-all").on("click", function () {
			$("[data-cc-card]").each(function () {
				setCardExpanded($(this), false, true);
			});
		});
	}

	var saveTimer = null;
	var saveInFlight = false;
	var saveQueued = false;

	function setAutosaveState(state, message) {
		var $bar = $("#aetheris-cc-autosave");
		if (!$bar.length) {
			return;
		}
		$bar.removeClass("is-saving is-saved is-error");
		if (state) {
			$bar.addClass(state);
		}
		if (message) {
			$bar.find(".aetheris-cc-autosave__text").text(message);
		}
	}

	function runAutosave() {
		if (!window.aetherisCc || !$("#aetheris-cc-form").length) {
			return;
		}
		if (saveInFlight) {
			saveQueued = true;
			return;
		}

		saveInFlight = true;
		setAutosaveState("is-saving", "Saving…");

		$.ajax({
			url: window.aetherisCc.ajaxUrl,
			method: "POST",
			data: $("#aetheris-cc-form").serialize() + "&action=aetheris_cc_autosave",
			dataType: "json",
		})
			.done(function (resp) {
				if (resp && resp.success) {
					setAutosaveState("is-saved", "All changes saved");
				} else {
					var msg = (resp && resp.data && resp.data.message) || "Save failed";
					setAutosaveState("is-error", msg);
				}
			})
			.fail(function (xhr) {
				var msg = "Save failed";
				if (xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message) {
					msg = xhr.responseJSON.data.message;
				}
				setAutosaveState("is-error", msg);
			})
			.always(function () {
				saveInFlight = false;
				if (saveQueued) {
					saveQueued = false;
					queueAutosave();
				}
			});
	}

	function queueAutosave() {
		if (saveTimer) {
			clearTimeout(saveTimer);
		}
		setAutosaveState("is-saving", "Saving…");
		saveTimer = setTimeout(runAutosave, 550);
	}

	function initAutosave() {
		var $form = $("#aetheris-cc-form");
		if (!$form.length) {
			return;
		}

		$form.on("submit", function (e) {
			e.preventDefault();
			runAutosave();
		});

		$form.on("input change", "input, select, textarea", function () {
			queueAutosave();
		});

		$(document).on("aetheris-cc:dirty", function () {
			queueAutosave();
		});
	}

	$(".aetheris-cc-carousel").each(function () {
		initCarousel($(this));
	});

	$(".aetheris-cc-ms-sync").on("input change", function () {
		var seconds = parseFloat($(this).val(), 10);
		if (isNaN(seconds)) {
			return;
		}
		seconds = Math.max(0.5, Math.min(15, seconds));
		$("#aetheris-loader-min-ms").val(Math.round(seconds * 1000));
		queueAutosave();
	});

	initCardCollapse();
	initAutosave();
})(jQuery);