document.addEventListener("DOMContentLoaded", () => {
	// Mobile Menu Toggle
	const menuToggle = document.querySelector(".menu-toggle");
	const siteHeader = document.querySelector(".site-header");

	if (menuToggle) {
		menuToggle.addEventListener("click", () => {
			const isExpanded = menuToggle.getAttribute("aria-expanded") === "true";
			menuToggle.setAttribute("aria-expanded", !isExpanded);
			siteHeader.classList.toggle("is-open");
		});
	}

	// Intersection Observer for scroll animations
	const observerOptions = {
		root: null,
		rootMargin: "0px",
		threshold: 0.15
	};

	const observer = new IntersectionObserver((entries, observer) => {
		entries.forEach(entry => {
			if (entry.isIntersecting) {
				entry.target.classList.add("is-visible");
				observer.unobserve(entry.target);
			}
		});
	}, observerOptions);

	const animateElements = document.querySelectorAll(".animate-on-scroll");
	animateElements.forEach(el => observer.observe(el));
});
