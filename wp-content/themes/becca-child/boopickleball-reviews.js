document.querySelectorAll('.bp-gallery-slider').forEach((slider) => {
	const track = slider.querySelector('.bp-gallery-track');
	const slides = Array.from(slider.querySelectorAll('.bp-gallery-slide'));
	const dots = Array.from(slider.querySelectorAll('[data-gallery-dot]'));
	if (!track || !slides.length) return;

	const metrics = () => {
		const gap = parseFloat(getComputedStyle(track).columnGap || 0);
		const step = slides[0].getBoundingClientRect().width + gap;
		const visible = Math.max(1, Math.round((track.clientWidth + gap) / step));
		return { step, lastStart: Math.max(0, slides.length - visible) };
	};
	const currentIndex = () => {
		const { step, lastStart } = metrics();
		return Math.max(0, Math.min(lastStart, Math.round(track.scrollLeft / step)));
	};
	const goTo = (index) => {
		const { lastStart } = metrics();
		const next = Math.max(0, Math.min(lastStart, index));
		track.scrollTo({ left: slides[next].offsetLeft - slides[0].offsetLeft, behavior: 'smooth' });
	};
	const updateDots = () => {
		const active = currentIndex();
		const { lastStart } = metrics();
		dots.forEach((dot, index) => {
			dot.hidden = index > lastStart;
			if (index === active) dot.setAttribute('aria-current', 'true');
			else dot.removeAttribute('aria-current');
		});
	};

	const move = (direction) => {
		const { lastStart } = metrics();
		if (lastStart > 0) { goTo(currentIndex() + direction); return; }
		if (slides.length < 2) return;
		if (direction > 0) { const first = slides.shift(); track.append(first); slides.push(first); }
		else { const last = slides.pop(); track.prepend(last); slides.unshift(last); }
		track.scrollLeft = 0;
		updateDots();
	};
	slider.querySelector('[data-gallery-prev]')?.addEventListener('click', () => move(-1));
	slider.querySelector('[data-gallery-next]')?.addEventListener('click', () => move(1));
	dots.forEach((dot) => dot.addEventListener('click', () => goTo(Number(dot.dataset.galleryDot))));
	track.addEventListener('scroll', updateDots, { passive: true });
	track.addEventListener('keydown', (event) => {
		if (event.key === 'ArrowRight') { event.preventDefault(); move(1); }
		if (event.key === 'ArrowLeft') { event.preventDefault(); move(-1); }
	});
	window.addEventListener('resize', updateDots, { passive: true });
	updateDots();
});
