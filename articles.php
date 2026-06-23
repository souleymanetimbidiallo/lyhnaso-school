<?php
require_once __DIR__ . '/auth.php';

$newsItems = [
    [
        'title' => 'Lyhnaso au concours national d’épellation',
        'category' => 'Événement',
        'date' => '2016',
        'datetime' => '2016',
        'summary' => 'Retour sur la participation des élèves de Lyhnaso au CNE et sur le parcours des finalistes de l’édition 2016.',
        'image' => 'images/cne/03.jpg',
        'alt' => 'Élèves participant au concours national d’épellation',
        'href' => 'cne.php',
    ],
    [
        'title' => 'C.C.S.L. : une année en images',
        'category' => 'Vie scolaire',
        'date' => 'Année scolaire 2013–2014',
        'datetime' => '2013',
        'summary' => 'Découvrez une sélection de moments de la vie scolaire conservés dans les archives photographiques de l’établissement.',
        'image' => 'images/ccsl/1.jpg',
        'alt' => 'Activité scolaire à Lyhnaso',
        'href' => 'images.php',
    ],
    [
        'title' => 'Les premiers élèves accueillis à Lyhnaso',
        'category' => 'Histoire',
        'date' => 'Octobre 2003',
        'datetime' => '2003-10',
        'summary' => 'Quelques mois après sa création, le groupe scolaire ouvre ses portes et accueille sa première promotion d’élèves.',
        'image' => 'images/ecole/1.jpg',
        'alt' => 'Bâtiment du groupe scolaire Lyhnaso',
        'href' => 'page.php?slug=histoire',
    ],
    [
        'title' => 'Création du groupe scolaire Lyhnaso',
        'category' => 'Établissement',
        'date' => '2002',
        'datetime' => '2002',
        'summary' => 'Le groupe scolaire Hadja Nankolan Souare est créé avec l’ambition d’accompagner les élèves de la maternelle au lycée.',
        'image' => 'images/ecole/2.jpg',
        'alt' => 'Entrée du groupe scolaire Lyhnaso',
        'href' => 'page.php?slug=presentation',
    ],
];
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Actualités — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>

            <main class="content-page news-page">
                <header class="page-heading">
                    <p class="page-eyebrow">La vie de l’établissement</p>
                    <h1>Actualités</h1>
                    <p>Événements, archives et temps forts qui racontent l’histoire de Lyhnaso.</p>
                </header>

                <section class="news-grid" aria-label="Liste des actualités">
                    <?php foreach ($newsItems as $index => $news): ?>
                        <article class="news-card <?= $index === 0 ? 'news-card-featured' : '' ?>">
                            <a href="<?= e($news['href']) ?>" class="news-card-media" tabindex="-1" aria-hidden="true">
                                <img src="<?= e($news['image']) ?>" alt="<?= e($news['alt']) ?>" <?= $index === 0 ? '' : 'loading="lazy"' ?>/>
                            </a>
                            <div class="news-card-content">
                                <div class="news-card-meta">
                                    <span class="news-category"><?= e($news['category']) ?></span>
                                    <time datetime="<?= e($news['datetime']) ?>"><?= e($news['date']) ?></time>
                                </div>
                                <h2><a href="<?= e($news['href']) ?>"><?= e($news['title']) ?></a></h2>
                                <p><?= e($news['summary']) ?></p>
                                <a href="<?= e($news['href']) ?>" class="news-read-more">Lire la suite<span class="sr-only"> : <?= e($news['title']) ?></span></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </section>
            </main>

            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
