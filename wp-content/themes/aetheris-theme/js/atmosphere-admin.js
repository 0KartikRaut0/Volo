(function ($) {
	'use strict';

	$('#aetheris-atmosphere-pick-company').on('click', function (e) {
		e.preventDefault();
		const frame = wp.media({
			title: 'Company / background image',
			button: { text: 'Use this image' },
			multiple: false,
			library: { type: 'image' },
		});
		frame.on('select', function () {
			const attachment = frame.state().get('selection').first().toJSON();
			$('#aetheris-atmosphere-company-id').val(attachment.id);
			const url =
				attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
			$('#aetheris-atmosphere-company-preview').html(
				'<img src="' + url + '" alt="" style="max-height:80px;border-radius:8px;" />'
			);
			$('#aetheris-atmosphere-company-id').trigger('change');
		});
		frame.open();
	});

	$('#aetheris-atmosphere-clear-company').on('click', function (e) {
		e.preventDefault();
		$('#aetheris-atmosphere-company-id').val('0');
		$('#aetheris-atmosphere-company-preview').empty();
		$('#aetheris-atmosphere-company-id').trigger('change');
	});
})(jQuery);