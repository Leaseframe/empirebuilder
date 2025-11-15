<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Listes des Medias</h1>
	</div>
	<div class="content-header-right">
		<a href="medias-add.php" class="btn btn-primary btn-sm">Ajouter un média</a>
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
					            <th width="160">Titre du Média</th>
					            <th>Adresse/URL</th>
					            <th width="100">Date</th>
					            <th>Catégorie</th>
					            <th>Description</th>
					            <th width="120">Action</th>
					        </tr>
					    </thead>
					    <tbody>
					        <?php
					        $i = 0;
					        $statement = $pdo->prepare("SELECT * FROM tbl_medias ORDER BY id_m DESC");
					        $statement->execute();
					        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
					        
					        foreach ($result as $row) {
					            $i++;
					            ?>
					            <tr title="<?php echo htmlspecialchars($row['desc_m']); ?>">
					                <td class="text-center">
					                    <?php if(!empty($row['img_m'])): ?>
					                        <img src="../assets/uploads/<?php echo $row['img_m']; ?>" style="width:80px; height:60px; object-fit:cover; border:1px solid #ddd; border-radius:4px;" alt="<?php echo htmlspecialchars($row['title_m']); ?>">
					                    <?php else: ?>
					                        <div style="width:80px; height:60px; background:#f8f9fa; border:1px solid #ddd; border-radius:4px; display:flex; align-items:center; justify-content:center;">
					                            <small class="text-muted">Aucune image</small>
					                        </div>
					                    <?php endif; ?>
					                </td>
					                <td>
					                    <strong><?php echo htmlspecialchars($row['title_m']); ?></strong>
					                </td>
					                <td>
					                    <?php 
					                    $adresse = $row['adr_m'];
					                    // Si c'est une URL, on la rend cliquable
					                    if (filter_var($adresse, FILTER_VALIDATE_URL)) {
					                        echo '<a href="' . htmlspecialchars($adresse) . '" target="_blank" class="text-primary">' . htmlspecialchars($adresse) . '</a>';
					                    } else {
					                        echo htmlspecialchars($adresse);
					                    }
					                    ?>
					                </td>
					                <td><?php echo date('d/m/Y', strtotime($row['date_m'])); ?></td>
					                <td>
					                    <span class="badge badge-info"><?php echo htmlspecialchars($row['categ_m']); ?></span>
					                </td>
					                <td>
					                    <?php 
					                    if(!empty($row['desc_m'])) {
					                        echo substr($row['desc_m'], 0, 80) . (strlen($row['desc_m']) > 80 ? '...' : '');
					                    } else {
					                        echo '<span class="text-muted">Aucune description</span>';
					                    }
					                    ?>
					                </td>
					                <td>										
					                    <a href="medias-edit.php?id=<?php echo $row['id_m']; ?>" class="btn btn-primary btn-xs btn-block mb-1">Editer</a>
					                    <a href="#" class="btn btn-danger btn-xs btn-block mb-1" 
					                       data-href="medias-delete.php?id=<?php echo $row['id_m']; ?>" 
					                       data-toggle="modal" 
					                       data-target="#confirm-delete">Supprimer</a>
					                    <a href="media-gallery.php?id=<?php echo $row['id_m']; ?>" class="btn btn-success btn-xs btn-block">Gallerie</a>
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
                <p>Etes-vous sur de vouloir supprimer cet media?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                <a class="btn btn-danger btn-ok">Supprimer</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>