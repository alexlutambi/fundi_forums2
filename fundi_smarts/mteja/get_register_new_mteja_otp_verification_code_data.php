<?php
sleep(2);

include_once("../database/connection.php");
  
if(isset($_POST['mteja_id'])){
	$mteja_id = $_POST['mteja_id'];
    $verification_code = $_POST['verification_code'];

//get code data starts
	$sqlPhoneCode = " SELECT * FROM tbl_wateja WHERE phone_verification_code = '$verification_code' AND mteja_id = '$mteja_id' ORDER BY mteja_id DESC;";
$resultPhoneCode = mysqli_query($conn, $sqlPhoneCode);

$responseMtejaData = array();

if(mysqli_num_rows($resultPhoneCode) > 0){
	while($row_code=mysqli_fetch_array($resultPhoneCode)){ 
$mteja_id = $row_code[0];
$phone_verification_code = "0";

if(mysqli_query($conn, " UPDATE tbl_wateja SET phone_verification_code = '$phone_verification_code' WHERE mteja_id = '$mteja_id';")){
	
}
	array_push($responseMtejaData, array("code"=>"otp_code_exists", "message"=>"phone number exists", "mteja_id"=>$row_code[0],"mteja_full_name"=>$row_code[1],"mteja_phone"=>$row_code[8]));

}
}else{
	array_push($responseMtejaData, array("code"=>"phone_number_do_not_exists", "message"=>"phone number do not exists"));
	
}

//get code data ends	

echo json_encode(array("itemsMteja"=>$responseMtejaData));

//seller data ends	
}else{
	$responseMtejaData = array();

	array_push($responseMtejaData, array("code"=>"data_not_available", "message"=>"data not available"));
	
echo json_encode(array("itemsMteja"=>$responseMtejaData));

}



?>