<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Listes des News</h1>
	</div>
	<div class="content-header-right">
		<a href="news-add.php" class="btn btn-primary btn-sm">Ajouter une News</a>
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
					            <th width="160">Titre de News</th>
					            <th>Adresse</th>
					            <th width="100">Date</th>
					            <th>Description</th>
					            <th width="120">Action</th>
					        </tr>
					    </thead>
					    <tbody>
					        <?php
					        $i = 0;
					        $statement = $pdo->prepare("SELECT * FROM tbl_news ORDER BY id_news DESC");
					        $statement->execute();
					        $result = $statement->fetchAll(PDO::FETCH_ASSOC);
					        
					        foreach ($result as $row) {
					            
					            ?>
					            <tr title="<?php echo htmlspecialchars($row['desc_news']); ?>">

					                <td>
					                    <strong><?php echo htmlspecialchars($row['title_news']); ?></strong>
					                </td>
					                <td>
					                    <?php 
					                    $adresse = $row['adr_news'];
					                    // Si c'est une URL, on la rend cliquable
					                    if (filter_var($adresse, FILTER_VALIDATE_URL)) {
					                        echo '<a href="' . htmlspecialchars($adresse) . '" target="_blank" class="text-primary">' . htmlspecialchars($adresse) . '</a>';
					                    } else {
					                        echo htmlspecialchars($adresse);
					                    }
					                    ?>
					                </td>
					                <td><?php echo date('d/m/Y', strtotime($row['date_news'])); ?></td>
					                <td>
					                    <?php 
					                    if(!empty($row['desc_news'])) {
					                        echo substr($row['desc_news'], 0, 80) . (strlen($row['desc_news']) > 80 ? '...' : '');
					                    } else {
					                        echo '<span class="text-muted">Aucune description</span>';
					                    }
					                    ?>
					                </td>
					                <td>										
					                    <a href="news-edit.php?id=<?php echo $row['id_news']; ?>" class="btn btn-primary btn-xs btn-block mb-1">Editer</a>
					                    <a href="#" class="btn btn-danger btn-xs btn-block mb-1" 
					                       data-href="news-delete.php?id=<?php echo $row['id_news']; ?>" 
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
                <p>Etes-vous sur de vouloir supprimer cette news?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Annuler</button>
                <a class="btn btn-danger btn-ok">Supprimer</a>
            </div>
        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>