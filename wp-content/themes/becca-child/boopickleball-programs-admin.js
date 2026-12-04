(function () {
	'use strict';

	const form = document.getElementById('bp-program-catalog-form');
	if (!form) {
		return;
	}

	const packages = form.querySelector('[data-bp-packages]');
	const template = form.querySelector('[data-bp-package-template]');
	let nextPackage = packages.children.length;

	form.addEventListener('click', (event) => {
		const button = event.target.closest('button');
		if (!button) {
			return;
		}

		if (button.hasAttribute('data-bp-add-package')) {
			const orders = Array.from(packages.querySelectorAll('[name$="[order]"]'), (input) => Number(input.value));
			packages.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__PACKAGE__', String(nextPackage++)));
			const row = packages.lastElementChild;
			row.open = true;
			row.querySelector('[name$="[order]"]').value = Math.max(0, ...orders) + 10;
			row.querySelector('[name$="[title]"]').focus();
			return;
		}
		if (button.hasAttribute('data-bp-remove-package')) {
			button.closest('[data-bp-package]').remove();
			return;
		}

		const group = button.closest('[data-bp-program-image]');
		if (!group) {
			return;
		}
		const input = group.querySelector('input[type=hidden]');
		const preview = group.querySelector('[data-bp-program-image-preview]');
		const remove = group.querySelector('[data-bp-program-image-remove]');
		if (button === remove) {
			input.value = '';
			preview.replaceChildren();
			remove.hidden = true;
			return;
		}

		const library = wp.media({ title: 'Choose Program Image', library: { type: 'image' }, multiple: false });
		library.on('select', () => {
			const attachment = library.state().get('selection').first().toJSON();
			const image = new Image();
			image.src = attachment.sizes?.thumbnail?.url || attachment.url;
			image.width = 150;
			image.alt = attachment.alt || '';
			input.value = attachment.id;
			preview.replaceChildren(image);
			remove.hidden = false;
		});
		library.open();
	});

	form.addEventListener('input', (event) => {
		const row = event.target.closest('[data-bp-package]');
		if (row && event.target.name.endsWith('[title]')) {
			row.querySelector('[data-bp-package-label]').textContent = event.target.value || 'New Package';
		}
	});

	form.addEventListener('invalid', (event) => {
		const row = event.target.closest('details');
		if (row) {
			row.open = true;
		}
	}, true);
}());
