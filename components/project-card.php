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
 *     image?: string,
 *     image_style?: string,
 *     screens_layout?: string,
 *     screens?: array<int, array{src: string, alt: string, portrait?: bool}>,
 *     screen_groups?: array<int, array{title: string, screens: array<int, array{src: string, alt: string, type?: string}>}>
 * } $projet
 */

if (!function_exists('echapperProjet')) {
    function echapperProjet($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

$couleursValides = ['red', 'blue', 'sky', 'yellow', 'green', 'orange', 'mono'];
$couleurDemandee = $projet['couleur'] ?? '';
$couleur = in_array($couleurDemandee, $couleursValides, true) ? $couleurDemandee : 'red';

$position = (int) ($index ?? 0);
$numero = str_pad((string) ($position + 1), 2, '0', STR_PAD_LEFT);
$modalId = 'modal-projet-' . $numero;

$estVedette = !empty($projet['vedette']);
$image = $projet['image'] ?? '';
$imageStyle = $projet['image_style'] ?? 'screen';
$points = $projet['points'] ?? [];
$technologies = $projet['technologies'] ?? [];
$annee = $projet['annee'] ?? '';
$screens = $projet['screens'] ?? [];
$screensLayout = $projet['screens_layout'] ?? '';
$screenGroups = $projet['screen_groups'] ?? [];
$coverScreen = null;

foreach ($screens as $screen) {
    if (($screen['type'] ?? '') !== 'pdf') {
        $coverScreen = $screen;
        break;
    }
}

if ($coverScreen === null) {
    foreach ($screenGroups as $group) {
        foreach ($group['screens'] ?? [] as $screen) {
            if (($screen['type'] ?? '') !== 'pdf') {
                $coverScreen = $screen;
                break 2;
            }
        }
    }
}
?>

<article
    class="project-card<?= $position === 0 ? ' is-active' : '' ?>"
    aria-labelledby="projet-<?= $numero ?>"
    aria-expanded="<?= $position === 0 ? 'true' : 'false' ?>"
    data-project-panel
    tabindex="0"
    style="--i: <?= $position ?>"
>
    <div class="project-card__visual project-card__visual--<?= $couleur ?>">
        <?php if ($coverScreen !== null): ?>
            <img
                class="project-card__cover"
                src="<?= echapperProjet(($cheminRacine ?? '') . $coverScreen['src']) ?>"
                alt=""
                loading="<?= $position === 0 ? 'eager' : 'lazy' ?>"
                decoding="async"
                fetchpriority="<?= $position === 0 ? 'high' : 'low' ?>"
            >
        <?php endif; ?>

        <div class="project-card__shade" aria-hidden="true"></div>

        <?php if ($imageStyle === 'x-clone'): ?>
            <div class="project-x-clone" role="img" aria-label="Logo X Clone">
                <svg viewBox="0 0 512 512" aria-hidden="true" focusable="false">
                    <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8l164.9-188.5L26.8 48H172.4l100.5 132.9L389.2 48zm-24.8 373.8h39.1L150.7 88h-42l255.7 333.8z"/>
                </svg>
                <strong>Clone</strong>
            </div>
        <?php elseif ($image !== '' && in_array($imageStyle, ['logo', 'logo-dark', 'logo-dark-crop'], true)): ?>
            <div class="project-logo<?= str_starts_with($imageStyle, 'logo-dark') ? ' project-logo--dark' : '' ?><?= $imageStyle === 'logo-dark-crop' ? ' project-logo--cropped' : '' ?>">
                <img
                    src="<?= echapperProjet(($cheminRacine ?? '') . $image) ?>"
                    alt="Logo du projet <?= echapperProjet($projet['nom_court']) ?>"
                    loading="lazy"
                    decoding="async"
                    fetchpriority="low"
                >
            </div>
        <?php else: ?>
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
                        decoding="async"
                        fetchpriority="low"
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
        <?php endif; ?>

        <div class="project-card__compact-title" aria-hidden="true">
            <span><?= $numero ?></span>
            <strong><?= echapperProjet($projet['nom_court']) ?></strong>
        </div>
    </div>

    <div class="project-card__body">
        <div class="project-card__meta">
            <p class="project-card__type"><?= echapperProjet($projet['type']) ?></p>

            <div class="project-card__aside">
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

        <?php if ($screens): ?>
            <div class="project-modal__section project-modal__section--screens">
                <h3>Aperçus du projet</h3>

                <div class="project-modal__screens<?= $screensLayout === 'side-by-side' ? ' project-modal__screens--side-by-side' : '' ?>">
                    <?php foreach ($screens as $screen): ?>
                        <?php $screenPath = ($cheminRacine ?? '') . $screen['src']; ?>
                        <figure<?= !empty($screen['portrait']) ? ' class="project-modal__screen--portrait"' : '' ?>>
                            <button
                                class="project-screen__zoom"
                                type="button"
                                data-lightbox-image
                                data-image-src="<?= echapperProjet($screenPath) ?>"
                                data-image-alt="<?= echapperProjet($screen['alt']) ?>"
                                aria-label="Agrandir : <?= echapperProjet($screen['alt']) ?>"
                            >
                                <img
                                    src="<?= echapperProjet($screenPath) ?>"
                                    alt="<?= echapperProjet($screen['alt']) ?>"
                                    loading="lazy"
                                    decoding="async"
                                    fetchpriority="low"
                                >
                            </button>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($screenGroups): ?>
            <div class="project-modal__section project-modal__section--screens">
                <h3>Aperçus du projet</h3>

                <div class="project-modal__screen-groups">
                    <?php foreach ($screenGroups as $group): ?>
                        <section class="project-screen-carousel" data-screen-carousel>
                            <h4><?= echapperProjet($group['title']) ?></h4>

                            <div class="project-screen-carousel__slides">
                                <?php foreach ($group['screens'] as $screenIndex => $screen): ?>
                                    <?php
                                    $screenPath = ($cheminRacine ?? '') . $screen['src'];
                                    $isPdf = ($screen['type'] ?? '') === 'pdf';
                                    ?>
                                    <figure data-screen-slide<?= $screenIndex === 0 ? '' : ' hidden' ?>>
                                        <?php if ($isPdf): ?>
                                            <object
                                                class="project-screen-carousel__pdf"
                                                data="<?= echapperProjet($screenPath) ?>#page=1&view=FitH"
                                                type="application/pdf"
                                                aria-label="<?= echapperProjet($screen['alt']) ?>"
                                            >
                                                <a href="<?= echapperProjet($screenPath) ?>" target="_blank" rel="noopener">
                                                    Ouvrir le PDF
                                                </a>
                                            </object>
                                            <a class="project-screen-carousel__pdf-link" href="<?= echapperProjet($screenPath) ?>" target="_blank" rel="noopener">
                                                Agrandir le PDF
                                            </a>
                                        <?php else: ?>
                                            <button
                                                class="project-screen__zoom"
                                                type="button"
                                                data-lightbox-image
                                                data-image-src="<?= echapperProjet($screenPath) ?>"
                                                data-image-alt="<?= echapperProjet($screen['alt']) ?>"
                                                aria-label="Agrandir : <?= echapperProjet($screen['alt']) ?>"
                                            >
                                                <img
                                                    src="<?= echapperProjet($screenPath) ?>"
                                                    alt="<?= echapperProjet($screen['alt']) ?>"
                                                    loading="lazy"
                                                    decoding="async"
                                                    fetchpriority="low"
                                                >
                                            </button>
                                        <?php endif; ?>
                                    </figure>
                                <?php endforeach; ?>

                                <?php if (count($group['screens']) > 1): ?>
                                    <button
                                        class="project-screen-carousel__arrow project-screen-carousel__arrow--previous"
                                        type="button"
                                        data-screen-previous
                                        aria-label="Afficher l’aperçu précédent"
                                    >
                                        <span aria-hidden="true">‹</span>
                                    </button>
                                    <button
                                        class="project-screen-carousel__arrow project-screen-carousel__arrow--next"
                                        type="button"
                                        data-screen-next
                                        aria-label="Afficher l’aperçu suivant"
                                    >
                                        <span aria-hidden="true">›</span>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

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
