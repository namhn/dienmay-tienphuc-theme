/**
 * Lead popup: opens once after a delay, stays hidden for a while after
 * it is closed or the form is sent. No jQuery.
 */
(function () {
	'use strict';

	var popup = document.getElementById('tps-popup');
	if (!popup) {
		return;
	}

	var raw = window.tpsPopup || {};
	// wp_localize_script sends numbers as strings.
	var settings = {
		delay: parseInt(raw.delay, 10) || 6000,
		dismissDays: parseInt(raw.dismissDays, 10) || 1,
		sentDays: parseInt(raw.sentDays, 10) || 30
	};
	var KEY = 'tpsPopupHiddenUntil';
	var DAY = 24 * 60 * 60 * 1000;
	var lastFocus = null;
	var timer = null;

	function hiddenUntil() {
		try {
			return parseInt(window.localStorage.getItem(KEY) || '0', 10) || 0;
		} catch (e) {
			return 0;
		}
	}

	function hideFor(days) {
		try {
			window.localStorage.setItem(KEY, String(Date.now() + days * DAY));
		} catch (e) {
			/* storage blocked: popup just shows again next visit */
		}
	}

	function focusables() {
		return popup.querySelectorAll('button, [href], input:not([type="hidden"]), select, textarea');
	}

	function open() {
		if (!popup.hidden) {
			return;
		}
		lastFocus = document.activeElement;
		popup.hidden = false;
		document.documentElement.classList.add('tps-popup-open');
		// Force a reflow so the fade-in runs; rAF is paused in background tabs.
		void popup.offsetWidth;
		popup.classList.add('is-visible');
		var field = popup.querySelector('input:not([type="hidden"])');
		if (field) {
			field.focus({ preventScroll: true });
		}
	}

	function close(days) {
		if (popup.hidden) {
			return;
		}
		hideFor(typeof days === 'number' ? days : settings.dismissDays);
		popup.classList.remove('is-visible');
		document.documentElement.classList.remove('tps-popup-open');
		window.setTimeout(function () {
			popup.hidden = true;
		}, 200);
		if (lastFocus && lastFocus.focus) {
			lastFocus.focus({ preventScroll: true });
		}
	}

	popup.addEventListener('click', function (event) {
		if (event.target.closest('[data-tps-popup-close]')) {
			close();
		}
	});

	document.addEventListener('keydown', function (event) {
		if (popup.hidden) {
			return;
		}
		if (event.key === 'Escape') {
			close();
			return;
		}
		if (event.key === 'Tab') {
			var items = focusables();
			if (!items.length) {
				return;
			}
			var first = items[0];
			var last = items[items.length - 1];
			if (event.shiftKey && document.activeElement === first) {
				event.preventDefault();
				last.focus();
			} else if (!event.shiftKey && document.activeElement === last) {
				event.preventDefault();
				first.focus();
			}
		}
	});

	// Contact Form 7 events.
	popup.addEventListener('wpcf7mailsent', function () {
		hideFor(settings.sentDays);
		window.setTimeout(function () {
			close(settings.sentDays);
		}, 2500);
	});

	// Any element with data-tps-popup-open (e.g. a "Nhận ưu đãi" link) opens it on demand.
	document.addEventListener('click', function (event) {
		var trigger = event.target.closest('[data-tps-popup-open], a[href="#tps-popup"]');
		if (trigger) {
			event.preventDefault();
			window.clearTimeout(timer);
			open();
		}
	});

	if (hiddenUntil() <= Date.now()) {
		timer = window.setTimeout(open, settings.delay);
	}
})();
