<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Galerie — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>
            <main class="content-page gallery-page">
                <h1>Galerie d’images</h1>

                <?php
                $galleries = [
                    ['title' => 'L’établissement', 'directory' => 'ecole', 'count' => 8],
                    ['title' => 'La direction', 'directory' => 'direction', 'count' => 4],
                    ['title' => 'C.C.S.L. 2013–2014', 'directory' => 'ccsl', 'count' => 8],
                ];
                ?>
                <?php foreach ($galleries as $gallery): ?>
                    <section class="gallery-section">
                        <h2><?= e($gallery['title']) ?></h2>
                        <div class="gallery-grid">
                            <?php for ($i = 1; $i <= $gallery['count']; $i++): ?>
                                <img
                                    src="images/<?= e($gallery['directory']) ?>/<?= $i ?>.jpg"
                                    alt="<?= e($gallery['title']) ?> — photo <?= $i ?>"
                                    loading="lazy"
                                />
                            <?php endfor; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
