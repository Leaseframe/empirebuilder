<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;

    if(empty($_POST['p_name'])) {
        $valid = 0;
        $error_message .= "Le nom du Membre ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_adr'])) {
        $valid = 0;
        $error_message .= "Le poste du Membre ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_description'])) {
        $valid = 0;
        $error_message .= "la description ne peut pas etre vide <br>";
    }

    $path = $_FILES['p_featured_photo']['name'];
    $path_tmp = $_FILES['p_featured_photo']['tmp_name'];

    if($path!='') {
        $ext = pathinfo( $path, PATHINFO_EXTENSION );
        $file_name = basename( $path, '.' . $ext );
        if( $ext!='jpg' && $ext!='JPG' && $ext!='png' && $ext!='PNG' && $ext!='jpeg' && $ext!='gif' ) {
            $valid = 0;
            $error_message .= 'Veuillez télécharger une image de type jpg, jpeg, gif ou png <br>';
        }
    }


    if($valid == 1) {

        if($path == '') {
        	$statement = $pdo->prepare("UPDATE tbl_team SET 
        							team_name = ?,
									team_post = ?,
									niveau = ?,
									team_about = ?
        							WHERE id=?");
        	$statement->execute(array(
        							$_POST['p_name'],
									$_POST['p_adr'],
									$_POST['p_niveau'],
									$_POST['p_description'],
        							$_REQUEST['id']
        						));
        } else {

        	unlink('../assets/uploads/'.$_POST['current_photo']);

			$final_name = 'team-featured-'.$_REQUEST['id'].'.'.$ext;
        	move_uploaded_file( $path_tmp, '../assets/uploads/'.$final_name );


        	$statement = $pdo->prepare("UPDATE tbl_team SET 
        							team_name = ?,
									team_post = ?,
									niveau = ?,
									team_about = ?,
									team_photo = ?
        							WHERE id=?");
        	$statement->execute(array(
        							$_POST['p_name'],
									$_POST['p_adr'],
									$_POST['p_niveau'],
									$_POST['p_description'],
									$final_name,
        							$_REQUEST['id']
        						));
        }
		
	
    	$success_message = 'Le Membre a bien été modifié.';
    }
}
?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php');
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_team WHERE id=?");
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
		<h1>Modification du membre</h1>
	</div>
	<div class="content-header-right">
		<a href="team.php" class="btn btn-primary btn-sm">Voir tout les membres</a>
	</div>
</section>

<?php
$statement = $pdo->prepare("SELECT * FROM tbl_team WHERE id=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);
foreach ($result as $row) {
	$p_name = $row['team_name'];
	$adresse = $row['team_post'];
	$descrip_projet = $row['team_about'];
	$img_projet = $row['team_photo'];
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
							<label for="" class="col-sm-3 control-label">Nom complet du Membre <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_name" class="form-control" value="<?php echo $p_name; ?>">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Poste du Membre <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_adr" class="form-control" value="<?php echo $adresse; ?>" placeholder="">
							</div>
						</div>	
							
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Selectionner un role</label>
							<div class="col-sm-4">
								<select name="p_niveau" class="form-control">
									<option>ceo</option>
									<option>directeur</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Photo courrante</label>
							<div class="col-sm-4" style="padding-top:4px;">
								<img src="../assets/uploads/<?php echo $img_projet; ?>" alt="" style="width:150px;">
								<input type="hidden" name="current_photo" value="<?php echo $img_projet; ?>">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Changer la Photo </label>
							<div class="col-sm-4" style="padding-top:4px;">
								<input type="file" name="p_featured_photo">
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Apropos du Membre</label>
							<div class="col-sm-8">
								<textarea name="p_description" class="form-control" cols="30" rows="10" id="editor1"><?php echo $descrip_projet; ?></textarea>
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