<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | Olimata Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>
    <?php require 'composants/navigation.php'; ?>

    <section id="hero">
        <div class="intro-content">
            <p class="subtitle">Bienvenue sur mon portfolio</p>
            <h1 class="main-title">Je suis <span class="accent-text">Olimata Faye</span></h1>
            <p class="description">Étudiante en Licence 2 Informatique, passionnée par le développement web et l'administration système.pour concevoir des solutions performantes et sécurisées.</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-github"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
            <a href="cv.pdf" download class="btn btn-cv">Télécharger mon CV</a>
        </div>
        <div class="profile-container">
            <div class="profile-frame">
                <img src="main.jpg" alt="Olimata Faye" class="profile-pic">
            </div>
        </div>
    </section>

    <?php require 'composants/footer.php'; ?>
</body>
</html>