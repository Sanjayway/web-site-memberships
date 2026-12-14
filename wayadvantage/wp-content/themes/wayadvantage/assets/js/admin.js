/* Repeater rows + Media Library pickers for the Way Advantage meta boxes. */
(function ($) {
	'use strict';

	function reindex($rep) {
		var key = $rep.data('key');
		$rep.find('[data-wa-rep-row]').each(function (i) {
			$(this).find('input').each(function () {
				var name = $(this).attr('name');
				if (!name) { return; }
				$(this).attr('name', name.replace(
					new RegExp('wa_meta\\[' + key + '\\]\\[[^\\]]*\\]'),
					'wa_meta[' + key + '][' + i + ']'
				));
			});
		});
	}

	$(document).on('click', '[data-wa-rep-add]', function () {
		var $rep = $(this).closest('[data-wa-rep]');
		var html = $rep.find('[data-wa-rep-template]').html();
		$rep.find('[data-wa-rep-rows]').append(html);
		reindex($rep);
	});

	$(document).on('click', '[data-wa-rep-remove]', function () {
		var $rep = $(this).closest('[data-wa-rep]');
		$(this).closest('[data-wa-rep-row]').remove();
		reindex($rep);
	});

	$(function () {
		$('[data-wa-rep-rows]').sortable({
			handle: '[data-wa-rep-handle]',
			items: '[data-wa-rep-row]',
			update: function () {
				reindex($(this).closest('[data-wa-rep]'));
			}
		});
	});

	// Media Library picker.
	var frame = null;
	$(document).on('click', '[data-wa-media-pick]', function () {
		var $wrap = $(this).closest('[data-wa-media]');

		frame = wp.media({ title: 'Select file', multiple: false });
		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$wrap.find('[data-wa-media-value]').val(attachment.id);
			var $preview = $wrap.find('[data-wa-media-preview]');
			if (attachment.type === 'image') {
				$preview.html($('<img>').attr('src', attachment.sizes && attachment.sizes.medium ? attachment.sizes.medium.url : attachment.url));
			} else {
				$preview.html($('<code>').text(attachment.filename));
			}
		});
		frame.open();
	});

	$(document).on('click', '[data-wa-media-clear]', function () {
		var $wrap = $(this).closest('[data-wa-media]');
		$wrap.find('[data-wa-media-value]').val('');
		$wrap.find('[data-wa-media-preview]').empty();
	});
})(jQuery);
