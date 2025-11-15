<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organigramme d'Entreprise Dynamique</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="assets/css/style.css?t=<?= time(); ?>" media="all" rel="stylesheet">

    <script>
      document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && (e.key === 'u' || e.key === 'U')) {
          e.preventDefault();
        }
      });

      document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
      });

  </script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /*body {
            background-color: #1a1a1a;
            min-height: 100vh;
            padding: 2rem;
            color: #e0e0e0;
        }*/
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /*header {
            text-align: center;
            margin-bottom: 3rem;
        }*/
        
        h1 {
            font-size: 2.8rem;
            color: #ffffff;
            margin-bottom: 0.5rem;
            position: relative;
            display: inline-block;
            text-align: center;
            margin-bottom: 3rem;
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 4px;
            background: linear-gradient(to right, #FF7F00, #FFA040);
            border-radius: 2px;
        }
        
        .subtitle {
            color: #b0b0b0;
            font-size: 1.2rem;
            margin-top: 1.5rem;
        }
        
        .org-chart {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
        }
        
        /* Niveau CEO */
        .ceo-level {
            margin-bottom: 4rem;
            position: relative;
            z-index: 10;
        }
        
        .ceo-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 2rem;
            text-align: center;
            width: 320px;
            color: white;
            position: relative;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .ceo-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 127, 0, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }
        
        .ceo-card::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 20px;
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .ceo-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid rgba(255, 127, 0, 0.3);
            margin: 0 auto 1.5rem;
            display: block;
        }
        
        .ceo-name {
            font-size: 1.6rem;
            margin-bottom: 0.5rem;
            color: #FF7F00;
        }
        
        .ceo-title {
            font-size: 1.1rem;
            opacity: 0.9;
            color: #b0b0b0;
        }
        
        /* Niveau Directions */
        .directors-level {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 3rem;
            margin-bottom: 4rem;
            position: relative;
        }
        
        .directors-level::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 2px;
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .director-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            padding: 1.8rem;
            text-align: center;
            width: 280px;
            color: white;
            position: relative;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .director-card:hover {
            transform: translateY(-5px);
            border-color: rgba(52, 152, 219, 0.3);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
        }
        
        .director-card::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 20px;
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .director-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(52, 152, 219, 0.3);
            margin: 0 auto 1.2rem;
            display: block;
        }
        
        .director-name {
            font-size: 1.4rem;
            margin-bottom: 0.5rem;
            color: #3498db;
        }
        
        .director-title {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 1.5rem;
            color: #b0b0b0;
        }
        
        /* Subordonnés des directions */
        .subordinates {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .subordinate {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            transition: all 0.3s ease;
        }
        
        .subordinate:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        
        .subordinate-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .subordinate-info {
            text-align: left;
        }
        
        .subordinate-name {
            font-size: 1rem;
            margin-bottom: 0.2rem;
            color: #e0e0e0;
        }
        
        .subordinate-title {
            font-size: 0.85rem;
            opacity: 0.8;
            color: #b0b0b0;
        }
        
        /* Niveau Équipes */
        .teams-level {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            position: relative;
        }
        
        .teams-level::before {
            content: '';
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 70%;
            height: 2px;
            background-color: rgba(255, 255, 255, 0.2);
        }
        
        .team-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            padding: 1.5rem;
            text-align: center;
            width: 250px;
            color: white;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .team-card:hover {
            transform: translateY(-5px);
            border-color: rgba(46, 204, 113, 0.3);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .team-name {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            color: #2ecc71;
        }
        
        .team-members {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }
        
        .member {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .member:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            transform: translateX(5px);
        }
        
        .member-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .member-info {
            text-align: left;
        }
        
        .member-name {
            font-size: 0.9rem;
            margin-bottom: 0.1rem;
            color: #e0e0e0;
        }
        
        .member-role {
            font-size: 0.75rem;
            opacity: 0.8;
            color: #b0b0b0;
        }
        
        /* Loading */
        .loading {
            text-align: center;
            padding: 3rem;
            color: #b0b0b0;
            font-size: 1.2rem;
        }
        
        .loading i {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #FF7F00;
        }
        
        /* Responsive */
        @media (max-width: 1100px) {
            .directors-level {
                flex-direction: column;
                align-items: center;
            }
            
            .teams-level {
                flex-direction: column;
                align-items: center;
            }
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2.2rem;
            }
            
            .ceo-card, .director-card, .team-card {
                width: 100%;
                max-width: 350px;
            }
        }
        
        .legend {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: #b0b0b0;
            padding: 0.8rem 1.2rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }
        
        .legend-color {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .legend-ceo {
            background: rgba(255, 127, 0, 0.3);
        }
        
        .legend-director {
            background: rgba(52, 152, 219, 0.3);
        }
        
        .legend-team {
            background: rgba(46, 204, 113, 0.3);
        }
        
        /* Effet de brillance au survol */
        .ceo-card::before, .director-card::before, .team-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transition: left 0.5s;
            border-radius: inherit;
        }
        
        .ceo-card:hover::before, .director-card:hover::before, .team-card:hover::before {
            left: 100%;
        }
    </style>
</head>
<body>
    <?php include "header.php";  ?>
    <div class="container">
        <!-- <header>
            
            <p class="subtitle">Structure organisationnelle dynamique</p> 
        </header> -->
        
        <div align="center">
            <h1>Organigramme d'Entreprise</h1>
        </div>
        <div class="org-chart" id="orgChart">
            <div class="loading">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Chargement de l'organigramme...</p>
            </div>
        </div>
        
        <div class="legend" id="legend" style="display: none;">
            <div class="legend-item">
                <div class="legend-color legend-ceo"></div>
                <span>Direction Générale</span>
            </div>
            <div class="legend-item">
                <div class="legend-color legend-director"></div>
                <span>Directions</span>
            </div>
            <div class="legend-item">
                <div class="legend-color legend-team"></div>
                <span>Équipes</span>
            </div>
        </div>
    </div>
    
    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mainNav = document.getElementById('main-nav');
        
        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });
        // Fonction pour charger l'organigramme depuis l'API
        async function loadOrgChart() {
            try {
                const response = await fetch('api/api_orga.php');
                const data = await response.json();
                
                if (data.success) {
                    renderOrgChart(data.organigramme);
                } else {
                    throw new Error(data.message || 'Erreur lors du chargement des données');
                }
            } catch (error) {
                console.error('Erreur:', error);
                document.getElementById('orgChart').innerHTML = `
                    <div class="loading">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Erreur de chargement: ${error.message}</p>
                        <button onclick="loadOrgChart()" style="margin-top: 1rem; padding: 0.5rem 1rem; background: rgba(255, 127, 0, 0.3); color: white; border: 1px solid rgba(255, 127, 0, 0.5); border-radius: 5px; cursor: pointer;">Réessayer</button>
                    </div>
                `;
            }
        }
        
        // Fonction pour afficher l'organigramme
        function renderOrgChart(orgData) {
            const orgChart = document.getElementById('orgChart');
            orgChart.innerHTML = '';
            
            // Niveau CEO
            const ceoLevel = document.createElement('div');
            ceoLevel.className = 'ceo-level';
            
            const ceoCard = document.createElement('div');
            ceoCard.className = 'ceo-card';
            ceoCard.innerHTML = `
                <img src="assets/uploads/${orgData.ceo.image}" alt="${orgData.ceo.name}" class="ceo-img">
                <h2 class="ceo-name">${orgData.ceo.name}</h2>
                <p class="ceo-title">${orgData.ceo.position}</p>
            `;
            
            ceoLevel.appendChild(ceoCard);
            orgChart.appendChild(ceoLevel);
            
            // Connecteur vertical
            const verticalConnector = document.createElement('div');
            verticalConnector.className = 'connector vertical-connector';
            orgChart.appendChild(verticalConnector);
            
            // Niveau Directions
            const directorsLevel = document.createElement('div');
            directorsLevel.className = 'directors-level';
            
            orgData.directors.forEach(director => {
                const directorCard = document.createElement('div');
                directorCard.className = 'director-card';
                
                let subordinatesHTML = '';
                if (director.subordinates && director.subordinates.length > 0) {
                    subordinatesHTML = `
                        <div class="subordinates">
                            ${director.subordinates.map(sub => `
                                <div class="subordinate">
                                    <img src="assets/uploads/${sub.image}" alt="${sub.name}" class="subordinate-img">
                                    <div class="subordinate-info">
                                        <h4 class="subordinate-name">${sub.name}</h4>
                                        <p class="subordinate-title">${sub.position}</p>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                }
                
                directorCard.innerHTML = `
                    <img src="assets/uploads/${director.image}" alt="${director.name}" class="director-img">
                    <h3 class="director-name">${director.name}</h3>
                    <p class="director-title">${director.position}</p>
                    ${subordinatesHTML}
                `;
                
                directorsLevel.appendChild(directorCard);
            });
            
            orgChart.appendChild(directorsLevel);
            
            // Connecteur vertical
            const verticalConnector2 = document.createElement('div');
            verticalConnector2.className = 'connector vertical-connector';
            orgChart.appendChild(verticalConnector2);
            
            // Niveau Équipes
            if (orgData.teams && orgData.teams.length > 0) {
                const teamsLevel = document.createElement('div');
                teamsLevel.className = 'teams-level';
                
                orgData.teams.forEach(team => {
                    const teamCard = document.createElement('div');
                    teamCard.className = 'team-card';
                    
                    teamCard.innerHTML = `
                        <h3 class="team-name">${team.name}</h3>
                        <div class="team-members">
                            ${team.members.map(member => `
                                <div class="member">
                                    <img src="assets/uploads/${member.image}" alt="${member.name}" class="member-img">
                                    <div class="member-info">
                                        <h4 class="member-name">${member.name}</h4>
                                        <p class="member-role">${member.position}</p>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `;
                    
                    teamsLevel.appendChild(teamCard);
                });
                
                orgChart.appendChild(teamsLevel);
            }
            
            // Afficher la légende
            document.getElementById('legend').style.display = 'flex';
            
            // Animation d'apparition
            animateCards();
        }
        
        // Fonction d'animation des cartes
        function animateCards() {
            const cards = document.querySelectorAll('.ceo-card, .director-card, .team-card, .subordinate, .member');
            
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 50);
            });
        }
        
        // Charger l'organigramme au démarrage
        document.addEventListener('DOMContentLoaded', loadOrgChart);
    </script>
</body>
</html>