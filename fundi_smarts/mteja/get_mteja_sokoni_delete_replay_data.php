<?php
sleep(10);
include_once("../database/connection.php");
if(isset($_POST['sokoni_hitaji_id']) && isset($_POST['mteja_id']) && isset($_POST['fundi_id']) && isset($_POST['sokoni_hitaji_replay_id'])){
	
$sokoni_hitaji_id = $_POST['sokoni_hitaji_id'];
$fundi_id = $_POST['fundi_id'];
$mteja_id = $_POST['mteja_id'];
$sokoni_hitaji_replay_id = $_POST['sokoni_hitaji_replay_id'];

		  //SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_delete_replay_hitaji_fundi(sokoni_hitaji_replay_id, mteja_id) VALUES('$sokoni_hitaji_replay_id', '$mteja_id')")){
	
$result = mysqli_query($conn, $sql);

			$responseImage = array();
	array_push($responseImage, array("code"=>"delete_fundi_sokoni_replay_successfully", "message"=>"delete fundi sokoni replay successfully"));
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