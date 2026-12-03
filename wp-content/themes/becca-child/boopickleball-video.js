document.addEventListener('click', (event) => {
	if (!(event.target instanceof Element)) {
		return;
	}

	const menuLink = event.target.closest('.bp-mobile-nav a');
	if (menuLink) {
		menuLink.closest('details').open = false;
	}

	const link = event.target.closest('.bp-play[data-bp-video]');

	if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
		return;
	}

	event.preventDefault();

	const video = document.createElement('video');
	const preview = link.querySelector('img');
	video.className = 'bp-video-player';
	video.controls = true;
	video.playsInline = true;
	video.preload = 'metadata';
	video.tabIndex = 0;
	video.src = link.href;
	if (preview) video.poster = preview.currentSrc || preview.src;
	video.setAttribute('aria-label', link.dataset.bpVideo);
	link.replaceWith(video);
	video.focus({ preventScroll: true });

	video.play().catch(() => {
		// The built-in play button remains available if autoplay is blocked.
	});
});
