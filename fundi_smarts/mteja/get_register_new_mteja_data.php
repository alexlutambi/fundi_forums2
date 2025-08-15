<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;
  
if(isset($_POST['response_fundi_details'])){
	
$response_fundi_details = $_POST['response_fundi_details'];
$token = $_POST['token'];
$mteja_rgb = $_POST['mteja_rgb'];
//MAIN DATA START
$fundi_details_array = json_decode($response_fundi_details, true);
   
    for($c = 0; $c < count($fundi_details_array); $c++){
     
	$mteja_profile = $fundi_details_array[$c]['mteja_profile'];
	$mteja_full_name = $fundi_details_array[$c]['mteja_full_name'];
	$mteja_phone = $fundi_details_array[$c]['mteja_phone'];
	$user_email = $fundi_details_array[$c]['user_email'];
	$mteja_password = escape($fundi_details_array[$c]['mteja_password']);
	$activation_status = $fundi_details_array[$c]['activation_status'];
	$country_code = $fundi_details_array[$c]['country_code'];
	$name_code = $fundi_details_array[$c]['name_code'];
	
    $mteja_password = password_hash($mteja_password, PASSWORD_BCRYPT, array('cost'=>12));
	$phone_verification_code = "123456";
	$response_mteja_address = $fundi_details_array[$c]['response_mteja_address'];

if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_wateja WHERE mteja_phone = '$mteja_phone';")) > 0){
$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed_numba_exists", "mteja_id"=>0, "message"=>"Namba Imesha tumika..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
}else{
	if(mysqli_query($conn, "INSERT INTO tbl_wateja(mteja_full_name, user_email, mteja_password, phone_verification_code, 	mteja_profile, 	mteja_rgb, mteja_status, mteja_phone, mteja_thumb_color, token, login_status) 
VALUES ('$mteja_full_name', '$user_email', '$mteja_password', '$phone_verification_code', '$mteja_profile', '', 'Enable', '$mteja_phone', '', '$token', '	LogIn')")){
	//COLOR IMAGE STARTS
  
	//GET MTEJA DATA STARTS

	$sql_fundi_data = "SELECT MAX(mteja_id) FROM tbl_wateja WHERE token = '$token';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $mteja_id = $row_fundi_data[0];
		  
	    //MTEJA ACTIVATION STARTS
		  	if(mysqli_query($conn, "INSERT INTO tbl_wateja_activation(mteja_id, activation_status) 
VALUES ('$mteja_id', '$activation_status')")){
	
}
		  //MTEJA ACTIVATION ENDS
	
			   //FUNDI CONTACT STARTS
		  	if(mysqli_query($conn, "INSERT INTO tbl_wateja_contacts(mteja_id, country_code, name_code) 
VALUES ('$mteja_id', '$country_code', '$name_code')")){
	
}
		  //FUNDI CONTACT ENDS
		//SAVE ADDRESS STARTS
	
		$mteja_address_array = json_decode($response_mteja_address, true);
   
    for($pr = 0; $pr < count($mteja_address_array); $pr++){
       
    $country_id = $mteja_address_array[$pr]['country_id'];
	$region_id = $mteja_address_array[$pr]['region_id'];
	$wilaya_id = $mteja_address_array[$pr]['wilaya_id'];
	
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_address(mteja_id, country_id, region_id, wilaya_id) 
VALUES ('$mteja_id', '$country_id', '$region_id', '$wilaya_id')")){
	
}
	}
	
	//SAVE ADDRESS ENDS
        //UPDATE PROFILE STARTS
	
        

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
	if(mysqli_query($conn, "UPDATE tbl_wateja SET mteja_rgb = '$array_color_bgrs', mteja_thumb_color = '$image_color_thumb' WHERE mteja_id = '$mteja_id'; ")){
	//COLOR IMAGE STARTS
	$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_successfully", "mteja_id"=>$mteja_id, "mteja_phone"=>$mteja_phone, "mteja_email"=>"", "shop_name"=>"", "user_email"=>$user_email, "mteja_full_name"=>$mteja_full_name, "message"=>"mteja account created successfully..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed", "mteja_id"=>$mteja_id, "message"=>"mteja account creation failed..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
	}
	//UPDATE PROFILE ENDS
          }
	//GET MTEJA DATA ENDS
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed", "message"=>"mteja account creation failed..."));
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
function clean($string) {


return htmlentities($string);


}

	function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}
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

 ## --------------------------------------------------------
?>