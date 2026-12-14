import './bootstrap';

const menuButton = document.querySelector('[data-menu-button]');
const mobileMenu = document.querySelector('[data-mobile-menu]');
const mobileLinks = document.querySelectorAll('[data-mobile-link]');

const setMenuState = (isOpen) => {
    if (!menuButton || !mobileMenu) return;

    menuButton.setAttribute('aria-expanded', String(isOpen));
    mobileMenu.classList.toggle('hidden', !isOpen);
    document.body.classList.toggle('overflow-hidden', isOpen);
};

menuButton?.addEventListener('click', () => {
    setMenuState(menuButton.getAttribute('aria-expanded') !== 'true');
});

mobileLinks.forEach((link) => {
    link.addEventListener('click', () => setMenuState(false));
});

window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) setMenuState(false);
});
