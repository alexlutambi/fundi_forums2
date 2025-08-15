<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['token']) && isset($_POST['fundi_id']) && isset($_POST['sokoni_hitaji_fundi_replay_fundi_id']) && isset($_POST['response_images'])){
	
$token = $_POST['token'];
$fundi_id = $_POST['fundi_id'];
$sokoni_hitaji_fundi_replay_fundi_id = $_POST['sokoni_hitaji_fundi_replay_fundi_id'];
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
$id = "SHFP_".$current_time.$fundi_id.$sokoni_hitaji_fundi_replay_fundi_id.$i;
  
    $path = "$id.JPG";
    $actualpath = $path;
  

$image_save_path = "sokoni_hitaji_fundi_repay/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "sokoni_hitaji_fundi_repay/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);

$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_thumb = 'SHFPC_161643101205129.png';
  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($rgb_profile_color, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$i.$p;
    $c_pass = $i.$p;

    $image_color_thumb = make_avatar($fundi_id , $sokoni_hitaji_fundi_replay_fundi_id, $i, $c_pass, $red, $green, $blue, $character);

  } 
	
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_fundi_product_hitaji_replay_fundi_images(sokoni_hitaji_fundi_replay_fundi_id, sokoni_fundi_url, sokoni_fundi_rgb, sokoni_fundi_thumb_color) 
VALUES ('$sokoni_hitaji_fundi_replay_fundi_id', '$actualpath', '$array_color_bgrs', '$image_color_thumb')")){
	
	//COLOR IMAGE STARTS

if($remained_total_image > 0){
	
$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_hitaji_replay_image_created_successfully", "sokoni_fundi_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "sokoni_hitaji_fundi_replay_fundi_id"=>$sokoni_hitaji_fundi_replay_fundi_id, "message"=>$message));
echo json_encode(array( "items_fundi_hitaji_replay_sokoni_fundi_hitaji"=>$responseImage));
mysqli_close($conn);	
}else{
	$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_hitaji_replay_image_created_successfully", "sokoni_fundi_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "sokoni_hitaji_fundi_replay_fundi_id"=>$sokoni_hitaji_fundi_replay_fundi_id, "message"=>"sokoni fundi images uploaded successfully"));
echo json_encode(array( "items_fundi_hitaji_replay_sokoni_fundi_hitaji"=>$responseImage));
mysqli_close($conn);
}

	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_created_failed", "sokoni_hitaji_fundi_replay_fundi_id"=>$sokoni_hitaji_fundi_replay_fundi_id, "message"=>"sokoni fundi creation failed..."));
echo json_encode(array( "items_fundi_hitaji_replay_sokoni_fundi_hitaji"=>$responseImage));
mysqli_close($conn);
	}
	//TATIZO IMAGES ENDS
	}

}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_uploaded_failed", "message"=>"sokoni fundi inserted failed 4"));
echo json_encode(array( "items_fundi_hitaji_replay_sokoni_fundi_hitaji"=>$responseImage));
mysqli_close($conn);
}


/****************************************function*****************/
  function make_avatar($fundi_id , $sokoni_hitaji_fundi_replay_fundi_id, $i, $red, $green, $blue, $character){
    $name_path = "SHFPC_".time().$sokoni_hitaji_fundi_replay_fundi_id.$i.$fundi_id.".png";
  
    $path = "sokoni_hitaji_fundi_repay/sokoni_hitaji_fundi_replay_thumb_color/". $name_path;
   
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