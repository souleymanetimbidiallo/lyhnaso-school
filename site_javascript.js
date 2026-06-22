document.querySelectorAll('.submenu-toggle').forEach((toggle) => {
    const item = toggle.closest('.has-submenu');

    toggle.addEventListener('click', () => {
        const willOpen = !item.classList.contains('is-open');

        document.querySelectorAll('.has-submenu.is-open').forEach((openItem) => {
            openItem.classList.remove('is-open');
            openItem.querySelector('.submenu-toggle')?.setAttribute('aria-expanded', 'false');
        });

        item.classList.toggle('is-open', willOpen);
        toggle.setAttribute('aria-expanded', String(willOpen));
    });
});

document.addEventListener('click', (event) => {
    if (event.target.closest('.has-submenu')) {
        return;
    }

    document.querySelectorAll('.has-submenu.is-open').forEach((item) => {
        item.classList.remove('is-open');
        item.querySelector('.submenu-toggle')?.setAttribute('aria-expanded', 'false');
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') {
        return;
    }

    document.querySelectorAll('.has-submenu.is-open').forEach((item) => {
        item.classList.remove('is-open');
        const toggle = item.querySelector('.submenu-toggle');
        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.focus();
    });
});
