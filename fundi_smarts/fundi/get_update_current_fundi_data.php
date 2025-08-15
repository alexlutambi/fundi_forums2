<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['response_fundi_details'])){
	
$response_fundi_details = $_POST['response_fundi_details'];
$fundi_id = $_POST['fundi_id'];
$token = $_POST['token'];

//MAIN DATA START
$fundi_details_array = json_decode($response_fundi_details, true);
   
    for($c = 0; $c < count($fundi_details_array); $c++){
     //update data starts
	
	$fundi_full_name = $fundi_details_array[$c]['fundi_full_name'];
	$fundi_current_phone = $fundi_details_array[$c]['fundi_current_phone']; 
	$shop_name = $fundi_details_array[$c]['shop_name'];
	$fundi_email = $fundi_details_array[$c]['fundi_email'];
	$fund_phone = $fundi_details_array[$c]['fund_phone'];
	$image_selected = $fundi_details_array[$c]['image_selected'];
	$image_logo_selected = $fundi_details_array[$c]['image_logo_selected'];
	$fundi_current_password = clean($fundi_details_array[$c]['fundi_current_password']);
	$fundi_mahali_kazi = $fundi_details_array[$c]['fundi_mahali_kazi'];
	//$username = substr($fundi_email, 0, strpos($fundi_email, "@"));
	$username = $fundi_full_name;
	
	$fundi_password = escape($fundi_details_array[$c]['fundi_password']);
    $fundi_password = password_hash($fundi_password, PASSWORD_BCRYPT, array('cost'=>12));
	$validation_code = md5($fund_phone . microtime());
	$phone_verification_code = "123456";
	$response_fundi_address = $fundi_details_array[$c]['response_fundi_address'];
	$response_fundi_registered_professional = $fundi_details_array[$c]['response_fundi_registered_professional'];
$remember = true;
		 if($image_selected != "hamna_picha"){
			 $fundi_profile = $fundi_details_array[$c]['fundi_profile'];
			 $fundi_rgb = $fundi_details_array[$c]['fundi_rgb'];
		//DELETE CURRENT PROFILE STARTS
	
		$sqlHitajiFundiImages = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
$result_hitaji_fundi_images = mysqli_query($conn, $sqlHitajiFundiImages);

while($row_mteja=mysqli_fetch_array($result_hitaji_fundi_images)){ 
$fundi_id = $row_mteja[1];
$fundi_profile_delete = $row_mteja[2];
$fundi_thumb_color_delete = $row_mteja[4];

$path_url = "fundi_logo_profile/".$fundi_profile_delete;
$path_thumb = "fundi_logo_profile/fundi_logo_thumb_color/".$fundi_thumb_color_delete;
if(file_exists($path_url)){
 unlink($path_url); 
}
if(file_exists($path_thumb)){
 unlink($path_thumb); 
}

 $data_logo = base64_decode("$fundi_logo");

$current_logo_time = time();
$id_logo = "FSL_".$current_logo_time.$fundi_id;
  
    $path_logo = "$id_logo.JPG";
    $actuallogopath = $path_logo;
  
$image_save_logo_path = "fundi_logo_profile/".$actuallogopath;

file_put_contents($image_save_logo_path, $data_logo);

$target_logo = "fundi_logo_profile/";
$target_logo = $target_logo . basename("$id_logo.JPG");

$imageLogoFileType = pathinfo($target_logo, PATHINFO_EXTENSION);


$img_logo = Image::make($image_save_logo_path);
$img_logo->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img_logo->save($image_save_logo_path);

 $image_color_thumb = 'TPRC_161643101205129.png';
  $array_logo_color_bgrs = '';

	$fundi_logo_rgb_array = json_decode($fundi_logo_rgb, true);
   
    for($p = 0; $p < count($fundi_logo_rgb_array); $p++){
       
    $red = $fundi_logo_rgb_array[$p]['red'];
    $green = $fundi_logo_rgb_array[$p]['green'];
    $blue = $fundi_logo_rgb_array[$p]['blue'];

    $array_logo_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$c.$p;
    $c_pass = $c.$p;

    $image_color_logo_thumb = make_logo_avatar($fundi_id , 1, $c_pass, $red, $green, $blue, $character);

  }
		 		if(mysqli_query($conn, "UPDATE tbl_mafundi_logo SET fundi_logo = '$actuallogopath', fundi_logo_rgb = '$array_logo_color_bgrs', fundi_logo_thumb_color = '$image_color_logo_thumb' WHERE fundi_id = '$fundi_id'; ")){
					
				}
}
		 }
		
    	
	 //update data ends

 if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_mafundi WHERE fundi_id != '$fundi_id' AND fund_phone = '$fund_phone';")) > 0){
$responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_created_failed_numba_exists", "fundi_id"=>$fundi_id, "message"=>"Namba Imesha tumika..."));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
}else if(!login_user($conn, $fundi_current_password, $fundi_current_phone, $remember)) {
$responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_update_failed_password_do_not_exists", "fundi_id"=>$fundi_id, "message"=>"Password Haifanani.."));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
}else{
	

	if(mysqli_query($conn, "UPDATE tbl_mafundi SET fundi_full_name = '$fundi_full_name', fundi_last_name = '$fundi_full_name', shop_name = '$shop_name',
	username = '$username', fundi_password = '$fundi_password', validation_code = '$validation_code', phone_verification_code = '$phone_verification_code', fundi_email = '$fundi_email', fund_phone = '$fund_phone', token = '$token', fundi_mahali_kazi = '$fundi_mahali_kazi' WHERE fundi_id = '$fundi_id'; ")){
	//COLOR IMAGE STARTS
  
	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT * FROM tbl_mafundi WHERE token = '$token';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $fundi_id = $row_fundi_data[0];
		  
	  	//SAVE PROFESSIONAL STARTS
		if(mysqli_query($conn, " DELETE FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id' ;")){
			
			$fundi_registered_professional_array = json_decode($response_fundi_registered_professional, true);
   
    for($pr = 0; $pr < count($fundi_registered_professional_array); $pr++){
       
    $professional_id = $fundi_registered_professional_array[$pr]['professional_id'];
	
		if(mysqli_query($conn, "INSERT INTO tbl_fundi_registered_professional(fundi_id, professional_id) 
VALUES ('$fundi_id', '$professional_id')")){
	
}
	}
		}
		
	//SAVE PROFESSIONAL ENDS
		//SAVE ADDRESS STARTS
	
		$mteja_address_array = json_decode($response_fundi_address, true);
   
    for($pr = 0; $pr < count($mteja_address_array); $pr++){
       
    $country_id = $mteja_address_array[$pr]['country_id'];
	$region_id = $mteja_address_array[$pr]['region_id'];
	$wilaya_id = $mteja_address_array[$pr]['wilaya_id'];
	
		if(mysqli_query($conn, "UPDATE tbl_fundi_address SET country_id = '$country_id', region_id = '$region_id', wilaya_id = '$wilaya_id' WHERE fundi_id = '$fundi_id'; ")){
	
}
	}
	
	//SAVE ADDRESS ENDS
        //UPDATE PROFILE STARTS
	
	if($image_selected != "hamna_picha"){
			 $fundi_profile = $fundi_details_array[$c]['fundi_profile'];
			 $fundi_rgb = $fundi_details_array[$c]['fundi_rgb'];
		//DELETE CURRENT PROFILE STARTS
	
		$sqlHitajiFundiImages = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id ASC;";
$result_hitaji_fundi_images = mysqli_query($conn, $sqlHitajiFundiImages);

while($row_mteja=mysqli_fetch_array($result_hitaji_fundi_images)){ 
$fundi_id = $row_mteja[0];
$fundi_profile_delete = $row_mteja[8];
$fundi_thumb_color_delete = $row_mteja[13];

$path_url = "fundi_profile/".$fundi_profile_delete;
$path_thumb = "fundi_profile/fundi_thumb_color/".$fundi_thumb_color_delete;
if(file_exists($path_url)){
 unlink($path_url); 
}
if(file_exists($path_thumb)){
 unlink($path_thumb); 
}

//SAVE NEW USER PROFILE STARTS

     	    	$data = base64_decode("$fundi_profile");

$current_time = time();
$id = "FSP_".$current_time.$fundi_id;
  
    $path = "$id.JPG";
    $actualpath = $path;
  
$image_save_path = "fundi_profile/".$actualpath;

file_put_contents($image_save_path, $data);

$target = "fundi_profile/";
$target = $target . basename("$id.JPG");

$imageFileType = pathinfo($target, PATHINFO_EXTENSION);


$img = Image::make($image_save_path);
$img->resize(500, null, function ($constraint) {
    $constraint->aspectRatio();
});
$img->save($image_save_path);

 $image_color_logo_thumb = 'TPRC_161643101205129.png';
  $array_color_bgrs = '';

	$fundi_rgb_array = json_decode($fundi_rgb, true);
   
    for($p = 0; $p < count($fundi_rgb_array); $p++){
       
    $red = $fundi_rgb_array[$p]['red'];
    $green = $fundi_rgb_array[$p]['green'];
    $blue = $fundi_rgb_array[$p]['blue'];

    $array_color_bgrs = json_encode(array("red"=>$red, "green"=>$green, "blue"=>$blue));

  $character = "alexalex".$c.$p;
    $c_pass = $c.$p;

    $image_color_thumb = make_avatar($fundi_id , 1, $c_pass, $red, $green, $blue, $character);

  } 
	if(mysqli_query($conn, "UPDATE tbl_mafundi SET fundi_profile = '$actualpath', fundi_rgb = '$array_color_bgrs', fundi_thumb_color = '$image_color_thumb' WHERE fundi_id = '$fundi_id'; ")){
	//COLOR IMAGE STARTS
	
$result_display_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;");

					while($row_code=mysqli_fetch_array($result_display_fundi_data)){
	$responseImage = array();
	
	array_push($responseImage, array("code"=>"fundi_account_update_successfully", "message"=>"fundi account created successfully...", "fundi_id"=>$row_code[0], "fundi_full_name"=>$row_code[1], 
		"fundi_last_name"=>$row_code[2],"shop_name"=>$row_code[3],"fundi_email"=>$row_code[11],"fund_phone"=>$row_code[12]));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
					}
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"fundi_account_created_failed", "fundi_id"=>$fundi_id, "message"=>"2 fundi account creation failed..."));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
	}
//SAVE NEW USER PROFILE ENDS

}
		//DELETE CURRENT PROFILE ENDS
		
	
        
	//UPDATE PROFILE ENDS
          }else{
			  
$result_display_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;");

					while($row_code=mysqli_fetch_array($result_display_fundi_data)){
	$responseImage = array();
	
	array_push($responseImage, array("code"=>"fundi_account_update_successfully",
	 "message"=>"fundi account updated   ...", "picha_haipo"=>"picha haipo", "fundi_id"=>$row_code[0], "fundi_full_name"=>$row_code[1], 
		"fundi_last_name"=>$row_code[2],"shop_name"=>$row_code[3],"fundi_email"=>$row_code[11],"fund_phone"=>$row_code[12]));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
					}
		  }
	//GET FUNDI DATA ENDS
		}
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed", "message"=>"fundi account creation failed..."));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
	}
}
	

	}
