<?php 
require_once 'composants/fonctions.php';

$erreurs = [];
$succes = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = nettoyer($_POST['name'] ?? '');
    $email = nettoyer($_POST['email'] ?? '');
    $message = nettoyer($_POST['msg'] ?? '');

    if (empty($erreurs)) {
        $succes = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>A Propos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'composants/navigation.php'; ?>
    <main class="container">
        <h1>À propos de moi</h1>
        <section class="bio">
        <h2>Qui suis-je?</h2>
        <p>Actuellement en deuxième année de License Informatique, <br> je me suis défini comme une développeuse curieuse et persévérante. <br>Ce qui m'a attirée vers l'informatique, c'est cette capacité incroyable <br>de transformer une idée abstraite en une solution concrète et fonctionnelle grâce au code.</p>
    
        <h2>Mes objectifs</h2>
    <p>"Mon but est de continuer à monter en compétences sur des frameworks modernes et, à terme,<br> de participer à des projets innovants qui ont un impact réel sur le quotidien des utilisateurs. <br> Je suis toujours ouvert à de nouveaux défis et à des collaborations passionnantes.</p>
</section>
</main>
<footer>
        <p>&copy; 2026 - Olimata Faye</p>
    </footer>
</body>
</html>