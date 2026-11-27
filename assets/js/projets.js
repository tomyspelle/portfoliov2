const vueCarrousel = document.querySelector('.projects-carousel__viewport');
const cartesProjet = Array.from(document.querySelectorAll('.projects-carousel .project-card'));
const boutonPrecedent = document.querySelector('.carousel-button--previous');
const boutonSuivant = document.querySelector('.carousel-button--next');
const compteurCarrousel = document.querySelector('.carousel-status');

function largeurDuDeplacement() {
    if (cartesProjet.length < 2) {
        return vueCarrousel.clientWidth;
    }

    return cartesProjet[1].offsetLeft - cartesProjet[0].offsetLeft;
}

function mettreAJourCarrousel() {
    const positionMaximum = vueCarrousel.scrollWidth - vueCarrousel.clientWidth;
    const numeroActuel = Math.round(vueCarrousel.scrollLeft / largeurDuDeplacement()) + 1;

    boutonPrecedent.disabled = vueCarrousel.scrollLeft <= 5;
    boutonSuivant.disabled = vueCarrousel.scrollLeft >= positionMaximum - 5;
    compteurCarrousel.textContent = `${Math.min(numeroActuel, cartesProjet.length)} / ${cartesProjet.length}`;
}

if (vueCarrousel && cartesProjet.length > 0 && boutonPrecedent && boutonSuivant) {
    boutonPrecedent.addEventListener('click', function () {
        vueCarrousel.scrollBy({
            left: -largeurDuDeplacement(),
            behavior: 'smooth'
        });
    });

    boutonSuivant.addEventListener('click', function () {
        vueCarrousel.scrollBy({
            left: largeurDuDeplacement(),
            behavior: 'smooth'
        });
    });

    vueCarrousel.addEventListener('scroll', mettreAJourCarrousel, { passive: true });
    window.addEventListener('resize', mettreAJourCarrousel);
    mettreAJourCarrousel();
}

document.querySelectorAll('[data-dialog-open]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        const modal = document.getElementById(bouton.dataset.dialogOpen);

        if (modal) {
            modal.showModal();
        }
    });
});

document.querySelectorAll('.project-modal').forEach(function (modal) {
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.close();
        }
    });
});
