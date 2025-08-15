<?php
sleep(2);
include_once("../database/connection.php");
if(isset($_POST['mteja_id']) && isset($_POST['token_cost'])){
	
$mteja_id = $_POST['mteja_id'];
$token_cost = $_POST['token_cost'];
$total_token = $_POST['total_token'];
$order_id = $_POST['order_id'];
$reference = $_POST['reference'];

		  //SAVE NEW TOKEN STARTS
		  
		if(mysqli_query($conn, "INSERT INTO tbl_mchongoo_user_payments(mteja_id, token_cost, total_token, order_id, reference) 
VALUES ('$mteja_id', '$token_cost', '$total_token', '$order_id', '$reference')")){
	
	//UPDATE FUNDI TOKEN STARTS
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$mteja_id' ORDER BY mteja_kazi_jumla_id DESC;")) > 0){
  
$result_maombi_yaliyopo = mysqli_query($conn, "SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$mteja_id' ;");

while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
$total_kazi = $row_maombi_yaliyopo[2] + $total_token;
if(mysqli_query($conn, " UPDATE tbl_mteja_kazi_jumla SET total_token = '$total_kazi' WHERE mteja_id = '$mteja_id';")){
			$response_token_update_data = array();
		
			array_push($response_token_update_data, array("code"=>"token_update_successfully","message"=>"Token update sucessfully"));
	echo json_encode(array( "items_customer_hitaji_fundi"=>$response_token_update_data));
mysqli_close($conn);
}else{
	$response_token_update_data = array();
		
			array_push($response_token_update_data, array("code"=>"token_update_failed","message"=>"Token update failed"));
	echo json_encode(array( "items_customer_hitaji_fundi"=>$response_token_update_data));
mysqli_close($conn);
}
}
	
	}else{
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_kazi_jumla(mteja_id, total_token) VALUES ('$mteja_id', '$total_token')")){
				$response_token_update_data = array();
		
				array_push($response_token_update_data, array("code"=>"token_update_successfully","message"=>"Token update sucessfully"));
	echo json_encode(array( "items_customer_hitaji_fundi"=>$response_token_update_data));
mysqli_close($conn);
}else{
	$response_token_update_data = array();
		
			array_push($response_token_update_data, array("code"=>"token_update_failed","message"=>"Token update failed"));
	echo json_encode(array( "items_customer_hitaji_fundi"=>$response_token_update_data));
mysqli_close($conn);
}
	}
	
	//UPDATE FUNDI TOKEN STARTS
	
	//COLOR IMAGE STARTS
  
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_failed", "message"=>"hitaji fundi creation failed..."));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
	}

	
	//SAVE NEW TOKEN ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_uploaded_failed", "message"=>"hitaji fundi inserted failed 4"));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
}

?>