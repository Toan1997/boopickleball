document.querySelectorAll('.bp-guide-library').forEach((library) => {
	const filters = library.querySelector('.bp-guide-filters');
	if (!filters) return;
	const buttons = [...filters.querySelectorAll('button[data-guide-filter]')];
	const cards = [...library.querySelectorAll('article[data-guide-category]')];
	const result = library.querySelector('.bp-guide-results');

	filters.hidden = false;
	filters.addEventListener('click', (event) => {
		const selected = event.target.closest('button[data-guide-filter]');
		if (!selected) return;

		const category = selected.dataset.guideFilter;
		buttons.forEach((button) => button.setAttribute('aria-pressed', String(button === selected)));
		cards.forEach((card) => { card.hidden = category !== 'all' && card.dataset.guideCategory !== category; });

		const count = cards.filter((card) => !card.hidden).length;
		result.textContent = count === 1 ? '1 guide shown' : `${count} guides shown`;
	});
});
