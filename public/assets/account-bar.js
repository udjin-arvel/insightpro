(() => {
    const menus = document.querySelectorAll('.account-bar__menu');
    menus.forEach((menu) => {
        menu.addEventListener('toggle', () => {
            if (!menu.open) {
                return;
            }
            menus.forEach((other) => {
                if (other !== menu) {
                    other.open = false;
                }
            });
        });
    });

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (!(target instanceof Element)) {
            return;
        }
        if (target.closest('.account-bar__menu')) {
            return;
        }
        menus.forEach((menu) => {
            menu.open = false;
        });
    });
})();