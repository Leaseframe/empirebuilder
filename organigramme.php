<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organigramme | EMPIRE BUILDER</title>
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
                    <img src="assets/uploads/team/ahmedtidiane.png" alt="CEO">
                    <h3>BARRY AHMED TIDIANE</h3>
                    <p>Gérant Principal</p>
                    <p style="font-size: 18px;">Architecte Principal</p>
                </div>
            </div>

            <div class="org-level directors">
                <div class="person">
                    <img src="assets/uploads/team/team2.jpg" alt="Resp. Technique">
                    <h3>SIMBIANO TAMBA MOISE</h3>
                    <p>INGENIEUR G.C AGREE</p>
                    <p style="font-size: 18px;">Responsable technique</p>
                </div>

                <div class="person">
                    <img src="assets/uploads/team/team4.jpg" alt="Chef de Projet">
                    <h3>DOUMBOUYAH SEKOU AMADOU</h3>
                    <p>RESP. ADMINISTRATIF & FINANCIER</p>
                    <!-- <p style="font-size: 18px;">Architecte Principal</p> -->
                </div>

                <div class="person">
                    <img src="assets/uploads/team/team3.jpg" alt="Chef de Projet">
                    <h3>ABDOUL-HAKIM MOHAMED</h3>
                    <p>Architecte Principal</p>
                    <!-- <p style="font-size: 18px;">Architecte Principal</p> -->
                </div>
            </div>

            <div class="org-level architects">
                <div class="person">
                    <img src="assets/uploads/team/team6.jpg" alt="Architecte">
                    <h3>BAH BOUBACAR BELLEL</h3>
                    <p>INGENIEUR G.C</p>
                    <p style="font-size: 18px;">Chef de projet et suivi</p>
                </div>
                <div class="person">
                    <img src="assets/uploads/team/team7.jpg" alt="Architecte">
                    <h3>BAH MAMADOU SAFAIOU</h3>
                    <p>Architecte</p>
                </div>
                <div class="person">
                    <img src="assets/uploads/team/team5.jpg" alt="Architecte">
                    <h3>KOUROUMA TONHON SYVIE</h3>
                    <p>Archi. Assist.</p>
                    <p style="font-size: 18px;">Etude et Production Artistique</p>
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
