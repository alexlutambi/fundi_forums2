<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['mteja_profile'])){
	
$mteja_profile = $_POST['mteja_profile'];
$mteja_id = $_POST['mteja_id'];
$token = $_POST['token'];

        //UPDATE PROFILE STARTS
	
             	$data = base64_decode("$mteja_profile");

$current_time = time();
$id = "FSP_".$current_time.$mteja_id;
  
    $path = "$id.JPG";
    $actualpath = $path;
  
$image_save_path = "mteja_profile/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "mteja_profile/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);


$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

	if(mysqli_query($conn, "UPDATE tbl_wateja SET mteja_profile = '$actualpath' WHERE mteja_id = '$mteja_id'; ")){
	//COLOR IMAGE STARTS
	$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_successfully", "mteja_id"=>$mteja_id, "message"=>"mteja account created successfully..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed", "mteja_id"=>$mteja_id, "message"=>"mteja account creation failed..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}
	//UPDATE PROFILE ENDS

}	else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"profile_uploaded_failed", "message"=>"profile inserted failed 4"));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
}
/****************************************function*****************/
 
  function make_avatar($mteja_id , $c, $red, $green, $blue, $character){
    $name_path = "FSPC_".time().$c.$mteja_id.".png";
  
    $path = "mteja_profile/mteja_thumb_color/". $name_path;
   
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
/************************************functions***************************/

?>