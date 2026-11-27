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
