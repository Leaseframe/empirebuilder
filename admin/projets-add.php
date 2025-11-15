<?php require_once('header.php'); ?>

<?php
if(isset($_POST['form1'])) {
	$valid = 1;

    if(empty($_POST['p_name'])) {
        $valid = 0;
        $error_message .= "Titre du projet ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_adr'])) {
        $valid = 0;
        $error_message .= "L'adresse ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_chbr'])) {
        $valid = 0;
        $error_message .= "Le nombre de chambre ne peut pas etre vide <br>";
    }

    if(empty($_POST['p_sdb'])) {
        $valid = 0;
        $error_message .= "Le nombre de salle de bain ne peut pas etre vide <br>";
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
        if( $ext!='jpg' && $ext!='png' && $ext!='jpeg' && $ext!='gif' ) {
            $valid = 0;
            $error_message .= 'Veuillez télécharger une image de type jpg, jpeg, gif ou png<br>';
        }
    } else {
    	$valid = 0;
        $error_message .= 'Sélèctionner une image<br>';
    }

    if($valid == 1) {

    	$statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_projets'");
		$statement->execute();
		$result = $statement->fetchAll();
		foreach($result as $row) {
			$ai_id=$row[10];
		}

    	if( isset($_FILES['photo']["name"]) && isset($_FILES['photo']["tmp_name"]) )
        {
        	$photo = array();
            $photo = $_FILES['photo']["name"];
            $photo = array_values(array_filter($photo));

        	$photo_temp = array();
            $photo_temp = $_FILES['photo']["tmp_name"];
            $photo_temp = array_values(array_filter($photo_temp));

        	$statement = $pdo->prepare("SHOW TABLE STATUS LIKE 'tbl_product_photo'");
			$statement->execute();
			$result = $statement->fetchAll();
			foreach($result as $row) {
				$next_id1=$row[10];
			}
			$z = $next_id1;

            $m=0;
            for($i=0;$i<count($photo);$i++)
            {
                $my_ext1 = pathinfo( $photo[$i], PATHINFO_EXTENSION );
		        if( $my_ext1=='jpg' || $my_ext1=='png' || $my_ext1=='jpeg' || $my_ext1=='gif' ) {
		            $final_name1[$m] = $z.'.'.$my_ext1;
                    move_uploaded_file($photo_temp[$i],"../assets/uploads/projet_photos/".$final_name1[$m]);
                    $m++;
                    $z++;
		        }
            }

            if(isset($final_name1)) {
            	for($i=0;$i<count($final_name1);$i++)
		        {
		        	$statement = $pdo->prepare("INSERT INTO tbl_product_photo (photo,p_id) VALUES (?,?)");
		        	$statement->execute(array($final_name1[$i],$ai_id));
		        }
            }            
        }

		$final_name = 'projet-featured-'.$ai_id.'.'.$ext;
        move_uploaded_file( $path_tmp, '../assets/uploads/'.$final_name );

		//Saving data into the main table tbl_product
		$statement = $pdo->prepare("INSERT INTO tbl_projets(
										titre,
										adresse,
										date_deb,
										date_fin,
										descrip_projet,
										categ_projet,
										surface,
										chambres,
										salles_de_bain,
										terrain,
										img_projet,
										p_is_active
									) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
		$statement->execute(array(
										$_POST['p_name'],
										$_POST['p_adr'],
										$_POST['p_date_deb'],
										$_POST['p_date_fin'],
										$_POST['p_description'],
										$_POST['p_categ'],
										$_POST['p_surface'],
										$_POST['p_chbr'],
										$_POST['p_sdb'],
										$_POST['p_terrain'],
										$final_name,
										$_POST['p_is_active']
									));
	
    	$success_message = 'Projet ajouté avec success.';
    }
}
?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Ajout projet</h1>
	</div>
	<div class="content-header-right">
		<a href="projets.php" class="btn btn-primary btn-sm">Voir tous les projets</a>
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
							<label for="" class="col-sm-3 control-label">Titre du Projet <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_name" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Adresse du Projet <span>*</span></label>
							<div class="col-sm-4">
								<input type="text" name="p_adr" class="form-control" placeholder="Guinée-Conakry-Kipé">
							</div>
						</div>	
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Date début projet</label>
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
							<label for="" class="col-sm-3 control-label">Date fin projet</label>
							<div class="col-sm-4">
								<input
					              id="date-trouve"
					              required=""
					              type="date"
					              name="p_date_fin"
					              value="2025-05-09"
					              class="w-full rounded-md border border-[#d1d5db] text-[#6b7280] text-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-[#0f4a8d] focus:border-transparent"
					            />
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Selectionner une Catégorie</label>
							<div class="col-sm-4">
								<select name="p_categ" class="form-control">
									<option>Résidentiel</option>
									<option>Hôtelier</option>
									<option>Commercial</option>
									<option>Publique</option>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Selectionner une surface</label>
							<div class="col-sm-4">
								<select name="p_surface" class="form-control select2">
									<?php
									$statement = $pdo->prepare("SELECT * FROM type_surface ");
									$statement->execute();
									$result = $statement->fetchAll(PDO::FETCH_ASSOC);			
									foreach ($result as $row) {
										?>
										<option value="<?php echo $row['surface']; ?>"><?php echo $row['surface']; ?></option>
										<?php
									}
									?>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Nombre de chambres<span>*</label>
							<div class="col-sm-4">
								<input type="number" name="p_chbr" class="form-control">
							</div>
						</div>	
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Nbr Salle de bain <span>*</span></label>
							<div class="col-sm-4">
								<input type="number" name="p_sdb" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Selectionner un terraie</label>
							<div class="col-sm-4">
								<select name="p_terrain" class="form-control select2">
									<?php
									$statement = $pdo->prepare("SELECT * FROM type_surface ");
									$statement->execute();
									$result = $statement->fetchAll(PDO::FETCH_ASSOC);			
									foreach ($result as $row) {
										?>
										<option value="<?php echo $row['surface']; ?>"><?php echo $row['surface']; ?></option>
										<?php
									}
									?>
								</select>
							</div>
						</div>

						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Photo de couverture du projet<span>*</span></label>
							<div class="col-sm-4" style="padding-top:4px;">
								<input type="file" name="p_featured_photo">
							</div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Les images de Gallerie</label>
							<div class="col-sm-4" style="padding-top:4px;">
								<table id="ProductTable" style="width:100%;">
			                        <tbody>
			                            <tr>
			                                <td>
			                                    <div class="upload-btn">
			                                        <input type="file" name="photo[]" style="margin-bottom:5px;">
			                                    </div>
			                                </td>
			                                <td style="width:28px;"><a href="javascript:void()" class="Delete btn btn-danger btn-xs">X</a></td>
			                            </tr>
			                        </tbody>
			                    </table>
							</div>
							<div class="col-sm-2">
			                    <input type="button" id="btnAddNew" value="Add Item" style="margin-top: 5px;margin-bottom:10px;border:0;color: #fff;font-size: 14px;border-radius:3px;" class="btn btn-warning btn-xs">
			                </div>
						</div>
						<div class="form-group">
							<label for="" class="col-sm-3 control-label">Description du projet</label>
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
								<button type="submit" class="btn btn-success pull-left" name="form1">Ajouter le Projet</button>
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
    document.getElementById('date-trouve').valueAsDate = new Date();
</script>