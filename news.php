
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Actualités | EMPIRE BUILDER</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            background-color: #000;
            color: #fff;
            line-height: 1.6;
        }

        a { text-decoration: none; color: inherit; }

        main {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
        }

        h1 {
            text-transform: uppercase;
            font-size: 32px;
            margin-bottom: 40px;
            letter-spacing: 2px;
            color: #fff;
            border-left: 3px solid #fff;
            padding-left: 10px;
        }

        .news-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
        }

        @media (min-width: 800px) {
            .news-list {
                grid-template-columns: 1fr 1fr;
            }
        }

        .news-item {
            background: #fff;
            color: #000;
            padding: 30px;
            margin:-0.8rem;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(255,255,255,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .news-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255,255,255,0.15);
        }

        .news-item .date {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }

        .news-item .title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .news-item .excerpt {
            margin-bottom: 15px;
            color: #333;
        }

        .news-item .read-more a {
            font-size: 14px;
            color: #0077cc;
            font-weight: 500;
        }

        .news-item .read-more a:hover {
            text-decoration: underline;
        }

        footer {
            margin-top: 60px;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #666;
            border-top: 1px solid #333;
        }

        .footer-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px 0;
        }

        .social-links {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .social-link {
            color: #666;
            text-decoration: none;
            font-size: 15px;
            transition: all 0.3s ease;
            padding: 4px;
            border-radius: 60%;
            background: #f8f9fa;
        }

        .social-link:hover {
            transform: translateY(-2px);
        }

        .facebook:hover { color: #1877F2; background: #1877F222; }
        .linkedin:hover { color: #0077B5; background: #0077B522; }
        .youtube:hover { color: #FF0000; background: #FF000022; }
        .tiktok:hover { color: #000000; background: #00000022; }
        .instagram:hover { color: #E4405F; background: #E4405F22; }

        /* Responsive Mobile */
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .social-links {
                justify-content: center;
                gap: 10px;
            }
            
            .social-link {
                font-size: 18px;
                padding: 6px;
            }
        }

        @media (max-width: 480px) {
            .social-links {
                gap: 8px;
            }
            
            .social-link {
                font-size: 16px;
                padding: 5px;
            }
        }
    </style>
</head>
<body>
    <?php include "header.php";  ?>

    <main>
        <h1>Actualités</h1>
        <div class="news-list">
            <?php
              $statement = $pdo->prepare("SELECT * FROM tbl_news ");
              $statement->execute();
              $result = $statement->fetchAll(PDO::FETCH_ASSOC);
              foreach ($result as $row) {
                  ?>
                    <div class="news-item">
                        <div class="date"><?php echo htmlspecialchars($row['date_news']); ?></div>
                        <div class="title"><a href="#"><?php echo htmlspecialchars($row['title_news']); ?></a></div>
                        <div class="excerpt"><?php echo htmlspecialchars(substr($row['desc_news'], 0, 80) . (strlen($row['desc_news']) > 80 ? '...' : '')); ?></div>
                        <div class="read-more"><a href="news-detail.php?news_id=<?= $row['id_news'].'&categ='.$row['date_news'] ?>">Lire la suite →</a></div>
                    </div>
                  <?php
              }
              ?>
        </div>
    </main>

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

    </script>
</body>
</html>
