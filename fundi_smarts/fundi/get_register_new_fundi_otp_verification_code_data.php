<?php
sleep(2);

include_once("../database/connection.php");
  
if(isset($_POST['fundi_id'])){
	$fundi_id = $_POST['fundi_id'];
    $verification_code = $_POST['verification_code'];

//get code data starts
	$sqlPhoneCode = " SELECT * FROM tbl_mafundi WHERE phone_verification_code = '$verification_code' AND fundi_id = '$fundi_id' ORDER BY fundi_id DESC;";
$resultPhoneCode = mysqli_query($conn, $sqlPhoneCode);

$responseFundiData = array();

if(mysqli_num_rows($resultPhoneCode) > 0){
	while($row_code=mysqli_fetch_array($resultPhoneCode)){ 
$fundi_id = $row_code[0];
$phone_verification_code = "0";

if(mysqli_query($conn, " UPDATE tbl_mafundi SET phone_verification_code = '$phone_verification_code' WHERE fundi_id = '$fundi_id';")){
	
}
	array_push($responseFundiData, array("code"=>"otp_code_exists", "message"=>"phone number exists", "fundi_id"=>$row_code[0],"phone_verification_code"=>$phone_verification_code,"fundi_email"=>$row_code[11],"fund_phone"=>$row_code[12]));
}
}else{
	array_push($responseFundiData, array("code"=>"phone_number_do_not_exists", "message"=>"phone number do not exists"));
	
}

//get code data ends	

echo json_encode(array("itemsFundi"=>$responseFundiData));

//seller data ends	
}else{
	$responseFundiData = array();

	array_push($responseFundiData, array("code"=>"data_not_available", "message"=>"data not available"));
	
echo json_encode(array("itemsFundi"=>$responseFundiData));

}



?>