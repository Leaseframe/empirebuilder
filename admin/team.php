<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Listes des Membres</h1>
	</div>
	<div class="content-header-right">
		<a href="team-add.php" class="btn btn-primary btn-sm">Ajouter un Membre</a>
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
					            <th width="160">Nom complet</th>
					            <th>Poste</th>
					            <th>Apropos</th>
					            <th width="120">Action</th>
					        </tr>
					    </thead>
					    <tbody>
					        <?php
					        $i = 0;
					        $statement = $pdo->prepare("SELECT * FROM tbl_team ORDER BY id DESC");
					        $statement->execute();
					        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
					        
					        foreach ($result as $row) {
					            
					            ?>
					            <tr title="<?php echo htmlspecialchars($row['team_about']); ?>">
					            	<td class="text-center">
					                    <?php if(!empty($row['team_photo'])): ?>
					                        <img src="../assets/uploads/<?php echo $row['team_photo']; ?>" style="width:80px; height:60px; object-fit:cover; border:1px solid #ddd; border-radius:4px;" alt="<?php echo htmlspecialchars($row['team_name']); ?>">
					                    <?php else: ?>
					                        <div style="width:80px; height:60px; background:#f8f9fa; border:1px solid #ddd; border-radius:4px; display:flex; align-items:center; justify-content:center;">
					                            <small class="text-muted">Aucune image</small>
					                        </div>
					                    <?php endif; ?>
					                </td>
					                <td>
					                    <strong><?php echo htmlspecialchars($row['team_name']); ?></strong>
					                </td>
					                <td><?php echo htmlspecialchars($row['team_post']); ?></td>
					                <td>
					                    <?php 
					                    if(!empty($row['team_about'])) {
					                        echo substr($row['team_about'], 0, 80) . (strlen($row['team_about']) > 80 ? '...' : '');
					                    } else {
					                        echo '<span class="text-muted">Aucune description</span>';
					                    }
					                    ?>
					                </td>
					                <td>										
					                    <a href="team-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-xs btn-block mb-1">Editer</a>
					                    <a href="#" class="btn btn-danger btn-xs btn-block mb-1" 
					                       data-href="team-delete.php?id=<?php echo $row['id']; ?>" 
					                       data-toggle="modal" 
					                       data-target="#confirm-delete">Supprimer</a>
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
                <p>Etes-vous sur de vouloir supprimer cet membre?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                <a class="btn btn-danger btn-ok">Supprimer</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>