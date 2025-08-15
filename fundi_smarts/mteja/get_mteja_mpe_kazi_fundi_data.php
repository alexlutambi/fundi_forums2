<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id']) && isset($_POST['hitaji_fundi_id']) && isset($_POST['tatizo_maelezo']) && isset($_POST['mteja_name'])){
	$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
	$tatizo_maelezo = $_POST['tatizo_maelezo'];
	$mteja_name = $_POST['mteja_name'];
    $fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	$mteja_profile = $_POST['mteja_profile']; 
	;
              
//get mteja request data starts
if(mysqli_query($conn, " INSERT INTO tbl_hitaji_fundi_kazi_imechukuliwa(fundi_id, hitaji_fundi_id) VALUES('$fundi_id', '$hitaji_fundi_id');")){
	
get_details_request($conn, $mteja_profile, $fundi_id, $hitaji_fundi_id, $token, $mteja_name, $tatizo_maelezo);
	
	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"maombi_send_failed","message"=>"Maombi yameshindikana kutumwa"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}
//get mteja request data ends

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}


//seller data ends	

/************************************function***************************/

 function get_details_request($conn, $mteja_profile, $fundi_id, $hitaji_fundi_id, $token, $mteja_name, $tatizo_maelezo){
	  
 
	$responseMtejaData = array();
	
		$sqlRequests = " SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umepata_Fundi', 'Fundi Hajapatikana') AS kazi_status FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_id DESC;";
$resultRequests = mysqli_query($conn, $sqlRequests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($resultRequests)){
$hitaji_fundi_id = $row_requests[0];
$mteja_id = $row_requests[1];
$kifaa_aina_id = $row_requests[3];
$professional_id = $row_requests[2];
//get aina kifaa data starts
$sqlAinaKifaa = " SELECT * FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = '$kifaa_aina_id' ORDER BY kifaa_aina_id ASC;";
$resultAinaKifaa = mysqli_query($conn, $sqlAinaKifaa);

$responseAinaKifaa = array();

 
while($row_aina_kifaa=mysqli_fetch_array($resultAinaKifaa)){ 

	array_push($responseAinaKifaa, array("kifaa_aina_id"=>$row_aina_kifaa[0],"professional_id"=>$row_aina_kifaa[1],"aina_kifaa"=>$row_aina_kifaa[2],"is_active"=>$row_aina_kifaa[3]));
}
//get aina kifaa data ends
//get address data starts
$sqlAddress = " SELECT * FROM tbl_mteja_hitaji_fundi_address INNER JOIN tbl_countries ON tbl_mteja_hitaji_fundi_address.country_id = tbl_countries.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_mteja_hitaji_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_mteja_hitaji_fundi_address.wilaya_id WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_address_id ASC;";
$resultAddress = mysqli_query($conn, $sqlAddress);

$responseAddress = array();

 
while($row_address=mysqli_fetch_array($resultAddress)){ 

	array_push($responseAddress, array("hitaji_fundi_address_id"=>$row_address[0],"hitaji_fundi_id"=>$row_address[1],"country_id"=>$row_address[2],"region_id"=>$row_address[3],"wilaya_id"=>$row_address[4],"country_name"=>$row_address[6],"regions"=>$row_address[11],"wilaya"=>$row_address[17]));
}
//get address data ends

//get images data starts
$sqlImages = " SELECT * FROM tbl_mteja_hitaji_fundi_images WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_images_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("hitaji_fundi_images_id"=>$row_images[0],"hitaji_fundi_id"=>$row_images[1],"hitaji_fundi_url"=>$row_images[2],
	"hitaji_fundi_rgb"=>get_decode_color_pass_saved($row_images[3]),"hitaji_fundi_thumb_color"=>$row_images[4]));
}
//get images data ends
//get mteja data starts
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 
$mteja_id = $row_mteja[0];

	array_push($responseMteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]),"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10]));
}
//get mteja data ends	

