<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['token']) && isset($_POST['mteja_id']) && isset($_POST['hitaji_fundi_id']) && isset($_POST['response_images'])){
	
$token = $_POST['token'];
$mteja_id = $_POST['mteja_id'];
$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
$remained_total_image = $_POST['remained_total_image'];
$response_images = $_POST['response_images'];
$upload_image_counter = $_POST['upload_image_counter'];


$message = "Uploading Image ".$upload_image_counter.", Please wait";

$fundi_images_array = json_decode($response_images, true);
   
    for($i = 0; $i < count($fundi_images_array); $i++){
     
	$profile = $fundi_images_array[$i]['profile'];
		$rgb_profile_color = $fundi_images_array[$i]['rgb_profile_color'];
	
             	$data = base64_decode("$profile");

$current_time = time();
$id = "HFI_".$current_time.$mteja_id.$hitaji_fundi_id.$i;
  
    $path = "$id.JPG";
    $actualpath = $path;
  

$image_save_path = "hitaji_fundi/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "hitaji_fundi/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);

$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_thumb = 'TPRC_161643101205129.png';
  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($rgb_profile_color, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$i.$p;
    $c_pass = $i.$p;

    $image_color_thumb = make_avatar($mteja_id , $hitaji_fundi_id, $i, $c_pass, $red, $green, $blue, $character);

  } 
	
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_hitaji_fundi_images(hitaji_fundi_id, hitaji_fundi_url, hitaji_fundi_rgb, hitaji_fundi_thumb_color) 
VALUES ('$hitaji_fundi_id', '$actualpath', '$array_color_bgrs', '$image_color_thumb')")){
	
	//COLOR IMAGE STARTS

if($remained_total_image > 0){
	
$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_image_created_successfully", "hitaji_fundi_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "hitaji_fundi_id"=>$hitaji_fundi_id, "message"=>$message));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);	
}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_successfully", "hitaji_fundi_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "hitaji_fundi_id"=>$hitaji_fundi_id, "message"=>"hitaji fundi images uploaded successfully"));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
}

	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_failed", "hitaji_fundi_id"=>$hitaji_fundi_id, "message"=>"hitaji fundi creation failed..."));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
	}
	//TATIZO IMAGES ENDS
	}

}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_uploaded_failed", "message"=>"hitaji fundi inserted failed 4"));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
}


/****************************************function*****************/
  function make_avatar($mteja_id ,  $hitaji_fundi_id, $i, $red, $green, $blue, $character){
    $name_path = "HFCT_".time().$hitaji_fundi_id.$i.$mteja_id.".png";
  
    $path = "hitaji_fundi/hitaji_fundi_thumb_color/". $name_path;
   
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
  
 
?>