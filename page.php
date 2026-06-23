<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$siteContent = require __DIR__ . '/site_content.php';
$slug = (string) ($_GET['slug'] ?? '');
$groupSlug = null;
$page = null;

if (isset($siteContent[$slug])) {
    $groupSlug = $slug;
    $page = [
        'label' => $siteContent[$slug]['label'],
        'paragraphs' => [$siteContent[$slug]['intro']],
        'children' => $siteContent[$slug]['children'],
    ];
} else {
    foreach ($siteContent as $candidateGroupSlug => $group) {
        if (isset($group['children'][$slug])) {
            $groupSlug = $candidateGroupSlug;
            $page = $group['children'][$slug];
            break;
        }
    }
}

if ($page === null) {
    http_response_code(404);
    $page = [
        'label' => 'Page introuvable',
        'paragraphs' => ['La page demandée n’existe pas ou a été déplacée.'],
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title><?= e($page['label']) ?> — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>

            <main class="content-page information-page">
                <?php if ($groupSlug !== null && $groupSlug !== $slug): ?>
                    <nav class="breadcrumb" aria-label="Fil d’Ariane">
                        <a href="index.php">Accueil</a>
                        <span aria-hidden="true">›</span>
                        <a href="page.php?slug=<?= e($groupSlug) ?>"><?= e($siteContent[$groupSlug]['label']) ?></a>
                        <span aria-hidden="true">›</span>
                        <span aria-current="page"><?= e($page['label']) ?></span>
                    </nav>
                <?php endif; ?>

                <h1><?= e($page['label']) ?></h1>

                <?php foreach ($page['paragraphs'] ?? [] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>

                <?php if (isset($page['items'])): ?>
                    <ul class="information-list">
                        <?php foreach ($page['items'] as $item): ?>
                            <li><?= e($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if (isset($page['children'])): ?>
                    <div class="section-cards">
                        <?php foreach ($page['children'] as $childSlug => $child): ?>
                            <a href="page.php?slug=<?= e($childSlug) ?>" class="section-card">
                                <strong><?= e($child['label']) ?></strong>
                                <span><?= e($child['paragraphs'][0] ?? 'En savoir plus') ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="information-actions">
                    <?php if (!empty($page['registration'])): ?>
                        <a href="connexion.php" class="button-link">Commencer l’inscription</a>
                    <?php endif; ?>
                    <a href="contact.php" class="button-link button-link-secondary">Contacter l’établissement</a>
                </div>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
