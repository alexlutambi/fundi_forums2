<?php
sleep(2);
include_once("../database/connection.php");
if(isset($_POST['user_id']) && isset($_POST['externalId'])){
	
$user_id = $_POST['user_id'];
$externalId = $_POST['externalId'];
$user_status = $_POST['user_status'];

if($user_status == "chami_pay"){
    $result_maombi_yaliyopo = mysqli_query($conn, "SELECT * FROM transactions WHERE user_id = '$user_id' AND user_status = '$user_status' AND reference = '$externalId';");
	if(mysqli_num_rows($result_maombi_yaliyopo) > 0){
	    	  $responseImage = array();
	    while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
	array_push($responseImage, array("id"=>$row_maombi_yaliyopo[0],"user_id"=>$row_maombi_yaliyopo[1],"user_status"=>$row_maombi_yaliyopo[2],"first_name"=>$row_maombi_yaliyopo[3],
	"last_name"=>$row_maombi_yaliyopo[4],"email"=>$row_maombi_yaliyopo[5], "name"=>$row_maombi_yaliyopo[6], 
	"amount"=>$row_maombi_yaliyopo[7], "total_kazi"=>$row_maombi_yaliyopo[8], "currency"=>$row_maombi_yaliyopo[9], "merchant_ref"=>$row_maombi_yaliyopo[10], 
	"reference"=>$row_maombi_yaliyopo[11], "provider"=>$row_maombi_yaliyopo[12], "added_date"=>$row_maombi_yaliyopo[13], "status"=>$row_maombi_yaliyopo[14]));
echo json_encode(array( "items_azam_pay"=>$responseImage));
}
}else{
	  $responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi, "status"=>"pending", "user_id"=>$user_id, 
	"externalId"=>$externalId, "message"=>"data uploaded 12"));
echo json_encode(array( "items_azam_pay"=>$responseImage));
	}
}else{
  //fundi shop starts
  $result_maombi_yaliyopo = mysqli_query($conn, "SELECT * FROM transactions WHERE user_id = '$user_id' AND user_status = '$user_status' AND reference = '$externalId';");
	if(mysqli_num_rows($result_maombi_yaliyopo) > 0){
	    while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
$user_id_check = $row_maombi_yaliyopo[1];
$status_check = $row_maombi_yaliyopo[14];
$total_kazi = $row_maombi_yaliyopo[8];
if($status_check == "success"){
    	//UPDATE FUNDI TOKEN STARTS

    //SENDER IS FUNDI STARTS
    if($user_status == "fundi"){
    	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$user_id' ORDER BY fundi_kazi_jumla_id DESC;")) > 0){
  
$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$user_id' ;");

while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
$total_kazi_new = $row_maombi_yaliyopo[2] + $total_kazi;
if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi_new' WHERE fundi_id = '$user_id';")){
			$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi_new, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data uploaded 1"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment_failed", "total_kazi"=>$total_kazi_new, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data failed 1"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}
}
	
	}else{
		if(mysqli_query($conn, "INSERT INTO tbl_fundi_kazi_jumla(fundi_id, total_kazi) VALUES ('$user_id', '$total_kazi')")){
			$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data uploaded 2"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment_failed", "total_kazi"=>$total_kazi, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data failed 2"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}
	}
    }else{
     //SENDER IS FUNDI ENDS
    //SENDER IS MTEJA STARTS
    	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$user_id' ORDER BY mteja_kazi_jumla_id DESC;")) > 0){
  
$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_token FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$user_id' ;");

while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
$total_kazi_new = $row_maombi_yaliyopo[2] + $total_kazi;
if(mysqli_query($conn, " UPDATE tbl_mteja_kazi_jumla SET total_token = '$total_kazi_new' WHERE mteja_id = '$user_id';")){
			$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi_new, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data uploaded 3"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment_failed", "total_kazi"=>$total_kazi_new, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data failed"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}
}
	
	}else{
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_kazi_jumla(mteja_id, total_token) VALUES ('$user_id', '$total_kazi')")){
			$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data uploaded"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment_failed", "total_kazi"=>$total_kazi, "status"=>$status_check, "user_id"=>$user_id_check, 
	"externalId"=>$externalId, "message"=>"data failed"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}
	}
    }
     //SENDER IS MTEJA ENDS
	
	//UPDATE FUNDI TOKEN STARTS
}else{
  			$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi, "status"=>"pending", "user_id"=>$user_id, 
	"externalId"=>$externalId, "message"=>"data uploaded 11"));
echo json_encode(array( "items_azam_pay"=>$responseImage));  
}

}
	}else{
	    			$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi, "status"=>"pending", "user_id"=>$user_id, 
	"externalId"=>$externalId, "message"=>"data uploaded 12"));
echo json_encode(array( "items_azam_pay"=>$responseImage));
	}
  


  //fundi shop ends
}

}else{
    	$responseImage = array();
	array_push($responseImage, array("code"=>"no_data", "message"=>"data no"));
echo json_encode(array( "items_azam_pay"=>$responseImage));
}
?>




