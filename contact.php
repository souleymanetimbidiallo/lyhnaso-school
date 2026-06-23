<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

$errors = [];
$values = [
    'nom' => '',
    'email' => '',
    'sujet' => '',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if (!csrf_token_is_valid((string) ($_POST['csrf_token'] ?? ''))) {
        $errors[] = 'Le formulaire a expiré. Veuillez réessayer.';
    }

    if ($values['nom'] === '' || mb_strlen($values['nom']) > 255) {
        $errors[] = 'Le nom est obligatoire et doit contenir au maximum 255 caractères.';
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L’adresse e-mail est invalide.';
    }

    if ($values['sujet'] === '' || mb_strlen($values['sujet']) > 255) {
        $errors[] = 'Le sujet est obligatoire et doit contenir au maximum 255 caractères.';
    }

    if (
        mb_strlen($values['message']) < 10
        || mb_strlen($values['message']) > 5000
    ) {
        $errors[] = 'Le message doit contenir entre 10 et 5 000 caractères.';
    }

    if ($errors === []) {
        try {
            $bdd = require __DIR__ . '/config.php';
            $query = $bdd->prepare(
                'INSERT INTO messages_contact (nom, email, sujet, message)
                 VALUES (:nom, :email, :sujet, :message)'
            );
            $query->execute($values);

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            header('Location: contact.php?envoi=succes', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Votre message ne peut pas être envoyé pour le moment.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Contact</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?><br/>
            <?php include __DIR__ . '/menus.php'; ?>

            <main class="contact-page">
                <h1>Contactez-nous</h1>
                <p>Utilisez ce formulaire pour transmettre votre demande à l’établissement.</p>

                <?php if (($_GET['envoi'] ?? '') === 'succes'): ?>
                    <p class="form-success" role="status">Votre message a bien été enregistré.</p>
                <?php endif; ?>

                <?php if ($errors !== []): ?>
                    <div class="form-errors" role="alert">
                        <p>Le formulaire contient des erreurs :</p>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="contact.php" class="standard-form contact-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>

                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" maxlength="255" autocomplete="name" value="<?= e($values['nom']) ?>" required/><br/><br/>

                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" maxlength="255" autocomplete="email" value="<?= e($values['email']) ?>" required/><br/><br/>

                    <label for="sujet">Sujet</label>
                    <input type="text" name="sujet" id="sujet" maxlength="255" value="<?= e($values['sujet']) ?>" required/><br/><br/>

                    <label for="message">Message</label>
                    <textarea name="message" id="message" rows="8" maxlength="5000" required><?= e($values['message']) ?></textarea><br/><br/>

                    <button type="submit">Envoyer le message</button>
                </form>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
