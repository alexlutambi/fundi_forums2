<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['hitaji_fundi_id']) && isset($_POST['omba_kazi_id'])){
	
$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
$omba_kazi_id = $_POST['omba_kazi_id'];

		  //SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "DELETE FROM tbl_fundi_omba_kazi WHERE omba_kazi_id  = '$omba_kazi_id' ") && 
		mysqli_query($conn, "DELETE FROM tbl_fundi_omba_kazi_budget WHERE omba_kazi_id  = '$omba_kazi_id' ") && 
		mysqli_query($conn, "DELETE FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id  = '$omba_kazi_id' ")){
	
			$responseImage = array();
	array_push($responseImage, array("code"=>"delete_omba_kazi_successfully", "message"=>"omba kazi deleted successfully"));
echo json_encode(array( "item_deleted_omba_kazi_part_data"=>$responseImage));
mysqli_close($conn);
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_omba_kazi_failed", "message"=>"omba kazi deletion failed"));
echo json_encode(array( "item_deleted_omba_kazi_part_data"=>$responseImage));
mysqli_close($conn);
	}

	
	//SAVE HITAJI FUNDI ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_omba_kazi_data_error", "message"=>"omba kazi deletion data error"));
echo json_encode(array( "item_deleted_omba_kazi_part_data"=>$responseImage));
mysqli_close($conn);
}


?>