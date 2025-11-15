
<?php
ob_start();
include("admin/inc/config.php");
include("admin/inc/functions.php");
include("admin/inc/CSRF_Protect.php");
$csrf = new CSRF_Protect(); 
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';


    $statement = $pdo->prepare("SELECT * FROM tbl_settings WHERE id=1");
    $statement->execute();
    $result = $statement->fetchAll(PDO::FETCH_ASSOC);
    foreach ($result as $row)
    { 
        $logo = $row['logo'];
        $contact_address = $row['contact_address'];
        $contact_email = $row['contact_email'];
        $contact_phone = $row['contact_phone'];
        $contact_map_iframe = $row['contact_map_iframe'];
    }


?>
<header>
    <div class="container header-container">
        <a href="#" class="logo" style="display: inline-flex; align-items: center; justify-content: flex-start; gap: 10px; font-style: italic; font-family: 'Playfair Display', 'Georgia', serif; letter-spacing: -0.3px; font-size: 15px; line-height: 1; text-decoration: none; color: #fff; font-weight: 500; vertical-align: middle;">
            <img src="assets/uploads/<?php echo $logo; ?>" style="width:80px;height: 50px; display: block; flex-shrink: 0;" alt="logo">
            <strong style="display: inline-block;">Let's Build It Together</strong>
        </a> 
        <nav id="main-nav">
            <ul>
                <li><a href="index.php">Accueil</a></li>

                <!-- Projets -->
                <li>
                    <a href="#">Projets</a>
                    <div class="mega-menu">
                        <ul>
                            <li><a href="projets.php?categ=Résidentiel">Résidentiel</a></li>
                            <li><a href="projets.php?categ=Hôtelier">Hôtelier</a></li>
                            <li><a href="projets.php?categ=Commercial">Commercial</a></li>
                            <li><a href="projets.php?categ=Publique">Publique</a></li>
                        </ul>
                    </div>
                </li>
                <!-- À propos -->
                <li>
                    <a href="#">Nous</a>
                    <div class="mega-menu">
                        <ul>
                            <li><a href="organigramme.php">Organigrame</a></li>
                            <li><a href="presentations.php">Presentation</a></li>
                            <li><a href="membres.php">Membres</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Médias -->
                <li>
                    <a href="#">Concept & développement</a>
                    <div class="mega-menu">
                        <ul>
                            <li><a href="media.php?categ=Tchomdja">Tchomdja</a></li>
                            <li><a href="media.php?categ=Kouma">Kouma</a></li>
                            <li><a href="media.php?categ=Soumoungni">Soumoungni</a></li>
                            <li><a href="media.php?categ=Doudhal">Doudhal</a></li>
                        </ul>
                    </div>
                </li>
                <!-- news -->
                <li><a href="news.php">News</a></li>
                <!-- Contact -->
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <div class="mobile-menu-btn" id="mobile-menu-btn">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</header>