<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['mteja_id']) && isset($_POST['sokoni_hitaji_fundi_mteja_replay_id'])){
	$sokoni_hitaji_fundi_mteja_replay_id = $_POST['sokoni_hitaji_fundi_mteja_replay_id'];
    $mteja_id = $_POST['mteja_id'];
	
	if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' AND mteja_id = '$mteja_id' ORDER BY sokoni_hitaji_fundi_mteja_replay_id ASC;")) > 0){
		//get mteja request data starts
if(mysqli_query($conn, " DELETE FROM tbl_sokoni_hitaji_mteja_replay_to_fundi_fundi_delete WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ;") &&
 mysqli_query($conn, " DELETE FROM tbl_sokoni_hitaji_mteja_replay_to_fundi_user_delete WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ;") 
	&& mysqli_query($conn, " DELETE FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ;")){
	
$sqlHitajiFundiImages = " SELECT * FROM tbl_product_sokoni_hitaji_fundi_replay_mteja_images WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ORDER BY sokoni_hitaji_fundi_mteja_replay_image_id ASC;";
$result_hitaji_fundi_images = mysqli_query($conn, $sqlHitajiFundiImages);

while($row_hitaji_fundi_images=mysqli_fetch_array($result_hitaji_fundi_images)){ 
$sokoni_hitaji_fundi_mteja_replay_image_id = $row_hitaji_fundi_images[0];
$sokoni_fundi_url = $row_hitaji_fundi_images[2];
$sokoni_fundi_thumb_color = $row_hitaji_fundi_images[4];
if(mysqli_query($conn, " DELETE FROM tbl_product_sokoni_hitaji_fundi_replay_mteja_images WHERE sokoni_hitaji_fundi_mteja_replay_image_id = '$sokoni_hitaji_fundi_mteja_replay_image_id' ;")){
	
$path_url = "sokoni_hitaji_fundi_replay_mteja/".$sokoni_fundi_url;
$path_thumb = "sokoni_hitaji_fundi_replay_mteja/sokoni_hitaji_fundi_replay_mteja_thumb_color/".$sokoni_fundi_thumb_color;
if(file_exists($path_url)){
 unlink($path_url); 
}
if(file_exists($path_thumb)){
 unlink($path_thumb); 
}
}else{
		$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"image_delete_failed","message"=>"image delete failed"));

	echo json_encode(array("itemsUserData"=>$responseFundiData));

}
}

$responseFundiData = array();
			array_push($responseFundiData, array("code"=>"sokoni_replay_fundi_deleted_successfully","message"=>"sokoni replay deleted sucessfully"));

	echo json_encode(array("itemsUserData"=>$responseFundiData));

	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"sokoni_replay_delete_failed","message"=>"Sokoni replay delete failed"));

	echo json_encode(array("itemsUserData"=>$responseFundiData));

}
	}else{
	if(mysqli_query($conn, " INSERT INTO tbl_sokoni_hitaji_mteja_replay_to_fundi_user_delete(sokoni_hitaji_fundi_mteja_replay_id, mteja_id) VALUES('$sokoni_hitaji_fundi_mteja_replay_id', '$mteja_id') ;")){
	$responseFundiData = array();
			array_push($responseFundiData, array("code"=>"sokoni_replay_fundi_deleted_successfully","message"=>"sokoni replay deleted sucessfully"));

	echo json_encode(array("itemsUserData"=>$responseFundiData));

	}	
	}

//get mteja request data ends

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsUserData"=>$responseFundiData));

}


//seller data ends	

?>