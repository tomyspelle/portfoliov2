// Menu de navigation sur téléphone
const boutonMenu = document.querySelector('.menu-toggle');
const menu = document.querySelector('.main-nav');

if (boutonMenu && menu) {
    boutonMenu.addEventListener('click', function () {
        const menuOuvert = boutonMenu.getAttribute('aria-expanded') === 'true';

        boutonMenu.setAttribute('aria-expanded', !menuOuvert);
        menu.classList.toggle('is-open');
    });

    menu.querySelectorAll('a').forEach(function (lien) {
        lien.addEventListener('click', function () {
            boutonMenu.setAttribute('aria-expanded', 'false');
            menu.classList.remove('is-open');
        });
    });
}

// Précharge discrètement les pages du menu lorsque le navigateur est au repos.
// La navigation multipage reste ainsi instantanée sans ralentir le premier affichage.
if (!navigator.connection?.saveData) {
    const prechargerNavigation = function () {
        document.querySelectorAll('.main-nav a').forEach(function (lien) {
            if (lien.href === window.location.href) {
                return;
            }

            const prefetch = document.createElement('link');

            prefetch.rel = 'prefetch';
            prefetch.href = lien.href;
            prefetch.as = 'document';
            document.head.append(prefetch);
        });
    };

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(prechargerNavigation, { timeout: 1800 });
    } else {
        window.setTimeout(prechargerNavigation, 900);
    }
}
