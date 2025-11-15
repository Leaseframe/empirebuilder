<?php

    $categorie = isset($_GET['categ']) ? $_GET['categ'] : 'medias';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details Medias</title>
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
</head>
<body>
    <?php include "header.php";  ?>

    <?php

        if(!isset($_REQUEST['m_id'])) {
            header('location: index.php');
            exit;
        } else {
            $statement = $pdo->prepare("SELECT * FROM tbl_medias WHERE id_m= ?");
            $statement->execute(array($_REQUEST['m_id']));
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $row)
            { 
                $titre = $row['title_m'];
                $adresse = $row['adr_m'];
                $date_deb = $row['date_m'];
                $categ_projet = $row['categ_m'];
                $descrip_projet = $row['desc_m'];
                $img_projet = $row['img_m'];

            }

        }


   ?>

    <section class="project-detail active" id="<?php echo $id_p; ?> ">
        <div class="container">
            <div class="project-detail-header">
                <a href="media.php?categ=<?php echo $categorie; ?>" class="back-to-project">
                    <i class="fas fa-arrow-left"></i> Retour aux medias
                </a>
                <h1 class="project-detail-title"><?php echo $titre; ?></h1>
                <div class="project-detail-meta">
                    <div class="project-meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span><?php echo $adresse; ?></span>
                    </div>
                    <div class="project-meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span><?php echo date("M Y", strtotime($date_deb)); ?></span>
                    </div>
                    <div class="project-meta-item">
                        <i class="fas fa-ruler-combine"></i>
                        <span><?php echo $categ_projet; ?></span>
                    </div>
                </div>
            </div>
            
            <div class="project-detail-content">
                <div class="project-gallery">
                    <!-- Slideshow Gallery -->
                    <?php
                    $i=0;
                    $statement = $pdo->prepare("SELECT * FROM tbl_photo_media WHERE m_id = ?");
                    $statement->execute(array($_REQUEST['m_id']));
                    $resul = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                    foreach ($resul as $row) {            
                        ?>
                            <div class="gallery-slide <?php if($i==0) {echo 'active';} ?>">
                                <img src="assets/uploads/media_photos/<?php echo $row['photos']; ?>" alt="photo media">
                            </div>
                        <?php
                        $i++;
                    }
                    ?>
                    <!-- <div class="gallery-slide">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2053&q=80" alt="Villa Moderne - Salon">
                    </div> -->
                    
                    <!-- Gallery Controls -->
                    <div class="gallery-arrows">
                        <div class="gallery-arrow prev-gallery">
                            <i class="fas fa-chevron-left"></i>
                        </div>
                        <div class="gallery-arrow next-gallery">
                            <i class="fas fa-chevron-right"></i>
                        </div>
                    </div>
                    
                    <div class="gallery-controls">
                        <div class="gallery-dots">
                            <?php
                            $i=0;
                            $statement = $pdo->prepare("SELECT * FROM tbl_photo_media WHERE m_id = ?");
                            $statement->execute(array($_REQUEST['m_id']));
                            $res = $statement->fetchAll(PDO::FETCH_ASSOC);                            
                            foreach ($res as $row) {            
                                ?>
                                <div class="gallery-dot <?php if($i==0) {echo 'active';} ?>" data-index="<?php echo $i; ?>"></div>
                                <?php
                                $i++;
                            }
                            ?>
                            <!-- <div class="gallery-dot" data-index="1"></div>
                            <div class="gallery-dot" data-index="2"></div>
                            <div class="gallery-dot" data-index="3"></div> -->
                        </div>
                    </div>
                </div>
                
                <div class="project-info">
                    <div class="project-description">
                        <p><?php echo $descrip_projet; ?></p>
                    </div>
                    
                    <!-- <div class="project-features">
                        <h3 class="features-title">Objectif</h3>
                        <ul class="features-list">
                            <li><i class="fas fa-check"></i> Apprendre</li>
                            <li><i class="fas fa-check"></i> Réseautage</li>
                            <li><i class="fas fa-check"></i> Partenariat</li>
                            <li><i class="fas fa-check"></i> Information</li>
                        </ul>
                    </div> -->

                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="container footer-container">
        <div>
            © <?php echo date('Y'); ?> Développé par leaseframe. Tous droits réservés.
        </div>
        
        <div class="social-links">
            <?php
            $statement = $pdo->prepare("SELECT * FROM tbl_social ");
            $statement->execute();
            $result = $statement->fetchAll(PDO::FETCH_ASSOC);
            foreach ($result as $row) {
                ?>
                <?php if($row['social_url'] != ''): ?>
                    <li style="list-style: none;">
                        <?php if ($row['social_name'] == 'Facebook'): ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link facebook">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'LinkedIn') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link linkedin">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'YouTube') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link youtube">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'TikTok') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link tiktok">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php elseif($row['social_name'] == 'Instagram') : ?>
                            <a href="<?php echo $row['social_url']; ?>" target="_blank" class="social-link instagram">
                                <i class="<?php echo $row['social_icon']; ?>"></i>
                            </a>
                        <?php endif ?>
                        
                    </li>
                <?php endif; ?>
                <?php
            }
            ?>

        </div>
    </footer>

    <!-- Back to top button -->
    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script>
        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mainNav = document.getElementById('main-nav');
        
        mobileMenuBtn.addEventListener('click', () => {
            mainNav.classList.toggle('active');
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            // Back to top button
            const backToTop = document.getElementById('backToTop');
            if (window.scrollY > 500) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }
        });

        // Project filtering
        const filterBtns = document.querySelectorAll('.filter-btn');
        const projectCards = document.querySelectorAll('.project-card');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                
                projectCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Project detail functionality
        const projectDetailSections = document.querySelectorAll('.project-detail');
        const projectsSection = document.querySelector('.projects');
        
        // Show project detail when clicking on project card
        projectCards.forEach(card => {
            card.addEventListener('click', () => {
                const projectId = card.getAttribute('data-project');
                const categs = card.getAttribute('data-categ');
                // Hide projects section
                projectsSection.style.display = 'none';
                
                // Show corresponding project detail

                window.history.pushState({}, "", "projets.php?id_p="+projectId+"&categ="+categs);

                projectDetailSections.forEach(section => {
                    // Retire toujours la classe active
                    section.classList.remove('active');
                    section.classList.add('active');

                    // Vérifie si l'ID correspond au projet sélectionné
                    // if (section.id === String(projectId)) {
                    //     section.classList.add('active');
                    // }
                    // else
                    // {
                    //     console.log(section.id)
                    //     console.log('--')
                    //     console.log(String(projectId))
                    // }
                });
                
                // Scroll to top of the page
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        function loadProject(Id,cat) {

            const url = "projets.php?id_p="+Id+"&categ="+cat;

            fetch(url)
                .then(response => response.text())
                .then(data => {
                    // Remplace le contenu de la zone principale sans recharger la page
                    //document.getElementById("main-content").innerHTML = data;
                    
                    // Met à jour l’URL sans rechargement
                    window.history.pushState({}, "", url);
                })
                .catch(error => console.error("Erreur de chargement :", error));
        }
        
        // Back to projects functionality
        const backToProjectsLinks = document.querySelectorAll('.back-to-projects');
        
        backToProjectsLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                
                // Hide all project details
                projectDetailSections.forEach(section => {
                    section.classList.remove('active');
                });
                
                // Show projects section
                projectsSection.style.display = 'block';
                
                // Scroll to projects section
                document.getElementById('projects').scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Gallery functionality for project details
        function initGallery(galleryContainer) {
            const slides = galleryContainer.querySelectorAll('.gallery-slide');
            const dots = galleryContainer.querySelectorAll('.gallery-dot');
            const prevArrow = galleryContainer.querySelector('.prev-gallery');
            const nextArrow = galleryContainer.querySelector('.next-gallery');
            
            let currentGallerySlide = 0;
            
            function showGallerySlide(n) {
                // Masquer toutes les slides
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                
                // Afficher la slide demandée
                currentGallerySlide = (n + slides.length) % slides.length;
                slides[currentGallerySlide].classList.add('active');
                dots[currentGallerySlide].classList.add('active');
            }
            
            function nextGallerySlide() {
                showGallerySlide(currentGallerySlide + 1);
            }
            
            function prevGallerySlide() {
                showGallerySlide(currentGallerySlide - 1);
            }
            
            // Événements pour les flèches
            if (nextArrow) {
                nextArrow.addEventListener('click', nextGallerySlide);
            }
            
            if (prevArrow) {
                prevArrow.addEventListener('click', prevGallerySlide);
            }
            
            // Événements pour les dots
            dots.forEach(dot => {
                dot.addEventListener('click', () => {
                    const slideIndex = parseInt(dot.getAttribute('data-index'));
                    showGallerySlide(slideIndex);
                });
            });
            
            // Auto-advance gallery every 5 seconds
            let galleryInterval = setInterval(nextGallerySlide, 5000);
            
            // Pause gallery on hover
            galleryContainer.addEventListener('mouseenter', () => {
                clearInterval(galleryInterval);
            });
            
            galleryContainer.addEventListener('mouseleave', () => {
                galleryInterval = setInterval(nextGallerySlide, 5000);
            });
        }
        
        // Initialize galleries for all project details
        projectDetailSections.forEach(section => {
            const gallery = section.querySelector('.project-gallery');
            if (gallery) {
                initGallery(gallery);
            }
        });

        // Video functionality
        const mainVideoPlayer = document.getElementById('main-video-player');
        const mainVideo = document.getElementById('main-video');
        const videoTitle = document.getElementById('video-title');
        const videoDescription = document.getElementById('video-description');
        const videoThumbnails = document.querySelectorAll('.video-thumbnail');
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        const shareBtn = document.getElementById('share-btn');
        
        // Change video when clicking on thumbnails
        videoThumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', () => {
                const videoId = thumbnail.getAttribute('data-video-id');
                const title = thumbnail.getAttribute('data-title');
                const description = thumbnail.getAttribute('data-description');
                
                // Update main video
                mainVideo.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                
                // Update video info
                videoTitle.textContent = title;
                videoDescription.textContent = description;
                
                // Scroll to video section
                document.getElementById('videos').scrollIntoView({ behavior: 'smooth' });
            });
        });
        
        // Fullscreen functionality
        fullscreenBtn.addEventListener('click', () => {
            if (mainVideoPlayer.requestFullscreen) {
                mainVideoPlayer.requestFullscreen();
            } else if (mainVideoPlayer.mozRequestFullScreen) {
                mainVideoPlayer.mozRequestFullScreen();
            } else if (mainVideoPlayer.webkitRequestFullscreen) {
                mainVideoPlayer.webkitRequestFullscreen();
            } else if (mainVideoPlayer.msRequestFullscreen) {
                mainVideoPlayer.msRequestFullscreen();
            }
        });
        
        // Share functionality
        shareBtn.addEventListener('click', () => {
            if (navigator.share) {
                navigator.share({
                    title: videoTitle.textContent,
                    text: videoDescription.textContent,
                    url: window.location.href
                })
                .catch(error => console.log('Erreur de partage:', error));
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(window.location.href)
                    .then(() => alert('Lien copié dans le presse-papier!'))
                    .catch(err => console.error('Erreur de copie:', err));
            }
        });

        // Contact form submission
        const contactForm = document.getElementById('contactForm');
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Merci pour votre message! Nous vous répondrons dans les plus brefs délais.');
            contactForm.reset();
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    mainNav.classList.remove('active');
                }
            });
        });
    </script>
</body>
</html>