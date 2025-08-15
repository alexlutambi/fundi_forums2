<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['rgbProfileColor']) && isset($_POST['profile']) && isset($_POST['renting_equipment_id']) && isset($_POST['position_image_upload_current'])){
	
$rgbProfileColor = $_POST['rgbProfileColor'];
$profile = $_POST['profile'];
$renting_equipment_id = $_POST['renting_equipment_id'];
$position_image_upload_current = $_POST['position_image_upload_current'];


$message = "Uploading Image ".$position_image_upload_current.", Please wait";


             	$data = base64_decode("$profile");

$current_time = time();
$id = "SHFP_".$current_time.$renting_equipment_id.$position_image_upload_current;
  
    $path = "$id.JPG";
    $actualpath = $path;
  

$image_save_path = "fundi_renting_equipment/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "fundi_renting_equipment/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);

$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_thumb = 'FREI_161643101205129.png';
  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($rgbProfileColor, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$position_image_upload_current.$p;
    $c_pass = $position_image_upload_current.$p;

    $image_color_thumb = make_avatar($renting_equipment_id, $position_image_upload_current, $c_pass, $red, $green, $blue, $character);

  } 
	
		if(mysqli_query($conn, "INSERT INTO tbl_renting_equipment_images(renting_equipment_id, renting_equipment_url, renting_equipment_rgb, renting_equipment_thumb_color) 
VALUES ('$renting_equipment_id', '$actualpath', '$array_color_bgrs', '$image_color_thumb')")){
	
	//COLOR IMAGE STARTS
//get renting images data starts
$sqlRentingImages = " SELECT * FROM tbl_renting_equipment_images WHERE renting_equipment_id = '$renting_equipment_id' ORDER BY renting_equipment_image_id ASC;";
$resultRentingImages = mysqli_query($conn, $sqlRentingImages);

$responseRentingImages = array();

while($row_response_renting_images=mysqli_fetch_array($resultRentingImages)){ 
$renting_image_id = $row_response_renting_images[0];

	array_push($responseRentingImages, array("renting_equipment_image_id"=>$row_response_renting_images[0],
    "renting_equipment_id"=>$row_response_renting_images[1],"renting_equipment_url"=>$row_response_renting_images[2], "renting_equipment_rgb"=>get_decode_color_pass_saved($row_response_renting_images[3]), "renting_equipment_thumb_color"=>$row_response_renting_images[4]));
}
//get renting images data ends
	$responseImage = array();
	array_push($responseImage, array("code"=>"renting_image_created_successfully", "renting_equipment_id"=>$renting_equipment_id, "message"=>"sokoni fundi images uploaded successfully", 
	"response_renting_images"=>json_encode(array("item_renting_images"=>$responseRentingImages))));
echo json_encode(array( "items_renting_image_equipment"=>$responseImage));
mysqli_close($conn);


	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_created_failed", "renting_equipment_id"=>$renting_equipment_id, "message"=>"sokoni fundi creation failed..."));
echo json_encode(array( "items_renting_image_equipment"=>$responseImage));
mysqli_close($conn);
	}
	//TATIZO IMAGES ENDS
	

}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_uploaded_failed", "message"=>"sokoni fundi inserted failed 4"));
echo json_encode(array( "items_renting_image_equipment"=>$responseImage));
mysqli_close($conn);
}


/****************************************function*****************/
  function get_decode_color_pass_saved($color_code){
  $tamarind_colors = array();

  $color_object = json_decode($color_code, true);
 
  array_push($tamarind_colors , array('red' => $color_object['red'],
    'green' => $color_object['green'],
    'blue' => $color_object['blue']));

  return json_encode($tamarind_colors);
}
  function make_avatar($renting_equipment_id, $position_image_upload_current, $i, $red, $green, $blue, $character){
    $name_path = "FREPC_".time().$renting_equipment_id.$position_image_upload_current.$i.".png";
  
    $path = "fundi_renting_equipment/fundi_renting_equipment_thumb_color/". $name_path;
   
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