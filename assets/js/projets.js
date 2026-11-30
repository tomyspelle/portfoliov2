const accordeonProjets = document.querySelector('[data-projects-accordion]');
const cartesProjet = Array.from(document.querySelectorAll('[data-project-panel]'));

function activerProjet(carteActive) {
    cartesProjet.forEach(function (carte) {
        const estActive = carte === carteActive;
        carte.classList.toggle('is-active', estActive);
        carte.setAttribute('aria-expanded', String(estActive));
    });
}

if (accordeonProjets && cartesProjet.length > 0) {
    cartesProjet.forEach(function (carte) {
        carte.addEventListener('pointerenter', function (event) {
            if (event.pointerType !== 'touch') {
                activerProjet(carte);
            }
        });

        carte.addEventListener('focusin', function () {
            activerProjet(carte);
        });

        carte.addEventListener('click', function (event) {
            if (!event.target.closest('button, a')) {
                activerProjet(carte);
            }
        });

        carte.addEventListener('keydown', function (event) {
            if (event.target !== carte || (event.key !== 'Enter' && event.key !== ' ')) {
                return;
            }

            event.preventDefault();
            activerProjet(carte);
        });
    });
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
const boutonImagePrecedente = visionneuse?.querySelector('[data-lightbox-previous]');
const boutonImageSuivante = visionneuse?.querySelector('[data-lightbox-next]');
const compteurImages = visionneuse?.querySelector('[data-lightbox-counter]');
let ficheProjetAvantZoom = null;
let boutonImageAvantZoom = null;
let imagesDuProjet = [];
let positionImage = 0;

function afficherImageAgrandie(position) {
    if (!imageAgrandie || !legendeImage || imagesDuProjet.length === 0) {
        return;
    }

    positionImage = (position + imagesDuProjet.length) % imagesDuProjet.length;
    const nouvelleImage = imagesDuProjet[positionImage];

    imageAgrandie.src = nouvelleImage.dataset.imageSrc;
    imageAgrandie.alt = nouvelleImage.dataset.imageAlt;
    legendeImage.textContent = nouvelleImage.dataset.imageAlt;

    if (compteurImages) {
        compteurImages.textContent = `${positionImage + 1} / ${imagesDuProjet.length}`;
    }

    const plusieursImages = imagesDuProjet.length > 1;
    boutonImagePrecedente?.toggleAttribute('hidden', !plusieursImages);
    boutonImageSuivante?.toggleAttribute('hidden', !plusieursImages);
}

function changerImage(sens) {
    afficherImageAgrandie(positionImage + sens);
}

document.querySelectorAll('[data-lightbox-image]').forEach(function (bouton) {
    bouton.addEventListener('click', function () {
        if (!visionneuse || !imageAgrandie || !legendeImage) {
            return;
        }

        ficheProjetAvantZoom = bouton.closest('.project-modal');
        boutonImageAvantZoom = bouton;
        imagesDuProjet = ficheProjetAvantZoom
            ? Array.from(ficheProjetAvantZoom.querySelectorAll('[data-lightbox-image]'))
            : [bouton];

        afficherImageAgrandie(imagesDuProjet.indexOf(bouton));

        if (ficheProjetAvantZoom?.open) {
            ficheProjetAvantZoom.close();
        }

        window.setTimeout(function () {
            visionneuse.showModal();
        }, 0);
    });
});

boutonImagePrecedente?.addEventListener('click', function () {
    changerImage(-1);
});

boutonImageSuivante?.addEventListener('click', function () {
    changerImage(1);
});

boutonFermerImage?.addEventListener('click', function () {
    visionneuse.close();
});

visionneuse?.addEventListener('click', function (event) {
    if (event.target === visionneuse) {
        visionneuse.close();
    }
});

document.addEventListener('keydown', function (event) {
    if (!visionneuse?.open) {
        return;
    }

    if (event.key === 'ArrowLeft') {
        changerImage(-1);
    }

    if (event.key === 'ArrowRight') {
        changerImage(1);
    }
});

visionneuse?.addEventListener('close', function () {
    imageAgrandie.removeAttribute('src');
    imageAgrandie.alt = '';
    legendeImage.textContent = '';
    compteurImages.textContent = '';

    if (ficheProjetAvantZoom && !ficheProjetAvantZoom.open) {
        ficheProjetAvantZoom.showModal();

        window.setTimeout(function () {
            boutonImageAvantZoom?.focus();
        }, 0);
    }

    ficheProjetAvantZoom = null;
    boutonImageAvantZoom = null;
    imagesDuProjet = [];
    positionImage = 0;
});
