/**
 * Ask before submitting buttons with a data-podcast-confirm attribute.
 * Uses the dialog of the active admin theme and falls back to the browser dialog.
 */
(function() {
	'use strict';

	function ask(title, message, onConfirm) {
		var text = title + ' ' + message;

		// AdminThemeBridge
		if(window.Bridge && typeof window.Bridge.confirm === 'function') {
			window.Bridge.confirm({ title: title, message: message, danger: true }, onConfirm);
		}
		// Core dialog (AdminThemeUikit and older themes), the cancel callback is required there
		else if(window.ProcessWire && typeof window.ProcessWire.confirm === 'function') {
			window.ProcessWire.confirm(text, onConfirm, function() {});
		}
		else if(window.confirm(text)) onConfirm();
	}

	document.addEventListener('click', function(event) {
		var button = event.target.closest('[data-podcast-confirm]');
		if(!button) return;
		event.preventDefault();
		ask(button.getAttribute('data-podcast-confirm'), button.getAttribute('data-podcast-confirm-message') || '', function() {
			button.form.requestSubmit(button);
		});
	});
})();
