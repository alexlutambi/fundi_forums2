<?php
sleep(2);
include_once("../database/connection.php");
if(isset($_POST['token']) && isset($_POST['fundi_id']) && isset($_POST['response_complete_data'])){
	
$token = $_POST['token'];
$fundi_id = $_POST['fundi_id'];
$response_complete_data = $_POST['response_complete_data'];

//MAIN DATA START
$fundi_complete_array = json_decode($response_complete_data, true);
   
    for($c = 0; $c < count($fundi_complete_array); $c++){
   
	$professional_id = $fundi_complete_array[$c]['professional_id'];
	$kifaa_aina_id = $fundi_complete_array[$c]['kifaa_aina_id'];
	$aina_kifaa = $fundi_complete_array[$c]['aina_kifaa'];
	$product_maelezo = $fundi_complete_array[$c]['product_maelezo'];
	$bidhaa_price = $fundi_complete_array[$c]['bidhaa_price'];
	$product_condition = $fundi_complete_array[$c]['product_condition'];
	$product_mnunuzi = $fundi_complete_array[$c]['product_mnunuzi'];
	$bidhaa_name_model = $fundi_complete_array[$c]['bidhaa_name_model'];
	
 $notification_path = 'app_logo.png';

if($kifaa_aina_id == 0){
	
	//save new aina ya kifaa starts
	if(mysqli_query($conn, "INSERT INTO tbl_fundi_vifaa_aina(professional_id, aina_kifaa) VALUES ('$professional_id', '$aina_kifaa')")){
		
      $result_fundi_vifaa_aina_data= mysqli_query($conn, "SELECT kifaa_aina_id FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' AND aina_kifaa = '$aina_kifaa';");
     
        while($row_vifaa_aina_data=mysqli_fetch_array($result_fundi_vifaa_aina_data)){
          $kifaa_aina_id = $row_vifaa_aina_data[0];
		  //SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_fundi(fundi_id, professional_id, kifaa_aina_id, sokoni_maelezo, bidhaa_price, product_condition, bidhaa_name_model) 
VALUES ('$fundi_id', '$professional_id', '$kifaa_aina_id', '$product_maelezo', '$bidhaa_price', '$product_condition', '$bidhaa_name_model')")){
	//COLOR IMAGE STARTS 
  
	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi WHERE fundi_id = '$fundi_id';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $sokoni_id = $row_fundi_data[0];
 	  $product_mnunuzi_array = json_decode($product_mnunuzi, true);
   
    for($m = 0; $m < count($product_mnunuzi_array); $m++){
   
	$mnunuzi_fundi = $product_mnunuzi_array[$m]['mnunuzi_fundi'];
	$mnunuzi_mteja = $product_mnunuzi_array[$m]['mnunuzi_mteja'];
	
		//SAVE MNUNUZI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_mnunuzi(sokoni_id, mnunuzi_mteja, mnunuzi_fundi) VALUES ('$sokoni_id', '$mnunuzi_mteja', '$mnunuzi_fundi')")){

}
	}
	//SAVE MNUNUZI ENDS
	//TOKEN UPDATE STARTS
	
	$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ;");
	
	while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
	$total_kazi = $row_maombi_yaliyopo[0] - 1;
	if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi' WHERE fundi_id = '$fundi_id';")){
	
	}
	}
	
	//TOKEN UPDATE ENDS
	
get_details_request($product_mnunuzi, $notification_path, $conn, $sokoni_id, $fundi_id, $product_maelezo);
	
          }
	//GET FUNDI DATA ENDS
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_created_failed", "message"=>"sokoni fundi creation failed..."));
echo json_encode(array( "items_product_sokoni_fundi"=>$responseImage));
mysqli_close($conn);
	}

	
	//SAVE HITAJI FUNDI ENDS
		}
	
}
	
	//save new aina ya kifaa ends
}else{
	//SAVE HITAJI FUNDI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_fundi(fundi_id, professional_id, kifaa_aina_id, sokoni_maelezo, bidhaa_price, product_condition, bidhaa_name_model) 
VALUES ('$fundi_id', '$professional_id', '$kifaa_aina_id', '$product_maelezo', '$bidhaa_price', '$product_condition', '$bidhaa_name_model')")){
	//COLOR IMAGE STARTS
  
	//GET FUNDI DATA STARTS

	$sql_fundi_data = "SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi WHERE fundi_id = '$fundi_id';";
   
      $result_fundi_data= mysqli_query($conn, $sql_fundi_data);
     
        while($row_fundi_data=mysqli_fetch_array($result_fundi_data)){
          $sokoni_id = $row_fundi_data[0];
		  $product_mnunuzi_array = json_decode($product_mnunuzi, true);
   
    for($m = 0; $m < count($product_mnunuzi_array); $m++){
   
	$mnunuzi_fundi = $product_mnunuzi_array[$m]['mnunuzi_fundi'];
	$mnunuzi_mteja = $product_mnunuzi_array[$m]['mnunuzi_mteja'];
	
		//SAVE MNUNUZI STARTS
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_mnunuzi(sokoni_id, mnunuzi_mteja, mnunuzi_fundi) VALUES ('$sokoni_id', '$mnunuzi_mteja', '$mnunuzi_fundi')")){

}
	}
	//SAVE MNUNUZI ENDS
	//TOKEN UPDATE STARTS
	
	$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ;");
	
	while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
	$total_kazi = $row_maombi_yaliyopo[0] - 1;
	if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi' WHERE fundi_id = '$fundi_id';")){
	
	}
	}
	
	//TOKEN UPDATE ENDS
	
