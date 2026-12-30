(function ($) {
	'use strict';

	$('#aetheris-globals-pick-showreel').on('click', function (e) {
		e.preventDefault();
		const frame = wp.media({
			title: 'Showreel video',
			button: { text: 'Use this video' },
			multiple: false,
			library: { type: 'video' },
		});
		frame.on('select', function () {
			const attachment = frame.state().get('selection').first().toJSON();
			$('#aetheris-globals-showreel-id').val(attachment.id);
			$('#aetheris-globals-showreel-url').val(attachment.url || '');
			const thumb =
				attachment.image && attachment.image.src
					? attachment.image.src
					: attachment.icon;
			if (thumb) {
				$('#aetheris-globals-showreel-preview').html(
					'<img src="' + thumb + '" alt="" style="max-height:80px;border-radius:8px;" />'
				);
			} else {
				$('#aetheris-globals-showreel-preview').html(
					'<p>Video selected (ID ' + attachment.id + ')</p>'
				);
			}
			$('#aetheris-globals-showreel-id').trigger('change');
			$('#aetheris-globals-showreel-url').trigger('change');
		});
		frame.open();
	});

	$('#aetheris-globals-clear-showreel').on('click', function (e) {
		e.preventDefault();
		$('#aetheris-globals-showreel-id').val('0');
		$('#aetheris-globals-showreel-url').val('');
		$('#aetheris-globals-showreel-preview').empty();
		$('#aetheris-globals-showreel-id').trigger('change');
		$('#aetheris-globals-showreel-url').trigger('change');
	});
})(jQuery);