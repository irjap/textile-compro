import 'bootstrap';

// ============================================
// Seamless Page Transition Logic (0.4s sync)
// ============================================
const loader = document.getElementById('page-loader');

function hideLoader() {
    if (loader) {
        loader.style.opacity = '0';
        loader.style.visibility = 'hidden';
        loader.style.pointerEvents = 'none';
        loader.classList.add('is-hidden');
    }
}

function showLoader() {
    if (loader) {
        loader.classList.remove('is-hidden');
        loader.style.pointerEvents = 'auto';
        loader.style.visibility = 'visible';
        loader.style.opacity = '1';
    }
}

// Page Enter: Fade Out Loader on load & pageshow (initial load + bfcache back button)
window.addEventListener('load', hideLoader);
window.addEventListener('pageshow', hideLoader);

if (document.readyState === 'complete') {
    hideLoader();
}

// Page Exit: Fade In Loader on internal navigation
document.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (!link) return;

    const href = link.getAttribute('href');
    const target = link.getAttribute('target');

    // Filter out invalid / external navigation
    if (!href) return;
    if (href.startsWith('#') || href === '#') return;
    if (href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) return;
    if (target === '_blank') return;
    if (link.hasAttribute('download')) return;
    if (link.hasAttribute('data-bs-toggle') || link.hasAttribute('data-bs-dismiss')) return;
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) return;

    try {
        const targetUrl = new URL(link.href, window.location.href);
        const currentUrl = new URL(window.location.href);

        // Internal navigation only (same origin, different path or query)
        if (targetUrl.origin === currentUrl.origin) {
            if (targetUrl.pathname !== currentUrl.pathname || targetUrl.search !== currentUrl.search) {
                e.preventDefault();
                showLoader();
                setTimeout(() => {
                    window.location.href = targetUrl.href;
                }, 400); // Exact 400ms matching CSS transition
            }
        }
    } catch (err) {
        // Fallback to normal navigation
    }
});

// ============================================
// Navbar & Interactive Components
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    // Transparent to Solid Navbar on Scroll
    const navbar = document.querySelector('.navbar-minimal');
    
    function updateNavbar() {
        if (!navbar) return;
        if (window.scrollY > 40) {
            navbar.classList.add('scrolled');
        } else {
            // Keep solid if not on homepage
            const isHomePage = document.body.classList.contains('page-home');
            if (isHomePage) {
                navbar.classList.remove('scrolled');
            } else {
                navbar.classList.add('scrolled');
            }
        }
    }

    // Set initial state
    updateNavbar();
    window.addEventListener('scroll', updateNavbar, { passive: true });

    // Ensure navbar is visible when mobile toggler is clicked
    const toggler = document.querySelector('.navbar-toggler');
    if (toggler && navbar) {
        toggler.addEventListener('click', () => {
            navbar.classList.add('scrolled');
        });
    }

    // Portfolio category filtering (client-side interactive tabs)
    const filterButtons = document.querySelectorAll('.category-filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    if (filterButtons.length > 0 && portfolioItems.length > 0) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                filterButtons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filterValue = btn.getAttribute('data-filter');

                portfolioItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'scale(1)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.96)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 200);
                    }
                });
            });
        });
    }
});
