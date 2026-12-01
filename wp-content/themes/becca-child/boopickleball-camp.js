document.addEventListener('DOMContentLoaded', () => {
	document.querySelectorAll('.bp-camp-tabs').forEach((tablist) => {
		const tabs = [...tablist.querySelectorAll('[role="tab"]')];
		const container = tablist.closest('.bp-camp-curriculum');
		if (!container || !tabs.length) {
			return;
		}

		const panels = tabs
			.map((tab) => container.querySelector(`#${CSS.escape(tab.getAttribute('aria-controls') || '')}`))
			.filter(Boolean);

		const activate = (nextTab, moveFocus = false) => {
			tabs.forEach((tab) => {
				const selected = tab === nextTab;
				tab.setAttribute('aria-selected', String(selected));
				tab.tabIndex = selected ? 0 : -1;
			});

			panels.forEach((panel) => {
				panel.hidden = panel.id !== nextTab.getAttribute('aria-controls');
			});

			if (moveFocus) {
				nextTab.focus();
			}
		};

		tablist.addEventListener('click', (event) => {
			const clicked = event.target instanceof Element ? event.target.closest('[role="tab"]') : null;
			if (clicked) {
				activate(clicked);
			}
		});

		tablist.addEventListener('keydown', (event) => {
			const current = event.target instanceof Element ? event.target.closest('[role="tab"]') : null;
			if (!current) {
				return;
			}

			const index = tabs.indexOf(current);
			if (index === -1) {
				return;
			}

			let nextIndex = -1;
			if (event.key === 'ArrowRight') {
				nextIndex = (index + 1) % tabs.length;
			} else if (event.key === 'ArrowLeft') {
				nextIndex = (index - 1 + tabs.length) % tabs.length;
			} else if (event.key === 'Home') {
				nextIndex = 0;
			} else if (event.key === 'End') {
				nextIndex = tabs.length - 1;
			}

			if (nextIndex !== -1) {
				event.preventDefault();
				activate(tabs[nextIndex], true);
			}
		});
	});

	const triggers = [...document.querySelectorAll('[data-bp-lightbox]')];
	if (!triggers.length) {
		return;
	}

	let dialog = null;
	let lastFocused = null;

	const closeLightbox = () => {
		if (!dialog) {
			return;
		}
		dialog.hidden = true;
		document.body.style.overflow = '';
		if (lastFocused instanceof HTMLElement) {
			lastFocused.focus();
		}
	};

	const ensureDialog = () => {
		if (dialog) {
			return dialog;
		}

		dialog = document.createElement('div');
		dialog.className = 'bp-lightbox';
		dialog.hidden = true;
		dialog.setAttribute('role', 'dialog');
		dialog.setAttribute('aria-modal', 'true');
		dialog.setAttribute('aria-label', 'Image preview');
		dialog.innerHTML =
			'<button type="button" class="bp-lightbox-close" aria-label="Close image preview">&times;</button>' +
			'<img class="bp-lightbox-img" alt="" />';

		document.body.appendChild(dialog);

		dialog.addEventListener('click', (event) => {
			if (event.target === dialog || (event.target instanceof Element && event.target.closest('.bp-lightbox-close'))) {
				closeLightbox();
			}
		});

		document.addEventListener('keydown', (event) => {
			if (event.key === 'Escape' && dialog && !dialog.hidden) {
				closeLightbox();
			}
		});

		return dialog;
	};

	triggers.forEach((trigger) => {
		trigger.addEventListener('click', (event) => {
			event.preventDefault();
			const src = trigger.getAttribute('data-bp-lightbox');
			if (!src) {
				return;
			}

			lastFocused = document.activeElement;
			const box = ensureDialog();
			const img = box.querySelector('.bp-lightbox-img');
			img.src = src;
			img.alt = trigger.getAttribute('data-bp-lightbox-alt') || '';
			box.hidden = false;
			document.body.style.overflow = 'hidden';
			box.querySelector('.bp-lightbox-close').focus();
		});
	});
});
