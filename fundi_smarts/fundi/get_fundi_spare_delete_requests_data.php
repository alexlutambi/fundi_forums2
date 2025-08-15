<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['hitaji_spare_id']) && isset($_POST['fundi_id'])){
	
$hitaji_spare_id = $_POST['hitaji_spare_id'];
$fundi_id = $_POST['fundi_id'];

		  //SAVE HITAJI FUNDI STARTS
		  if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_fundi_hitaji_spare WHERE hitaji_spare_id = '$hitaji_spare_id' AND fundi_id = '$fundi_id' ORDER BY hitaji_spare_id DESC;")) > 0){
			  if(mysqli_query($conn, "DELETE FROM tbl_fundi_hitaji_spare WHERE hitaji_spare_id = '$hitaji_spare_id' ") && 
		mysqli_query($conn, "DELETE FROM tbl_fundi_hitaji_spare_images WHERE hitaji_spare_id = '$hitaji_spare_id' ")){
				$responseImage = array();
	array_push($responseImage, array("code"=>"delete_spare_successfully", "message"=>"spare deleted successfully 1"));
echo json_encode(array( "item_deleted_spare_part_data"=>$responseImage));
mysqli_close($conn);
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_spare_failed", "message"=>"spare deletion failed"));
echo json_encode(array( "item_deleted_spare_part_data"=>$responseImage));
mysqli_close($conn);
	}
		  }else{
			if(mysqli_query($conn, "INSERT INTO tbl_fundi_hitaji_spare_delete(hitaji_spare_id, fundi_id) VALUES ('$hitaji_spare_id', '$fundi_id')")){
	
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_spare_successfully", "message"=>"spare deleted successfully 2"));
echo json_encode(array( "item_deleted_spare_part_data"=>$responseImage));
mysqli_close($conn);
	
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_spare_data_failed", "message"=>"spare deletion data failed"));
echo json_encode(array( "item_deleted_spare_part_data"=>$responseImage));
mysqli_close($conn);
	}  
		  }
			

	
	//SAVE HITAJI FUNDI ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_spare_data_error", "message"=>"spare deletion data error"));
echo json_encode(array( "item_deleted_spare_part_data"=>$responseImage));
mysqli_close($conn);
}


?>