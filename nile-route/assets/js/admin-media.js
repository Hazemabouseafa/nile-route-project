(function () {
	'use strict';
	if (typeof wp === 'undefined' || !wp.media) {
		return;
	}

	document.addEventListener('click', function (event) {
		var btn = event.target.closest('[data-nile-media-pick]');
		if (!btn) {
			return;
		}
		event.preventDefault();

		var targetId = btn.getAttribute('data-nile-media-pick');
		var mode = btn.getAttribute('data-nile-media-mode') || 'replace';
		var target = targetId ? document.getElementById(targetId) : null;
		if (!target) {
			return;
		}

		var frame = wp.media({
			title: btn.getAttribute('data-nile-media-title') || 'Select or upload image',
			button: { text: btn.getAttribute('data-nile-media-button') || 'Use image' },
			library: { type: 'image' },
			multiple: mode === 'append'
		});

		frame.on('select', function () {
			var selection = frame.state().get('selection').toJSON();
			if (!selection.length) {
				return;
			}
			if (mode === 'append') {
				var urls = selection.map(function (item) { return item.url; }).filter(Boolean);
				var existing = target.value.trim();
				target.value = existing ? (existing + '\n' + urls.join('\n')) : urls.join('\n');
			} else {
				target.value = selection[0].url || '';
				var previewId = btn.getAttribute('data-nile-media-preview');
				var preview = previewId ? document.getElementById(previewId) : null;
				if (preview && target.value) {
					preview.src = target.value;
					preview.style.display = 'block';
				}
			}
			target.dispatchEvent(new Event('change', { bubbles: true }));
		});

		frame.open();
	});
}());
