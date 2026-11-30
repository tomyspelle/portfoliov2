const explorateurCompetences = document.querySelector('[data-skill-explorer]');

if (explorateurCompetences) {
    const options = Array.from(explorateurCompetences.querySelectorAll('[data-skill-option]'));
    const scenes = Array.from(explorateurCompetences.querySelectorAll('[data-skill-scene]'));
    const zoneScene = explorateurCompetences.querySelector('.skill-explorer__stage');
    const mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)');

    const DUREE_REVEAL = 780;
    const DUREE_ACCORDEON = 420;
    const DELAI_SURVOL = 90;

    let indexActuel = options.findIndex(function (option) {
        return option.classList.contains('is-active');
    });
    let couche = scenes.length;
    let dernierReveal = null;

    if (indexActuel < 0) {
        indexActuel = 0;
    }

    function limiter(valeur, min, max) {
        return Math.max(min, Math.min(valeur, max));
    }

    /* Découpe le mot du titre en lettres pour les faire monter une par une. */
    function decouperTitre(carte) {
        const titre = carte.querySelector('.skill-scene__title strong');

        if (!titre || titre.dataset.decoupe) {
            return;
        }

        const texte = titre.textContent.trim();
        const lecteur = document.createElement('span');

        titre.dataset.decoupe = 'true';
        titre.textContent = '';

        lecteur.className = 'skill-scene__sr';
        lecteur.textContent = texte;
        titre.append(lecteur);

        Array.from(texte).forEach(function (lettre, position) {
            const element = document.createElement('span');

            element.className = 'skill-scene__letter';
            element.setAttribute('aria-hidden', 'true');
            element.style.setProperty('--i', position);
            element.textContent = lettre === ' ' ? ' ' : lettre;
            titre.append(element);
        });
    }

    /* Mesure chaque trait du dessin pour pouvoir l'animer comme s'il était tracé. */
    function preparerDessin(carte) {
        carte.querySelectorAll('.skill-scene__art > *').forEach(function (forme, position) {
            forme.style.setProperty('--d', position);

            if (typeof forme.getTotalLength !== 'function') {
                return;
            }

            try {
                forme.style.setProperty('--len', Math.ceil(forme.getTotalLength()) + 2);
            } catch (erreur) {
                // Sans mesure, le trait reste simplement affiché sans animation de tracé.
            }
        });
    }

    /* Point de départ du cercle : le centre du bouton cliqué, ramené dans la scène. */
    function calculerOrigine(declencheur) {
        const zone = zoneScene.getBoundingClientRect();

        if (!declencheur) {
            return { x: zone.width / 2, y: zone.height / 2 };
        }

        const bouton = declencheur.getBoundingClientRect();

        return {
            x: limiter(bouton.left + bouton.width / 2 - zone.left, 0, zone.width),
            y: limiter(bouton.top + bouton.height / 2 - zone.top, 0, zone.height),
        };
    }

    function ouvrirContenu(contenu) {
        contenu.getAnimations().forEach(function (animation) {
            animation.cancel();
        });

        const depart = contenu.hidden ? 0 : contenu.offsetHeight;

        contenu.hidden = false;

        if (mouvementReduit.matches) {
            return;
        }

        const arrivee = contenu.scrollHeight;

        contenu.animate(
            [{ height: depart + 'px' }, { height: arrivee + 'px' }],
            { duration: DUREE_ACCORDEON, easing: 'cubic-bezier(0.2, 0.75, 0.2, 1)' }
        );
    }

    function fermerContenu(contenu) {
        contenu.getAnimations().forEach(function (animation) {
            animation.cancel();
        });

        if (contenu.hidden) {
            return;
        }

        if (mouvementReduit.matches) {
            contenu.hidden = true;
            return;
        }

        const animation = contenu.animate(
            [{ height: contenu.offsetHeight + 'px' }, { height: '0px' }],
            { duration: DUREE_ACCORDEON, easing: 'cubic-bezier(0.2, 0.75, 0.2, 1)' }
        );

        animation.finished.then(function () {
            const option = contenu.closest('[data-skill-option]');

            if (option && !option.classList.contains('is-active')) {
                contenu.hidden = true;
            }
        }).catch(function () {
            // Animation interrompue par une nouvelle sélection : rien à faire.
        });
    }

    function masquerScenesInactives() {
        scenes.forEach(function (carte, position) {
            if (position !== indexActuel) {
                carte.hidden = true;
                carte.classList.remove('is-active');
            }
        });
    }

    function afficherCompetence(index, declencheur) {
        const nouvelIndex = limiter(index, 0, options.length - 1);

        if (nouvelIndex === indexActuel) {
            return;
        }

        const origine = calculerOrigine(declencheur);
        const precedent = indexActuel;

        indexActuel = nouvelIndex;
        explorateurCompetences.dataset.active = String(indexActuel);

        options.forEach(function (option, position) {
            const estActive = position === indexActuel;
            const bouton = option.querySelector('button');
            const contenu = option.querySelector('.skill-option__content');

            option.classList.toggle('is-active', estActive);
            bouton?.setAttribute('aria-expanded', String(estActive));

            if (contenu && (estActive || position === precedent)) {
                if (estActive) {
                    ouvrirContenu(contenu);
                } else {
                    fermerContenu(contenu);
                }
            }
        });

        const nouvelle = scenes[indexActuel];

        scenes.forEach(function (carte, position) {
            carte.setAttribute('aria-hidden', String(position !== indexActuel));

            if (position !== indexActuel) {
                carte.classList.remove('is-active');
            }
        });

        // La nouvelle couleur passe au-dessus des précédentes, qui restent visibles dessous.
        couche += 1;
        nouvelle.hidden = false;
        nouvelle.style.zIndex = String(couche);
        preparerDessin(nouvelle);
        nouvelle.classList.remove('is-active');
        void nouvelle.offsetWidth;
        nouvelle.classList.add('is-active');

        if (mouvementReduit.matches || typeof nouvelle.animate !== 'function') {
            masquerScenesInactives();
            return;
        }

        const reveal = nouvelle.animate(
            [
                { clipPath: 'circle(0px at ' + origine.x + 'px ' + origine.y + 'px)' },
                { clipPath: 'circle(150% at ' + origine.x + 'px ' + origine.y + 'px)' },
            ],
            { duration: DUREE_REVEAL, easing: 'cubic-bezier(0.65, 0, 0.2, 1)' }
        );

        dernierReveal = reveal;

        reveal.finished.then(function () {
            if (dernierReveal === reveal) {
                masquerScenesInactives();
            }
        }).catch(function () {
            // Animation annulée : la sélection suivante s'occupe du nettoyage.
        });
    }

    scenes.forEach(decouperTitre);
    preparerDessin(scenes[indexActuel]);
    explorateurCompetences.dataset.active = String(indexActuel);

    options.forEach(function (option, index) {
        const bouton = option.querySelector('button');
        let minuterie = null;

        bouton?.addEventListener('click', function () {
            clearTimeout(minuterie);
            afficherCompetence(index, bouton);
        });

        // Au survol : petit délai pour ne pas déclencher les cercles en traversant la liste.
        option.addEventListener('pointerenter', function (event) {
            if (event.pointerType === 'touch') {
                return;
            }

            clearTimeout(minuterie);
            minuterie = setTimeout(function () {
                afficherCompetence(index, bouton);
            }, DELAI_SURVOL);
        });

        option.addEventListener('pointerleave', function () {
            clearTimeout(minuterie);
        });
    });
}

