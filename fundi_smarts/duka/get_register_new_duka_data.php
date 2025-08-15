<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['response_duka_details'])){
	
$response_duka_details = $_POST['response_duka_details'];
$token = $_POST['token'];
 
//MAIN DATA START
$fundi_details_array = json_decode($response_duka_details, true);
   
    for($c = 0; $c < count($fundi_details_array); $c++){
       
	$fundi_profile = $fundi_details_array[$c]['fundi_profile'];
	$fundi_rgb = $fundi_details_array[$c]['fundi_rgb'];
	$fundi_logo = $fundi_details_array[$c]['fundi_logo'];
	$fundi_logo_rgb = $fundi_details_array[$c]['fundi_logo_rgb'];
	$fundi_full_name = $fundi_details_array[$c]['fundi_full_name'];
	$shop_name = $fundi_details_array[$c]['shop_name'];
	$fundi_email = $fundi_details_array[$c]['fundi_email'];
	$fund_phone = $fundi_details_array[$c]['fund_phone'];
	$fundi_mahali_kazi = $fundi_details_array[$c]['fundi_mahali_kazi'];
	$activation_status = $fundi_details_array[$c]['activation_status'];
	$name_code = $fundi_details_array[$c]['name_code'];
	$country_code = $fundi_details_array[$c]['country_code'];
	
	//$username = substr($fundi_email, 0, strpos($fundi_email, "@"));
	$username = $fundi_full_name;
	
	$fundi_password = escape($fundi_details_array[$c]['fundi_password']);
    $fundi_password = password_hash($fundi_password, PASSWORD_BCRYPT, array('cost'=>12));
	$validation_code = md5($fund_phone . microtime());
	$phone_verification_code = "123456";
	$response_fundi_address = $fundi_details_array[$c]['response_fundi_address'];
	$response_fundi_registered_professional = $fundi_details_array[$c]['response_fundi_registered_professional'];
  
  if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_maduka WHERE duka_phone = '$fund_phone';")) > 0){
	  $responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_created_do_not_exist", "fundi_full_name"=>$fundi_full_name, "message"=>"Namba imesha tumika..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
  }else{
   
	  	if(mysqli_query($conn, "INSERT INTO tbl_maduka(duka_full_name, duka_last_name, shop_name, username, duka_password, validation_code, 
	phone_verification_code, duka_profile, duka_rgb, duka_status, duka_email, duka_phone, duka_thumb_color, token, login_status, duka_mahali_kazi) 
VALUES ('$fundi_full_name', '$fundi_full_name', '$shop_name', '$username', '$fundi_password', '$validation_code', '$phone_verification_code', '', '', 'Enable', 
'$fundi_email', '$fund_phone', '', '$token', 'LogIn', '$fundi_mahali_kazi')")){
	//COLOR IMAGE STARTS

	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT * FROM tbl_maduka WHERE token = '$token' AND duka_phone = '$fund_phone';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $duka_id = $row_fundi_data[0];
		  //SAVE LOGO STARTS
$data_logo = base64_decode("$fundi_logo");

$current_logo_time = time();
$id_logo = "DSL_".$current_logo_time.$duka_id;
  
    $path_logo = "$id_logo.JPG";
    $actuallogopath = $path_logo;
  
$image_save_logo_path = "duka_logo_profile/".$actuallogopath;

file_put_contents($image_save_logo_path, $data_logo);

$target_logo = "duka_logo_profile/";
$target_logo = $target_logo . basename("$id_logo.JPG");

$imageLogoFileType = pathinfo($target_logo, PATHINFO_EXTENSION);


$img_logo = Image::make($image_save_logo_path);
$img_logo->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img_logo->save($image_save_logo_path);

 $image_color_logo_thumb = 'DPRCL_161643101205129.png';
  $array_logo_color_bgrs = '';

	$fundi_logo_rgb_array = json_decode($fundi_logo_rgb, true);
   
    for($p = 0; $p < count($fundi_logo_rgb_array); $p++){
       
    $red = $fundi_logo_rgb_array[$p]['red'];
    $green = $fundi_logo_rgb_array[$p]['green'];
    $blue = $fundi_logo_rgb_array[$p]['blue'];

    $array_logo_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$c.$p;
    $c_pass = $c.$p;

    $image_color_logo_thumb = make_logo_avatar($duka_id , 1, $c_pass, $red, $green, $blue, $character);

  } 

		    	if(mysqli_query($conn, "INSERT INTO tbl_maduka_logo(duka_id, duka_logo, duka_logo_rgb, duka_logo_thumb_color) 
VALUES ('$duka_id', '$actuallogopath', '$array_logo_color_bgrs', '$image_color_logo_thumb')")){
}
		  //SAVE LOGO ENDS
		  //FUNDI KAZI ZA KUANZIA STARTS
		  	if(mysqli_query($conn, "INSERT INTO tbl_duka_kazi_jumla(duka_id, total_kazi) 
VALUES ('$duka_id', '2')")){
	
}
		  //FUNDI KAZI ZA KUANZIA ENDS
		    //FUNDI ACTIVATION STARTS
		  	if(mysqli_query($conn, "INSERT INTO tbl_maduka_activation(duka_id, activation_status) 
VALUES ('$duka_id', '$activation_status')")){
	
}
		  //FUNDI ACTIVATION ENDS
		  
		   //FUNDI CONTACT STARTS
		  	if(mysqli_query($conn, "INSERT INTO tbl_maduka_contacts(duka_id, country_code, name_code) 
VALUES ('$duka_id', '$country_code', '$name_code')")){
	
}
		  //FUNDI CONTACT ENDS
	
		
		  	//SAVE PROFESSIONAL STARTS
		$fundi_registered_professional_array = json_decode($response_fundi_registered_professional, true);
   
    for($pr = 0; $pr < count($fundi_registered_professional_array); $pr++){
       
    $professional_id = $fundi_registered_professional_array[$pr]['professional_id'];
	
		if(mysqli_query($conn, "INSERT INTO tbl_maduka_registered_professional(duka_id, professional_id) 
VALUES ('$duka_id', '$professional_id')")){
	
}
	}
	
	
	//SAVE PROFESSIONAL ENDS
	
		//SAVE ADDRESS STARTS
	
		$fundi_address_array = json_decode($response_fundi_address, true);
   
    for($pr = 0; $pr < count($fundi_address_array); $pr++){
       
    $country_id = $fundi_address_array[$pr]['country_id'];
	$region_id = $fundi_address_array[$pr]['region_id'];
	$wilaya_id = $fundi_address_array[$pr]['wilaya_id'];
	
		if(mysqli_query($conn, "INSERT INTO tbl_maduka_address(duka_id, country_id, region_id, wilaya_id) 
VALUES ('$duka_id', '$country_id', '$region_id', '$wilaya_id')")){
	
}
	}
	
	//SAVE ADDRESS ENDS
        //UPDATE PROFILE STARTS
	
             	$data = base64_decode("$fundi_profile");

$current_time = time();
$id = "DSP_".$current_time.$duka_id;
  
    $path = "$id.JPG";
    $actualpath = $path;
  
$image_save_path = "duka_profile/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "duka_profile/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);


$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_thumb = 'DPRC_161643101205129.png';
  $array_color_bgrs = '';

	$fundi_rgb_array = json_decode($fundi_rgb, true);
   
    for($p = 0; $p < count($fundi_rgb_array); $p++){
       
    $red = $fundi_rgb_array[$p]['red'];
    $green = $fundi_rgb_array[$p]['green'];
    $blue = $fundi_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$c.$p;
    $c_pass = $c.$p;

    $image_color_thumb = make_avatar($duka_id , 1, $c_pass, $red, $green, $blue, $character);

  } 
	if(mysqli_query($conn, "UPDATE tbl_maduka SET duka_profile = '$actualpath', duka_rgb = '$array_color_bgrs', duka_thumb_color = '$image_color_thumb' WHERE duka_id = '$duka_id'; ")){
	//COLOR IMAGE STARTS
	$result_display_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_maduka WHERE duka_id = '$duka_id' ORDER BY duka_id DESC;");

					while($row_code=mysqli_fetch_array($result_display_fundi_data)){
	$responseImage = array();
	
	array_push($responseImage, array("code"=>"duka_account_created_successfully",
	 "message"=>"duka account created successfully...", "picha_haipo"=>"picha haipo", "duka_id"=>$row_code[0], "duka_full_name"=>$row_code[1], 
		"duka_last_name"=>$row_code[2],"shop_name"=>$row_code[3],"duka_email"=>$row_code[11],"duka_phone"=>$row_code[12]));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
					}
	

	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"duka_account_created_failed", "duka_id"=>$duka_id, "message"=>"2 duka account creation failed..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}
	//UPDATE PROFILE ENDS
          }
	//GET FUNDI DATA ENDS
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"duka_account_created_failed", "message"=>"1 duka account creation failed..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}
  }


	}
//MAIN DATA ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"profile_uploaded_failed", "message"=>"profile inserted failed 4"));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
}
 /************************************functions***************************/
function clean($string) {


return htmlentities($string);


}

	function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}
  function make_avatar($duka_id , $c, $red, $green, $blue, $character){
    $name_path = "DSPC_".time().$c.$duka_id.".png";
  
    $path = "duka_profile/duka_thumb_color/". $name_path;
   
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
function make_logo_avatar($duka_id , $c, $red, $green, $blue, $character){
    $name_path = "DSPCL_".time().$c.$duka_id.".png";
  
    $path = "duka_logo_profile/duka_logo_thumb_color/". $name_path;
   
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