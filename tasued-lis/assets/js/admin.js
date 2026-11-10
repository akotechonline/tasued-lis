/**
 * TASUED LIS admin: image/file pickers, photo galleries, and a search box for people lists.
 */
(function ($) {
	'use strict';

	$(document).on('click', '.tl-media__pick', function (e) {
		e.preventDefault();
		var wrap = $(this).closest('.tl-media');
		var kind = wrap.data('kind');
		var frame = wp.media({ title: $(this).text(), multiple: false, library: kind === 'image' ? { type: 'image' } : {} });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			wrap.find('input[type=hidden]').val(a.id).trigger('change');
			if (kind === 'image') {
				var src = a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url;
				wrap.find('.tl-media__preview').html($('<img>', { src: src, alt: '' }));
			} else {
				wrap.find('.tl-media__preview').text(a.filename || a.title);
			}
		});
		frame.open();
	});

	$(document).on('click', '.tl-media__clear', function (e) {
		e.preventDefault();
		var wrap = $(this).closest('.tl-media');
		wrap.find('input[type=hidden]').val('').trigger('change');
		wrap.find('.tl-media__preview').empty();
	});

	$(document).on('click', '.tl-gallery__pick', function (e) {
		e.preventDefault();
		var wrap = $(this).closest('.tl-gallery');
		var input = wrap.find('input[type=hidden]');
		var ids = input.val() ? input.val().split(',') : [];
		var frame = wp.media({ title: $(this).text(), multiple: 'add', library: { type: 'image' } });
		frame.on('open', function () {
			var sel = frame.state().get('selection');
			ids.forEach(function (id) { var a = wp.media.attachment(id); a.fetch(); sel.add(a); });
		});
		frame.on('select', function () {
			var list = wrap.find('.tl-gallery__list').empty();
			var chosen = [];
			frame.state().get('selection').each(function (m) {
				var a = m.toJSON();
				chosen.push(a.id);
				var src = a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url;
				list.append($('<li>').append($('<img>', { src: src, alt: '' })));
			});
			input.val(chosen.join(','));
		});
		frame.open();
	});

	$(document).on('click', '.tl-gallery__clear', function (e) {
		e.preventDefault();
		var wrap = $(this).closest('.tl-gallery');
		wrap.find('input[type=hidden]').val('');
		wrap.find('.tl-gallery__list').empty();
	});

	// Filter box above long people lists.
	$('.tl-multi').each(function () {
		var select = $(this);
		var box = $('<input type="search" class="tl-multi__search regular-text">').attr('placeholder', 'Type to find a name…');
		select.before(box);
		box.on('input', function () {
			var q = box.val().toLowerCase();
			select.find('option').each(function () {
				this.hidden = q && this.text.toLowerCase().indexOf(q) === -1 && !this.selected;
			});
		});
	});

	// Setup page: confirm before removing sample content.
	$(document).on('submit', '.tl-setup__remove', function () {
		return window.confirm($(this).data('confirm'));
	});
})(jQuery);
