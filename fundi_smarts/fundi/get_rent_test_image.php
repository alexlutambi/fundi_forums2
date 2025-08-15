<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
//'{\"red\":246,\"green\":250,\"blue\":225}'
$fundi_id = 34;
$hitaji_spare_id = 23;
$position_image_upload_current = 1;
$p = 3;
$i = 1;
$character = "alexalex".$position_image_upload_current.$p;
$c_pass = $position_image_upload_current.$p;
$red = 246;
$green = 250;
$blue = 225;

$character = "alexalex".$i.$p;
    $c_pass = $i.$p;

    $image_color_thumb = make_avatar($fundi_id , $hitaji_spare_id, $i, $c_pass, $red, $green, $blue, $character);

$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_hitaji_replay_image_created_successfully", "image_color_thumb"=>$image_color_thumb, "message"=>"sokoni fundi images uploaded successfully"));
echo json_encode(array( "items_renting_image_equipment"=>$responseImage));
mysqli_close($conn);



/****************************************function*****************/
function make_avatar($fundi_id ,  $hitaji_spare_id, $i, $red, $green, $blue, $character){
    $name_path = "HFCT_".time().$hitaji_spare_id.$i.$fundi_id.".png";
  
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