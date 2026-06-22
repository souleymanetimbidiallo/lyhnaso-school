const menuContainer = document.querySelector('#menu_navigation');
const mobileMenuToggle = menuContainer?.querySelector('.mobile-menu-toggle');

function closeSubmenus() {
    document.querySelectorAll('.has-submenu.is-open').forEach((item) => {
        item.classList.remove('is-open');
        item.querySelector('.submenu-toggle')?.setAttribute('aria-expanded', 'false');
    });
}

function setMobileMenu(open) {
    menuContainer?.classList.toggle('menu-open', open);
    mobileMenuToggle?.setAttribute('aria-expanded', String(open));

    if (!open) {
        closeSubmenus();
    }
}

mobileMenuToggle?.addEventListener('click', () => {
    setMobileMenu(!menuContainer.classList.contains('menu-open'));
});

document.querySelectorAll('.submenu-toggle').forEach((toggle) => {
    const item = toggle.closest('.has-submenu');

    toggle.addEventListener('click', () => {
        const willOpen = !item.classList.contains('is-open');

        closeSubmenus();

        item.classList.toggle('is-open', willOpen);
        toggle.setAttribute('aria-expanded', String(willOpen));
    });
});

document.addEventListener('click', (event) => {
    if (event.target.closest('#menu_navigation')) {
        return;
    }

    setMobileMenu(false);
});

menuContainer?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        if (window.matchMedia('(max-width: 820px)').matches) {
            setMobileMenu(false);
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    const focusedToggle = document.querySelector('.has-submenu.is-open .submenu-toggle');
    setMobileMenu(false);
    focusedToggle?.focus();
});

window.addEventListener('resize', () => {
    if (!window.matchMedia('(max-width: 820px)').matches) {
        setMobileMenu(false);
    }
});