get_details_request($product_mnunuzi, $notification_path, $conn, $professional_id, $sokoni_id, $fundi_id, $product_maelezo);
	
          }
	//GET FUNDI DATA ENDS
	
	}else{
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_created_failed", "message"=>"sokoni fundi creation failed..."));
echo json_encode(array( "items_product_sokoni_fundi"=>$responseImage));
mysqli_close($conn);
	}

	
	//SAVE HITAJI FUNDI ENDS
}

	}
//MAIN DATA ENDS


}else{
	//profile data failed
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_uploaded_failed", "message"=>"sokoni fundi inserted failed 4"));
echo json_encode(array( "items_product_sokoni_fundi"=>$responseImage));
mysqli_close($conn);
}


/****************************************function*****************/
  
  function get_details_request($product_mnunuzi, $notification_path, $conn, $professional_id, $sokoni_id, $fundi_id, $product_maelezo){
	  
    define('SERVER_API_KEY', 'AAAAJ-ptraI:APA91bF0la-CxyuTpAxbkwVKEL8zkiVGkUvOx9ZOm2YQ2uZSZq9-pJniZTT5omkUg52gl34tMhiK6lfvh8q5E2rqZcl1t-lnSjFr26J15JGfTKO32u1A0wHJYyxr1H-adOC_5PvNwHzT');

    $comment_notification_users = [];

	$sql_mteja_data = "SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id';";
   
      $result_mteja_data= mysqli_query($conn, $sql_mteja_data);
     
        while($row_mteja_data=mysqli_fetch_array($result_mteja_data)){
          $fundi_id = $row_mteja_data[0];
		   $mteja_profile = $row_mteja_data[8];
		  
		   $product_mnunuzi_array = json_decode($product_mnunuzi, true);
   
		   for($m = 0; $m < count($product_mnunuzi_array); $m++){
		  
		   $mnunuzi_fundi = $product_mnunuzi_array[$m]['mnunuzi_fundi'];
		   $mnunuzi_mteja = $product_mnunuzi_array[$m]['mnunuzi_mteja'];
		   
		    // MNUNUZI FUNDI STARTS
			  if ($mnunuzi_fundi == 1) {
				$sql_fundi_data = "SELECT * FROM tbl_mafundi WHERE fundi_id != '$fundi_id' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id');";
   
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
			  'title' => 'Nasokoni Fundi',
			  'body' => $product_maelezo,
			  'icon' => $mteja_profile,
			  'folder_name' => 'sokoni_fundi',
			  'action' => 'fundi_sokoni_notifications',
			  'action_id ' => $sokoni_id ,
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
			 // MNUNUZI FUNDI ENDS

			  // MNUNUZI MTEJA STARTS
			  if ($mnunuzi_mteja == 1) {
				$sql_mteja_data = "SELECT * FROM tbl_wateja ;";
   
				$result_mteja_data= mysqli_query($conn, $sql_mteja_data);
			   
				  while($row_mteja_data=mysqli_fetch_array($result_mteja_data)){
					  $mteja_id = $row_mteja_data[0];
					  $token = $row_mteja_data[10];
					 
			  //CREATING NOTIFICATION STARTS
			  $registration_ids[] = $token;
		  
			$header = [
			  'Authorization: Key=' . SERVER_API_KEY,
			  'Content-Type: Application/json'
		  ];
		  
		  $msg = [
			  'title' => 'Nasokoni Fundi',
			  'body' => $product_maelezo,
			  'icon' => $mteja_profile,
			  'folder_name' => 'sokoni_fundi',
			  'action' => 'mteja_sokoni_notifications',
			  'action_id ' => $sokoni_id ,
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
			 // MNUNUZI MTEJA ENDS
	   }
	
  }
		$responseImage = array();
	array_push($responseImage, array("code"=>"sokoni_fundi_created_successfully", "sokoni_id"=>$sokoni_id, "message"=>"sokoni fundi created successfully...",
	"response_mafundi_notifyed"=>json_encode(array("item_mafundi"=>$comment_notification_users))));
	
echo json_encode(array( "items_product_sokoni_fundi"=>$responseImage));
mysqli_close($conn);

}
?>