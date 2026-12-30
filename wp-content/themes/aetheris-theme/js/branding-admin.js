(function ($) {
	'use strict';

	$('#aetheris-branding-pick-logo').on('click', function (e) {
		e.preventDefault();
		const frame = wp.media({
			title: 'Select logo',
			button: { text: 'Use as logo' },
			multiple: false,
			library: { type: 'image' },
		});
		frame.on('select', function () {
			const attachment = frame.state().get('selection').first().toJSON();
			$('#aetheris-branding-logo-id').val(attachment.id);
			const url = attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url;
			$('#aetheris-branding-logo-preview').html(
				'<img src="' + url + '" alt="" style="max-height:48px;border-radius:8px;" />'
			);
			$('#aetheris-branding-logo-id').trigger('change');
		});
		frame.open();
	});

	$('#aetheris-branding-clear-logo').on('click', function (e) {
		e.preventDefault();
		$('#aetheris-branding-logo-id').val('0');
		$('#aetheris-branding-logo-preview').empty();
		$('#aetheris-branding-logo-id').trigger('change');
	});
})(jQuery);