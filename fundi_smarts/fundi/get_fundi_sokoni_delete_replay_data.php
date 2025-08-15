<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['sokoni_hitaji_id']) && isset($_POST['fundi_id']) && isset($_POST['sokoni_hitaji_replay_id'])){
	
$sokoni_hitaji_id = $_POST['sokoni_hitaji_id'];
$fundi_id = $_POST['fundi_id'];
$sokoni_hitaji_replay_id = $_POST['sokoni_hitaji_replay_id'];

		  //SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "DELETE FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_replay_id  = '$sokoni_hitaji_replay_id' ") && 
		mysqli_query($conn, "DELETE FROM tbl_product_sokoni_hitaji_replay_fundi_images WHERE sokoni_hitaji_replay_id  = '$sokoni_hitaji_replay_id' ")){
	
	$sql = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE fundi_id = '$fundi_id' AND sokoni_hitaji_id = '$sokoni_hitaji_id' AND is_active = 1 ORDER BY sokoni_hitaji_replay_id DESC;";

$result = mysqli_query($conn, $sql);

			$responseImage = array();
	array_push($responseImage, array("code"=>"delete_fundi_sokoni_replay_successfully", "message"=>"delete fundi sokoni replay successfully", "total_remained_replay"=>mysqli_num_rows($result)));
echo json_encode(array( "item_deleted_fundi_sokoni_replay_data"=>$responseImage));
mysqli_close($conn);
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"delete_fundi_sokoni_replay_failed", "message"=>"delete fundi sokoni replay failed"));
echo json_encode(array( "item_deleted_fundi_sokoni_replay_data"=>$responseImage));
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