document.addEventListener('DOMContentLoaded', () => {
	const addButton = document.querySelector('#bp-activities-add-photos');
	const list = document.querySelector('#bp-activities-admin-list');
	const input = document.querySelector('#bp-activities-gallery-ids');
	if (!addButton || !list || !input || !window.wp?.media) return;

	let ids = input.value.split(',').map(Number).filter(Boolean);
	const render = (models) => {
		list.replaceChildren();
		models.forEach((model) => {
			const item = document.createElement('li');
			item.dataset.id = String(model.id);
			const image = document.createElement('img');
			const sizes = model.attributes?.sizes || {};
			image.src = sizes.thumbnail?.url || model.get('url') || '';
			image.alt = model.get('alt') || '';
			const remove = document.createElement('button');
			remove.type = 'button';
			remove.className = 'button-link-delete';
			remove.dataset.removePhoto = '';
			remove.textContent = 'Remove';
			item.append(image, remove);
			list.append(item);
		});
		ids = models.map((model) => Number(model.id));
		input.value = ids.join(',');
	};

	list.addEventListener('click', (event) => {
		const remove = event.target.closest('[data-remove-photo]');
		if (!remove) return;
		const item = remove.closest('[data-id]');
		ids = ids.filter((id) => id !== Number(item.dataset.id));
		item.remove();
		input.value = ids.join(',');
	});

	let frame;
	addButton.addEventListener('click', () => {
		if (!frame) {
			frame = window.wp.media({
				title: 'Manage Activities photos',
				button: { text: 'Use selected photos' },
				library: { type: 'image' },
				multiple: true,
			});
			frame.on('open', () => {
				const selection = frame.state().get('selection');
				selection.reset();
				ids.forEach((id) => selection.add(window.wp.media.attachment(id)));
			});
			frame.on('select', () => {
				render(frame.state().get('selection').models);
			});
		}
		frame.open();
	});
});
