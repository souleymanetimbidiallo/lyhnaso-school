<?php
require_once __DIR__ . '/auth.php';

$newsItems = require __DIR__ . '/news_data.php';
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
