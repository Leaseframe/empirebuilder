<?php require_once('header.php'); ?>

<section class="content-header">
	<div class="content-header-left">
		<h1>Listes des Clients</h1>
	</div>
</section>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-info">
				<div class="box-body table-responsive">
					<table id="example1" class="table table-bordered table-hover table-striped">
						<thead>
							<tr>
								<th width="180">Nom</th>
								<th width="150">Address Email</th>
								<th width="180">Téléphone</th>
								<th width="180">Intéret</th>
								<th width="180">Parler de nous</th>
								<th width="180">Message</th>
								<th width="180">Date</th>
								<th>Status</th>
								<th width="100">Changer le Status</th>
								<th width="100">Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$i=0;
							$statement = $pdo->prepare("SELECT * FROM tbl_contact");
							$statement->execute();
							$result = $statement->fetchAll(PDO::FETCH_ASSOC);						
							foreach ($result as $row) {
								?>
								<tr class="<?php if($row['contact_status']==1) {echo 'bg-g';}else {echo 'bg-r';} ?>">
									<td><?php echo $row['visitor_name']; ?></td>
									<td><?php echo $row['visitor_email']; ?></td>
									<td><?php echo $row['visitor_phone']; ?></td>
									<td><?php echo $row['visitor_sujet']; ?></td>
									<td><?php echo $row['contact_social']; ?></td>
									<td><?php echo substr($row['visitor_message'], 0, 100).'...'; ?></td>
									<td><?php echo $row['date_creat']; ?></td>
									<td><?php if($row['contact_status']==1) {echo 'Démande Traitée';} else {echo 'Démande non Traitée';} ?></td>
									<td>
										<a href="customer-change-status.php?id=<?php echo $row['id_cont']; ?>" class="btn btn-success btn-xs">Change Status</a>
									</td>
									<td>
										<a href="#" class="btn btn-danger btn-xs" data-href="customer-delete.php?id=<?php echo $row['id_cont']; ?>" data-toggle="modal" data-target="#confirm-delete">Supprimer</a>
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
                <h4 class="modal-title" id="myModalLabel">Delete Confirmation</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure want to delete this item?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a class="btn btn-danger btn-ok">Delete</a>
            </div>
        </div>
    </div>
</div>


<?php require_once('footer.php'); ?>