const vitrineOutils = document.querySelector('[data-tech-showcase]');

if (vitrineOutils) {
    const groupes = Array.from(vitrineOutils.querySelectorAll('[data-tech-group]'));
    const liens = Array.from(vitrineOutils.querySelectorAll('[data-tech-link]'));
    const reduit = window.matchMedia('(prefers-reduced-motion: reduce)');

    // Une famille devient « courante » quand son haut passe sous cette ligne (en px depuis le haut de l'écran).
    const LIGNE_REPERE = 160;

    let verrou = false;
    let minuterieVerrou = null;
    let attenteImage = false;

    function marquerFamille(index) {
        liens.forEach(function (lien, position) {
            lien.classList.toggle('is-current', position === index);

            if (position === index) {
                lien.setAttribute('aria-current', 'true');
            } else {
                lien.removeAttribute('aria-current');
            }
        });
    }

    function familleVisible() {
        let index = 0;

        groupes.forEach(function (groupe, position) {
            if (groupe.getBoundingClientRect().top <= LIGNE_REPERE) {
                index = position;
            }
        });

        return index;
    }

    function relâcherVerrou() {
        clearTimeout(minuterieVerrou);
        minuterieVerrou = setTimeout(function () {
            verrou = false;
            marquerFamille(familleVisible());
        }, 160);
    }

    function auDefilement() {
        // Pendant un défilement déclenché par un clic, on ne touche pas à l'index :
        // sinon il saute d'une famille à l'autre en traversant la page.
        if (verrou) {
            relâcherVerrou();
            return;
        }

        if (attenteImage) {
            return;
        }

        attenteImage = true;
        window.requestAnimationFrame(function () {
            attenteImage = false;
            marquerFamille(familleVisible());
        });
    }

    liens.forEach(function (lien, index) {
        lien.addEventListener('click', function (event) {
            const cible = groupes[index];

            if (!cible) {
                return;
            }

            event.preventDefault();
            marquerFamille(index);
            verrou = true;
            relâcherVerrou();

            cible.scrollIntoView({
                behavior: reduit.matches ? 'auto' : 'smooth',
                block: 'start',
            });

            if (cible.id) {
                history.replaceState(null, '', '#' + cible.id);
            }
        });
    });

    window.addEventListener('scroll', auDefilement, { passive: true });
    window.addEventListener('resize', auDefilement);
    marquerFamille(familleVisible());

    // Apparition : les familles et leurs cartes arrivent une fois en vue.
    if ('IntersectionObserver' in window && !reduit.matches) {
        const apparition = new IntersectionObserver(function (entrees, observateur) {
            entrees.forEach(function (entree) {
                if (entree.isIntersecting) {
                    entree.target.classList.add('is-visible');
                    observateur.unobserve(entree.target);
                }
            });
        }, { threshold: 0.25 });

        vitrineOutils.classList.add('is-armed');
        groupes.forEach(function (groupe) {
            apparition.observe(groupe);
        });
    }

    /* Carrousel infini : on duplique les cartes jusqu'à remplir la largeur, puis on les fait défiler en boucle. */
    const carrousels = Array.from(vitrineOutils.querySelectorAll('[data-tech-carousel]'));
    const VITESSE = 38; // pixels par seconde

    function monterCarrousel(carrousel) {
        const piste = carrousel.querySelector('.technology-list');
        const originaux = Array.from(piste.querySelectorAll('.technology-card:not([data-clone])'));

        function construire() {
            piste.querySelectorAll('[data-clone]').forEach(function (clone) {
                clone.remove();
            });
            carrousel.classList.remove('is-ready');

            if (reduit.matches || originaux.length === 0) {
                return;
            }

            carrousel.classList.add('is-ready');

            const decalage = piste.scrollWidth;
            const largeur = carrousel.clientWidth;

            if (!decalage || !largeur) {
                return;
            }

            const pas = originaux[originaux.length - 1].offsetLeft + originaux[originaux.length - 1].offsetWidth
                - originaux[0].offsetLeft;
            const gap = parseFloat(getComputedStyle(piste).columnGap) || 0;
            const longueurSerie = pas + gap;
            const copies = Math.max(1, Math.ceil(largeur / longueurSerie));

            for (let c = 0; c < copies; c += 1) {
                originaux.forEach(function (carte) {
                    const clone = carte.cloneNode(true);

                    clone.setAttribute('data-clone', 'true');
                    clone.setAttribute('aria-hidden', 'true');
                    piste.append(clone);
                });
            }

            piste.style.setProperty('--shift', longueurSerie + 'px');
            piste.style.setProperty('--dur', (longueurSerie / VITESSE).toFixed(2) + 's');
            piste.style.setProperty('--dir', carrousel.dataset.direction === 'reverse' ? 'reverse' : 'normal');
        }

        construire();

        let minuterie = null;
        let largeurPrecedente = carrousel.clientWidth;

        window.addEventListener('resize', function () {
            clearTimeout(minuterie);
            minuterie = setTimeout(function () {
                if (carrousel.clientWidth !== largeurPrecedente) {
                    largeurPrecedente = carrousel.clientWidth;
                    construire();
                }
            }, 200);
        });
    }

    carrousels.forEach(monterCarrousel);
}