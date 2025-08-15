<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['hitaji_spare_id']) && isset($_POST['nimepata_check']) && isset($_POST['hitaji_spare_replay_id'])){
	$hitaji_spare_id = $_POST['hitaji_spare_id'];
$nimepata_check = $_POST['nimepata_check'];
$hitaji_spare_replay_id = $_POST['hitaji_spare_replay_id'];

if(mysqli_query($conn,  "DELETE FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_replay_id = '$hitaji_spare_replay_id';") && 
mysqli_query($conn,  "DELETE FROM tbl_fundi_hitaji_spare_replay_images WHERE hitaji_spare_replay_id = '$hitaji_spare_replay_id';")){

$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"spare_deleted_successfully","message"=>"Spare updated successfully"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));
	
}else{
	$response_details_fundi = array();
$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"spare_nimepata_failed","message"=>"Spare updated failed"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));

}	

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));

}


//seller data ends	


?>