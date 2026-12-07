/* Be With Innovations — minimal progressive enhancement. */
(function () {
	'use strict';

	var body = document.body;
	var toggle = document.querySelector('[data-nav-toggle]');
	var mq = window.matchMedia('(max-width: 1024px)');

	function closeNav() {
		body.classList.remove('nav-open');
		if (toggle) toggle.setAttribute('aria-expanded', 'false');
	}

	if (toggle) {
		toggle.addEventListener('click', function () {
			var open = body.classList.toggle('nav-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		mq.addEventListener('change', function (e) { if (!e.matches) closeNav(); });
	}

	// Services dropdown.
	document.querySelectorAll('[data-sub]').forEach(function (item) {
		var btn = item.querySelector('[data-sub-toggle]');
		if (!btn) return;
		function set(open) {
			item.classList.toggle('is-open', open);
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			set(!item.classList.contains('is-open'));
		});
		document.addEventListener('click', function (e) {
			if (!item.contains(e.target)) set(false);
		});
		item.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') { set(false); btn.focus(); }
		});
	});

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape' && body.classList.contains('nav-open')) {
			closeNav();
			if (toggle) toggle.focus();
		}
	});

	// Portfolio filters.
	var filters = document.querySelector('[data-filters]');
	if (filters) {
		var cards = document.querySelectorAll('[data-filter-grid] [data-category]');
		var status = document.querySelector('[data-filter-status]');
		filters.addEventListener('click', function (e) {
			var btn = e.target.closest('button[data-filter]');
			if (!btn) return;
			var value = btn.getAttribute('data-filter');
			filters.querySelectorAll('button[data-filter]').forEach(function (b) {
				b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
			});
			var shown = 0;
			cards.forEach(function (card) {
				var match = value === 'all' || card.getAttribute('data-category').split(' ').indexOf(value) !== -1;
				card.hidden = !match;
				if (match) shown++;
			});
			if (status) status.textContent = shown + (shown === 1 ? ' project' : ' projects') + ' shown';
		});
	}
})();
