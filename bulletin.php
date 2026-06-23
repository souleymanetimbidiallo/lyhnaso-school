<?php
require_once __DIR__ . '/auth.php';

$subjects = [
    ['name' => 'Français', 'key' => 'francais', 'coefficient' => 2],
    ['name' => 'Mathématiques', 'key' => 'mathematiques', 'coefficient' => 4],
    ['name' => 'Physique', 'key' => 'physique', 'coefficient' => 3],
    ['name' => 'Chimie', 'key' => 'chimie', 'coefficient' => 3],
    ['name' => 'Histoire', 'key' => 'histoire', 'coefficient' => 1],
    ['name' => 'Géographie', 'key' => 'geographie', 'coefficient' => 1],
    ['name' => 'Biologie', 'key' => 'biologie', 'coefficient' => 1],
    ['name' => 'Anglais', 'key' => 'anglais', 'coefficient' => 1],
    ['name' => 'Économie', 'key' => 'economie', 'coefficient' => 1],
    ['name' => 'Philosophie', 'key' => 'philosophie', 'coefficient' => 1],
];
$coefficientTotal = array_sum(array_column($subjects, 'coefficient'));
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Bulletin de notes — Lyhnaso-School</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>
            <main class="content-page bulletin-page">
                <h1>Bulletin de notes individuelles</h1>
                <form method="post" class="bulletin-form">
                    <div class="bulletin-identity">
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" id="nom" required/>

                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" id="prenom" required/>

                        <label for="niveau">Niveau</label>
                        <select name="niveau" id="niveau" required>
                            <option value="maternelle">Maternelle</option>
                            <?php for ($level = 1; $level <= 12; $level++): ?>
                                <option value="<?= $level ?>"><?= $level ?>e année</option>
                            <?php endfor; ?>
                            <option value="terminale">Terminale</option>
                        </select>

                        <label for="option">Option</label>
                        <select name="option" id="option">
                            <option value="SS">Sciences sociales</option>
                            <option value="SM">Sciences mathématiques</option>
                            <option value="SE">Sciences expérimentales</option>
                        </select>
                    </div>

                    <div class="table-scroll" tabindex="0" aria-label="Tableau des notes, défilement horizontal possible">
                        <table class="data-table bulletin-table">
                            <thead>
                                <tr>
                                    <th scope="col">N°</th>
                                    <th scope="col">Matière</th>
                                    <th scope="col">Coeff.</th>
                                    <th scope="col">1er trimestre</th>
                                    <th scope="col">2e trimestre</th>
                                    <th scope="col">3e trimestre</th>
                                    <th scope="col">Moyenne</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjects as $index => $subject): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <th scope="row"><?= e($subject['name']) ?></th>
                                        <td><?= $subject['coefficient'] ?></td>
                                        <?php foreach (['t1', 't2', 't3'] as $term): ?>
                                            <td><input type="number" name="notes[<?= e($subject['key']) ?>][<?= $term ?>]" min="0" max="20" step="0.01" aria-label="<?= e($subject['name']) ?>, <?= $term ?>"/></td>
                                        <?php endforeach; ?>
                                        <td aria-label="Moyenne de <?= e($subject['name']) ?>"></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="2" scope="row">Total des coefficients</th>
                                    <td><?= $coefficientTotal ?></td>
                                    <td colspan="4"></td>
                                </tr>
                                <tr>
                                    <th colspan="3" scope="row">Moyenne générale</th>
                                    <td colspan="4"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="form-actions">
                        <button type="submit">Valider</button>
                        <button type="reset" class="button-secondary">Effacer</button>
                    </div>
                </form>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
