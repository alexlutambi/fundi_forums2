<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['hitaji_fundi_id']) && isset($_POST['shop_name']) && isset($_POST['fundi_profile'])){
	$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
	$shop_name = $_POST['shop_name'];
	$fundi_profile = $_POST['fundi_profile'];
    $fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	$ombi_maelezo = $_POST['ombi_maelezo']; 
	$fundi_budget_id = $_POST['fundi_budget_id']; 

	
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' AND total_kazi > 0 ORDER BY fundi_kazi_jumla_id DESC;")) > 0){
	//get mteja request data starts
if(mysqli_query($conn, " INSERT INTO tbl_fundi_omba_kazi(fundi_id, hitaji_fundi_id, ombi_maelezo) VALUES('$fundi_id', '$hitaji_fundi_id', '$ombi_maelezo');")){
    
$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ;");

while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
$total_kazi = $row_maombi_yaliyopo[0] - 1;
if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi' WHERE fundi_id = '$fundi_id';")){
	
	//get saved omba kazi starts

$result_ombi = mysqli_query($conn, " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id DESC ;");

while($row_omba_kazi=mysqli_fetch_array($result_ombi)){ 
$omba_kazi_id = $row_omba_kazi[0];

//budget starts
if(mysqli_query($conn, " INSERT INTO tbl_fundi_omba_kazi_budget(omba_kazi_id, fundi_budget_id) VALUES('$omba_kazi_id', '$fundi_budget_id');")){
		
		}
//budget ends

		$responseImage = array();
	array_push($responseImage, array("code"=>"ombi_fundi_created_successfully", "hitaji_fundi_id"=>$hitaji_fundi_id, "omba_kazi_id"=>$omba_kazi_id, "message"=>"ombi fundi created successfully"));
echo json_encode(array( "itemsFundiData"=>$responseImage));

}
	//get saved omba kazi ends

}else{
	$responseFundiData = array();
			array_push($responseFundiData, array("code"=>"kazi_punguza_update_failed","message"=>"Maombi yamesha tumwa"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}
}

	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"maombi_send_failed","message"=>"Maombi yameshindikana kutumwa"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}	
	}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"kazi_maombi_isha","message"=>"Maombi yameisha, Lipia ili uweze kuendelea kutuma maombi"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));	
	}

//get mteja request data ends

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}


//seller data ends	

/****************************************function*****************/
  function make_avatar($omba_kazi_id , $hitaji_fundi_id, $z, $red, $green, $blue, $character){
    $name_path = "FKKZC_".time().$hitaji_fundi_id.$z.$omba_kazi_id.".png";
  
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
 function get_details_request($conn, $omba_kazi_id, $fundi_profile, $fundi_id, $hitaji_fundi_id, $token, $shop_name, $ombi_maelezo){
	  
    define('SERVER_API_KEY', 'AAAAJ-ptraI:APA91bF0la-CxyuTpAxbkwVKEL8zkiVGkUvOx9ZOm2YQ2uZSZq9-pJniZTT5omkUg52gl34tMhiK6lfvh8q5E2rqZcl1t-lnSjFr26J15JGfTKO32u1A0wHJYyxr1H-adOC_5PvNwHzT');

    $comment_notification_users = [];

    //CREATING NOTIFICATION STARTS
    $registration_ids[] = $token;

  $header = [
    'Authorization: Key=' . SERVER_API_KEY,
    'Content-Type: Application/json'
];

$msg = [
    'title' => $shop_name,
    'body' => $ombi_maelezo,
    'icon' => $fundi_profile,
    'action' => 'fundi_omba_kazi',
	'folder_name' => 'fundi_profile',
	'action_id ' => $hitaji_fundi_id ,
	'url_code ' => 'mteja' ,
	'qulity' => 40,
	'width' => 100,
	'height' => 100,
	'qulity_icon' => 40,
	'width_icon' => 100,
	'height_icon' => 100,
    'image' => $fundi_profile,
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
//get omba kazi data starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id ASC;";
$result_omba_kazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($result_omba_kazi)){ 
$omba_kazi_id = $row_omba_kazi[0];

	array_push($responseOmbaKazi, array("omba_kazi_id"=>$row_omba_kazi[0],"fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"created"=>$row_omba_kazi[3]));
}
//get omba kazi data ends	
//get kazi imechukuliwa data starts
$sqlKaziImechukuliwa = " SELECT * FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY kazi_imechukuliwa_id ASC;";
$result_kazi_imechukuliwa = mysqli_query($conn, $sqlKaziImechukuliwa);

$responseKaziImechukuliwa = array();

while($row_kazi_imechukuliwa=mysqli_fetch_array($result_kazi_imechukuliwa)){ 
$omba_kazi_id = $row_kazi_imechukuliwa[0];

	array_push($responseKaziImechukuliwa, array("kazi_imechukuliwa_id"=>$row_omba_kazi[0],"fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"created"=>$row_omba_kazi[3]));
}
//get kazi imechukuliwa data ends
//get fundi kazi jumla data starts
$sqlFundiKaziJumla = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ORDER BY fundi_kazi_jumla_id ASC;";
$resultFundiKaziJumla = mysqli_query($conn, $sqlFundiKaziJumla);

$responseFundiKaziJumla = array();

 
while($row_fundi_kazi_jumla=mysqli_fetch_array($resultFundiKaziJumla)){ 

	array_push($responseFundiKaziJumla, array("fundi_kazi_jumla_id"=>$row_fundi_kazi_jumla[0],"fundi_id"=>$row_fundi_kazi_jumla[1],"total_kazi"=>$row_fundi_kazi_jumla[2]));
}
//get fundi kazi jumla data ends
$responseFundiData = array();
	
		$sqlRequests = " SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = '$hitaji_fundi_id') > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY hitaji_fundi_id DESC;";
$resultRequests = mysqli_query($conn, $sqlRequests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($resultRequests)){

	array_push($responseFundiData, array("hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],"created"=>$row_requests[5],"kazi_status"=>$row_requests[6]));
}
		$responseImage = array();
	array_push($responseImage, array("code"=>"ombi_fundi_created_successfully", "omba_kazi_id"=>$omba_kazi_id, "hitaji_fundi_id"=>$hitaji_fundi_id, "message"=>"Ombi lako limetumwa, Mteja atakujibu...", 
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),
	"response_mteja_request"=>json_encode(array("item_mteja_request"=>$responseFundiData)), "response_mafundi_notifyed"=>json_encode(array("item_mafundi"=>$comment_notification_users)), "response_kazi_jumla"=>json_encode(array("item_kazi_jumla"=>$responseFundiKaziJumla))));
	
echo json_encode(array( "itemsFundiData"=>$responseImage));


}
  function get_decode_color_pass_saved($color_code){
  $tamarind_colors = array();

  $color_object = json_decode($color_code, true);
 
  array_push($tamarind_colors , array('red' => $color_object['red'],
    'green' => $color_object['green'],
    'blue' => $color_object['blue']));

  return json_encode($tamarind_colors);
}
?>