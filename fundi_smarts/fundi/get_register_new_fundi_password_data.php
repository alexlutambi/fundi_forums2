<?php
sleep(2);

include_once("../database/connection.php");
  
if(isset($_POST['fundi_id'])){
	
		$fundi_password = escape($_POST['fundi_password']);
    $fundi_password = password_hash($fundi_password, PASSWORD_BCRYPT, array('cost'=>12));
    $fundi_id = $_POST['fundi_id'];

//get code data starts
	$sqlPhoneCode = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;";
$resultPhoneCode = mysqli_query($conn, $sqlPhoneCode);

$responseFundiData = array();

if(mysqli_query($conn, " UPDATE tbl_mafundi SET fundi_password = '$fundi_password' WHERE fundi_id = '$fundi_id';")){
	
	while($row_code=mysqli_fetch_array($resultPhoneCode)){ 
$fundi_id = $row_code[0];

	array_push($responseFundiData, array("code"=>"otp_code_exists", "message"=>"phone number exists", "fundi_id"=>$row_code[0], "shop_name"=>$row_code[3], "fundi_email"=>$row_code[11],"fund_phone"=>$row_code[12]));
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


 /************************************functions***************************/
function clean($string) {


return htmlentities($string);


}

	function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}


 ## --------------------------------------------------------
?>