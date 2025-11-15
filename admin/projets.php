<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Listes des projets</h1>
	</div>
	<div class="content-header-right">
		<a href="projets-add.php" class="btn btn-primary btn-sm">Ajouter un projets</a>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
					    <thead class="thead-dark">
					        <tr>
					            <th width="100">Image</th>
					            <th width="160">Titre du Projet</th>
					            <th>Adresse</th>
					            <th width="100">Date Début</th>
					            <th width="100">Date Fin</th>
					            <th width="80">Surface</th>
					            <th width="60">Chambres</th>
					            <th width="60">Sdbain</th>
					            <th width="80">Terrain</th>
					            <th>Catégorie</th>
					            <th width="120">Action</th>
					        </tr>
					    </thead>
					    <tbody>
					        <?php
					        $i = 0;
					        $statement = $pdo->prepare("SELECT * FROM tbl_projets ORDER BY id_proj DESC");
					        $statement->execute();
					        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
					        
					        foreach ($result as $row) {
					            $i++;

					            // Chemin de l'image par défaut si aucune image n'est spécifiée
                                // $image_path = !empty($row['image']) ? '../assets/uploads/' . $row['image'] : '../assets/uploads/default-projet.jpg';
					            ?>
					            <tr title="<?php echo htmlspecialchars($row['descrip_projet']); ?>">
					                <td class="text-center">
					                	<img src="../assets/uploads/<?php echo $row['img_projet']; ?>" style="width:80px; height:60px; object-fit:cover; border:1px solid #ddd; border-radius:4px;" alt="<?php echo htmlspecialchars($row['titre']); ?>">
					                </td>
					                <td>
					                    <strong><?php echo htmlspecialchars($row['titre']); ?></strong>
					                    <?php if(!empty($row['descrip_projet'])): ?>
					                        <br><small class="text-muted"><?php echo substr($row['descrip_projet'], 0, 50).'...'; ?></small>
					                    <?php endif; ?>
					                </td>
					                <td><?php echo htmlspecialchars($row['adresse']); ?></td>
					                <td><?php echo date('d/m/Y', strtotime($row['date_deb'])); ?></td>
					                <td>
					                    <?php 
					                    $date_fin = $row['date_fin'] ? date('d/m/Y', strtotime($row['date_fin'])) : 'En cours';
					                    echo $date_fin; 
					                    ?>
					                </td>
					                <td><?php echo $row['surface']; ?></td>
					                <td class="text-center">
					                    <?php echo $row['chambres'] ? $row['chambres'] : '-'; ?>
					                </td>
					                <td class="text-center">
					                    <?php echo $row['salles_de_bain'] ? $row['salles_de_bain'] : '-'; ?>
					                </td>
					                <td class="text-center">
					                    <?php echo $row['terrain'] ? $row['terrain'].'' : '-'; ?>
					                </td>
					                <td>
					                    <span class="badge badge-info"><?php echo htmlspecialchars($row['categ_projet']); ?></span>
					                </td>
					                <td>										
					                    <a href="projets-edit.php?id=<?php echo $row['id_proj']; ?>" class="btn btn-primary btn-xs btn-block mb-1">Editer</a>
					                    <a href="#" class="btn btn-danger btn-xs btn-block mb-1" 
					                       data-href="projets-delete.php?id=<?php echo $row['id_proj']; ?>" 
					                       data-toggle="modal" 
					                       data-target="#confirm-delete">Supprimer</a>
					                    <a href="photo.php?id=<?php echo $row['id_proj']; ?>" class="btn btn-success btn-xs btn-block">Gallerie</a>
					                </td>
					            </tr>
					            <?php
					        }
					        ?>							
					    </tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</section>


<div class="modal fade" id="confirm-delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" id="myModalLabel">Confirmation de suppression</h4>
            </div>
            <div class="modal-body">
                <p>Etes-vous sur de vouloir supprimer cet projet?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                <a class="btn btn-danger btn-ok">Supprimer</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>