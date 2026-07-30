(function () {
	'use strict';

	function isMobile() {
		return window.matchMedia('(max-width: 640px)').matches;
	}

	function initBlock(section) {
		var tabs = Array.prototype.slice.call(section.querySelectorAll('[data-asol-tab]'));
		var panels = section.querySelectorAll('[data-asol-panel]');
		var tabList = section.querySelector('.asol__tabs');

		if (!tabs.length) {
			return;
		}

		function activate(index, fromScroll) {
			var idx = String(index);

			tabs.forEach(function (tab) {
				var isActive = tab.getAttribute('data-index') === idx;
				tab.classList.toggle('is-active', isActive);
				tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
			});

			panels.forEach(function (panel) {
				var isActive = panel.getAttribute('data-index') === idx;
				panel.classList.toggle('is-active', isActive);
				if (isActive) {
					panel.removeAttribute('hidden');
				} else {
					panel.setAttribute('hidden', 'hidden');
				}
			});

			if (!fromScroll && isMobile() && tabList) {
				var activeTab = section.querySelector('[data-asol-tab][data-index="' + idx + '"]');
				if (activeTab) {
					activeTab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
				}
			}
		}

		tabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				activate(tab.getAttribute('data-index'), false);
			});
		});

		if (tabList) {
			var scrollTimer = null;

			tabList.addEventListener('scroll', function () {
				if (!isMobile()) {
					return;
				}

				window.clearTimeout(scrollTimer);
				scrollTimer = window.setTimeout(function () {
					var listRect = tabList.getBoundingClientRect();
					var centerX = listRect.left + listRect.width / 2;
					var nearest = null;
					var nearestDist = Infinity;

					tabs.forEach(function (tab) {
						var rect = tab.getBoundingClientRect();
						var tabCenter = rect.left + rect.width / 2;
						var dist = Math.abs(tabCenter - centerX);
						if (dist < nearestDist) {
							nearestDist = dist;
							nearest = tab;
						}
					});

					if (nearest) {
						activate(nearest.getAttribute('data-index'), true);
					}
				}, 80);
			});
		}
	}

	function initAll() {
		document.querySelectorAll('[data-asol-block]').forEach(initBlock);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initAll);
	} else {
		initAll();
	}
})();
