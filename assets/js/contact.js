function initialiserContact() {
    const page = document.querySelector('[data-contact]');

    if (!page) {
        return;
    }

    const mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)');

    /* Halo qui suit le curseur sur chaque ligne. */
    page.querySelectorAll('.contact-link').forEach(function (lien) {
        lien.addEventListener('pointermove', function (event) {
            const zone = lien.getBoundingClientRect();

            lien.style.setProperty('--mx', (event.clientX - zone.left) + 'px');
            lien.style.setProperty('--my', (event.clientY - zone.top) + 'px');
        });
    });

    /* Léger effet de profondeur sur l'avion quand la souris bouge dans le panneau rouge. */
    const panneau = page.querySelector('[data-contact-intro]');

    if (panneau && !mouvementReduit.matches) {
        panneau.addEventListener('pointermove', function (event) {
            if (event.pointerType === 'touch') {
                return;
            }

            const zone = panneau.getBoundingClientRect();
            const x = (event.clientX - zone.left) / zone.width - 0.5;
            const y = (event.clientY - zone.top) / zone.height - 0.5;

            panneau.style.setProperty('--px', (x * 2).toFixed(3));
            panneau.style.setProperty('--py', (y * 2).toFixed(3));
        });

        panneau.addEventListener('pointerleave', function () {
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