<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$errors = [];
$values = [
    'nom' => '',
    'prenom' => '',
    'sexe' => '',
    'date_naissance' => '',
    'pays' => 'guinee',
    'phone' => '',
    'email' => '',
    'poste' => '',
    'precisions' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    $csrfToken = (string) ($_POST['csrf_token'] ?? '');
    if (!csrf_token_is_valid($csrfToken)) {
        $errors[] = 'Le formulaire a expiré. Veuillez réessayer.';
    }

    if ($values['nom'] === '' || mb_strlen($values['nom']) > 255) {
        $errors[] = 'Le nom est obligatoire et doit contenir au maximum 255 caractères.';
    }

    if ($values['prenom'] === '' || mb_strlen($values['prenom']) > 255) {
        $errors[] = 'Le prénom est obligatoire et doit contenir au maximum 255 caractères.';
    }

    if (!in_array($values['sexe'], ['homme', 'femme'], true)) {
        $errors[] = 'Veuillez sélectionner un sexe.';
    }

    $birthDate = DateTimeImmutable::createFromFormat('!Y-m-d', $values['date_naissance']);
    $minimumDate = new DateTimeImmutable('1900-01-01');
    $today = new DateTimeImmutable('today');
    if (
        $birthDate === false
        || $birthDate->format('Y-m-d') !== $values['date_naissance']
        || $birthDate < $minimumDate
        || $birthDate > $today
    ) {
        $errors[] = 'La date de naissance est invalide.';
    }

    $allowedCountries = [
        'guinee', 'cote_d_ivoire', 'mali', 'senegal', 'canada',
        'etats-unis', 'chine', 'japon', 'france', 'angleterre',
    ];
    if (!in_array($values['pays'], $allowedCountries, true)) {
        $errors[] = 'Le pays sélectionné est invalide.';
    }

    if (!preg_match('/^[0-9+(). -]{6,30}$/', $values['phone'])) {
        $errors[] = 'Le numéro de téléphone est invalide.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L’adresse e-mail est invalide.';
    }

    $password = (string) ($_POST['mdp'] ?? '');
    if (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    $allowedProfessions = ['eleve', 'professeur', 'direction', 'autre'];
    if (!in_array($values['poste'], $allowedProfessions, true)) {
        $errors[] = 'Veuillez sélectionner un poste.';
    }

    if (mb_strlen($values['precisions']) > 2000) {
        $errors[] = 'La description doit contenir au maximum 2 000 caractères.';
    }

    if ($errors === []) {
        try {
            $bdd = require __DIR__ . '/config.php';
            $query = $bdd->prepare(
                'INSERT INTO membres
                (nom_membre, prenom_membre, date_naissance, pays, sexe, profession,
                 telephone, email, mot_passe, avatar, description)
                VALUES
                (:nom, :prenom, :date_naissance, :pays, :sexe, :profession,
                 :telephone, :email, :mot_passe, NULL, :description)'
            );
            $query->execute([
                'nom' => $values['nom'],
                'prenom' => $values['prenom'],
                'date_naissance' => $values['date_naissance'],
                'pays' => $values['pays'],
                'sexe' => $values['sexe'],
                'profession' => $values['poste'],
                'telephone' => $values['phone'],
                'email' => $values['email'],
                'mot_passe' => password_hash($password, PASSWORD_DEFAULT),
                'description' => $values['precisions'] !== '' ? $values['precisions'] : null,
            ]);

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: login.php?inscription=succes', true, 303);
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'L’inscription est temporairement indisponible.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Inscription</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>

    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>
            <main class="content-page auth-page">
                <?php if ($errors !== []): ?>
                    <div role="alert">
                        <p>Le formulaire contient des erreurs :</p>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="connexion.php" class="standard-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>
                    <fieldset>
                        <legend>INSCRIPTION</legend>
                        <img src="images/user.jpg" alt="Inscription"/><br/>

                        <label for="nom">Nom</label>
                        <input type="text" name="nom" id="nom" maxlength="255" value="<?= e($values['nom']) ?>" required/><br/><br/>

                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" id="prenom" maxlength="255" value="<?= e($values['prenom']) ?>" required/><br/><br/>

                        <span class="field-label">Sexe</span>
                        <input type="radio" name="sexe" id="sexe_homme" value="homme" <?= $values['sexe'] === 'homme' ? 'checked' : '' ?> required/>
                        <label for="sexe_homme">Homme</label>
                        <input type="radio" name="sexe" id="sexe_femme" value="femme" <?= $values['sexe'] === 'femme' ? 'checked' : '' ?>/>
                        <label for="sexe_femme">Femme</label><br/><br/>

                        <label for="date_naissance">Date de naissance</label>
                        <input type="date" name="date_naissance" id="date_naissance" min="1900-01-01" max="<?= date('Y-m-d') ?>" value="<?= e($values['date_naissance']) ?>" required/><br/><br/>

                        <label for="pays">Pays</label>
                        <select name="pays" id="pays" required>
                            <?php
                            $countries = [
                                'guinee' => 'Guinée',
                                'cote_d_ivoire' => 'Côte d’Ivoire',
                                'mali' => 'Mali',
                                'senegal' => 'Sénégal',
                                'canada' => 'Canada',
                                'etats-unis' => 'États-Unis',
                                'chine' => 'Chine',
                                'japon' => 'Japon',
                                'france' => 'France',
                                'angleterre' => 'Angleterre',
                            ];
                            ?>
                            <?php foreach ($countries as $countryValue => $countryLabel): ?>
                                <option value="<?= e($countryValue) ?>" <?= $values['pays'] === $countryValue ? 'selected' : '' ?>><?= e($countryLabel) ?></option>
                            <?php endforeach; ?>
                        </select><br/><br/>

                        <label for="phone">Téléphone</label>
                        <input type="tel" name="phone" id="phone" maxlength="30" value="<?= e($values['phone']) ?>" required/><br/><br/>

                        <label for="email">E-mail</label>
                        <input type="email" name="email" id="email" maxlength="255" autocomplete="email" value="<?= e($values['email']) ?>" required/><br/><br/>

                        <label for="mdp">Mot de passe</label>
                        <input type="password" name="mdp" id="mdp" minlength="8" autocomplete="new-password" required/><br/><br/>

                        <span class="field-label">Poste</span>
                        <?php foreach (['eleve' => 'Élève', 'professeur' => 'Professeur', 'direction' => 'Direction', 'autre' => 'Autre'] as $posteValue => $posteLabel): ?>
                            <input type="radio" name="poste" id="poste_<?= e($posteValue) ?>" value="<?= e($posteValue) ?>" <?= $values['poste'] === $posteValue ? 'checked' : '' ?> required/>
                            <label for="poste_<?= e($posteValue) ?>"><?= e($posteLabel) ?></label>
                        <?php endforeach; ?>

                        <p>
                            <label for="precisions">Description</label><br/>
                            <textarea name="precisions" id="precisions" cols="40" rows="4" maxlength="2000"><?= e($values['precisions']) ?></textarea>
                        </p>
                    </fieldset>
                    <input type="submit" value="S’inscrire"/>
                    <input type="reset" value="Effacer le formulaire"/>
                </form>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
