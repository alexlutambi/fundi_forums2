<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['fundi_id']) && isset($_POST['hitaji_spare_replay_id']) && isset($_POST['hitaji_spare_id']) && isset($_POST['response_images'])){
	
$fundi_id = $_POST['fundi_id'];
$hitaji_spare_replay_id = $_POST['hitaji_spare_replay_id'];
$hitaji_spare_id = $_POST['hitaji_spare_id'];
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
$id = "HSR_".$current_time.$fundi_id.$hitaji_spare_replay_id.$i;
  
    $path = "$id.JPG";
    $actualpath = $path;
  

$image_save_path = "fundi_hitaji_spare_replay/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "fundi_hitaji_spare_replay/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);

$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_thumb = 'HSRC_161643101205129.png';
  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($rgb_profile_color, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$i.$p;
    $c_pass = $i.$p;

    $image_color_thumb = make_avatar($fundi_id , $hitaji_spare_replay_id, $i, $c_pass, $red, $green, $blue, $character);

  } 
		if(mysqli_query($conn, "INSERT INTO tbl_fundi_hitaji_spare_replay_images(hitaji_spare_replay_id, hitaji_spare_replay_url, hitaji_spare_replay_rgb, hitaji_spare_thumb_replay_color) 
VALUES ('$hitaji_spare_replay_id', '$actualpath', '$array_color_bgrs', '$image_color_thumb')")){
	
	//COLOR IMAGE STARTS

if($remained_total_image > 0){
	
$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_spare_created_successfully", "hitaji_spare_replay_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "hitaji_spare_replay_id"=>$hitaji_spare_replay_id, "hitaji_spare_id"=>$hitaji_spare_id, "message"=>$message));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);	
}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_spare_created_successfully", "hitaji_spare_replay_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "hitaji_spare_replay_id"=>$hitaji_spare_replay_id, "hitaji_spare_id"=>$hitaji_spare_id, "message"=>"hitaji fundi images uploaded successfully"));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
}

	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_failed", "hitaji_spare_replay_id"=>$hitaji_spare_replay_id, "hitaji_spare_id"=>$hitaji_spare_id, "message"=>"hitaji fundi creation failed..."));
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
  function make_avatar($fundi_id ,  $hitaji_spare_replay_id, $i, $red, $green, $blue, $character){
    $name_path = "HSRT_".time().$hitaji_spare_replay_id.$i.$fundi_id.".png";
  
    $path = "fundi_hitaji_spare_replay/fundi_hitaji_spare_replay_thumb_color/". $name_path;
   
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