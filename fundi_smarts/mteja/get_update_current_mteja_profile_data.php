<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['mteja_profile'])){
	
$mteja_profile = $_POST['mteja_profile'];
$mteja_id = $_POST['mteja_id'];
$mteja_rgb = $_POST['mteja_rgb'];

    //UPDATE PROFILE STARTS

		$sqlHitajiFundiImages = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$result_hitaji_fundi_images = mysqli_query($conn, $sqlHitajiFundiImages);

while($row_mteja=mysqli_fetch_array($result_hitaji_fundi_images)){ 
$mteja_id = $row_mteja[0];
$hitaji_fundi_url = $row_mteja[5];
$hitaji_fundi_thumb_color = $row_mteja[9];

$path_url = "mteja_profile/".$hitaji_fundi_url;
$path_thumb = "mteja_profile/mteja_thumb_color/".$hitaji_fundi_thumb_color;
if(file_exists($path_url)){
 unlink($path_url); 
}
if(file_exists($path_thumb)){
 unlink($path_thumb); 
}

//SAVE NEW USER PROFILE STARTS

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

 $image_color_thumb = 'TPRC_161643101205129.png';
  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($mteja_rgb, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$c.$p;
    $c_pass = $c.$p;

    $image_color_thumb = make_avatar($mteja_id , 1, $c_pass, $red, $green, $blue, $character);

  } 
	if(mysqli_query($conn, "UPDATE tbl_wateja SET mteja_profile = '$actualpath', mteja_rgb = '$array_color_bgrs', mteja_thumb_color = '$image_color_thumb' WHERE mteja_id = '$mteja_id'; ")){
	//COLOR IMAGE STARTS
$result_display_wateja_data = mysqli_query($conn, " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;");

					while($row_code=mysqli_fetch_array($result_display_wateja_data)){
	$responseImage = array();
	
	array_push($responseImage, array("code"=>"mteja_account_update_successfully", "message"=>"mteja account update successfully...",
	 "mteja_id"=>$row_code[0], "mteja_full_name"=>$row_code[1], 
		"user_email"=>$row_code[2], "mteja_profile"=>$row_code[5], "mteja_thumb_color"=>$row_code[9],"shop_name"=>"User","mteja_phone"=>$row_code[8],"mteja_email"=>"Your Email"));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
					}
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed", "mteja_id"=>$mteja_id, "message"=>"mteja account creation failed..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}
//SAVE NEW USER PROFILE ENDS

}

      
		  //UPDATE PROFILE ENDS
}else{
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