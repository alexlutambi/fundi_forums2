<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['sokoni_hitaji_fundi_id']) && isset($_POST['fundi_id'])){
	
$sokoni_hitaji_fundi_id = $_POST['sokoni_hitaji_fundi_id'];
$fundi_id = $_POST['fundi_id'];

		  //SAVE HITAJI FUNDI STARTS
			if(mysqli_query($conn, "INSERT INTO tbl_sokoni_hitaji_fundi_delete_fundi(sokoni_hitaji_fundi_id, fundi_id) VALUES ('$sokoni_hitaji_fundi_id', '$fundi_id')")){
	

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

	
	//SAVE HITAJI FUNDI ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_delete_sokoni_data_error", "message"=>"delete sokoni deletion data error"));
echo json_encode(array( "item_deleted_sokoni_product_data"=>$responseImage));
mysqli_close($conn);
}


?>