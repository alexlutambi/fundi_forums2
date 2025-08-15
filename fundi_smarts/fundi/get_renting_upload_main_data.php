<?php
sleep(2);
include_once("../database/connection.php");
if(isset($_POST['user_id']) && isset($_POST['user_status']) && isset($_POST['response_renting_upload_data'])){
	
$user_id = $_POST['user_id'];
$user_status = $_POST['user_status'];
$response_renting_upload_data = $_POST['response_renting_upload_data'];
$responseUserToken = array();
	$responseTokenUpdateData = array();
//MAIN DATA START
$fundi_complete_array = json_decode($response_renting_upload_data, true);
   
    for($c = 0; $c < count($fundi_complete_array); $c++){
     
	$condition_disc = $fundi_complete_array[$c]['condition_disc'];
    $condition_option = $fundi_complete_array[$c]['condition_option'];
    $equipment_cost = $fundi_complete_array[$c]['equipment_cost'];
    $equipment_cost_option = $fundi_complete_array[$c]['equipment_cost_option'];
    $phone_number = $fundi_complete_array[$c]['phone_number'];
    $professional_cost_option = $fundi_complete_array[$c]['professional_cost_option'];
    $professional_option = $fundi_complete_array[$c]['professional_option'];
    $response_address = $fundi_complete_array[$c]['response_address'];
    $response_professional_list = $fundi_complete_array[$c]['response_professional_list'];
    $response_professionals = $fundi_complete_array[$c]['response_professionals'];
    $supervisor_cost = $fundi_complete_array[$c]['supervisor_cost'];
    $supervisor_option = $fundi_complete_array[$c]['supervisor_option'];
    $equipment_name = $fundi_complete_array[$c]['equipment_name'];



		  //SAVE RENTING STARTS
		  
		$response_renting_upload_data = array();
		
		if(mysqli_query($conn, "INSERT INTO tbl_renting_equipment(user_id, equipment_name, user_status, condition_disc, condition_option, equipment_cost,
         equipment_cost_option, phone_number, professional_cost_option, professional_option,
           supervisor_cost, supervisor_option) 
VALUES ('$user_id', '$equipment_name', '$user_status', '$condition_disc', '$condition_option', '$equipment_cost', '$equipment_cost_option', '$phone_number', '$professional_cost_option', 
'$professional_option', '$supervisor_cost', '$supervisor_option')")){
	//TOKEN UPDATE STARTS
	if($user_status == "fundi"){
     //get fundi token update data starts
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$user_id' ORDER BY fundi_kazi_jumla_id DESC;")) > 0){
		//get mteja request data starts
	
	$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$user_id' ;");
	
	while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
	$total_kazi = $row_maombi_yaliyopo[0] - 1;
	if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi' WHERE fundi_id = '$user_id';")){
	
	    //get user token data starts
$sqUserToken = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$user_id' ORDER BY fundi_kazi_jumla_id ASC;";
$resultUserToken = mysqli_query($conn, $sqUserToken);

while($row_user_token=mysqli_fetch_array($resultUserToken)){ 

	array_push($responseUserToken, array("kazi_jumla_id"=>$row_user_token[0],"user_id"=>$row_user_token[1],"total_kazi"=>$row_user_token[2]));
}
//get user token data ends
		array_push($responseTokenUpdateData, array("code"=>"kazi_punguza_updated_successfully","message"=>"Token Updated successfully"));
	}else{
	array_push($responseTokenUpdateData, array("code"=>"kazi_punguza_update_failed","message"=>"Maombi yamesha tumwa"));
	}
	}
		
		}else{
		array_push($responseTokenUpdateData, array("code"=>"kazi_maombi_isha","message"=>"Maombi yameisha, Lipia ili uweze kuendelea kutuma maombi"));
		}
//get fundi token update data ends 
}

if($user_status == "mteja"){
     //get user token update data starts
	
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$user_id' ORDER BY mteja_kazi_jumla_id DESC;")) > 0){
		//get mteja request data starts
	
	$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_token FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$user_id' ;");
	
	while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
	$total_token = $row_maombi_yaliyopo[0] - 1;
	if(mysqli_query($conn, " UPDATE tbl_mteja_kazi_jumla SET total_token = '$total_token' WHERE mteja_id = '$user_id';")){
	     //get user token data starts
$sqUserToken = " SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$user_id' ORDER BY mteja_kazi_jumla_id ASC;";
$resultUserToken = mysqli_query($conn, $sqUserToken);

while($row_user_token=mysqli_fetch_array($resultUserToken)){ 

	array_push($responseUserToken, array("kazi_jumla_id"=>$row_user_token[0],"user_id"=>$row_user_token[1],"total_kazi"=>$row_user_token[2]));
}
//get user token data ends 
		array_push($responseTokenUpdateData, array("code"=>"kazi_punguza_updated_successfully","message"=>"Token Updated successfully"));
	}else{
	array_push($responseTokenUpdateData, array("code"=>"kazi_punguza_update_failed","message"=>"Maombi yamesha tumwa"));
	}
	}
		
		}else{
		array_push($responseTokenUpdateData, array("code"=>"kazi_maombi_isha","message"=>"Maombi yameisha, Lipia ili uweze kuendelea kutuma maombi"));
		}
