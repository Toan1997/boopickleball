(function () {
	'use strict';

	const syncCard = () => {
		const box = document.querySelector('#bp-guide-card');
		const editor = wp.data.select('core/editor');
		if (!box || editor?.getCurrentPostType() !== 'page') return;

		const field = (name) => box.querySelector(`[name="bp_guide_card[${name}]"]`);
		wp.data.dispatch('core/editor').editPost({ meta: {
			_bp_guide_card: {
				topic: field('topic').value,
				summary: field('summary').value,
				cover: Number(field('cover').value) || 0,
				pinned: field('pinned').checked,
			},
		} });
	};
	document.addEventListener('change', (event) => {
		if (event.target.matches('#bp-guide-card select, #bp-guide-card textarea, #bp-guide-card input[type=checkbox]')) {
			syncCard();
		}
	});

	document.addEventListener('click', (event) => {
		const button = event.target.closest('[data-bp-guide-cover-select], [data-bp-guide-cover-remove]');
		if (!button) return;

		const group = button.closest('[data-bp-guide-cover]');
		const input = group.querySelector('input');
		const preview = group.querySelector('[data-bp-guide-cover-preview]');
		const remove = group.querySelector('[data-bp-guide-cover-remove]');
		if (button === remove) {
			input.value = '0';
			preview.replaceChildren();
			remove.hidden = true;
			group.querySelector('[data-bp-guide-cover-select]').focus();
			syncCard();
			return;
		}

		const library = wp.media({ title: 'Choose Guide Cover', library: { type: 'image' }, multiple: false });
		library.on('select', () => {
			const attachment = library.state().get('selection').first().toJSON();
			const image = new Image();
			image.src = attachment.sizes?.thumbnail?.url || attachment.url;
			image.alt = attachment.alt || '';
			image.width = 150;
			input.value = attachment.id;
			preview.replaceChildren(image);
			remove.hidden = false;
			syncCard();
		});
		library.open();
	});
}());
