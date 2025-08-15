<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id']) && isset($_POST['hitaji_fundi_id']) && isset($_POST['shop_name']) && isset($_POST['fundi_profile'])){
	$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
	$shop_name = $_POST['shop_name'];
	$fundi_profile = $_POST['fundi_profile'];
    $fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	
//get mteja request data starts
if(mysqli_query($conn, " INSERT INTO tbl_fundi_delete_mteja_request(fundi_id, hitaji_fundi_id) VALUES('$fundi_id', '$hitaji_fundi_id');")){

$responseFundiData = array();
			array_push($responseFundiData, array("code"=>"ombi_fundi_deleted_successfully","message"=>"Kazi deleted sucessfully"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"maombi_send_failed","message"=>"Maombi yameshindikana kutumwa"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}
//get mteja request data ends

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}


//seller data ends	

?>