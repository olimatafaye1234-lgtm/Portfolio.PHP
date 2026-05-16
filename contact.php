<?php 
require_once 'composants/fonctions.php'; 

$erreurs = []; 
$succes = false;
$formulaire_envoye = '';

$nom = $email = $msg = $email_news = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['envoyer_message'])) {
        $formulaire_envoye = 'message';
        $nom = nettoyer($_POST['name'] ?? '');
        $email = nettoyer($_POST['email'] ?? '');
        $msg = nettoyer($_POST['msg'] ?? '');

        if (!champ_requis($nom)) $erreurs['nom'] = "Le nom est requis.";
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = "Email invalide.";
        if (!champ_requis($msg)) $erreurs['msg'] = "Le message est vide.";

        if (empty($erreurs)) { $succes = true; }
    }

    if (isset($_POST['envoyer_news'])) {
        $formulaire_envoye = 'news';
        $email_news = nettoyer($_POST['email_news'] ?? '');
        if (!filter_var($email_news, FILTER_VALIDATE_EMAIL)) {
            $erreurs['news'] = "Email invalide.";
        } else { $succes = true; }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact | Olimata Faye</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <?php require 'composants/navigation.php'; ?>

    <main class="contact-container"> 
        <h1 class="main-title">Contactez-<span class="accent-text">Moi</span></h1>

        <div class="contact-grid"> 
            <div class="contact-card"> 
                <h3>Me laisser un mot</h3>
                <?php if ($succes && $formulaire_envoye === 'message'): ?>
                    <p class="success-msg">Merci <?= $nom ?>, votre message a été envoyé !</p>
                <?php endif; ?>

                <form action="contact.php" method="POST">
                    <div class="input-group">
                        <label>Nom</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($nom) ?>">
                        <?php if (isset($erreurs['nom'])): ?> <span class="error-msg"><?= $erreurs['nom'] ?></span> <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
                        <?php if (isset($erreurs['email'])): ?> <span class="error-msg"><?= $erreurs['email'] ?></span> <?php endif; ?>
                    </div>
                    <div class="input-group">
                        <label>Message</label>
                        <textarea name="msg" rows="5"><?= htmlspecialchars($msg) ?></textarea>
                        <?php if (isset($erreurs['msg'])): ?> <span class="error-msg"><?= $erreurs['msg'] ?></span> <?php endif; ?>
                    </div>
                    <button type="submit" name="envoyer_message" class="btn-search">Envoyer</button>
                </form>
            </div>

            <div class="contact-card">
                <h3>Newsletter</h3>
                <?php if ($succes && $formulaire_envoye === 'news'): ?>
                    <p class="success-msg">Inscription réussie !</p>
                <?php endif; ?>
                <form action="contact.php" method="POST">
                    <div class="input-group">
                        <label>Votre Email</label>
                        <input type="email" name="email_news" value="<?= htmlspecialchars($email_news) ?>">
                        <?php if (isset($erreurs['news'])): ?> <span class="error-msg"><?= $erreurs['news'] ?></span> <?php endif; ?>
                    </div>
                    <button type="submit" name="envoyer_news" class="btn-search">S'abonner</button>
                </form>
            </div>
        </div>
    </main>

    <?php require 'composants/footer.php'; ?>
</body>
</html>