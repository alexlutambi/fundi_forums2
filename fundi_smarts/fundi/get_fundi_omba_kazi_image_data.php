<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['token']) && isset($_POST['fundi_id']) && isset($_POST['remained_total_image']) && isset($_POST['upload_image_counter'])){
	
	$token = $_POST['token']; 
$fundi_id = $_POST['fundi_id']; 
$remained_total_image = $_POST['remained_total_image']; 
$upload_image_counter = $_POST['upload_image_counter']; 
$omba_kazi_id = $_POST['omba_kazi_id']; 
$respose_kazi_zinazofana = $_POST['respose_kazi_zinazofana']; 
$hitaji_fundi_id = $_POST['hitaji_fundi_id']; 

$message = "Uploading Image ".$upload_image_counter.", Please wait";

//KAZI ZALIZOPITA STARTS
		$kazi_zinazofana_array = json_decode($respose_kazi_zinazofana, true);
   
    for($z = 0; $z < count($kazi_zinazofana_array); $z++){
       // private String kazi_zilizopita_url, kazi_zilizopita_thumb_color, kazi_zilizopita_rgb, data_status;
    //private String rgb_profile_color;

    $kazi_zilizopita_url = $kazi_zinazofana_array[$z]['kazi_zilizopita_url'];
	$kazi_zilizopita_thumb_color = $kazi_zinazofana_array[$z]['kazi_zilizopita_thumb_color'];
	$kazi_zilizopita_rgb = $kazi_zinazofana_array[$z]['kazi_zilizopita_rgb'];
	$data_status = $kazi_zinazofana_array[$z]['data_status'];

	$responseImage = array();
	//array_push($responseImage, array("code"=>"hitaji_fundi_created_failed", "data_status"=>$data_status, "message"=>"hitaji fundi creation failed..."));
//echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));

	if($data_status == "online"){
				$response_online_rgb = $kazi_zinazofana_array[$z]['response_online_rgb']; 
		  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($response_online_rgb, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));
	}
		
		if(mysqli_query($conn, " INSERT INTO tbl_fundi_omba_kazi_zinazofana(omba_kazi_id, kazi_omba_zilizopita_url, kazi_omba_zilizopita_rgb, kazi_omba_zilizopita_color) 
			VALUES('$omba_kazi_id', '$kazi_zilizopita_url', '$array_color_bgrs', '$kazi_zilizopita_thumb_color');")){
		if($remained_total_image > 0){
					$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_image_created_successfully", "kazi_zilizopita_url"=>$kazi_zilizopita_url, "remained_total_image"=>$remained_total_image, "hitaji_fundi_id"=>$hitaji_fundi_id, "omba_kazi_id"=>$omba_kazi_id, "message"=>$message));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);		
			}else{
						$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_image_created_successfully", "kazi_zilizopita_url"=>$kazi_zilizopita_url, "remained_total_image"=>$remained_total_image, "hitaji_fundi_id"=>$hitaji_fundi_id, "omba_kazi_id"=>$omba_kazi_id, "message"=>$message));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);	
			}
		}
		
	}else{
	

             	$data = base64_decode("$kazi_zilizopita_url");

$current_time = time();
$id = "FKKZ_".$current_time.$omba_kazi_id.$hitaji_fundi_id.$z;
  
    $path = "$id.JPG";
    $actualpath = $path;
  
  if($z == 0){
	  $notification_path = $actualpath;
  }
$image_save_path = "fundi_kazi_zilizopita/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "fundi_kazi_zilizopita/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);


$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_thumb = 'FKKZC_161643101205129.png';
  $array_color_bgrs = '';

	$mteja_rgb_array = json_decode($kazi_zilizopita_rgb, true);
   
    for($p = 0; $p < count($mteja_rgb_array); $p++){
       
    $red = $mteja_rgb_array[$p]['red'];
    $green = $mteja_rgb_array[$p]['green'];
    $blue = $mteja_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$z.$p;
    $c_pass = $z.$p;

    $image_color_thumb = make_avatar($omba_kazi_id , $hitaji_fundi_id, $z, $c_pass, $red, $green, $blue, $character);

  } 
	
	
	if(mysqli_query($conn, " INSERT INTO tbl_fundi_omba_kazi_zinazofana(omba_kazi_id, kazi_omba_zilizopita_url, kazi_omba_zilizopita_rgb, kazi_omba_zilizopita_color) 
		VALUES('$omba_kazi_id', '$actualpath', '$array_color_bgrs', '$image_color_thumb');")){
	
	if(mysqli_query($conn, " INSERT INTO tbl_fundi_kazi_zilizopita_images(fundi_id, kazi_zilizopita_url, kazi_zilizopita_rgb, kazi_zilizopita_thumb_color) 
		VALUES('$fundi_id', '$actualpath', '$array_color_bgrs', '$image_color_thumb');")){
			if($remained_total_image > 0){
					$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_image_created_successfully", "kazi_zilizopita_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "hitaji_fundi_id"=>$hitaji_fundi_id, "omba_kazi_id"=>$omba_kazi_id, "message"=>$message));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);		
			}else{
						$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_image_created_successfully", "kazi_zilizopita_url"=>$actualpath, "remained_total_image"=>$remained_total_image, "hitaji_fundi_id"=>$hitaji_fundi_id, "omba_kazi_id"=>$omba_kazi_id, "message"=>$message));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);	
			}

		}
		}
	}
	
	
	}

//KAZI ZILIZOPITA ENDS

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
  
    $path = "fundi_kazi_zilizopita/hitaji_fundi_thumb_color/". $name_path;
   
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