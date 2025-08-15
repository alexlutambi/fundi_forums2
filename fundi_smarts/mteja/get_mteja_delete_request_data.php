<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['mteja_id']) && isset($_POST['hitaji_fundi_id']) && isset($_POST['token'])){
	$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
    $mteja_id = $_POST['mteja_id'];
	$token = $_POST['token'];
	
//get mteja request data starts
if(mysqli_query($conn, " DELETE FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id = '$hitaji_fundi_id' ;") &&
 mysqli_query($conn, " DELETE FROM tbl_mteja_hitaji_fundi_address WHERE hitaji_fundi_id = '$hitaji_fundi_id' ;") 
	&& mysqli_query($conn, " DELETE FROM tbl_fundi_delete_mteja_request WHERE hitaji_fundi_id = '$hitaji_fundi_id' ;") && 
	mysqli_query($conn, " DELETE FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id' ;") &&
	mysqli_query($conn, " DELETE FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id' ;")){
	
$sqlHitajiFundiImages = " SELECT * FROM tbl_mteja_hitaji_fundi_images WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_images_id ASC;";
$result_hitaji_fundi_images = mysqli_query($conn, $sqlHitajiFundiImages);

while($row_hitaji_fundi_images=mysqli_fetch_array($result_hitaji_fundi_images)){ 
$hitaji_fundi_images_id = $row_hitaji_fundi_images[0];
$hitaji_fundi_url = $row_hitaji_fundi_images[2];
$hitaji_fundi_thumb_color = $row_hitaji_fundi_images[4];
if(mysqli_query($conn, " DELETE FROM tbl_mteja_hitaji_fundi_images WHERE hitaji_fundi_images_id = '$hitaji_fundi_images_id' ;")){
	
$path_url = "hitaji_fundi/".$hitaji_fundi_url;
$path_thumb = "hitaji_fundi/hitaji_fundi_thumb_color/".$hitaji_fundi_thumb_color;
if(file_exists($path_url)){
 unlink($path_url); 
}
if(file_exists($path_thumb)){
 unlink($path_thumb); 
}
}else{
		$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"image_delete_failed","message"=>"image delete failed"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}
}

$responseFundiData = array();
			array_push($responseFundiData, array("code"=>"ombi_fundi_deleted_successfully","message"=>"Kazi deleted sucessfully"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"maombi_delete_failed","message"=>"Fundi request delete failed"));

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