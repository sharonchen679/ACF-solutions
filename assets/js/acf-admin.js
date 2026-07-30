(function ($) {
	'use strict';

	function decorateChoice($label, src, dark) {
		if (!$label.length || $label.find('.asol-acf-choice').length) {
			return;
		}

		var text = $.trim($label.clone().children().remove().end().text());
		if (!text) {
			text = $.trim($label.text());
		}

		var $choice = $(
			'<span class="asol-acf-choice">' +
				'<span class="asol-acf-choice__icon' + (dark ? ' asol-acf-choice__icon--dark' : '') + '">' +
					'<img src="' + src + '" alt="">' +
				'</span>' +
				'<span class="asol-acf-choice__label"></span>' +
			'</span>'
		);
		$choice.find('.asol-acf-choice__label').text(text);

		var $input = $label.find('input').first();
		$label.empty();
		if ($input.length) {
			$label.append($input);
		}
		$label.append($choice);
	}

	function decorateField($field, map, dark) {
		$field.find('label').each(function () {
			var $label = $(this);
			var $input = $label.find('input').first();
			var value = $input.val();
			if (value && map[value]) {
				decorateChoice($label, map[value], dark);
			}
		});
	}

	function decorateAll() {
		if (!window.asolAcfIcons) {
			return;
		}

		decorateField(
			$('.acf-field[data-name="solution_keys"]'),
			window.asolAcfIcons.solutions,
			true
		);
		decorateField(
			$('.acf-field[data-name="crm_key"]'),
			window.asolAcfIcons.crm,
			false
		);
	}

	if (window.acf) {
		acf.addAction('ready', decorateAll);
		acf.addAction('append', decorateAll);
		acf.addAction('show', decorateAll);
	}

	$(decorateAll);
})(jQuery);
