<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;

    $path = $_FILES['photo']['name'];
    $path_tmp = $_FILES['photo']['tmp_name'];

    if($path != '') {
    	$ext = pathinfo( $path, PATHINFO_EXTENSION );
        $file_name = basename( $path, '.' . $ext );
        if( $ext!='jpg' && $ext!='png' && $ext!='jpeg' && $ext!='gif' ) {
            $valid = 0;
            $error_message .= 'Veuillez télécharger une image de type jpg, jpeg, gif ou png<br>';
        }
    }
       
    if($valid == 1) {

    	if($path == '') {
    		// updating into the database
			// $statement = $pdo->prepare("UPDATE tbl_product_photo SET caption=? WHERE id=?");
			// $statement->execute(array($_POST['caption'],$_REQUEST['id']));
			$error_message .= 'Veuillez télécharger une image <br>';
    	} else {
    		unlink('../assets/uploads/media_photos/'.$_POST['previous_photo']);

    		$final_name = 'photo-projet_'.$_REQUEST['id'].'.'.$ext;
        	move_uploaded_file( $path_tmp, '../assets/uploads/media_photos/'.$final_name );

        	// updating into the database
			$statement = $pdo->prepare("UPDATE tbl_photo_media SET photos=? WHERE id_ph=?");
			$statement->execute(array($final_name,$_REQUEST['id']));
    	}
    	
    	$success_message = 'Photo modifiée avec succèss.';
    }
}
?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php');
	exit; 
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_photo_media WHERE id_ph=?");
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
		<h1>Edition de Photo</h1>
	</div>
	<div class="content-header-right">
		<a href="media-gallery.php?id=<?=$_REQUEST['m_id']?>" class="btn btn-primary btn-sm">Voir la liste de gallerie</a>
	</div>
</section>

<?php							
foreach ($result as $row) {
	$photo = $row['photos'];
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
				            <label for="" class="col-sm-2 control-label">Photo existante</label>
				            <div class="col-sm-6" style="padding-top:6px;">
				                <img src="../assets/uploads/media_photos/<?php echo $photo; ?>" class="existing-photo" style="width:300px;">

				                <input type="hidden" name="previous_photo" value="<?php echo $photo; ?>">
				            </div>
				        </div>
						<div class="form-group">
							<label for="" class="col-sm-2 control-label">Uploader une nouvelle Photo <span>*</span></label>
							<div class="col-sm-4" style="padding-top:6px;">
								<input type="file" name="photo">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-2 control-label"></label>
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