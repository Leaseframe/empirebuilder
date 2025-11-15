<?php require_once('header.php'); ?>

<?php
if(!isset($_REQUEST['id'])) {
	header('location: logout.php'); 
	exit;
} else {
	// Check the id is valid or not
	$statement = $pdo->prepare("SELECT * FROM tbl_photo_media WHERE id_ph=?");
	$statement->execute(array($_REQUEST['id']));
	$total = $statement->rowCount();
	if( $total == 0 ) {
		header('location: logout.php');
		exit;
	}
}
	
// Getting photo ID to unlink from folder
$statement = $pdo->prepare("SELECT * FROM tbl_photo_media WHERE id_ph=?");
$statement->execute(array($_REQUEST['id']));
$result = $statement->fetchAll(PDO::FETCH_ASSOC);							
foreach ($result as $row) {
	$photo = $row['photos'];
}

// Unlink the photo
if($photo!='') {
	unlink('../assets/uploads/media_photos/'.$photo);
}

// Delete from tbl_photo
$statement = $pdo->prepare("DELETE FROM tbl_photo_media WHERE id_ph=?");
$statement->execute(array($_REQUEST['id']));

header("location: media-gallery.php?id=".$_REQUEST['m_id']);
?>