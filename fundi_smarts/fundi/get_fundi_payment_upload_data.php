<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['payment_code']) && isset($_POST['payment_mode_id']) && isset($_POST['position']) && isset($_POST['fundi_id']) && isset($_POST['total_maombi_cost'])){
	
	
$payment_code = $_POST['payment_code'];
$payment_mode_id = $_POST['payment_mode_id'];
$position = $_POST['position'];
$fundi_id = $_POST['fundi_id'];
$total_maombi_cost = $_POST['total_maombi_cost'];

//MAIN DATA START

  if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_kazi_payment WHERE fundi_id = '$fundi_id' AND payment_code = '$payment_code' AND is_active = 1;")) > 0){
	  	//get fundi payments data starts
$sqlFundiPayments = " SELECT * FROM tbl_kazi_payment WHERE payment_mode_id = '$payment_mode_id' AND is_active = 1 ORDER BY kazi_payment_id ASC;";
$resultFundiPayments = mysqli_query($conn, $sqlFundiPayments);

$responseFundiPayments = array();

while($row_fundi_payments=mysqli_fetch_array($resultFundiPayments)){ 
$kazi_payment_id = $row_fundi_payments[0];

	array_push($responseFundiPayments, array("kazi_payment_id"=>$row_fundi_payments[0],"fundi_id"=>$row_fundi_payments[1],"payment_code"=>$row_fundi_payments[2],"payment_mode_id"=>$row_fundi_payments[3],
	"is_active"=>$row_fundi_payments[4],"created"=>$row_fundi_payments[5]));
}
//get fundi payments data ends	
	  $responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_payment_recieved", "message"=>"Tumepokea malipo tunafanyia kazi tutakujulisha", "position"=>$position,
	"responseFundiPayments"=>json_encode(array("item_fundi_payments"=>$responseFundiPayments))));
echo json_encode(array( "items_fundi_payment"=>$responseImage));
mysqli_close($conn);
  }else if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_kazi_payment WHERE fundi_id = '$fundi_id' AND payment_code = '$payment_code' AND is_active = 0;")) > 0){
	 	  $responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_payment_used", "message"=>"Malipo yamesha tumika", "position"=>$position));
echo json_encode(array( "items_fundi_payment"=>$responseImage));
mysqli_close($conn); 
  }else{
	  	if(mysqli_query($conn, "INSERT INTO tbl_kazi_payment(fundi_id, payment_code, payment_mode_id) VALUES ('$fundi_id', '$payment_code', '$payment_mode_id')")){
	
	//get fundi payments data starts
$sqlFundiPayments = " SELECT * FROM tbl_kazi_payment WHERE payment_mode_id = '$payment_mode_id' AND is_active = 1 ORDER BY kazi_payment_id ASC;";
$resultFundiPayments = mysqli_query($conn, $sqlFundiPayments);

$responseFundiPayments = array();

while($row_fundi_payments=mysqli_fetch_array($resultFundiPayments)){ 
$kazi_payment_id = $row_fundi_payments[0];

	array_push($responseFundiPayments, array("kazi_payment_id"=>$row_fundi_payments[0],"fundi_id"=>$row_fundi_payments[1],"payment_code"=>$row_fundi_payments[2],"payment_mode_id"=>$row_fundi_payments[3],
	"is_active"=>$row_fundi_payments[4],"created"=>$row_fundi_payments[5]));
}
//get fundi payments data ends	
$responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_payment_successfully", "message"=>"Tumepokea malipo tunafanyia kazi tutakujulisha", "position"=>$position,
	"responseFundiPayments"=>json_encode(array("item_fundi_payments"=>$responseFundiPayments))));
echo json_encode(array( "items_fundi_payment"=>$responseImage));
mysqli_close($conn);
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_payment_failed", "message"=>"1 fundi account malipo yameshindikana jaribu tena...", "position"=>$position));
echo json_encode(array( "items_fundi_payment"=>$responseImage));
mysqli_close($conn);
	}
  }

//MAIN DATA ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"profile_uploaded_failed", "message"=>"profile inserted failed 4"));
echo json_encode(array( "items_fundi_payment"=>$responseImage));
mysqli_close($conn);
}
/****************************************function*****************/

function clean($string) {


return htmlentities($string);


}

	function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}
  function make_avatar($fundi_id , $c, $red, $green, $blue, $character){
    $name_path = "FSPC_".time().$c.$fundi_id.".png";
  
    $path = "fundi_profile/fundi_thumb_color/". $name_path;
   
  $red = rand(0, 255);
  $green = rand(0, 255);
  $blue = rand(0, 255);
  
    $image = imagecreate(200, 200);
  
    $color = imagecolorallocate($image, $red, $green, $blue); 
  
    imagefilledrectangle($image, 0, 0, 719, 575, $color);
  
  
    imagepng($image, $path);
    imagedestroy($image);
  
    return $name_path;
  }

 ## --------------------------------------------------------
?>
