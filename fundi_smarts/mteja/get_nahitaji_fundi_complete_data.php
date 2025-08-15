<?php
sleep(2);
include_once("../database/connection.php");
if(isset($_POST['token']) && isset($_POST['mteja_id']) && isset($_POST['response_complete_data'])){
	
$token = $_POST['token'];
$mteja_id = $_POST['mteja_id'];
$response_complete_data = $_POST['response_complete_data'];

//MAIN DATA START
$fundi_complete_array = json_decode($response_complete_data, true);
   
    for($c = 0; $c < count($fundi_complete_array); $c++){
     
	$professional_id = $fundi_complete_array[$c]['professional_id'];
	$kifaa_aina_id = $fundi_complete_array[$c]['kifaa_aina_id'];
	$aina_kifaa = $fundi_complete_array[$c]['aina_kifaa'];
	$response_fundi_address_list = $fundi_complete_array[$c]['response_fundi_address_list'];
	$tatizo_maelezo = $fundi_complete_array[$c]['tatizo_maelezo'];
 $notification_path = 'app_logo.png';
	
if($kifaa_aina_id == 0){
	
	//save new aina ya kifaa starts
	if(mysqli_query($conn, "INSERT INTO tbl_fundi_vifaa_aina(professional_id, aina_kifaa) VALUES ('$professional_id', '$aina_kifaa')")){
		
      $result_fundi_vifaa_aina_data= mysqli_query($conn, "SELECT kifaa_aina_id FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' AND aina_kifaa = '$aina_kifaa';");
     
        while($row_vifaa_aina_data=mysqli_fetch_array($result_fundi_vifaa_aina_data)){
          $kifaa_aina_id = $row_vifaa_aina_data[0];
		  //SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_hitaji_fundi(mteja_id, professional_id, kifaa_aina_id, tatizo_maelezo) 
VALUES ('$mteja_id', '$professional_id', '$kifaa_aina_id', '$tatizo_maelezo')")){
	//COLOR IMAGE STARTS
  
	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $hitaji_fundi_id = $row_fundi_data[0];
		  
	
	//kifaa mteja miliki stats
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_mteja_miliki_kifaa WHERE mteja_id = '$mteja_id' AND kifaa_aina_id = '$kifaa_aina_id';")) == 0){
	 
	if(mysqli_query($conn, "INSERT INTO tbl_mteja_miliki_kifaa(mteja_id, kifaa_aina_id) VALUES ('$mteja_id', '$kifaa_aina_id')")){
		
	}	
	}
	
	//kifaa mteja miliki ends
		//SAVE ADDRESS STARTS
	
		$mteja_address_array = json_decode($response_fundi_address_list, true);
   
    for($pr = 0; $pr < count($mteja_address_array); $pr++){
       
    $country_id = $mteja_address_array[$pr]['country_id'];
	$region_id = $mteja_address_array[$pr]['region_id'];
	$wilaya_id = $mteja_address_array[$pr]['wilaya_id'];
	
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_hitaji_fundi_address(hitaji_fundi_id, country_id, region_id, wilaya_id) 
VALUES ('$hitaji_fundi_id', '$country_id', '$region_id', '$wilaya_id')")){
	
}
	}
	
	//SAVE ADDRESS ENDS
     
get_details_request($notification_path, $conn, $hitaji_fundi_id, $mteja_id, $tatizo_maelezo);
	
          }
	//GET FUNDI DATA ENDS
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_failed", "message"=>"hitaji fundi creation failed..."));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
	}

	
	//SAVE HITAJI FUNDI ENDS
		}
	
}
	
	//save new aina ya kifaa ends
}else{
	//SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_hitaji_fundi(mteja_id, professional_id, kifaa_aina_id, tatizo_maelezo) 
VALUES ('$mteja_id', '$professional_id', '$kifaa_aina_id', '$tatizo_maelezo')")){
	//COLOR IMAGE STARTS
  
	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $hitaji_fundi_id = $row_fundi_data[0];
		  
		//kifaa mteja miliki stats
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_mteja_miliki_kifaa WHERE mteja_id = '$mteja_id' AND kifaa_aina_id = '$kifaa_aina_id';")) == 0){
	 
	if(mysqli_query($conn, "INSERT INTO tbl_mteja_miliki_kifaa(mteja_id, kifaa_aina_id) VALUES ('$mteja_id', '$kifaa_aina_id')")){
		
	}	
	}
	
	//kifaa mteja miliki ends
	
		//SAVE ADDRESS STARTS
	
		$mteja_address_array = json_decode($response_fundi_address_list, true);
   
    for($pr = 0; $pr < count($mteja_address_array); $pr++){
       
    $country_id = $mteja_address_array[$pr]['country_id'];
	$region_id = $mteja_address_array[$pr]['region_id'];
	$wilaya_id = $mteja_address_array[$pr]['wilaya_id'];
	
		if(mysqli_query($conn, "INSERT INTO tbl_mteja_hitaji_fundi_address(hitaji_fundi_id, country_id, region_id, wilaya_id) 
VALUES ('$hitaji_fundi_id', '$country_id', '$region_id', '$wilaya_id')")){
	
}
	}
	
	//SAVE ADDRESS ENDS
      
	
get_details_request($notification_path, $conn, $professional_id, $hitaji_fundi_id, $mteja_id, $tatizo_maelezo);
	
          }
	//GET FUNDI DATA ENDS
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_failed", "message"=>"hitaji fundi creation failed..."));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
	}

	
	//SAVE HITAJI FUNDI ENDS
}

	}
