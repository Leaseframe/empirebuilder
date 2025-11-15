<?php 
if (session_status() == PHP_SESSION_NONE) 
  {
    session_start();
  }
  require_once('header.php');
  include_once('../filters/auth_filters.php');
 ?>

<section class="content-header">
	<h1>Dashboard</h1>
</section>

<?php

$statement = $pdo->prepare("SELECT * FROM tbl_projets WHERE p_is_active='1'");
$statement->execute();
$total_projet = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_medias WHERE p_is_active='1'");
$statement->execute();
$total_medias = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_video ");
$statement->execute();
$total_video = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE p_is_active='1'");
$statement->execute();
$total_news = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_slider ");
$statement->execute();
$total_slider = $statement->rowCount();

$statement = $pdo->prepare("SELECT * FROM tbl_contact ");
$statement->execute();
$total_client = $statement->rowCount();

?>

<section class="content">
<div class="row">
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-primary">
                <div class="inner">
                  <h3><?php echo $total_projet; ?></h3>

                  <p>Projets</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-android-cart"></i>
                </div>
                
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-maroon">
                <div class="inner">
                  <h3><?php echo $total_medias; ?></h3>

                  <p>Médias images</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-clipboard"></i>
                </div>
                
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-green">
                <div class="inner">
                  <h3><?php echo $total_video; ?></h3>

                  <p>Médias Vidéos</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-android-checkbox-outline"></i>
                </div>
               
              </div>
            </div>
            <!-- ./col -->
            <div class="col-lg-3 col-xs-6">
              <!-- small box -->
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3><?php echo $total_news; ?></h3>

                  <p>News</p>
                </div>
                <div class="icon">
                  <i class="ionicons ion-checkmark-circled"></i>
                </div>
                
              </div>
            </div>
			<!-- ./col -->
			
			<div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-orange">
				  <div class="inner">
					<h3><?php echo $total_slider; ?></h3>
  
					<p>Image défilement</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-load-a"></i>
				  </div>
				  
				</div>
			  </div>

			  <div class="col-lg-3 col-xs-6">
				<!-- small box -->
				<div class="small-box bg-red">
				  <div class="inner">
					<h3><?php echo $total_client; ?></h3>
  
					<p>Clients actifs</p>
				  </div>
				  <div class="icon">
					<i class="ionicons ion-person-stalker"></i>
				  </div>
				  
				</div>
			  </div>

		  </div>
		  
</section>

<?php require_once('footer.php'); ?>