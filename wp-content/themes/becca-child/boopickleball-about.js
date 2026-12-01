document.querySelectorAll('.bp-about-profile').forEach((profile) => {
	const tabs = Array.from(profile.querySelectorAll('[role="tab"]'));
	const panels = Array.from(profile.querySelectorAll('[role="tabpanel"]'));
	const activate = (tab, moveFocus = false) => {
		tabs.forEach((item) => {
			const selected = item === tab;
			item.setAttribute('aria-selected', String(selected));
			item.tabIndex = selected ? 0 : -1;
		});
		panels.forEach((panel) => { panel.hidden = panel.id !== tab.getAttribute('aria-controls'); });
		if (moveFocus) tab.focus();
	};
	tabs.forEach((tab, index) => {
		tab.addEventListener('click', () => activate(tab));
		tab.addEventListener('keydown', (event) => {
			let next = index;
			if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
			else if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
			else if (event.key === 'Home') next = 0;
			else if (event.key === 'End') next = tabs.length - 1;
			else return;
			event.preventDefault();
			activate(tabs[next], true);
		});
	});
});
