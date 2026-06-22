<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="fr">
    <head> 
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Administration — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>

    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>
            <main class="content-page">
                <h1>L'Administration de l'école</h1>
                <div class="table-scroll" tabindex="0" aria-label="Liste de l’administration">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th scope="col">N°</th>
                                <th scope="col">Prénom</th>
                                <th scope="col">Nom</th>
                                <th scope="col">Fonction</th>
                            </tr>
                        </thead>
                        <tbody>
                <?php
                    try {
                        $bdd = require __DIR__ . '/config.php';
                        $req = $bdd->query(
                            'SELECT id, prenom, nom, role FROM administration_ecole ORDER BY id'
                        );
                    } catch (Throwable $e) {
                        error_log($e->getMessage());
                        $req = null;
                    }

                    if ($req === null) {
                ?>
                        <tr>
                            <td colspan="4">Les données sont temporairement indisponibles.</td>
                        </tr>
                <?php
                    } else {
                        while ($donnees = $req->fetch()) {
                ?>
                        <tr> 
                            <td><?= (int) $donnees['id'] ?></td>
                            <td><?= htmlspecialchars($donnees['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($donnees['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($donnees['role'], ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                <?php
                        }
                        $req->closeCursor();
                    }
                ?>
                        </tbody>
                    </table>
                </div>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
