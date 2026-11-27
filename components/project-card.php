<?php
/** @var array{
 *     titre: string,
 *     nom_court: string,
 *     type: string,
 *     description: string,
 *     technologies: string[],
 *     couleur: string,
 *     vedette?: bool,
 *     points?: string[],
 *     annee?: string,
 *     image?: string
 * } $projet
 */

if (!function_exists('echapperProjet')) {
    function echapperProjet($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

$couleursValides = ['red', 'blue', 'yellow', 'green'];
$couleurDemandee = $projet['couleur'] ?? '';
$couleur = in_array($couleurDemandee, $couleursValides, true) ? $couleurDemandee : 'red';

$position = (int) ($index ?? 0);
$numero = str_pad((string) ($position + 1), 2, '0', STR_PAD_LEFT);
$modalId = 'modal-projet-' . $numero;

$estVedette = !empty($projet['vedette']);
$image = $projet['image'] ?? '';
$points = $projet['points'] ?? [];
$technologies = $projet['technologies'] ?? [];
$annee = $projet['annee'] ?? '';
?>

<article class="project-card" aria-labelledby="projet-<?= $numero ?>">
    <div class="project-card__visual project-card__visual--<?= $couleur ?>">
        <span class="project-card__index"><?= $numero ?></span>

        <div class="project-window<?= $image !== '' ? ' project-window--image' : '' ?>">
            <div class="project-window__bar" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <?php if ($image !== ''): ?>
                <img
                    class="project-window__image"
                    src="<?= echapperProjet(($cheminRacine ?? '') . $image) ?>"
                    alt="Capture d’écran du projet <?= echapperProjet($projet['titre']) ?>"
                    loading="lazy"
                >
            <?php else: ?>
                <div class="project-window__body" aria-hidden="true">
                    <strong><?= echapperProjet($projet['nom_court']) ?></strong>
                    <i></i>
                    <i></i>
                    <i></i>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="project-card__body">
        <div class="project-card__meta">
            <p class="project-card__type"><?= echapperProjet($projet['type']) ?></p>

            <div class="project-card__aside">
                <?php if ($estVedette): ?>
                    <span class="project-card__badge">Projet phare</span>
                <?php endif; ?>

                <?php if ($annee !== ''): ?>
                    <span class="project-card__year"><?= echapperProjet($annee) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <h3 id="projet-<?= $numero ?>"><?= echapperProjet($projet['titre']) ?></h3>
        <p class="project-card__description"><?= echapperProjet($projet['description']) ?></p>

        <?php if ($technologies): ?>
            <div class="tag-list">
                <?php foreach ($technologies as $technologie): ?>
                    <span><?= echapperProjet($technologie) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <button class="project-card__details" type="button" data-dialog-open="<?= $modalId ?>">
            Voir les détails
        </button>
    </div>
</article>

<dialog class="project-modal" id="<?= $modalId ?>" aria-labelledby="titre-<?= $modalId ?>">
    <div class="project-modal__content">
        <form method="dialog" class="project-modal__close-form">
            <button class="project-modal__close" type="submit" aria-label="Fermer la fenêtre">×</button>
        </form>

        <p class="project-modal__type"><?= echapperProjet($projet['type']) ?></p>
        <h2 id="titre-<?= $modalId ?>"><?= echapperProjet($projet['titre']) ?></h2>
        <p class="project-modal__description"><?= echapperProjet($projet['description']) ?></p>

        <?php if ($points): ?>
            <div class="project-modal__section">
                <h3>Ce que j’ai réalisé</h3>
                <ul>
                    <?php foreach ($points as $point): ?>
                        <li><?= echapperProjet($point) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($technologies): ?>
            <div class="project-modal__section">
                <h3>Technologies utilisées</h3>
                <div class="tag-list">
                    <?php foreach ($technologies as $technologie): ?>
                        <span><?= echapperProjet($technologie) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</dialog>
