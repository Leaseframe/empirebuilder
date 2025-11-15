<?php
ob_start();
include("inc/config.php");
include("inc/functions.php");
include("inc/CSRF_Protect.php");
$csrf = new CSRF_Protect();
$error_message = '';
$success_message = '';
$error_message1 = '';
$success_message1 = '';

// Check if the user is logged in or not
if(!isset($_SESSION['user'])) {
	header('location: login.php');
	exit;
}
?>

<!DOCTYPE html> 
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Panel d'Administration</title>

	<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/font-awesome.min.css">
	<link rel="stylesheet" href="css/ionicons.min.css">
	<link rel="stylesheet" href="css/datepicker3.css">
	<link rel="stylesheet" href="css/all.css">
	<link rel="stylesheet" href="css/select2.min.css">
	<link rel="stylesheet" href="css/dataTables.bootstrap.css">
	<link rel="stylesheet" href="css/jquery.fancybox.css">
	<link rel="stylesheet" href="css/AdminLTE.min.css">
	<link rel="stylesheet" href="css/_all-skins.min.css">
	<link rel="stylesheet" href="css/on-off-switch.css"/>
	<link rel="stylesheet" href="css/summernote.css">
	<link rel="stylesheet" href="style.css">

</head>

<body class="hold-transition fixed skin-blue sidebar-mini">

	<div class="wrapper">

		<header class="main-header">

			<a href="index.php" class="logo">
				<span class="logo-lg">Empire builder</span>
			</a>

			<nav class="navbar navbar-static-top">
				
				<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
					<span class="sr-only">Toggle navigation</span>
				</a>

				<span style="float:left;line-height:50px;color:#fff;padding-left:15px;font-size:18px;">Panel d'Administration</span>
    <!-- Top Bar ... User Inforamtion .. Login/Log out Area -->
				<div class="navbar-custom-menu">
					<ul class="nav navbar-nav">
						<li class="dropdown user user-menu">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown">
								<img src="../assets/uploads/<?php echo $_SESSION['user']['photo']; ?>" class="user-image" alt="User Image">
								<span class="hidden-xs"><?php echo $_SESSION['user']['full_name']; ?></span>
							</a>
							<ul class="dropdown-menu">
								<li class="user-footer">
									<div>
										<a href="profile-edit.php" class="btn btn-default btn-flat">Editer mon profile</a>
									</div>
									<div>
										<a href="logout.php" class="btn btn-default btn-flat">Déconnexion</a>
									</div>
								</li>
							</ul>
						</li>
					</ul>
				</div>

			</nav>
		</header>

  		<?php $cur_page = substr($_SERVER["SCRIPT_NAME"],strrpos($_SERVER["SCRIPT_NAME"],"/")+1); ?>
<!-- Side Bar to Manage Shop Activities -->
  		<aside class="main-sidebar">
    		<section class="sidebar">
      
      			<ul class="sidebar-menu">

			        <li class="treeview <?php if($cur_page == 'index.php') {echo 'active';} ?>">
			          <a href="index.php">
			            <i class="fa fa-dashboard"></i> <span>Dashboard</span>
			          </a>
			        </li>

			        <?php if ($_SESSION['user']['role'] == "Super Admin"): ?>
	                    <li class="treeview <?php if( ($cur_page == 'settings.php') ) {echo 'active';} ?>">
				          <a href="settings.php">
				            <i class="fa fa-sliders"></i> <span>Parametrage du Site</span>
				          </a>
				        </li>
	                <?php endif ?>

                    <li class="treeview <?php if( ($cur_page == 'projets.php') || ($cur_page == 'projets-add.php') || ($cur_page == 'projets-edit.php') ) {echo 'active';} ?>">
                        <a href="projets.php">
                            <i class="fa fa-shopping-bag"></i> <span>Gestion de Projet</span>
                        </a>
                    </li>

                    <li class="treeview <?php if( ($cur_page == 'slider.php') ) {echo 'active';} ?>">
			          <a href="slider.php">
			            <i class="fa fa-picture-o"></i> <span>Gestion du défilement</span>
			          </a>
			        </li>
                    
                    <!-- Icons to be displayed on Shop -->
                    <?php if ($_SESSION['user']['role'] == "Super Admin" || $_SESSION['user']['role'] == "Admin"): ?>
	                    <li class="treeview <?php if( ($cur_page == 'medias.php') ) {echo 'active';} ?>">
				          <a href="medias.php">
				            <i class="fa fa-list-ol"></i> <span>Gestion Medias</span>
				          </a>
				        </li>
	                <?php endif ?>

                    <li class="treeview <?php if( ($cur_page == 'news.php') ) {echo 'active';} ?>">
			          <a href="news.php">
			            <i class="fa fa-question-circle"></i> <span>Gestion News</span>
			          </a>
			        </li>

	                <?php if ($_SESSION['user']['role'] == "Super Admin"): ?>
	                    <li class="treeview <?php if( ($cur_page == 'team.php') ) {echo 'active';} ?>">
				          <a href="team.php">
				            <i class="fa fa-users"></i> <span>Gestion team</span>
				          </a>
				        </li>
	                <?php endif ?>

	                <?php if ($_SESSION['user']['role'] == "Super Admin" || $_SESSION['user']['role'] == "Admin" || $_SESSION['user']['role'] == "Responsable"): ?>
	                    <li class="treeview <?php if( ($cur_page == 'customer.php') || ($cur_page == 'customer-add.php') || ($cur_page == 'customer-edit.php') ) {echo 'active';} ?>">
				          <a href="customer.php">
				            <i class="fa fa-user-plus"></i> <span>Demande de projets</span>
				          </a>
				        </li>
	                <?php endif ?>

                    <li class="treeview <?php if( ($cur_page == 'page.php') ) {echo 'active';} ?>">
			          <a href="page.php">
			            <i class="fa fa-tasks"></i> <span>Parametrage de page</span>
			          </a>
			        </li>

			        
			        <li class="treeview <?php if( ($cur_page == 'social-media.php') ) {echo 'active';} ?>">
			          <a href="social-media.php">
			            <i class="fa fa-globe"></i> <span>Lien Media Sociaux</span>
			          </a>
			        </li>
      			</ul>
    		</section>
  		</aside>

  		<div class="content-wrapper">