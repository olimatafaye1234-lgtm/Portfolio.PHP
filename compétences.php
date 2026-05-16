<?php 
require_once 'composants/fonctions.php'; 

// Liste des compétences avec les noms de fichiers exacts de ton dossier
$skills = [
    ["nom" => "Cisco", "img" => "cisco.png"],
    ["nom" => "PHP", "img" => "php.png"],
    ["nom" => "JavaScript", "img" => "javascript.png"],
    ["nom" => "Linux", "img" => "linux.webp"],
    ["nom" => "Langage C", "img" => "langageC.jpg"],
    ["nom" => "Python", "img" => "Python.webp"],
    ["nom" => "Administration", "img" => "Cisco1.png"]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Compétences | Olimata Faye</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php require 'composants/navigation.php'; ?>

    <main class="container competences">
        <h1 class="main-title">Mes <span class="accent-text">Compétences</span></h1>
        
        <div class="grid-competences">
            <?php foreach ($skills as $skill) : ?>
                <div class="skill"> <img src="<?= htmlspecialchars($skill['img']) ?>" alt="<?= htmlspecialchars($skill['nom']) ?>">
                    <p><?= htmlspecialchars($skill['nom']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <?php require 'composants/footer.php'; ?>
</body>
</html>