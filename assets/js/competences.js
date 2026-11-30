const explorateurCompetences = document.querySelector('[data-skill-explorer]');

if (explorateurCompetences) {
    const options = Array.from(explorateurCompetences.querySelectorAll('[data-skill-option]'));
    const scenes = Array.from(explorateurCompetences.querySelectorAll('[data-skill-scene]'));

    function afficherCompetence(index) {
        options.forEach(function (option, position) {
            const estActive = position === index;
            const bouton = option.querySelector('button');
            const contenu = option.querySelector('.skill-option__content');

            option.classList.toggle('is-active', estActive);
            bouton?.setAttribute('aria-expanded', String(estActive));

            if (contenu) {
                contenu.hidden = !estActive;
            }
        });

        scenes.forEach(function (scene, position) {
            const estActive = position === index;
            scene.hidden = !estActive;
            scene.classList.toggle('is-active', estActive);
        });
    }

    options.forEach(function (option, index) {
        const bouton = option.querySelector('button');

        bouton?.addEventListener('click', function () {
            afficherCompetence(index);
        });

        option.addEventListener('pointerenter', function (event) {
            if (event.pointerType !== 'touch') {
                afficherCompetence(index);
            }
        });
    });
}
