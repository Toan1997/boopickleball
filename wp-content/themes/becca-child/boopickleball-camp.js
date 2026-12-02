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
});
