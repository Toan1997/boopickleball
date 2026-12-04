(() => {
	const page = document.querySelector('body.boopickleball-page [data-elementor-type="wp-page"]');
	if (typeof HTMLDialogElement === 'undefined' || !HTMLDialogElement.prototype.showModal) return;

	const photos = new WeakMap();
	const dialog = document.createElement('dialog');
	dialog.className = 'bp-photo-viewer';
	dialog.setAttribute('aria-label', 'Photo viewer');
	dialog.innerHTML = `
		<button type="button" class="bp-photo-viewer-close" aria-label="Close photo viewer">&times;</button>
		<button type="button" class="bp-photo-viewer-prev" aria-label="Previous photo">&larr;</button>
		<figure><img alt=""></figure>
		<button type="button" class="bp-photo-viewer-next" aria-label="Next photo">&rarr;</button>
		<p class="bp-photo-viewer-count" aria-live="polite"></p>`;

	const preview = dialog.querySelector('img');
	const close = dialog.querySelector('.bp-photo-viewer-close');
	const previous = dialog.querySelector('.bp-photo-viewer-prev');
	const next = dialog.querySelector('.bp-photo-viewer-next');
	const count = dialog.querySelector('.bp-photo-viewer-count');
	let groupPhotos = [];
	let index = 0;
	let opener;

	const showPhoto = (position) => {
		index = (position + groupPhotos.length) % groupPhotos.length;
		const { image, source, description } = groupPhotos[index];
		preview.alt = description || image.alt;
		preview.src = source || image.src || image.currentSrc;
		count.textContent = `${index + 1} / ${groupPhotos.length}`;
	};

	const openPhoto = (photo, trigger) => {
		if (dialog.open) return;

		// Read the current order so carousels and filtered galleries match the page.
		groupPhotos = [...photo.group.querySelectorAll('img')]
			.map((image) => photos.get(image))
			.filter((entry) => entry?.group === photo.group && entry.image.getClientRects().length);
		const start = groupPhotos.indexOf(photo);
		if (start === -1) return;

		opener = trigger;
		previous.hidden = next.hidden = count.hidden = groupPhotos.length < 2;
		showPhoto(start);
		dialog.showModal();
		close.focus();
	};

	const guideZoomButton = (link) => {
		const frame = document.createElement('div');
		frame.className = 'bp-photo-link-frame';
		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'bp-photo-link-zoom';
		button.textContent = '+';
		link.before(frame);
		frame.append(link, button);
		return button;
	};

	const bindPhoto = (image) => {
		if (photos.has(image)) return;
		if (image.closest('.bp-play, [data-bp-video], .bp-header, .bp-footer, [aria-hidden="true"]')) return;

		const control = image.closest('a[href], button, [role="button"]');
		const campZoom = image.closest('.bp-camp-media')?.querySelector('[data-bp-lightbox]');
		let trigger = control || image;
		let source = campZoom?.dataset.bpLightbox || control?.dataset.bpLightbox || control?.dataset.activityFull || control?.dataset.trainingFull;

		if (control instanceof HTMLAnchorElement) {
			if (source || /\.(avif|gif|jpe?g|png|webp)$/i.test(control.pathname)) {
				source ||= control.href;
				control.dataset.elementorOpenLightbox = 'no';
			} else if (control.matches('.bp-guide-thumb')) {
				source = control.dataset.bpGuideFull;
				trigger = guideZoomButton(control);
			} else {
				return;
			}
		} else if (control && !source) {
			return;
		}

		const group = image.closest('.bp-training-gallery, .bp-gallery-slider, .bp-custom-gallery') || image.closest('.bp-row') || page;
		if (!group) return;
		const photo = { image, source, description: campZoom?.dataset.bpLightboxAlt, group };
		photos.set(image, photo);
		if (!dialog.isConnected) document.body.append(dialog);

		if (trigger === image) {
			trigger.tabIndex = 0;
			trigger.setAttribute('role', 'button');
			trigger.addEventListener('keydown', (event) => {
				if (event.key !== 'Enter' && event.key !== ' ') return;
				event.preventDefault();
				openPhoto(photo, trigger);
			});
		}

		for (const button of new Set([trigger, campZoom].filter(Boolean))) {
			button.classList.add('bp-photo-trigger');
			button.setAttribute('aria-haspopup', 'dialog');
			button.setAttribute('aria-label', image.alt ? `View full image: ${image.alt}` : button.getAttribute('aria-label') || 'View full image');
			button.addEventListener('click', (event) => {
				if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
				event.preventDefault();
				openPhoto(photo, button);
			});
		}
	};

	const initialPhotos = page ? page.querySelectorAll('img') : document.querySelectorAll('.bp-custom-gallery img');
	initialPhotos.forEach(bindPhoto);
	const bindGalleryPreview = () => {
		const frontend = window.elementorFrontend;
		if (!frontend?.isEditMode()) return;
		frontend.hooks.addAction('frontend/element_ready/boopickleball-training-gallery.default', ($widget) => {
			$widget[0].querySelectorAll('.bp-custom-gallery img').forEach(bindPhoto);
		});
	};
	if (window.elementorFrontend?.hooks) bindGalleryPreview();
	else window.jQuery?.(window).on('elementor/frontend/init', bindGalleryPreview);
	close.addEventListener('click', () => dialog.close());
	previous.addEventListener('click', () => showPhoto(index - 1));
	next.addEventListener('click', () => showPhoto(index + 1));
	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) dialog.close();
	});
	dialog.addEventListener('keydown', (event) => {
		if (groupPhotos.length < 2 || (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight')) return;
		event.preventDefault();
		showPhoto(index + (event.key === 'ArrowLeft' ? -1 : 1));
	});
	dialog.addEventListener('close', () => {
		preview.removeAttribute('src');
		opener?.focus({ preventScroll: true });
	});
})();
