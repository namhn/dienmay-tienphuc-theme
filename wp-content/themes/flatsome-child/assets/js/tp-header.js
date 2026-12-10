(function () {
	var root = document.querySelector(".tp-header");
	if (!root) {
		return;
	}

	var panels = root.querySelectorAll("details.tp-header__mega");

	document.addEventListener("click", function (event) {
		panels.forEach(function (panel) {
			if (!panel.open || panel.contains(event.target)) {
				return;
			}
			panel.open = false;
		});
	});

	document.addEventListener("keydown", function (event) {
		if (event.key !== "Escape") {
			return;
		}
		panels.forEach(function (panel) {
			panel.open = false;
		});
	});
})();
