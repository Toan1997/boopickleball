const bpInitializedGallerySliders = new WeakSet();
const bpInitializeGallerySlider = (slider) => {
	if (bpInitializedGallerySliders.has(slider)) return;
	const track = slider.querySelector('.bp-gallery-track');
	const slides = Array.from(slider.querySelectorAll('.bp-gallery-slide'));
	const dots = Array.from(slider.querySelectorAll('[data-gallery-dot]'));
	if (!track || !slides.length) return;
	bpInitializedGallerySliders.add(slider);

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
	const goTo = (index, behavior = 'smooth') => {
		const { lastStart } = metrics();
		const next = Math.max(0, Math.min(lastStart, index));
		track.scrollTo({ left: slides[next].offsetLeft - slides[0].offsetLeft, behavior });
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
	if (dots.length) {
		track.addEventListener('scroll', updateDots, { passive: true });
		window.addEventListener('resize', updateDots, { passive: true });
		updateDots();
	}
	track.addEventListener('keydown', (event) => {
		if (event.key === 'ArrowRight') { event.preventDefault(); move(1); }
		if (event.key === 'ArrowLeft') { event.preventDefault(); move(-1); }
	});
	const controls = slider.querySelector('[data-gallery-controls]');
	if (slider.dataset.galleryAutoplay !== 'yes' || !controls || slides.length < 2 || window.elementorFrontend?.isEditMode()) return;
	const seconds = Number(slider.dataset.galleryInterval || 5);
	const interval = (Number.isFinite(seconds) ? Math.max(1, Math.min(120, seconds)) : 5) * 1000;

	const toggle = document.createElement('button');
	toggle.type = 'button';
	toggle.className = slider.classList.contains('bp-activities-slider') ? 'bp-activities-arrow' : 'bp-gallery-arrow';
	toggle.setAttribute('data-gallery-playback', '');
	controls.append(toggle);

	const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
	const counter = controls.querySelector('.bp-activities-count');
	let playing = !reduceMotion.matches;
	let visible = !('IntersectionObserver' in window);
	let hovering = false;
	let timer;

	const schedule = () => {
		window.clearTimeout(timer);
		const focus = document.activeElement;
		if (!playing || !visible || document.hidden || hovering || (focus !== toggle && slider.contains(focus))) return;

		timer = window.setTimeout(() => {
			if (!document.querySelector('.bp-photo-viewer[open]')) {
				const { lastStart } = metrics();
				const index = currentIndex();
				const wrap = index >= lastStart;
				if (lastStart === 0) move(1);
				else goTo(wrap ? 0 : index + 1, wrap || reduceMotion.matches ? 'instant' : 'smooth');
			}
			schedule();
		}, interval);
	};
	const updatePlayback = () => {
		toggle.textContent = playing ? 'Ⅱ' : '▶';
		toggle.setAttribute('aria-label', playing ? 'Pause automatic photo slideshow' : 'Play automatic photo slideshow');
		counter?.setAttribute('aria-live', playing ? 'off' : 'polite');
	};

	toggle.addEventListener('click', () => {
		playing = !playing;
		updatePlayback();
		schedule();
	});
	reduceMotion.addEventListener('change', (event) => {
		if (!event.matches) return;
		playing = false;
		updatePlayback();
		schedule();
	});
	slider.addEventListener('pointerenter', (event) => {
		if (event.pointerType === 'touch') return;
		hovering = true;
		schedule();
	});
	slider.addEventListener('pointerleave', () => {
		hovering = false;
		schedule();
	});
	slider.addEventListener('focusin', schedule);
	slider.addEventListener('focusout', () => queueMicrotask(schedule));
	track.addEventListener('pointerdown', schedule, { passive: true });
	document.addEventListener('visibilitychange', schedule);

	if (!visible) {
		const observer = new IntersectionObserver(([entry]) => {
			visible = entry.intersectionRatio >= 0.25;
			schedule();
		}, { threshold: 0.25 });
		observer.observe(slider);
	}
	updatePlayback();
	schedule();
};

document.querySelectorAll('.bp-gallery-slider').forEach(bpInitializeGallerySlider);
const bpBindGalleryPreview = () => {
	const frontend = window.elementorFrontend;
	if (!frontend?.isEditMode()) return;
	frontend.hooks.addAction('frontend/element_ready/boopickleball-training-gallery.default', ($widget) => {
		$widget[0].querySelectorAll('.bp-gallery-slider').forEach(bpInitializeGallerySlider);
	});
};
if (window.elementorFrontend?.hooks) bpBindGalleryPreview();
else window.jQuery?.(window).on('elementor/frontend/init', bpBindGalleryPreview);
