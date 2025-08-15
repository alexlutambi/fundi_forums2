<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['hitaji_spare_id']) && isset($_POST['nimepata_check'])){
	$hitaji_spare_id = $_POST['hitaji_spare_id'];
$nimepata_check = $_POST['nimepata_check'];

if($nimepata_check > 0){
if(mysqli_query($conn,  "DELETE FROM tbl_fundi_hitaji_spare_nimepata WHERE hitaji_spare_id = '$hitaji_spare_id';")){
//nimepata starts
$sqlNimepata = " SELECT * FROM tbl_fundi_hitaji_spare_nimepata WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY hitaji_spare_nimepata_id ASC;";
$resultNimepata = mysqli_query($conn, $sqlNimepata);

//nimepata ends
$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"spare_nimepata_successfully","message"=>"Spare updated successfully", "nimepata_check"=>mysqli_num_rows($resultNimepata)));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));
	
}else{
	$response_details_fundi = array();
$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"spare_nimepata_failed","message"=>"Spare updated failed"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));

}	
}else{
if(mysqli_query($conn,  "INSERT INTO tbl_fundi_hitaji_spare_nimepata(hitaji_spare_id) VALUES('$hitaji_spare_id');")){
//nimepata starts
$sqlNimepata = " SELECT * FROM tbl_fundi_hitaji_spare_nimepata WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY hitaji_spare_nimepata_id ASC;";
$resultNimepata = mysqli_query($conn, $sqlNimepata);

//nimepata ends
$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"spare_nimepata_successfully","message"=>"Spare updated successfully", "nimepata_check"=>mysqli_num_rows($resultNimepata)));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));
	
}else{

$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"spare_nimepata_failed","message"=>"Spare updated failed"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));

}	
}


}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));

}


//seller data ends	


?>