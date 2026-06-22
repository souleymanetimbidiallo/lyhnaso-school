<?php require_once __DIR__ . '/auth.php'; ?>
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
            <main class="content-page">
                <h1>Actualités</h1>
                <ul class="article-list">
                    <li><a href="listes.php">Administration de l’école</a></li>
                    <li><a href="cne.php">Concours national d’épellation</a></li>
                    <li><a href="bulletin.php">Bulletin de notes individuelles</a></li>
                </ul>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
