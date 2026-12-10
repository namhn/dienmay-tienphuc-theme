/**
 * Category menu: a fly-out stays open while the pointer heads for it.
 * Without this, a diagonal move from "Thiết bị bếp" up to "Bếp từ" crosses
 * "Máy giặt – Máy sấy" and the click lands on "Máy giặt Aqua". A row only
 * takes over when the pointer is not moving towards the open fly-out, or
 * stops on that row. No jQuery.
 */
(function () {
	'use strict';

	var list = document.querySelector('.tps-cats__list');
	var nav = list && list.closest('.tps-catnav');
	if (!list || !nav) {
		return;
	}

	var DELAY = 300; // ms before a crossed row is checked again.
	var TOLERANCE = 75; // px above and below the fly-out still counted as "towards it".
	var rows = Array.prototype.filter.call(list.children, function (el) {
		return el.tagName === 'LI';
	});
	var open = null;
	var timer = null;
	var moves = [];
	var lastChecked = null;

	list.classList.add('tps-cats__list--aim');

	function show(row) {
		if (open === row) {
			return;
		}
		if (open) {
			open.classList.remove('is-open');
		}
		open = row;
		if (row) {
			row.classList.add('is-open');
		}
	}

	function flyout(row) {
		for (var i = 0; i < row.children.length; i++) {
			if (row.children[i].classList.contains('sub-menu')) {
				return row.children[i];
			}
		}
		return null;
	}

	function slope(a, b) {
		return (b.y - a.y) / (b.x - a.x);
	}

	// Time to wait before switching rows: 0, or DELAY while the pointer heads for the open fly-out.
	function wait() {
		var sub = open && flyout(open);
		if (!sub || moves.length < 2) {
			return 0;
		}
		var now = moves[moves.length - 1];
		var before = moves[0];
		if (lastChecked && now.x === lastChecked.x && now.y === lastChecked.y) {
			return 0; // The pointer stopped on the crossed row.
		}
		var box = sub.getBoundingClientRect();
		if (now.x >= box.left) {
			return 0;
		}
		var top = { x: box.left, y: box.top - TOLERANCE };
		var bottom = { x: box.left, y: box.bottom + TOLERANCE };
		lastChecked = now;
		return slope(now, top) < slope(before, top) && slope(now, bottom) > slope(before, bottom) ? DELAY : 0;
	}

	function enter(row) {
		clearTimeout(timer);
		var ms = wait();
		if (ms) {
			timer = setTimeout(function () {
				enter(row);
			}, ms);
			return;
		}
		lastChecked = null;
		show(row);
	}

	list.addEventListener('mousemove', function (e) {
		moves.push({ x: e.clientX, y: e.clientY });
		if (moves.length > 3) {
			moves.shift();
		}
	});

	rows.forEach(function (row) {
		row.addEventListener('mouseenter', function () {
			enter(row);
		});
	});

	nav.addEventListener('mouseleave', function () {
		clearTimeout(timer);
		moves = [];
		lastChecked = null;
		show(null);
	});
})();
