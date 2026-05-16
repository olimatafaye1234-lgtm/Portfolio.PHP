<?php 
// 1. Inclusion des fonctions (nettoyer() doit être dedans)
require_once 'composants/fonctions.php';

// 2. Tableau des projets
$projets = [ 
    [
        'titre' => 'Administration Réseau',
        'description' => 'Configuration de routeurs Cisco et communications Inter-Vlans.',
        'technologies' => ['Cisco'],
        'image' => 'cisco.png',
    ],
    [
        'titre' => "Gestion d'un Répertoire",
        'description' => "Projet en Langage C pour gérer un répertoire téléphonique.",
        'technologies' => ['Langage C', 'SQL'],
        'image' => 'répertoire.png',
    ],
    [
        'titre' => "Site E-commerce",
        'description' => "Un site complet avec panier réalisé en classe.",
        'technologies' => ['HTML', 'CSS', 'PHP'],
        'image' => 'Cisco1.png',
    ]
];

// 3. LOGIQUE DE RECHERCHE CORRIGÉE
// On récupère le mot-clé. S'il n'y en a pas, c'est une chaîne vide.
$mot_cle = isset($_GET['q']) ? nettoyer($_GET['q']) : '';
$resultats = [];

if (!empty($mot_cle)) { 
    foreach ($projets as $p) {
        // On cherche dans le titre OU la description sans tenir compte des majuscules
        if (stripos($p['titre'], $mot_cle) !== false || stripos($p['description'], $mot_cle) !== false) {
            $resultats[] = $p;
        }
    }
} else {
    // Si pas de recherche, on affiche tout
    $resultats = $projets;
}

// 4. Fonction pour surligner le mot recherché (Design demandé)
function mettreEnEvidence($texte, $recherche) {
    if (empty($recherche)) return htmlspecialchars($texte);
    // On entoure le mot trouvé par une balise <mark>
    $rendu = str_ireplace($recherche, "<mark>".$recherche."</mark>", htmlspecialchars($texte));
    return $rendu;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Projets | Olimata</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* CSS spécifique pour la mise en évidence */
        mark {
            background-color: #800000;
            color: white;
            padding: 0 2px;
            border-radius: 3px;
        }
        .no-result {
            grid-column: 1 / -1;
            text-align: center;
            padding: 50px;
            color: #ccc;
        }
    </style>
</head>
<body>
    <?php require 'composants/navigation.php'; ?> 

    <main class="container project-page" style="padding-top: 100px;">
        <h1 class="main-title">Mes <span class="accent-text">Réalisations</span></h1>

        <section class="search-container" style="margin-bottom: 30px; text-align: center;">
            <form class="search-box" method="GET" action="projet.php">
                <input type="text" name="q" placeholder="Rechercher un projet (ex: Cisco)..." value="<?= htmlspecialchars($mot_cle) ?>" style="padding: 10px; width: 300px; border-radius: 5px; border: 1px solid #800000; background: #1a1a1a; color: white;">
                <button type="submit" class="btn-search">Rechercher</button>
            </form>
        </section>

        <div class="projects-grid">
            <?php if (empty($resultats)) : ?>
                <div class="no-result">
                    <p>❌ Aucun projet trouvé pour "<strong><?= htmlspecialchars($mot_cle) ?></strong>"</p>
                    <a href="projet.php" style="color: #800000;">Réinitialiser la recherche</a>
                </div>
            <?php else : ?>
                <?php foreach ($resultats as $projet) : ?> 
                <article class="project-card">
                    <div class="project-img"><img src="<?= $projet['image'] ?>" alt="Aperçu" style="width: 100%; border-radius: 10px;"></div>
                    <div class="project-info">
                        <h3><?= mettreEnEvidence($projet['titre'], $mot_cle) ?></h3> 
                        <p><?= mettreEnEvidence($projet['description'], $mot_cle) ?></p>
                        <div class="tags">
                            <?php foreach ($projet['technologies'] as $tech) : ?>
                                <span class="tag"><?= htmlspecialchars($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require 'composants/footer.php'; ?>
</body>
</html>