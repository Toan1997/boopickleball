(function (media, config) {
	'use strict';

	const browser = media.view.AttachmentsBrowser.prototype;
	const createToolbar = browser.createToolbar;
	const GroupFilter = media.view.AttachmentFilters.extend({
		id: 'bp-media-group-filter',
		attributes: { 'aria-label': 'Filter by media group' },

		createFilters() {
			const property = config.queryVar;
			this.filters = {
				all: { text: 'All media groups', props: { [property]: null }, priority: 1 },
			};

			Object.entries(config.labels).forEach(([slug, label], index) => {
				this.filters[slug] = {
					text: label,
					props: { [property]: slug },
					priority: index + 2,
				};
			});
		},
	});

	browser.createToolbar = function () {
		createToolbar.apply(this, arguments);
		if (!this.options.search || !this.collection.props.get('query')) {
			return;
		}

		this.toolbar.set('bpMediaGroup', new GroupFilter({
			controller: this.controller,
			model: this.collection.props,
			priority: -74,
		}).render());
	};
}(window.wp.media, window.bpMediaGroups));
