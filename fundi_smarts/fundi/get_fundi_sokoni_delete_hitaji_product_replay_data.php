<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['sokoni_hitaji_fundi_mteja_replay_id']) && isset($_POST['fundi_id'])){
	
$sokoni_hitaji_fundi_mteja_replay_id = $_POST['sokoni_hitaji_fundi_mteja_replay_id'];
$fundi_id = $_POST['fundi_id'];

  if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ORDER BY sokoni_hitaji_fundi_mteja_replay_id DESC;")) > 0){
    if(mysqli_query($conn, "DELETE FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id'") && 
		mysqli_query($conn, "DELETE FROM tbl_product_sokoni_hitaji_fundi_replay_mteja_images WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ")){
			$responseImage = array();
	array_push($responseImage, array("code"=>"delete_sokoni_successfully", "message"=>"delete fundi sokoni successfully"));
echo json_encode(array( "item_deleted_sokoni_product_data"=>$responseImage));
mysqli_close($conn);
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_sokoni_failed", "message"=>"delete fundi sokoni failed"));
echo json_encode(array( "item_deleted_sokoni_product_data"=>$responseImage));
mysqli_close($conn);
	}
  }else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_sokoni_failed", "message"=>"delete fundi sokoni failed"));
echo json_encode(array( "item_deleted_sokoni_product_data"=>$responseImage));
mysqli_close($conn);  
  }
		
}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_delete_sokoni_data_error", "message"=>"delete sokoni deletion data error"));
echo json_encode(array( "item_deleted_sokoni_product_data"=>$responseImage));
mysqli_close($conn);
}


?>