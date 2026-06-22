<?php

declare(strict_types=1);

require_once __DIR__ . '/auth.php';

if (current_user() !== null) {
    header('Location: index.php', true, 303);
    exit;
}

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['mdp'] ?? '');
    $attempts = array_filter(
        $_SESSION['login_attempts'] ?? [],
        static fn (int $timestamp): bool => $timestamp > time() - 900
    );
    $_SESSION['login_attempts'] = array_values($attempts);

    if (!csrf_token_is_valid((string) ($_POST['csrf_token'] ?? ''))) {
        $error = 'Le formulaire a expiré. Veuillez réessayer.';
    } elseif (count($attempts) >= 5) {
        $error = 'Trop de tentatives. Veuillez réessayer dans quelques minutes.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Adresse e-mail ou mot de passe incorrect.';
    } else {
        try {
            $bdd = require __DIR__ . '/config.php';
            $query = $bdd->prepare(
                'SELECT id_membre, nom_membre, prenom_membre, profession, mot_passe
                 FROM membres WHERE email = :email LIMIT 1'
            );
            $query->execute(['email' => $email]);
            $member = $query->fetch();

            if ($member === false || !password_verify($password, $member['mot_passe'])) {
                $_SESSION['login_attempts'][] = time();
                $error = 'Adresse e-mail ou mot de passe incorrect.';
            } else {
                if (password_needs_rehash($member['mot_passe'], PASSWORD_DEFAULT)) {
                    $update = $bdd->prepare(
                        'UPDATE membres SET mot_passe = :mot_passe WHERE id_membre = :id'
                    );
                    $update->execute([
                        'mot_passe' => password_hash($password, PASSWORD_DEFAULT),
                        'id' => $member['id_membre'],
                    ]);
                }

                session_regenerate_id(true);
                unset($_SESSION['login_attempts']);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $_SESSION['user'] = [
                    'id' => (int) $member['id_membre'],
                    'nom' => $member['nom_membre'],
                    'prenom' => $member['prenom_membre'],
                    'profession' => $member['profession'],
                ];

                header('Location: index.php', true, 303);
                exit;
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'La connexion est temporairement indisponible.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1"/>
        <title>Connexion</title>
        <link rel="stylesheet" href="site_style.css"/>
    </head>
    <body>
        <div id="corps_page">
            <?php include __DIR__ . '/en_tete.php'; ?>
            <?php include __DIR__ . '/menus.php'; ?>

            <main class="content-page auth-page">
                <h1>Connexion</h1>

                <?php if (($_GET['inscription'] ?? '') === 'succes'): ?>
                    <p role="status">Votre inscription a bien été enregistrée. Vous pouvez vous connecter.</p>
                <?php endif; ?>

                <?php if ($error !== null): ?>
                    <p role="alert"><?= e($error) ?></p>
                <?php endif; ?>

                <form method="post" action="login.php" class="standard-form">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"/>

                    <label for="email">E-mail</label>
                    <input type="email" name="email" id="email" maxlength="255" autocomplete="email" value="<?= e($email) ?>" required/><br/><br/>

                    <label for="mdp">Mot de passe</label>
                    <input type="password" name="mdp" id="mdp" autocomplete="current-password" required/><br/><br/>

                    <input type="submit" value="Se connecter"/>
                </form>
            </main>
            <?php include __DIR__ . '/footer.php'; ?>
        </div>
    </body>
</html>
