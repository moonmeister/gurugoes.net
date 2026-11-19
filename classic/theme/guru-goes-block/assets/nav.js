(() => {
	const menu = document.getElementById("mobile-menu");
	document.getElementById("main-menu")?.addEventListener("click", () => menu?.setAttribute("data-closed", "false"));
	document.getElementById("close-menu")?.addEventListener("click", () => menu?.setAttribute("data-closed", "true"));
})();