//get omba kazi data starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id ASC;";
$result_omba_kazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($result_omba_kazi)){ 
$omba_kazi_id = $row_omba_kazi[0];

	array_push($responseOmbaKazi, array("omba_kazi_id"=>$row_omba_kazi[0],"fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"created"=>$row_omba_kazi[3]));
}
//get omba kazi data ends	
//get mafundi total starts
$sqlMafundiTotal = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id') ORDER BY fundi_id ASC;";
$result_mafundi_total = mysqli_query($conn, $sqlMafundiTotal);

//get mafundi total ends
//get kazi walio omba starts
$sqlMafundiWalioOmbaKazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id') AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id') ORDER BY fundi_id ASC;";

$result_mafundi_walio_omba_total = mysqli_query($conn, $sqlMafundiWalioOmbaKazi);

//get kazi walio omba ends
//get kazi imechukuliwa data starts
$sqlKaziImechukuliwa = " SELECT * FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY kazi_imechukuliwa_id ASC;";
$result_kazi_imechukuliwa = mysqli_query($conn, $sqlKaziImechukuliwa);

$responseKaziImechukuliwa = array();

while($row_kazi_imechukuliwa=mysqli_fetch_array($result_kazi_imechukuliwa)){ 
$omba_kazi_id = $row_kazi_imechukuliwa[0];

	array_push($responseKaziImechukuliwa, array("kazi_imechukuliwa_id"=>$row_kazi_imechukuliwa[0],"fundi_id"=>$row_kazi_imechukuliwa[1],"hitaji_fundi_id"=>$row_kazi_imechukuliwa[2],"created"=>$row_kazi_imechukuliwa[3]));
}
//get kazi imechukuliwa data ends	
$responseFundiRatingsData = array();
	
	//Ratings data starts
	$response_ratings_main = array();
	//main starts
	$sql_ratings_home = " SELECT * FROM tbl_ratings_home ORDER BY ratings_home_id DESC;";
$result_ratings_home = mysqli_query($conn, $sql_ratings_home);

$response_ratings_home = array();

while($row_ratings_home=mysqli_fetch_array($result_ratings_home)){
	array_push($response_ratings_home, array("ratings_home_id"=>$row_ratings_home[0],"ratings_name"=>$row_ratings_home[1],"is_active"=>$row_ratings_home[2],"created"=>$row_ratings_home[3]));

}
//main ends

//stars starts
	$sql_rating_start = " SELECT * FROM tbl_rating_start ORDER BY star_id DESC;";
$result_rating_start = mysqli_query($conn, $sql_rating_start);

$response_rating_start = array();

while($row_rating_start=mysqli_fetch_array($result_rating_start)){
	array_push($response_rating_start, array("star_id"=>$row_rating_start[0],"star_text"=>$row_rating_start[1],"txt_hint_input"=>$row_rating_start[2],"created"=>$row_rating_start[3]));
}
//stars ends

//seller ratings starts
	$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY rating_id DESC;";
$result_seller_ratings = mysqli_query($conn, $sql_seller_ratings);

$number_of_rating_rows = mysqli_num_rows($result_seller_ratings);
$rating_count = 0;
while($row_seller_rating=mysqli_fetch_array($result_seller_ratings)){
	$rating_count = ($row_seller_rating[3]/$number_of_rating_rows) + $rating_count;
}

$number_of_average_rating = ceil($rating_count);
//seller ratings ends

array_push($responseFundiRatingsData, array("number_of_average_rating"=>$number_of_average_rating, "response_ratings_home"=>$response_ratings_home, "response_rating_start"=>$response_rating_start));

	//Ratings data ends
	
	//fundi alie pata kazi starts
	$sql_fundi_alie_pata_kazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY fundi_id DESC;";
$result_fundi_alie_pata_kazi = mysqli_query($conn, $sql_fundi_alie_pata_kazi);

$response_result_fundi_alie_pata_kazi = array();

while($row_fundi_alie_pata_kazi=mysqli_fetch_array($result_fundi_alie_pata_kazi)){
	array_push($response_result_fundi_alie_pata_kazi, array("fundi_id"=>$row_fundi_alie_pata_kazi[0],"shop_name"=>$row_fundi_alie_pata_kazi[3],"fundi_profile"=>$row_fundi_alie_pata_kazi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi_alie_pata_kazi[9]),"fundi_email"=>$row_fundi_alie_pata_kazi[11],"fund_phone"=>$row_fundi_alie_pata_kazi[12],"fundi_thumb_color"=>$row_fundi_alie_pata_kazi[13], 'token'=>$row_fundi_alie_pata_kazi[14]));

}
//fundi alie pata kazi ends

	array_push($responseMtejaData, array("total_alio_omba_mfundi"=> mysqli_num_rows($result_mafundi_walio_omba_total), "total_mfundi"=> mysqli_num_rows($result_mafundi_total), "hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],"created"=>$row_requests[5],"kazi_status"=>$row_requests[6],
	"response_fundi_alie_pata_kazi"=>json_encode(array("item_fundi_alie_pata_kazi"=>$response_result_fundi_alie_pata_kazi)), "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)), "response_address"=>json_encode(array("item_address"=>$responseAddress)),
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),"response_images"=>json_encode(array("item_images"=>$responseImages))));
}

//get images data starts
$sqlKaziImechukuliwa = " SELECT * FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY kazi_imechukuliwa_id ASC;";
$resultKaziImechukuliwa = mysqli_query($conn, $sqlKaziImechukuliwa);

$responseKaziImechukuliwaData = array();
 
while($row_kazi_imechukuliwa=mysqli_fetch_array($resultKaziImechukuliwa)){ 

	array_push($responseKaziImechukuliwaData, array("kazi_imechukuliwa_id"=>$row_kazi_imechukuliwa[0],"fundi_id"=>$row_kazi_imechukuliwa[1],"hitaji_fundi_id"=>$row_kazi_imechukuliwa[2]));
}

//get images data ends	
		$responseImage = array();
	array_push($responseImage, array("code"=>"ombi_fundi_created_successfully", "hitaji_fundi_id"=>$hitaji_fundi_id, "message"=>"Fundi amesha pata ujumbe, Wasiliana nae..." 
	, "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwaData)), "response_mteja_kazi"=>json_encode(array("itemsMtejaData"=>$responseMtejaData))));
	
echo json_encode(array( "itemsFundiData"=>$responseImage));
mysqli_close($conn);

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