<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARCHEO | Architecture Contemporaine</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Variables et reset */
        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #ffffff;
            --accent-color: #c8a97e;
            --text-light: #999;
            --spacing-sm: 10px;
            --spacing-md: 30px;
            --spacing-lg: 60px;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Helvetica Neue', Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--primary-color);
            color: var(--secondary-color);
            line-height: 1.6;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: transparent;
            color: var(--secondary-color);
            border: 1px solid var(--secondary-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.8rem;
            transition: var(--transition);
            cursor: pointer;
        }

        .btn:hover {
            background-color: var(--secondary-color);
            color: var(--primary-color);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: var(--spacing-md);
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        /* Header */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            padding: 20px 0;
            transition: var(--transition);
        }

        header.scrolled {
            background-color: rgba(26, 26, 26, 0.95);
            padding: 15px 0;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 300;
            letter-spacing: 3px;
        }

        .logo span {
            color: var(--accent-color);
        }

        nav ul {
            display: flex;
        }

        nav ul li {
            margin-left: 30px;
        }

        nav ul li a {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: var(--transition);
            position: relative;
        }

        nav ul li a:hover {
            color: var(--accent-color);
        }

        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 1px;
            background-color: var(--accent-color);
            transition: var(--transition);
        }

        nav ul li a:hover::after {
            width: 100%;
        }

        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Hero Section avec Slideshow */
        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        .hero-slideshow {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease;
            background-size: cover;
            background-position: center;
        }

        .slide.active {
            opacity: 1;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }

        .hero-content {
            z-index: 1;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 300;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 5px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            margin-bottom: 40px;
            color: var(--text-light);
        }

        /* Contrôles du slideshow */
        .slideshow-controls {
            position: absolute;
            bottom: 40px;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2;
        }

        .slideshow-nav {
            display: flex;
            align-items: center;
        }

        .slideshow-dots {
            display: flex;
            margin: 0 20px;
        }

        .slideshow-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.5);
            margin: 0 5px;
            cursor: pointer;
            transition: var(--transition);
        }

        .slideshow-dot.active {
            background-color: var(--secondary-color);
            transform: scale(1.2);
        }

        .slideshow-arrow {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            cursor: pointer;
            transition: var(--transition);
        }

        .slideshow-arrow:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }

        .slideshow-counter {
            position: absolute;
            right: 40px;
            bottom: 40px;
            font-size: 0.9rem;
            color: var(--text-light);
            z-index: 2;
        }

        /* Video Section */
        .video-section {
            padding: var(--spacing-lg) 0;
            background-color: #111;
        }

        .video-container {
            position: relative;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .main-video-player {
            position: relative;
            width: 100%;
            height: 600px;
            background-color: #000;
            margin-bottom: var(--spacing-md);
            border-radius: 5px;
            overflow: hidden;
        }

        .main-video-player iframe,
        .main-video-player video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-info {
            padding: 20px 0;
        }

        .video-title {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .video-description {
            color: var(--text-light);
            margin-bottom: 20px;
        }

        .video-controls {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .control-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: rgba(255, 255, 255, 0.1);
            border: none;
            color: var(--secondary-color);
            border-radius: 30px;
            cursor: pointer;
            transition: var(--transition);
        }

        .control-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .video-playlist {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-top: var(--spacing-md);
        }

        .video-thumbnail {
            position: relative;
            border-radius: 5px;
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
        }

        .video-thumbnail:hover {
            transform: translateY(-5px);
        }

        .video-thumbnail img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .video-thumbnail-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            display: flex;
            align-items: flex-end;
            padding: 15px;
        }

        .video-thumbnail-info h4 {
            font-size: 1rem;
            margin-bottom: 5px;
        }

        .video-thumbnail-info p {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 50px;
            height: 50px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: var(--transition);
        }

        .video-thumbnail:hover .play-icon {
            opacity: 1;
        }

        /* Projects Section */
        .projects {
            padding: var(--spacing-lg) 0;
        }

        .projects-filter {
            display: flex;
            justify-content: center;
            margin-bottom: var(--spacing-md);
        }

        .filter-btn {
            background: none;
            border: none;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
            margin: 0 15px;
            padding: 5px 0;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .filter-btn.active {
            color: var(--secondary-color);
        }

        .filter-btn::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background-color: var(--secondary-color);
            transition: var(--transition);
        }

        .filter-btn.active::after {
            width: 100%;
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
        }

        .project-card {
            position: relative;
            overflow: hidden;
            height: 400px;
        }

        .project-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .project-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 30px;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            transform: translateY(20px);
            opacity: 0;
            transition: var(--transition);
        }

        .project-card:hover .project-overlay {
            transform: translateY(0);
            opacity: 1;
        }

        .project-card:hover .project-img {
            transform: scale(1.05);
        }

        .project-title {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .project-category {
            color: var(--text-light);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* About Section */
        .about {
            padding: var(--spacing-lg) 0;
            background-color: #111;
        }

        .about-container {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .about-img {
            flex: 1;
            height: 600px;
        }

        .about-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .about-content {
            flex: 1;
        }

        .about-text {
            margin-bottom: var(--spacing-md);
            color: var(--text-light);
        }

        .stats {
            display: flex;
            margin-top: var(--spacing-md);
        }

        .stat {
            flex: 1;
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 300;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-light);
        }

        /* Services Section */
        .services {
            padding: var(--spacing-lg) 0;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            padding: 40px 30px;
            background-color: #111;
            transition: var(--transition);
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--accent-color);
        }

        .service-title {
            font-size: 1.3rem;
            margin-bottom: 15px;
        }

        .service-text {
            color: var(--text-light);
        }

        /* Contact Section */
        .contact {
            padding: var(--spacing-lg) 0;
            background-color: #111;
        }

        .contact-container {
            display: flex;
            gap: 50px;
        }

        .contact-info {
            flex: 1;
        }

        .contact-form {
            flex: 1;
        }

        .contact-item {
            display: flex;
            margin-bottom: 30px;
        }

        .contact-icon {
            font-size: 1.5rem;
            margin-right: 20px;
            color: var(--accent-color);
        }

        .contact-details h3 {
            margin-bottom: 5px;
        }

        .contact-details p {
            color: var(--text-light);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 15px;
            background-color: transparent;
            border: 1px solid #333;
            color: var(--secondary-color);
            font-size: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        /* Footer */
        footer {
            padding: 60px 0 30px;
            background-color: #0a0a0a;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .footer-col {
            flex: 1;
            margin-right: 30px;
        }

        .footer-col:last-child {
            margin-right: 0;
        }

        .footer-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: var(--text-light);
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--secondary-color);
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: 1px solid #333;
            color: var(--text-light);
            transition: var(--transition);
        }

        .social-link:hover {
            color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid #333;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Back to top button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background-color: var(--accent-color);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 1.2rem;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 999;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .about-container, .contact-container {
                flex-direction: column;
            }
            
            .about-img, .about-content {
                flex: none;
                width: 100%;
            }
            
            .footer-container {
                flex-wrap: wrap;
            }
            
            .footer-col {
                flex: 0 0 50%;
                margin-bottom: 30px;
            }
            
            .main-video-player {
                height: 400px;
            }
        }

        @media (max-width: 768px) {
            .mobile-menu-btn {
                display: block;
            }
            
            nav {
                position: fixed;
                top: 0;
                right: -100%;
                width: 280px;
                height: 100vh;
                background-color: var(--primary-color);
                padding: 80px 30px 30px;
                transition: var(--transition);
                z-index: 999;
            }
            
            nav.active {
                right: 0;
            }
            
            nav ul {
                flex-direction: column;
            }
            
            nav ul li {
                margin: 0 0 20px 0;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .projects-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-col {
                flex: 0 0 100%;
            }
            
            .slideshow-counter {
                right: 20px;
                bottom: 20px;
            }
            
            .main-video-player {
                height: 300px;
            }
            
            .video-playlist {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .stats {
                flex-direction: column;
            }
            
            .stat {
                margin-bottom: 20px;
            }
            
            .slideshow-controls {
                bottom: 20px;
            }
            
            .slideshow-dots {
                margin: 0 10px;
            }
            
            .main-video-player {
                height: 250px;
            }
            
            .video-controls {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <a href="#" class="logo">ARCHE<span>O</span></a>
            <nav id="main-nav">
                <ul>
                    <li><a href="#home">Accueil</a></li>
                    <li><a href="#projects">Projets</a></li>
                    <li><a href="#videos">Vidéos</a></li>
                    <li><a href="#about">À propos</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <div class="mobile-menu-btn" id="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </header>

    <!-- Hero Section avec Slideshow -->
    <section class="hero" id="home">
        <div class="hero-slideshow">
            <div class="slide active" style="background-image: url('assets/img/img05.png')"></div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600566753052-9cc5c12ca9c5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1600607687644-c7171b42498b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')"></div>
            <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1613977257363-707ba9348227?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')"></div>
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1 class="hero-title">Architecture Contemporaine</h1>
            <p class="hero-subtitle">Nous créons des espaces uniques qui allient esthétique et fonctionnalité</p>
            <a href="#projects" class="btn">Découvrir nos projets</a>
        </div>
        
        <!-- Contrôles du slideshow -->
        <div class="slideshow-controls">
            <div class="slideshow-nav">
                <div class="slideshow-arrow prev-arrow">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <div class="slideshow-dots">
                    <div class="slideshow-dot active" data-index="0"></div>
                    <div class="slideshow-dot" data-index="1"></div>
                    <div class="slideshow-dot" data-index="2"></div>
                    <div class="slideshow-dot" data-index="3"></div>
                </div>
                <div class="slideshow-arrow next-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </div>
        
        <div class="slideshow-counter">
            <span id="current-slide">1</span> / <span id="total-slides">4</span>
        </div>
    </section>

    <!-- Projects Section -->
    <section class="projects" id="projects">
        <div class="container">
            <h2 class="section-title">Nos Projets</h2>
            <div class="projects-filter">
                <button class="filter-btn active" data-filter="all">Tous</button>
                <button class="filter-btn" data-filter="residential">Résidentiel</button>
                <button class="filter-btn" data-filter="commercial">Commercial</button>
                <button class="filter-btn" data-filter="hospitality">Hôtellerie</button>
            </div>
            <div class="projects-grid">
                <div class="project-card" data-category="residential">
                    <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2071&q=80" alt="Projet résidentiel" class="project-img">
                    <div class="project-overlay">
                        <h3 class="project-title">Villa Moderne</h3>
                        <p class="project-category">Résidentiel</p>
                    </div>
                </div>
                <div class="project-card" data-category="commercial">
                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Projet commercial" class="project-img">
                    <div class="project-overlay">
                        <h3 class="project-title">Siège Social</h3>
                        <p class="project-category">Commercial</p>
                    </div>
                </div>
                <div class="project-card" data-category="hospitality">
                    <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Projet hôtellerie" class="project-img">
                    <div class="project-overlay">
                        <h3 class="project-title">Hôtel de Luxe</h3>
                        <p class="project-category">Hôtellerie</p>
                    </div>
                </div>
                <div class="project-card" data-category="residential">
                    <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Projet résidentiel" class="project-img">
                    <div class="project-overlay">
                        <h3 class="project-title">Appartement Urbain</h3>
                        <p class="project-category">Résidentiel</p>
                    </div>
                </div>
                <div class="project-card" data-category="commercial">
                    <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80" alt="Projet commercial" class="project-img">
                    <div class="project-overlay">
                        <h3 class="project-title">Centre Commercial</h3>
                        <p class="project-category">Commercial</p>
                    </div>
                </div>
                <div class="project-card" data-category="hospitality">
                    <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Projet hôtellerie" class="project-img">
                    <div class="project-overlay">
                        <h3 class="project-title">Spa Resort</h3>
                        <p class="project-category">Hôtellerie</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="video-section" id="videos">
        <div class="container">
            <h2 class="section-title">Nos Réalisations en Vidéo</h2>
            <div class="video-container">
                <div class="main-video-player" id="main-video-player">
                    <iframe id="main-video" width="100%" height="100%" src="https://www.youtube.com/embed/3q3FV65ZrUs?si=3q3FV65ZrUs" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                <div class="video-info">
                    <h3 class="video-title" id="video-title">Villa Moderne - Projet Résidentiel</h3>
                    <p class="video-description" id="video-description">Découvrez notre dernière réalisation : une villa contemporaine alliant design épuré et matériaux naturels. Ce projet résidentiel illustre notre approche de l'architecture intégrée à son environnement.</p>
                    <div class="video-controls">
                        <button class="control-btn" id="share-btn">
                            <i class="fas fa-share-alt"></i> Partager
                        </button>
                        <button class="control-btn" id="fullscreen-btn">
                            <i class="fas fa-expand"></i> Plein écran
                        </button>
                    </div>
                </div>
                
                <div class="video-playlist" id="video-playlist">
                    <div class="video-thumbnail" data-video-id="3q3FV65ZrUs" data-title="Villa Moderne - Projet Résidentiel" data-description="Découvrez notre dernière réalisation : une villa contemporaine alliant design épuré et matériaux naturels.">
                        <img src="https://images.unsplash.com/photo-1613490493576-7fde63acd811?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Villa Moderne">
                        <div class="video-thumbnail-overlay">
                            <div class="video-thumbnail-info">
                                <h4>Villa Moderne</h4>
                                <p>Projet Résidentiel</p>
                            </div>
                        </div>
                        <div class="play-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    
                    <div class="video-thumbnail" data-video-id="r9k-6e1Yf_c" data-title="Siège Social - Architecture Commerciale" data-description="Visite guidée de notre projet de siège social intégrant espaces collaboratifs et design durable.">
                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Siège Social">
                        <div class="video-thumbnail-overlay">
                            <div class="video-thumbnail-info">
                                <h4>Siège Social</h4>
                                <p>Architecture Commerciale</p>
                            </div>
                        </div>
                        <div class="play-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    
                    <div class="video-thumbnail" data-video-id="ZQ6C21N4UQ4" data-title="Hôtel de Luxe - Design d'Intérieur" data-description="Immersion dans notre projet hôtelier alliant luxe contemporain et artisanat local.">
                        <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Hôtel de Luxe">
                        <div class="video-thumbnail-overlay">
                            <div class="video-thumbnail-info">
                                <h4>Hôtel de Luxe</h4>
                                <p>Design d'Intérieur</p>
                            </div>
                        </div>
                        <div class="play-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                    
                    <div class="video-thumbnail" data-video-id="6D7t3IfMP_s" data-title="Processus de Conception - Notre Méthode" data-description="Découvrez notre approche unique de conception architecturale, de l'esquisse initiale à la réalisation finale.">
                        <img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" alt="Processus de Conception">
                        <div class="video-thumbnail-overlay">
                            <div class="video-thumbnail-info">
                                <h4>Processus de Conception</h4>
                                <p>Notre Méthode</p>
                            </div>
                        </div>
                        <div class="play-icon">
                            <i class="fas fa-play"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="container about-container">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="À propos de nous">
            </div>
            <div class="about-content">
                <h2 class="section-title">Notre Philosophie</h2>
                <p class="about-text">Depuis plus de 15 ans, notre agence d'architecture crée des espaces qui inspirent et transforment. Notre approche combine innovation technique, sensibilité esthétique et respect de l'environnement.</p>
                <p class="about-text">Nous croyons que l'architecture doit non seulement répondre aux besoins fonctionnels, mais aussi élever l'esprit humain et créer des connections significatives entre les personnes et leur environnement.</p>
                <a href="#contact" class="btn">Nous contacter</a>
                
                <div class="stats">
                    <div class="stat">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Projets Réalisés</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">25</div>
                        <div class="stat-label">Prix Internationaux</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Années d'Expérience</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="services">
        <div class="container">
            <h2 class="section-title">Nos Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h3 class="service-title">Conception Architecturale</h3>
                    <p class="service-text">Nous créons des designs innovants qui répondent à vos besoins tout en repoussant les limites de la créativité.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="service-title">Design d'Intérieur</h3>
                    <p class="service-text">Nous concevons des espaces intérieurs harmonieux qui reflètent votre personnalité et améliorent votre qualité de vie.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h3 class="service-title">Architecture Durable</h3>
                    <p class="service-text">Nous intégrons des principes écologiques dans tous nos projets pour minimiser l'impact environnemental.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-hard-hat"></i>
                    </div>
                    <h3 class="service-title">Gestion de Projet</h3>
                    <p class="service-text">Nous supervisons chaque étape de votre projet, de la conception à la réalisation, pour garantir un résultat impeccable.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact" id="contact">
        <div class="container">
            <h2 class="section-title">Contactez-nous</h2>
            <div class="contact-container">
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Adresse</h3>
                            <p>123 Avenue de l'Architecture<br>75001 Paris, France</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Téléphone</h3>
                            <p>+33 1 23 45 67 89</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <p>contact@archeo-architecture.com</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Horaires</h3>
                            <p>Lun - Ven: 9h00 - 18h00<br>Sam: 10h00 - 16h00</p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <form id="contactForm">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Votre nom" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Votre email" required>
                        </div>
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Sujet">
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" placeholder="Votre message" required></textarea>
                        </div>
                        <button type="submit" class="btn">Envoyer le message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-col">
                    <h3 class="footer-title">ARCHE<span>O</span></h3>
                    <p>Nous créons des espaces architecturaux innovants qui inspirent et transforment.</p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3 class="footer-title">Liens Rapides</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Accueil</a></li>
                        <li><a href="#projects">Projets</a></li>
                        <li><a href="#videos">Vidéos</a></li>
                        <li><a href="#about">À propos</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3 class="footer-title">Services</h3>
                    <ul class="footer-links">
                        <li><a href="#">Conception Architecturale</a></li>
                        <li><a href="#">Design d'Intérieur</a></li>
                        <li><a href="#">Architecture Durable</a></li>
                        <li><a href="#">Gestion de Projet</a></li>
                        <li><a href="#">Consultation</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3 class="footer-title">Newsletter</h3>
                    <p>Abonnez-vous à notre newsletter pour recevoir nos dernières actualités.</p>
                    <div class="form-group">
                        <input type="email" class="form-control" placeholder="Votre email">
                    </div>
                    <button class="btn">S'abonner</button>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 ARCHEO Architecture. Tous droits réservés.</p>
            </div>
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

        // Hero slideshow
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slideshow-dot');
        const prevArrow = document.querySelector('.prev-arrow');
        const nextArrow = document.querySelector('.next-arrow');
        const currentSlideElement = document.getElementById('current-slide');
        const totalSlidesElement = document.getElementById('total-slides');
        
        // Initialiser le compteur
        totalSlidesElement.textContent = slides.length;
        
        function showSlide(n) {
            // Masquer toutes les slides
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            // Afficher la slide demandée
            currentSlide = (n + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
            
            // Mettre à jour le compteur
            currentSlideElement.textContent = currentSlide + 1;
        }
        
        function nextSlide() {
            showSlide(currentSlide + 1);
        }
        
        function prevSlide() {
            showSlide(currentSlide - 1);
        }
        
        // Événements pour les flèches
        nextArrow.addEventListener('click', nextSlide);
        prevArrow.addEventListener('click', prevSlide);
        
        // Événements pour les dots
        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                const slideIndex = parseInt(dot.getAttribute('data-index'));
                showSlide(slideIndex);
            });
        });
        
        // Change slide every 5 seconds
        let slideInterval = setInterval(nextSlide, 4000);
        
        // Pause slideshow on hover
        const heroSection = document.querySelector('.hero');
        heroSection.addEventListener('mouseenter', () => {
            clearInterval(slideInterval);
        });
        
        heroSection.addEventListener('mouseleave', () => {
            slideInterval = setInterval(nextSlide, 4000);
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

