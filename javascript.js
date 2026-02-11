/* Scroll to top */
const scrollBtn = document.getElementById('scrollTopBtn');

if (scrollBtn) {
    scrollBtn.addEventListener('click', function (e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

/* Hamburger menu */
const mobileMenuBtn = document.getElementById('mobile-menu');
const mobileMenu = document.getElementById('mobileMenu');

if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
    });
}
