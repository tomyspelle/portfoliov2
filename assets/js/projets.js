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

document.querySelectorAll('[data-screen-carousel]').forEach(function (carrousel) {
    const diapositives = Array.from(carrousel.querySelectorAll('[data-screen-slide]'));
    const boutonPrecedent = carrousel.querySelector('[data-screen-previous]');
    const boutonSuivant = carrousel.querySelector('[data-screen-next]');
    let positionActuelle = 0;

    function afficherDiapositive(position) {
        positionActuelle = (position + diapositives.length) % diapositives.length;

        diapositives.forEach(function (diapositive, index) {
            diapositive.hidden = index !== positionActuelle;
        });
    }

    if (diapositives.length < 2 || !boutonPrecedent || !boutonSuivant) {
        return;
    }

    boutonPrecedent.addEventListener('click', function () {
        afficherDiapositive(positionActuelle - 1);
    });

    boutonSuivant.addEventListener('click', function () {
        afficherDiapositive(positionActuelle + 1);
    });
});

const visionneuse = document.getElementById('image-lightbox');
const imageAgrandie = visionneuse?.querySelector('[data-lightbox-preview]');
const legendeImage = visionneuse?.querySelector('[data-lightbox-caption]');
const boutonFermerImage = visionneuse?.querySelector('[data-lightbox-close]');
let ficheProjetAvantZoom = null;

document.querySelectorAll('[data-lightbox-image]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        if (!visionneuse || !imageAgrandie || !legendeImage) {
            return;
        }

        imageAgrandie.src = bouton.dataset.imageSrc;
        imageAgrandie.alt = bouton.dataset.imageAlt;
        legendeImage.textContent = bouton.dataset.imageAlt;

        ficheProjetAvantZoom = bouton.closest('.project-modal');

        if (ficheProjetAvantZoom?.open) {
            ficheProjetAvantZoom.close();
        }

        window.setTimeout(function () {
            visionneuse.showModal();
        }, 0);
    });
});

boutonFermerImage?.addEventListener('click', function () {
    visionneuse.close();
});

visionneuse?.addEventListener('click', function (event) {
    if (event.target === visionneuse) {
        visionneuse.close();
    }
});

visionneuse?.addEventListener('close', function () {
    imageAgrandie.removeAttribute('src');
    imageAgrandie.alt = '';
    legendeImage.textContent = '';

    if (ficheProjetAvantZoom && !ficheProjetAvantZoom.open) {
        ficheProjetAvantZoom.showModal();
    }

    ficheProjetAvantZoom = null;
});
