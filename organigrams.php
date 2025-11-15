<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organigramme | EMPIRE BUILDER</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="assets/css/style.css?t=<?= time(); ?>" media="all" rel="stylesheet">
</head>
<body>

    <?php include "header.php";  ?>

    <section class="org-section" style="margin-top: -5rem;">
        <h1>Organigramme de l'entreprise</h1>

        <div class="org-chart">

            <div class="org-level ceo">
                <div class="person">
                    <img src="assets/img/ahmedtidiane.png" alt="CEO">
                    <h3>Oury Diallo</h3>
                    <p>Fondateur & Directeur Général</p>
                </div>
            </div>

            <div class="org-level directors">
                <div class="person">
                    <img src="assets/img/ahmedtidiane.png" alt="Directeur Technique">
                    <h3>Fatou Bah</h3>
                    <p>Directrice Technique</p>
                </div>

                <div class="person">
                    <img src="assets/img/ahmedtidiane.png" alt="Chef de Projet">
                    <h3>Moussa Keita</h3>
                    <p>Chef de Projet Principal</p>
                </div>
            </div>

            <div class="org-level architects">
                <div class="person">
                    <img src="assets/img/ahmedtidiane.png" alt="Architecte">
                    <h3>Awa Camara</h3>
                    <p>Architecte Designer</p>
                </div>
                <div class="person">
                    <img src="assets/img/ahmedtidiane.png" alt="Architecte">
                    <h3>Alpha Sow</h3>
                    <p>Architecte d’Exécution</p>
                </div>
                <div class="person">
                    <img src="assets/img/ahmedtidiane.png" alt="Architecte">
                    <h3>Marie Condé</h3>
                    <p>Urbaniste & Paysagiste</p>
                </div>
            </div>

        </div>
    </section>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mainNav = document.getElementById('main-nav');
        
        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });

        // Animation légère à l'apparition
        document.addEventListener("DOMContentLoaded", () => {
            const cards = document.querySelectorAll(".person");
            cards.forEach((card, i) => {
                card.style.opacity = 0;
                card.style.transform = "translateY(30px)";
                setTimeout(() => {
                    card.style.transition = "all 0.8s ease";
                    card.style.opacity = 1;
                    card.style.transform = "translateY(0)";
                }, i * 200);
            });
        });
    </script>
</body>
</html>