//MAIN DATA ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_uploaded_failed", "message"=>"hitaji fundi inserted failed 4"));
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);
}


/****************************************function*****************/
  
  function get_details_request($notification_path, $conn, $professional_id, $hitaji_fundi_id, $mteja_id, $tatizo_maelezo){
	  
    define('SERVER_API_KEY', 'AAAAJ-ptraI:APA91bF0la-CxyuTpAxbkwVKEL8zkiVGkUvOx9ZOm2YQ2uZSZq9-pJniZTT5omkUg52gl34tMhiK6lfvh8q5E2rqZcl1t-lnSjFr26J15JGfTKO32u1A0wHJYyxr1H-adOC_5PvNwHzT');

    $comment_notification_users = [];

	$sql_mteja_data = "SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id';";
   
      $result_mteja_data= mysqli_query($conn, $sql_mteja_data);
     
        while($row_mteja_data=mysqli_fetch_array($result_mteja_data)){
          $mteja_id = $row_mteja_data[0];
		   $mteja_profile = $row_mteja_data[5];
		  
		  	$sql_fundi_data = "SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id');";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $fundi_id = $row_fundi_data[0];
		   $token = $row_fundi_data[14];
		  
    //CREATING NOTIFICATION STARTS
    $registration_ids[] = $token;

  $header = [
    'Authorization: Key=' . SERVER_API_KEY,
    'Content-Type: Application/json'
];

$msg = [
    'title' => 'Nahitaji Fundi',
    'body' => $tatizo_maelezo,
    'icon' => $mteja_profile,
	'folder_name' => 'hitaji_fundi',
	'action' => 'mteja_hitaji_fundi_notifications',
	'action_id ' => $hitaji_fundi_id ,
	'url_code ' => 'mteja' ,
	'qulity' => 40,
	'width' => 100,
	'height' => 100,
	'qulity_icon' => 40,
	'width_icon' => 100,
	'height_icon' => 100,
    'image' => $notification_path,
];

$payload = [
    'registration_ids' 	=> $registration_ids,
    'data'				=> $msg
];

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => "https://fcm.googleapis.com/fcm/send",
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_CUSTOMREQUEST => "POST",
  CURLOPT_POSTFIELDS => json_encode($payload),
  CURLOPT_HTTPHEADER => $header
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);
if ($err) {
  	   $comment_notification_user = [
      
		"err"=>$err
		];
    
        $comment_notification_users[] = $comment_notification_user;
	
} else {
    
  	   $comment_notification_user = [

		"response"=>$response
		];
    
        $comment_notification_users[] = $comment_notification_user;
	
}
  //CREATING NOTIFICATION ENDS
}
  }
		$responseImage = array();
	array_push($responseImage, array("code"=>"hitaji_fundi_created_successfully", "hitaji_fundi_id"=>$hitaji_fundi_id, "message"=>"hitaji fundi created successfully...",
	"response_mafundi_notifyed"=>json_encode(array("item_mafundi"=>$comment_notification_users))));
	
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);

}
?>