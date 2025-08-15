<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['sokoni_hitaji_id']) && isset($_POST['mteja_id'])){
	
$sokoni_hitaji_id = $_POST['sokoni_hitaji_id'];
$mteja_id = $_POST['mteja_id'];

		  if(mysqli_query($conn, "DELETE FROM tbl_sokoni_hitaji_mteja WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' ") && 
		mysqli_query($conn, "DELETE FROM tbl_product_hitaji_sokoni_fundi_images WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' ")){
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
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_delete_sokoni_data_error", "message"=>"delete sokoni deletion data error"));
echo json_encode(array( "item_deleted_sokoni_product_data"=>$responseImage));
mysqli_close($conn);
}


?>