//MAIN DATA ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"profile_uploaded_failed", "message"=>"profile inserted failed 4"));
echo json_encode(array( "items_fundi_profile"=>$responseImage));
mysqli_close($conn);
}
/****************************************function*****************/
function get_login_user($conn, $customer_id, $user_token){

    $tamarind_logins = array();
 
            //User data starts

      $sql_login_user = "SELECT * FROM tbl_customer INNER JOIN tbl_customer_more ON tbl_customer_more.customer_id = tbl_customer.customer_id WHERE tbl_customer.customer_id = '$customer_id' AND user_status = 'Enable';";
   
      $result_login_user = mysqli_query($conn, $sql_login_user);
      $tamarind_users = array();
	  
        while($row_login_user=mysqli_fetch_array($result_login_user)){
          $customer_id = $row_login_user[0];
         
          if(mysqli_query($conn, "UPDATE tbl_customer SET user_token='$user_token', user_login_status = 'Login' WHERE customer_id = '$customer_id' ;")){

          }
              
			  //account more starts

$sql_user_more_data = " SELECT * FROM tbl_customer_more WHERE customer_id = '$customer_id' ORDER BY customer_more_id ASC;";
$result_user_more_data = mysqli_query($conn, $sql_user_more_data);

$response_user_more = array();

while($row_user_more_data =mysqli_fetch_array($result_user_more_data)){

 
	array_push($response_user_more, array("customer_more_id"=>$row_user_more_data[0],"customer_id"=>$row_user_more_data[1],
     "profile_thumb_color"=>$row_user_more_data[2], "rgb_profile_color"=>json_encode(array(json_decode($row_user_more_data[3], true)))));
}
  //get account more ends
           array_push($tamarind_users, array("customer_id"=>$row_login_user[0],
			  "email_user"=>$row_login_user[5],
              "profile_color_thumb"=>$row_login_user[22],
              "profile"=>$row_login_user[8],
              "full_name"=>$row_login_user[9],
              'user_token'=>$row_login_user[10],
			  'response_user_more' =>json_encode(array("items_user_more"=>$response_user_more))));

        }   
        //User data ends
//Seller data starts
$tamarind_shop_sellers = array();

$sql_shop_seller = "SELECT * FROM tbl_shop_admin INNER JOIN tbl_customer ON tbl_customer.customer_id = tbl_shop_admin.seller_id WHERE seller_id IN(SELECT customer_id FROM tbl_customer WHERE tbl_customer.customer_id = '$customer_id' AND user_status = 'Enable');";
   
$result_shop_seller = mysqli_query($conn, $sql_shop_seller);

while($row_shop_seller=mysqli_fetch_array($result_shop_seller)){
  $uid = $row_shop_seller[0];
      
  array_push($tamarind_shop_sellers, array("uid"=>$row_shop_seller[0],
          "customer_id"=>$row_shop_seller[1],
          "shopname"=>$row_shop_seller[7],
          "email"=>$row_shop_seller[21],
          "login_seller_code"=>$row_shop_seller[10],
          "profile"=>$row_shop_seller[8],
          "logo_thumb_color"=>$row_shop_seller[13]));

}   
//Seller data ends

 array_push($tamarind_logins, array("response_user"=>json_encode(array("items_user"=>$tamarind_users)),
"response_shop_seller"=>json_encode(array("items_seller"=>$tamarind_shop_sellers))));
  

return $tamarind_logins;
}
 /************************************functions***************************/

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
function make_logo_avatar($fundi_id , $c, $red, $green, $blue, $character){
    $name_path = "FSPCL_".time().$c.$fundi_id.".png";
  
    $path = "fundi_logo_profile/fundi_logo_thumb_color/". $name_path;
   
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

function login_user($conn, $fundi_password, $fund_phone, $remember) {

    $sql = "SELECT fundi_password, fundi_id FROM tbl_mafundi WHERE fund_phone = '".escape($fund_phone)."' AND fundi_status = 'Enable'";

    $result = query($sql);

    if(row_count($result) == 1) {

        
        $row = fetch_array($result);
        $db_password = $row['fundi_password'];
        $customer_id = $row['fundi_id'];
        
        if(password_verify($fundi_password, $db_password)){
        
            return true;

        }else {


            return false;
        }








        return true;

    } else {


        return false;



    }



} // end of function
function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}
function clean($string) {


    return htmlentities($string);
    
    
    }

    function confirm($result) {

        global $conn;
    
        if(!$result) {
    
            die("QUERY FAILED" . mysqli_error($conn));
    
        }
    
    }
    
    
    
    function query($query) {
    
        global $conn;
    
    
    
    
        $result =  mysqli_query($conn, $query);
    
        confirm($result);
    
        return $result;
    
    
    }
    function row_count($result){


        return mysqli_num_rows($result);
        
        }
        function fetch_array($result) {

            global $conn;
        
        
            return mysqli_fetch_array($result);
        
        
        
        }

        function get_filter_by_logged_in_seller($conn, $uid, $response_saved_seller){

            $statearray[] = mysqli_real_escape_string($conn, $uid);

            for($i = 0; $i < count($response_saved_seller); $i++){
                
                $uid = $response_saved_seller[$i]['uid'];
            
                    $statearray[] = mysqli_real_escape_string($conn, $uid);
              }
            
               
                  return implode ("','", $statearray);   
        }
 ## --------------------------------------------------------
?>