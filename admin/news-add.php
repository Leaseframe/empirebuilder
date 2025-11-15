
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

		//Saving data into the main table tbl_product
		$statement = $pdo->prepare("INSERT INTO tbl_news(
										title_news,
										adr_news,
										date_news,
										desc_news,
										p_is_active
									) VALUES (?,?,?,?,?)");
		$statement->execute(array(
										$_POST['p_name'],
										$_POST['p_adr'],
										$_POST['p_date_deb'],
										$_POST['p_description'],
										$_POST['p_is_active']
									));
	
    	$success_message = 'News ajouté avec success.';
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Ajout news</h1>
	</div>
	<div class="content-header-right">
		<a href="news.php" class="btn btn-primary btn-sm">Voir toutes les news</a>
	</div>
</section>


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
								<input type="text" name="p_name" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Adresse de la News <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_adr" class="form-control" placeholder="Guinée-Conakry-Kipé">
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
					              value="2025-05-09"
					              class="w-full rounded-md border border-[#d1d5db] text-[#6b7280] text-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[#0f4a8d] focus:border-transparent"
					            />
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Description de la News</label>
							<div class="col-sm-8">
								<textarea name="p_description" class="form-control" cols="30" rows="10" id="editor1"></textarea>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Est Actif?</label>
							<div class="col-sm-8">
								<select name="p_is_active" class="form-control" style="width:auto;">
									<option value="1">Oui</option>
									<option value="0">Non</option>
								</select> 
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label"></label>
							<div class="col-sm-6">
								<button type="submit" class="btn btn-success pull-left" name="form1">Ajouter la News</button>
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