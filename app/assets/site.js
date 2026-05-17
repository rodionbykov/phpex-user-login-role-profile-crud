const navbar = document.getElementById('site-navbar');

if (navbar) {
    const syncNavbarState = () => {
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 8);
    };

    syncNavbarState();
    window.addEventListener('scroll', syncNavbarState, { passive: true });
}