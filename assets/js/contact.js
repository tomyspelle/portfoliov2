function initialiserContact() {
    const page = document.querySelector('[data-contact]');

    if (!page) {
        return;
    }

    const mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)');

    /* Halo qui suit le curseur sur chaque ligne. */
    page.querySelectorAll('.contact-link').forEach(function (lien) {
        let frame = null;
        let positionX = 0;
        let positionY = 0;

        lien.addEventListener('pointermove', function (event) {
            positionX = event.clientX;
            positionY = event.clientY;

            if (frame !== null) {
                return;
            }

            frame = window.requestAnimationFrame(function () {
                const zone = lien.getBoundingClientRect();

                lien.style.setProperty('--mx', (positionX - zone.left) + 'px');
                lien.style.setProperty('--my', (positionY - zone.top) + 'px');
                frame = null;
            });
        });
    });

    /* Léger effet de profondeur sur l'avion quand la souris bouge dans le panneau rouge. */
    const panneau = page.querySelector('[data-contact-intro]');

    if (panneau && !mouvementReduit.matches) {
        let frameProfondeur = null;
        let positionX = 0;
        let positionY = 0;

        panneau.addEventListener('pointermove', function (event) {
            if (event.pointerType === 'touch') {
                return;
            }

            positionX = event.clientX;
            positionY = event.clientY;

            if (frameProfondeur !== null) {
                return;
            }

            frameProfondeur = window.requestAnimationFrame(function () {
                const zone = panneau.getBoundingClientRect();
                const x = (positionX - zone.left) / zone.width - 0.5;
                const y = (positionY - zone.top) / zone.height - 0.5;

                panneau.style.setProperty('--px', (x * 2).toFixed(3));
                panneau.style.setProperty('--py', (y * 2).toFixed(3));
                frameProfondeur = null;
            });
        });

        panneau.addEventListener('pointerleave', function () {
            if (frameProfondeur !== null) {
                window.cancelAnimationFrame(frameProfondeur);
                frameProfondeur = null;
            }

            panneau.style.setProperty('--px', '0');
            panneau.style.setProperty('--py', '0');
        });
    }

    /* Bouton « Copier » de l'adresse email. */
    function copierTexte(texte) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(texte);
        }

        return new Promise(function (resolve, reject) {
            const champ = document.createElement('textarea');

            champ.value = texte;
            champ.setAttribute('readonly', '');
            champ.style.position = 'fixed';
            champ.style.opacity = '0';
            document.body.append(champ);
            champ.select();

            try {
                document.execCommand('copy') ? resolve() : reject(new Error('copie refusée'));
            } catch (erreur) {
                reject(erreur);
            } finally {
                champ.remove();
            }
        });
    }

    page.querySelectorAll('[data-copy]').forEach(function (bouton) {
        const etiquette = bouton.querySelector('.contact-copy__label');
        const texteInitial = etiquette ? etiquette.textContent : '';
        let minuterie = null;

        function afficher(message, copie) {
            clearTimeout(minuterie);
            bouton.classList.remove('is-copied');
            void bouton.offsetWidth;
            bouton.classList.toggle('is-copied', copie);

            if (etiquette) {
                etiquette.textContent = message;
            }

            minuterie = setTimeout(function () {
                bouton.classList.remove('is-copied');

                if (etiquette) {
                    etiquette.textContent = texteInitial;
                }
            }, 1900);
        }

        bouton.addEventListener('click', function () {
            copierTexte(bouton.dataset.copy).then(function () {
                afficher('Copié !', true);
            }).catch(function () {
                afficher('Échec', false);
            });
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialiserContact);
} else {
    initialiserContact();
}
