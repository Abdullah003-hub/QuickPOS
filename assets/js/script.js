/**
 * QuickPOS — Frontend Interactivity
 * Handles mobile navigation toggle, aria-expanded state,
 * closing the menu on link selection, and smooth scrolling.
 */
document.addEventListener('DOMContentLoaded', () => {
    const navToggle = document.getElementById('nav-toggle');
    const primaryNav = document.getElementById('primary-navigation');

    if (navToggle && primaryNav) {
        const closeMenu = () => {
            primaryNav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
        };

        navToggle.addEventListener('click', () => {
            const isExpanded = navToggle.getAttribute('aria-expanded') === 'true';
            if (isExpanded) {
                closeMenu();
            } else {
                primaryNav.classList.add('is-open');
                navToggle.setAttribute('aria-expanded', 'true');
            }
        });

        // Close mobile menu when any navigation link or CTA inside it is clicked
        const navLinks = primaryNav.querySelectorAll('a');
        navLinks.forEach((link) => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    closeMenu();
                }
            });
        });

        // Close mobile menu if viewport is resized to desktop width
        window.addEventListener('resize', () => {
            if (window.innerWidth > 768 && primaryNav.classList.contains('is-open')) {
                closeMenu();
            }
        });
    }

    // Smooth scrolling for same-page hash links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') {
                return;
            }

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                event.preventDefault();
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
