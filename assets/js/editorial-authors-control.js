/* global wp */
(function () {
	'use strict';

	wp.customize.control('penalis_home_editorial_author_ids', function (control) {
		control.deferred.embedded.done(function () {
			var fieldset = control.container[0].querySelector('fieldset');
			var checkboxes = Array.from(fieldset.querySelectorAll('input[type="checkbox"]'));

			fieldset.addEventListener('change', function () {
				var selectedIds = checkboxes.filter(function (checkbox) {
					return checkbox.checked;
				}).map(function (checkbox) {
					return Number(checkbox.value);
				});
				control.setting.set(selectedIds);
			});

			control.setting.bind(function (selectedIds) {
				checkboxes.forEach(function (checkbox) {
					checkbox.checked = selectedIds.includes(Number(checkbox.value));
				});
			});
		});
	});
}());
