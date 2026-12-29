(function ($) {
	'use strict';

	function activateTab($carousel, tabId) {
		var $nav = $carousel.children('.aetheris-cc-tabnav');
		$nav.children('.aetheris-cc-tab').each(function () {
			var $btn = $(this);
			var isActive = $btn.data('tab') === tabId;
			$btn.toggleClass('is-active', isActive).attr('aria-selected', isActive ? 'true' : 'false');
		});
		$carousel.children('.aetheris-cc-tabpanels').children('.aetheris-cc-panel').each(function () {
			var $panel = $(this);
			var match = $panel.attr('id') === 'aetheris-cc-panel-' + tabId;
			$panel.toggleClass('is-active', match);
			if (match) {
				$panel.removeAttr('hidden');
			} else {
				$panel.attr('hidden', 'hidden');
			}
		});
		$carousel.attr('data-active', tabId);
	}

	function initCarousel($carousel) {
		var param = $carousel.data('url-param') || 'cc_tab';
		var initial = $carousel.attr('data-active') || 'experience';

		if (window.location.search) {
			var params = new URLSearchParams(window.location.search);
			if (params.get(param)) {
				initial = params.get(param);
			}
		}

		$carousel.on('click', '.aetheris-cc-tab', function () {
			var tabId = $(this).data('tab');
			activateTab($carousel, tabId);
			if (window.history && window.history.replaceState) {
				var url = new URL(window.location.href);
				url.searchParams.set(param, tabId);
				if ($carousel.data('group') === 'main') {
					url.hash = 'aetheris-control-top';
				}
				if ($carousel.data('group') === 'appearance') {
					url.hash = 'aetheris-site-appearance';
				}
				window.history.replaceState({}, '', url.toString());
			}
		});

		activateTab($carousel, initial);
	}

	$('.aetheris-cc-carousel').each(function () {
		initCarousel($(this));
	});

	$('.aetheris-cc-ms-sync').on('input change', function () {
		var seconds = parseFloat($(this).val(), 10);
		if (isNaN(seconds)) {
			return;
		}
		seconds = Math.max(0.5, Math.min(15, seconds));
		$('#aetheris-loader-min-ms').val(Math.round(seconds * 1000));
	});
})(jQuery);