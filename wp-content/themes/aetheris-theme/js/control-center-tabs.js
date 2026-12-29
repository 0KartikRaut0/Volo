(function ($) {
	'use strict';

	var $carousel = $('.aetheris-cc-carousel');
	if (!$carousel.length) {
		return;
	}

	function activateTab(tabId) {
		$carousel.find('.aetheris-cc-tab').each(function () {
			var $btn = $(this);
			var isActive = $btn.data('tab') === tabId;
			$btn.toggleClass('is-active', isActive).attr('aria-selected', isActive ? 'true' : 'false');
		});
		$carousel.find('.aetheris-cc-panel').each(function () {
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

		if (window.history && window.history.replaceState) {
			var url = new URL(window.location.href);
			url.searchParams.set('appearance_tab', tabId);
			url.hash = 'aetheris-site-appearance';
			window.history.replaceState({}, '', url.toString());
		}
	}

	$carousel.on('click', '.aetheris-cc-tab', function () {
		activateTab($(this).data('tab'));
	});

	var initial = $carousel.attr('data-active') || 'header';
	if (window.location.hash === '#aetheris-site-appearance') {
		var params = new URLSearchParams(window.location.search);
		if (params.get('appearance_tab')) {
			initial = params.get('appearance_tab');
		}
	}
	activateTab(initial);

	$('.aetheris-cc-ms-sync').on('input change', function () {
		var seconds = parseFloat($(this).val(), 10);
		if (isNaN(seconds)) {
			return;
		}
		seconds = Math.max(0.5, Math.min(15, seconds));
		$('#aetheris-loader-min-ms').val(Math.round(seconds * 1000));
	});
})(jQuery);