document.querySelectorAll('.bp-activities-slider').forEach((slider) => {
	const track = slider.querySelector('.bp-activities-track');
	const slides = slider.querySelectorAll('.bp-activities-slide');
	const currentLabel = slider.querySelector('[data-activities-current]');
	if (!track || !slides.length || !currentLabel) return;

	const updateCounter = () => {
		const gap = parseFloat(getComputedStyle(track).columnGap || 0);
		const step = slides[0].getBoundingClientRect().width + gap;
		if (!step) return;
		currentLabel.textContent = String(Math.min(slides.length, Math.round(track.scrollLeft / step) + 1));
	};

	track.addEventListener('scroll', updateCounter, { passive: true });
	window.addEventListener('resize', updateCounter, { passive: true });
	updateCounter();
});
