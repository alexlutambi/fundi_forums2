<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['mteja_id']) && isset($_POST['notification_id'])){
	$notification_id = $_POST['notification_id'];
    $mteja_id = $_POST['mteja_id'];
	$results_per_page = $_POST['results_per_page'];
//MTEJA DETAILS STARTS
$sql_mteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;";


$result_mteja = mysqli_query($conn, $sql_mteja);

$response_details_mteja = array();

while($row_mteja =mysqli_fetch_array($result_mteja)){
	$mteja_id = $row_mteja[0];
//get mteja address data starts
$sqlMtejaAddress = " SELECT * FROM tbl_mteja_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_mteja_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_mteja_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_mteja_address.wilaya_id WHERE mteja_id = '$mteja_id' ORDER BY address_mteja_id  ASC;";
$resultMtejaAddress = mysqli_query($conn, $sqlMtejaAddress);

$responseMtejaAddress = array();

while($row_mteja_address=mysqli_fetch_array($resultMtejaAddress)){ 
$address_mteja_id = $row_mteja_address[0];

	array_push($responseMtejaAddress, array("address_mteja_id"=>$row_mteja_address[0],"mteja_id"=>$row_mteja_address[1],"country_id"=>$row_mteja_address[2],"region_id"=>$row_mteja_address[3],
	"wilaya_id"=>$row_mteja_address[4],"country_name"=>$row_mteja_address[6], "regions"=>$row_mteja_address[11], "wilaya"=>$row_mteja_address[17]));
}
//get mteja address data ends	
		array_push($response_details_mteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],
		"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],
		"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]), "mteja_status"=>$row_mteja[7],  "mteja_phone"=>$row_mteja[8], 
		"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10], "login_status"=>$row_mteja[11], "created"=>$row_mteja[12],"response_mteja_address"=>json_encode(array("item_mteja_address"=>$responseMtejaAddress))));
		
}

//MTEJA DETAILS ENDS
	$sql = " SELECT * FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id' ORDER BY hitaji_fundi_id DESC ;";

$result = mysqli_query($conn, $sql);


$number_of_results = mysqli_num_rows($result);

//number of total pages available
$number_of_pages = ceil($number_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page = 1;
}else{
	$page = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result = ($page-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages = $number_of_pages - $page;

	$responseMtejaRequestData = array();
	
		$sqlRequests = " SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umepata_Fundi', 'Fundi Hajapatikana') AS kazi_status FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id' ORDER BY hitaji_fundi_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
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
$sqlMafundiWalioOmbaKazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id') AND 
fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id') ORDER BY fundi_id ASC;";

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
//SHOP RATING DETAILS STARTS
$tamarind_shop_ratings = [];
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id')) ORDER BY fundi_id DESC;";		
	
$result_rating_count = mysqli_query($conn, $sql_rating_count);

while($row_rating_count_data=mysqli_fetch_array($result_rating_count)){

  $total_rating = $row_rating_count_data['total_rating'];
  $total_user_rated = $row_rating_count_data['total_user_rated'];
//remainder stars

$full_star = $total_rating / $total_user_rated;

  $tamarind_shop_rating = [
    
    'total_user_rated' => $row_rating_count_data['total_user_rated'],
    'full_star' => ceil($full_star),
    'total_rating' => $row_rating_count_data['total_rating']
  ];
  $tamarind_shop_ratings[] = $tamarind_shop_rating;
}
//SHOP RATING DETAILS ENDS
array_push($responseFundiRatingsData, array("number_of_average_rating"=>$number_of_average_rating, "response_shop_ratings"=>json_encode(array("item_shop_ratings"=>$tamarind_shop_ratings)), "response_ratings_home"=>$response_ratings_home, "response_rating_start"=>$response_rating_start));

	//Ratings data ends
	
	//fundi alie pata kazi starts
	$sql_fundi_alie_pata_kazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY fundi_id DESC;";
$result_fundi_alie_pata_kazi = mysqli_query($conn, $sql_fundi_alie_pata_kazi);

$response_result_fundi_alie_pata_kazi = array();

while($row_fundi_alie_pata_kazi=mysqli_fetch_array($result_fundi_alie_pata_kazi)){
	$fundi_id_logo = $row_fundi_alie_pata_kazi[0];
	
	//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_logo' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	array_push($response_result_fundi_alie_pata_kazi, array("fundi_id_logo"=>$fundi_id_logo, "fundi_id"=>$row_fundi_alie_pata_kazi[0],"shop_name"=>$row_fundi_alie_pata_kazi[3],"fundi_profile"=>$row_fundi_alie_pata_kazi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi_alie_pata_kazi[9]),"fundi_email"=>$row_fundi_alie_pata_kazi[11],"fund_phone"=>$row_fundi_alie_pata_kazi[12],"fundi_thumb_color"=>$row_fundi_alie_pata_kazi[13], 'token'=>$row_fundi_alie_pata_kazi[14], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo))));

}
//fundi alie pata kazi ends

	array_push($responseMtejaRequestData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "total_alio_omba_mfundi"=> mysqli_num_rows($result_mafundi_walio_omba_total), "total_mfundi"=> mysqli_num_rows($result_mafundi_total), "hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],"created"=>$row_requests[5],"kazi_status"=>$row_requests[6],
	"response_fundi_alie_pata_kazi"=>json_encode(array("item_fundi_alie_pata_kazi"=>$response_result_fundi_alie_pata_kazi)), 
	"response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)), "response_address"=>json_encode(array("item_address"=>$responseAddress)),
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),"response_images"=>json_encode(array("item_images"=>$responseImages))));
}
//get mteja request data ends

//get total new sokoni starts
$sql_new_sokoni = " SELECT * FROM tbl_sokoni_fundi WHERE professional_id IN(SELECT professional_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id') AND 
sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_seen_mteja WHERE mteja_id = '$mteja_id') AND sokoni_id IN(SELECT sokoni_id  FROM tbl_sokoni_mnunuzi WHERE mnunuzi_mteja = 1) ORDER BY sokoni_id ASC;";
$result_new_sokoni = mysqli_query($conn, $sql_new_sokoni);

//get total new sokoni ends
//get total new sokoni replay starts
$sql_new_sokoni_replay = " SELECT * FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id') AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_delete_replay_hitaji_fundi WHERE mteja_id = '$mteja_id') AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_replay_id ASC;";
$result_new_sokoni_replay = mysqli_query($conn, $sql_new_sokoni_replay);

//get total new sokoni replay ends

$responseMtejaData = array();
		array_push($responseMtejaData, array("total_new_replay_sokoni"=>mysqli_num_rows($result_new_sokoni_replay),"total_new_sokoni"=>mysqli_num_rows($result_new_sokoni), "response_mteja_details_data"=>json_encode(array("item_mteja_details"=>$response_details_mteja)),
		"response_mteja_request_data"=>json_encode(array("itemsMtejaData"=>$responseMtejaRequestData))));

	echo json_encode(array("itemsMtejaData"=>$responseMtejaData));
	
}else{
	$responseMtejaData = array();
		array_push($responseMtejaData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsMtejaData"=>$responseMtejaData));

}


//seller data ends	

/************************************function***************************/
  function get_decode_color_pass_saved($color_code){
  $tamarind_colors = array();

  $color_object = json_decode($color_code, true);
 
  array_push($tamarind_colors , array('red' => $color_object['red'],
    'green' => $color_object['green'],
    'blue' => $color_object['blue']));

  return json_encode($tamarind_colors);
}
?>