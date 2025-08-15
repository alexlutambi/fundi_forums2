<?php
sleep(2);
include_once("../database/connection.php");

if(isset($_POST['response_fundi_details'])){
	
$response_fundi_details = $_POST['response_fundi_details'];
$mteja_id = $_POST['mteja_id'];
$token = $_POST['token'];

//MAIN DATA START
$fundi_details_array = json_decode($response_fundi_details, true);
   
    for($c = 0; $c < count($fundi_details_array); $c++){
     
	$mteja_full_name = $fundi_details_array[$c]['mteja_full_name'];
	$mteja_phone = $fundi_details_array[$c]['mteja_phone'];
	$mteja_current_phone = $fundi_details_array[$c]['mteja_current_phone'];
	$image_selected = $fundi_details_array[$c]['image_selected'];
	$user_email = $fundi_details_array[$c]['user_email'];
	$mteja_password = escape($fundi_details_array[$c]['mteja_password']);
	$mteja_current_password = clean($fundi_details_array[$c]['mteja_current_password']);
    $mteja_password = password_hash($mteja_password, PASSWORD_BCRYPT, array('cost'=>12));
	$phone_verification_code = "123456";
	$response_mteja_address = $fundi_details_array[$c]['response_mteja_address'];
$remember = true;
		 
 if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_wateja WHERE mteja_id != '$mteja_id' AND mteja_phone = '$mteja_phone';")) > 0){
$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_created_failed_numba_exists", "mteja_id"=>$mteja_id, "message"=>"Namba Imesha tumika..."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
}else if(!login_user($conn, $mteja_current_password, $mteja_current_phone, $remember)) {
$responseImage = array();
	array_push($responseImage, array("code"=>"mteja_account_update_failed_password_do_not_exists", "mteja_id"=>$mteja_id, "message"=>"Password Haifanani.."));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
}else{
	if(mysqli_query($conn, "UPDATE tbl_wateja SET mteja_full_name = '$mteja_full_name', user_email = '$user_email', mteja_password = '$mteja_password', phone_verification_code = '$phone_verification_code', mteja_status = 'Enable', mteja_phone = '$mteja_phone', token = '$token' WHERE mteja_id = '$mteja_id'; ")){
	//COLOR IMAGE STARTS
  
	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $mteja_id = $row_fundi_data[0];
		  
	
		//SAVE ADDRESS STARTS
	
		$mteja_address_array = json_decode($response_mteja_address, true);
   
    for($pr = 0; $pr < count($mteja_address_array); $pr++){
       
    $country_id = $mteja_address_array[$pr]['country_id'];
	$region_id = $mteja_address_array[$pr]['region_id'];
	$wilaya_id = $mteja_address_array[$pr]['wilaya_id'];
	
		if(mysqli_query($conn, "UPDATE tbl_mteja_address SET country_id = '$country_id', region_id = '$region_id', wilaya_id = '$wilaya_id' WHERE mteja_id = '$mteja_id'; ")){
	
}
	}
	
	//SAVE ADDRESS ENDS

$result_display_wateja_data = mysqli_query($conn, " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;");

					while($row_code=mysqli_fetch_array($result_display_wateja_data)){
	$responseImage = array();
	
	array_push($responseImage, array("code"=>"mteja_account_update_successfully", "message"=>"mteja account update successfully...",
	"picha_haipo"=>"picha haipo", "image_selected"=>$image_selected, "mteja_id"=>$row_code[0], "mteja_full_name"=>$row_code[1], 
		"user_email"=>$row_code[2],"shop_name"=>"User","mteja_phone"=>$row_code[8],"mteja_email"=>"Your Email"));
echo json_encode(array( "items_customer_profile"=>$responseImage));
mysqli_close($conn);
					}
	//GET FUNDI DATA ENDS
		}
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


 function login_user($conn, $mteja_password, $mteja_phone, $remember) {

    $sql = "SELECT mteja_password, mteja_id FROM tbl_wateja WHERE mteja_phone = '".escape($mteja_phone)."' AND mteja_status = 'Enable'";

    $result = query($sql);

    if(row_count($result) == 1) {

        
        $row = fetch_array($result);
        $db_password = $row['mteja_password'];
        $mteja_id = $row['mteja_id'];
        
        if(password_verify($mteja_password, $db_password)){
        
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