//get user token update data ends 
}


	//TOKEN UPDATE ENDS
	
	$result_equipment_upload= mysqli_query($conn, "SELECT MAX(renting_equipment_id) FROM tbl_renting_equipment WHERE user_id = '$user_id' ;");
	
	while($row_renting=mysqli_fetch_array($result_equipment_upload)){ 
	    $renting_equipment_id = $row_renting[0];
	         //MAFUNDI STARTS
        $fundi_fundi_array = json_decode($response_professional_list, true);

for($f = 0; $f < count($fundi_fundi_array); $f++){
    $fundi_id = $fundi_fundi_array[$f]['fundi_id'];
    $fundi_cost = $fundi_fundi_array[$f]['fundi_cost'];
   
    if(mysqli_query($conn, "INSERT INTO tbl_renting_equipment_mafundi(renting_equipment_id, fundi_id, fundi_cost) VALUES ('$renting_equipment_id', '$fundi_id', '$fundi_cost')")){

}
   
} 

//MAFUNDI ENDS
        //PROFESSIONAL STARTS
$fundi_professionals_array = json_decode($response_professionals, true);
for($p = 0; $p < count($fundi_professionals_array); $p++){
    $professional_id = $fundi_professionals_array[$p]['professional_id'];
    $array_professionals_data = json_encode(array("professional_id"=>$professional_id));
    if(mysqli_query($conn, "INSERT INTO tbl_renting_equipment_professionals(renting_equipment_id, professional_id) VALUES ('$renting_equipment_id', '$professional_id')")){

}
} 
//PROFESSIONAL ENDS

	//ADDRESS STARTS
    $fundi_address_array = json_decode($response_address, true);
   
    for($a = 0; $a < count($fundi_address_array); $a++){
        $country_id = $fundi_address_array[$a]['country_id'];
        $region_id = $fundi_address_array[$a]['region_id'];
        $wilaya_id = $fundi_address_array[$a]['wilaya_id'];
      $place = $fundi_address_array[$a]['place'];
        
        if(mysqli_query($conn, "INSERT INTO tbl_renting_equipment_address(renting_equipment_id, country_id, region_id, wilaya_id, place) VALUES ('$renting_equipment_id', '$country_id', '$region_id', '$wilaya_id', '$place')")){

        }
    }
    //ADDRESS ENDS

$responseImage = array();
array_push($responseImage, array("response_user_token"=>json_encode(array("items_user_token"=>$responseUserToken)), "renting_equipment_id"=>$renting_equipment_id, "response_professional_list"=>$response_professional_list, "code"=>"renting_created_successfully", "message"=>"renting created successfully"));
echo json_encode(array( "items_renting_equipment"=>$responseImage));
mysqli_close($conn);
	}
	

	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"renting_created_failed", "message"=>"renting creation failed..."));
echo json_encode(array( "items_renting_equipment"=>$responseImage));
mysqli_close($conn);
	}
//SAVE RENTING Ends
		  
    }

}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"equipment_uploaded_failed", "message"=>"equipment inserted failed 4"));
echo json_encode(array( "items_renting_equipment"=>$responseImage));
mysqli_close($conn);
}


/****************************************function*****************/
  
  function get_details_request($response_token_update_data, $notification_path, $conn, $hitaji_spare_replay_id, $hitaji_spare_id , $fundi_id, $tatizo_maelezo){
	  
    define('SERVER_API_KEY', 'AAAAJ-ptraI:APA91bF0la-CxyuTpAxbkwVKEL8zkiVGkUvOx9ZOm2YQ2uZSZq9-pJniZTT5omkUg52gl34tMhiK6lfvh8q5E2rqZcl1t-lnSjFr26J15JGfTKO32u1A0wHJYyxr1H-adOC_5PvNwHzT');

    $comment_notification_users = [];

	$sql_mteja_data = "SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id';";
   
      $result_mteja_data= mysqli_query($conn, $sql_mteja_data);
     
        while($row_mteja_data=mysqli_fetch_array($result_mteja_data)){
          $fundi_id_requesting = $row_mteja_data[0];
		   $fundi_profile = $row_mteja_data[8];
		  
		  	$sql_fundi_data = "SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_hitaji_spare WHERE hitaji_spare_id = '$hitaji_spare_id');";
   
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
    'title' => 'Nahitaji Spare',
    'body' => $tatizo_maelezo,
    'icon' => $fundi_profile,
	'folder_name' => 'hitaji_spare',
    'action' => 'fundi_spare_replay_notifications',
	'action_id ' => $hitaji_spare_replay_id ,
	'url_code ' => 'fundi' ,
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
	array_push($responseImage, array("code"=>"hitaji_spare_created_successfully", "hitaji_spare_replay_id"=>$hitaji_spare_replay_id, "hitaji_spare_id"=>$hitaji_spare_id , "message"=>"hitaji fundi created successfully...",
	"response_mafundi_notifyed"=>json_encode(array("item_mafundi"=>$comment_notification_users)),
	"response_token_update_data"=>json_encode(array("item_token_update"=>$response_token_update_data))));
	
echo json_encode(array( "items_customer_hitaji_fundi"=>$responseImage));
mysqli_close($conn);

}
?>