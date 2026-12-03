(() => {
	const registerGroupControl = () => {
		const repeater = elementor.getControlView('repeater');

		// The outer repeater also receives delegated events from the video repeaters inside it.
		elementor.addControlView('bp_training_groups', repeater.extend({
			onButtonAddRowClick(event) {
				if (!this.ui.fieldContainer[0].contains(event.target)) {
					repeater.prototype.onButtonAddRowClick.call(this, event);
				}
			},
			onSortStart(event, ui) {
				if (event.target === this.ui.fieldContainer[0]) repeater.prototype.onSortStart.call(this, event, ui);
			},
			onSortUpdate(event, ui) {
				if (event.target === this.ui.fieldContainer[0]) repeater.prototype.onSortUpdate.call(this, event, ui);
			},
			onSortStop(event, ui) {
				if (event.target === this.ui.fieldContainer[0]) repeater.prototype.onSortStop.call(this, event, ui);
			},
		}));
	};

	if (window.elementor?.getControlView) registerGroupControl();
	else jQuery(window).one('elementor:init', registerGroupControl);
})();
