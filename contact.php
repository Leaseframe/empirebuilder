<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="assets/css/style.css?t=<?= time(); ?>" media="all" rel="stylesheet">

    <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <!-- Template Javascript -->
  
  <script type="text/javascript" src="assets/js/sweetalert.min.js"></script>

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
                            <p><?php echo $contact_address; ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Téléphone</h3>
                            <p><?php echo $contact_phone; ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <p><?php echo $contact_email; ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Horaires</h3>
                            <p><?php echo $contact_map_iframe; ?></p>
                        </div>
                    </div>
                </div>
                <div class="contact-form">
                    <h2>Formulaire de Contact</h2>
                    <form action="#" method="POST" id="contactForm" class="formconnecte">
                        <div class="form-group">
                            <label for="name">Nom :</label>
                            <input type="text" class="form-control name" id="name" name="name" required> 
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email :</label>
                            <input type="text" class="form-control email" id="email" name="email" required> 
                        </div>

                        <div class="form-group">
                            <label for="phone">Téléphone :</label>
                            <input type="tel" class="form-control phone" id="phone" name="phone"> 
                        </div>

                        <div class="form-group">
                            <label for="interest">Intérêt :</label>
                            <select id="interest" name="interest" class="form-control interest" >
                                <option disabled="" selected="" value="" >
                                -- Sélectionner --
                                </option>
                                <option value="residential" style="color:#000;">Projet Résidentiel</option>
                                <option value="hôtelier" style="color:#000;">Hôtellerie</option>
                                <option value="commercial" style="color:#000;">Commercial</option>
                                <option value="public" style="color:#000;">Public</option>
                                <option value="other" style="color:#000;">Autre</option>
                            </select> 
                        </div>

                        <div class="form-group">
                            <label for="referral">Comment avez-vous entendu parler de nous ?</label>
                            <select id="referral" name="referral" class="form-control referral">
                                <option disabled="" selected="" value="" >
                                -- Sélectionner --
                                </option>
                                <option value="google" style="color:#000;">Google</option>
                                <option value="social_media" style="color:#000;">Réseaux Sociaux</option>
                                <option value="newsletter" style="color:#000;">Newsletter</option>
                                <option value="exhibition" style="color:#000;">Exposition</option>
                                <option value="referral" style="color:#000;">Référence</option>
                                <option value="media_article" style="color:#000;">Article Médias</option>
                                <option value="other" style="color:#000;">Autre</option>
                            </select> 
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Votre message :</label>
                            <textarea id="message" class="form-control message" name="message" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn envoyer">Envoyer le message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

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
    </script>

    <script type="text/javascript">
    
    $(document).ready(function(){
  
      var urls = "api/SendContact.php";

      $(".envoyer").change(function() 
      {
        $(".formconnecte").submit();
      });
            
            
      $(".formconnecte").on('submit',function(event) 
      {
        event.preventDefault();

            var gname     = $('.formconnecte .name').val();
            var gemail    = $('.formconnecte .email').val();
            var gmobil    = $('.formconnecte .phone').val();
            var gservice  = $('.formconnecte .interest').val();
            var greferral  = $('.formconnecte .referral').val();
            var gmessage  = $('.formconnecte .message').val();

            let datas = new FormData();

            datas.append('gname',gname);
            datas.append('gemail',gemail);
            datas.append('gmobil',gmobil);
            datas.append('gservice',gservice);
            datas.append('greferral',greferral);
            datas.append('gmessage',gmessage);
            
            const xhl = new XMLHttpRequest();

            xhl.open("POST",urls,true);

            xhl.responseType = 'json';

            xhl.onreadystatechange = () => {

              if (xhl.readyState === 4) {

                if (xhl.status >= 200 && xhl.status <= 210) {

                  var res = xhl.response;

                  if(res.message == "OK")
                  {
                      $('.name').val('');
                      $('.email').val('');
                      $('.phone').val('');
                      $('.message').val('');

                      swal("Votre demande de projet nous a bien été envoyée. Nous vous contacterons dans les heures qui suivent", 
                      {
                          icon: "success",
                      });

                   }
                   else
                   {
                      swal(res.message, 
                      {
                          icon: "warning",
                      });
                   }

                } 
                else {

                  swal("Une erreur est survenue", 
                  {
                        icon: "warning",
                  });

                }

              }

            };

            xhl.send(datas);
      });
    });

  </script>
</body>
</html>
