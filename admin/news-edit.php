<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;

    if(empty($_POST['p_name'])) {
        $valid = 0;
        $error_message .= "Titre de la news ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_adr'])) {
        $valid = 0;
        $error_message .= "L'adresse ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_description'])) {
        $valid = 0;
        $error_message .= "la description ne peut pas etre vide <br>";
    }


    if($valid == 1) {

        $statement = $pdo->prepare("UPDATE tbl_news SET 
    							title_news = ?,
								adr_news = ?,
								date_news = ?,
								desc_news = ?,
								p_is_active = ?

    							WHERE id_news=?");
    	$statement->execute(array(
    							$_POST['p_name'],
								$_POST['p_adr'],
								$_POST['p_date_deb'],
								$_POST['p_description'],
								$_POST['p_is_active'],
    							$_REQUEST['id']
    						));
		
	
    	$success_message = 'La news a bien été modifié.';
    }
}
?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE id_news=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	$result = $statement->fetchAll(PDO::FETCH_ASSOC);
	if( $total == 0 ) {
		header('location: logout.php');
		exit;
	}
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Modification de la news</h1>
	</div>
	<div class="content-header-right">
		<a href="news.php" class="btn btn-primary btn-sm">Voir toutes les news</a>
	</div>
</section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_news WHERE id_news=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$p_name = $row['title_news'];
	$adresse = $row['adr_news'];
	$date_deb = $row['date_news'];
	$descrip_projet = $row['desc_news'];
	$p_is_active = $row['p_is_active'];
}

?>


<section class="content">

	<div class="row">
		<div class="col-md-12">

			<?php if($error_message): ?>
			<div class="callout callout-danger">
			
			<p>
			<?php echo $error_message; ?>
			</p>
			</div>
			<?php endif; ?>

			<?php if($success_message): ?>
			<div class="callout callout-success">
			
			<p><?php echo $success_message; ?></p>
			</div>
			<?php endif; ?>

			<form class="form-horizontal" action="" method="post" enctype="multipart/form-data">

				<div class="box box-info">
					<div class="box-body">

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Titre de la News <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_name" class="form-control" value="<?php echo $p_name; ?>">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Adresse de la News <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_adr" class="form-control" value="<?php echo $adresse; ?>" placeholder="Guinée-Conakry-Kipé">
							</div>
						</div>	
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Date de la News</label>
							<div class="col-sm-4">
								<input
					              id="date-trouvee"
					              required=""
					              type="date"
					              name="p_date_deb"
					              value="<?php echo $date_deb; ?>"
					              class="w-full rounded-md border border-[#d1d5db] text-[#6b7280] text-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[#0f4a8d] focus:border-transparent"
					            />
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Description du projet</label>
							<div class="col-sm-8">
								<textarea name="p_description" class="form-control" cols="30" rows="10" id="editor1"><?php echo $descrip_projet; ?></textarea>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Est actif?</label>
							<div class="col-sm-8">
								<select name="p_is_active" class="form-control" style="width:auto;">
									<option value="1" <?php if($p_is_active == '1'){echo 'selected';} ?>>Oui</option>
									<option value="0" <?php if($p_is_active == '0'){echo 'selected';} ?>>Non</option>
									
								</select> 
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left" name="form1">Modifier</button>
							</div>
						</div>
					</div>
				</div>

			</form>


		</div>
	</div>

</section>

<?php require_once('footer.php'); ?>

<script>
    document.getElementById('date-trouvee').valueAsDate = new Date();
</script>