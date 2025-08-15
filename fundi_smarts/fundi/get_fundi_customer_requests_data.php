<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id']) && isset($_POST['notification_id'])){
	$notification_id = $_POST['notification_id'];
    $fundi_id = $_POST['fundi_id'];
	$results_per_page = $_POST['results_per_page'];
//FUNDI NAVIGATION STARTS
$sql_fundi_account_top_nav = " SELECT *, IF(account_top_nav_code = 1, 'spare', IF(account_top_nav_code = 2, 'Material', 'Other')) AS 
nav_title, IF(account_top_nav_code = 1, (SELECT COUNT(*) FROM tbl_fundi_professional_nav WHERE professional_id 
IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id')) , 0) AS 
display_check FROM tbl_fundi_account_top_nav WHERE is_active = 1 HAVING display_check > 0 ORDER BY account_top_nav_id DESC;";

$result_fundi_account_top_nav = mysqli_query($conn, $sql_fundi_account_top_nav);

$response_fundi_account_top_nav = array();

while($row_fundi_account_top_nav =mysqli_fetch_array($result_fundi_account_top_nav)){

		array_push($response_fundi_account_top_nav, array("account_top_nav_id"=>$row_fundi_account_top_nav[0],"account_top_nav_code"=>$row_fundi_account_top_nav[1],
		"is_active"=>$row_fundi_account_top_nav[2],"created"=>$row_fundi_account_top_nav[3], "nav_title"=>$row_fundi_account_top_nav[4], "display_check"=>$row_fundi_account_top_nav[5]));
		
}

//FUNDI NAVIGATION ENDS
//FUNDI DETAILS STARTS
$sql_fundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;";


$result_fundi = mysqli_query($conn, $sql_fundi);

$response_details_fundi = array();


while($row_fundi =mysqli_fetch_array($result_fundi)){
	$fundi_id = $row_fundi[0];
//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$fundi_id' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get fundi professional data starts
$sqlFundiProfessional = " SELECT * FROM tbl_fundi_registered_professional INNER JOIN tbl_fundi_professional ON tbl_fundi_professional.professional_id = tbl_fundi_registered_professional.professional_id WHERE fundi_id = '$fundi_id' ORDER BY fundi_reg_pro_id ASC;";
$resultFundiProfessional = mysqli_query($conn, $sqlFundiProfessional);

$responseFundiProfessional = array();

while($row_fundi_professional=mysqli_fetch_array($resultFundiProfessional)){ 
$address_id = $row_fundi_professional[0];

	array_push($responseFundiProfessional, array("fundi_reg_pro_id"=>$row_fundi_professional[0],"fundi_id"=>$row_fundi_professional[1],"professional_id"=>$row_fundi_professional[2], "professional"=>$row_fundi_professional[5]));
}
//get fundi professional data ends	
	//get fundi kazi jumla data starts
$sqlFundiTotalKazis = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ORDER BY fundi_kazi_jumla_id ASC;";
$resultFundiTotalKazis = mysqli_query($conn, $sqlFundiTotalKazis);

$responseFundiTotalKazis = array();

while($row_fundi_kazi_jumla=mysqli_fetch_array($resultFundiTotalKazis)){ 
$fundi_kazi_jumla_id = $row_fundi_kazi_jumla[0];

	array_push($responseFundiTotalKazis, array("fundi_kazi_jumla_id"=>$row_fundi_kazi_jumla[0],"fundi_id"=>$row_fundi_kazi_jumla[1],
		"total_kazi"=>$row_fundi_kazi_jumla[2]));
}
//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends
//get fundi kazi jumla data ends
		array_push($response_details_fundi, array("fundi_id"=>$row_fundi[0],"fundi_full_name"=>$row_fundi[1],
		"fundi_last_name"=>$row_fundi[2],"shop_name"=>$row_fundi[3], "username"=>$row_fundi[4], "fundi_profile"=>$row_fundi[8], 
		"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[9]), "fundi_status"=>$row_fundi[10],  "fundi_email"=>$row_fundi[11], 
		"fund_phone"=>$row_fundi[12], "fundi_thumb_color"=>$row_fundi[13], "token"=>$row_fundi[14], "login_status"=>$row_fundi[15], "fundi_mahali_kazi"=>$row_fundi[16], "created"=>$row_fundi[17],
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "responseFundiTotalKazis"=>json_encode(array("item_fundi_total_kazi"=>$responseFundiTotalKazis)), "responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
		"response_fundi_professional"=>json_encode(array("item_fundi_professional"=>$responseFundiProfessional))));
		
}

//FUNDI DETAILS ENDS

	$sql = "SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status, IF( hitaji_fundi_id = '$notification_id', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id')) + 1), hitaji_fundi_id) AS hot_request_order FROM tbl_mteja_hitaji_fundi 
	WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY hot_request_order DESC;";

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

	$responseRequestFundiData = array();
	
		$sqlRequests = "SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status, IF( hitaji_fundi_id = '$notification_id', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id')) + 1), hitaji_fundi_id) AS hot_request_order FROM tbl_mteja_hitaji_fundi 
	WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY hot_request_order DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";

$resultRequests = mysqli_query($conn, $sqlRequests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($resultRequests)){
$hitaji_fundi_id = $row_requests[0];
$mteja_id = $row_requests[1];
$kifaa_aina_id = $row_requests[3];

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
//get fundi kazi jumla data starts
$sqlFundiKaziJumla = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ORDER BY fundi_kazi_jumla_id ASC;";
$resultFundiKaziJumla = mysqli_query($conn, $sqlFundiKaziJumla);

$responseFundiKaziJumla = array();

 
while($row_fundi_kazi_jumla=mysqli_fetch_array($resultFundiKaziJumla)){ 

	array_push($responseFundiKaziJumla, array("fundi_kazi_jumla_id"=>$row_fundi_kazi_jumla[0],"fundi_id"=>$row_fundi_kazi_jumla[1],"total_kazi"=>$row_fundi_kazi_jumla[2]));
}
//get fundi kazi jumla data ends
//get images data starts
$sqlImages = " SELECT * FROM tbl_mteja_hitaji_fundi_images WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_images_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("hitaji_fundi_images_id"=>$row_images[0],"hitaji_fundi_id"=>$row_images[1],"hitaji_fundi_url"=>$row_images[2],"hitaji_fundi_rgb"=>get_decode_color_pass_saved($row_images[3]),"hitaji_fundi_thumb_color"=>$row_images[4]));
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
//get fundi data starts
$sqlFundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id ASC;";
$resultFundi = mysqli_query($conn, $sqlFundi);

$responseFundi = array();

while($row_fundi=mysqli_fetch_array($resultFundi)){ 
$mteja_id = $row_fundi[0];

	array_push($responseFundi, array("fundi_id"=>$row_fundi[0],"shop_name"=>$row_fundi[3],"fundi_profile"=>$row_fundi[8]));
}
//get fundi data ends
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
$sqlKaziImechukuliwa = " SELECT * FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY kazi_imechukuliwa_id ASC;";
$result_kazi_imechukuliwa = mysqli_query($conn, $sqlKaziImechukuliwa);

$responseKaziImechukuliwa = array();

while($row_kazi_imechukuliwa=mysqli_fetch_array($result_kazi_imechukuliwa)){ 
$omba_kazi_id = $row_kazi_imechukuliwa[0];

	array_push($responseKaziImechukuliwa, array("kazi_imechukuliwa_id"=>$row_kazi_imechukuliwa[0],"fundi_id"=>$row_kazi_imechukuliwa[1],"hitaji_fundi_id"=>$row_kazi_imechukuliwa[2],"created"=>$row_kazi_imechukuliwa[3]));
}
//get kazi imechukuliwa data ends	
	array_push($responseRequestFundiData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "fundi_id"=>$fundi_id, "hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],"created"=>$row_requests[5],"kazi_status"=>$row_requests[6],
	"response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)), "response_address"=>json_encode(array("item_address"=>$responseAddress)),
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_fundi"=>json_encode(array("item_fundi"=>$responseFundi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),"response_images"=>json_encode(array("item_images"=>$responseImages)), 
	"response_kazi_jumla"=>json_encode(array("item_kazi_jumla"=>$responseFundiKaziJumla))));
}
//get mteja request data ends
//get total new spare request starts
$sql_request_new_spare = " SELECT * FROM tbl_fundi_hitaji_spare WHERE fundi_id != '$fundi_id' AND professional_id IN(SELECT professional_id FROM 
tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM 
tbl_fundi_hitaji_spare_delete WHERE fundi_id = '$fundi_id') AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM 
tbl_fundi_hitaji_spare_delete WHERE fundi_id = tbl_fundi_hitaji_spare.fundi_id) AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM 
tbl_fundi_hitaji_spare_seen WHERE fundi_id = '$fundi_id') ORDER BY hitaji_spare_id ASC;";
$result_request_new_spare = mysqli_query($conn, $sql_request_new_spare);

//get total spare request ends
//get total new spare replay starts
$sql_replay_new_spare = " SELECT * FROM tbl_fundi_hitaji_spare_replay WHERE fundi_id != '$fundi_id' AND hitaji_spare_id IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare WHERE fundi_id = '$fundi_id') AND is_seen = 0 AND 
hitaji_spare_replay_id NOT IN(SELECT hitaji_spare_replay_id FROM tbl_fundi_hitaji_spare_replay_delete WHERE fundi_id = '$fundi_id') ORDER BY hitaji_spare_replay_id ASC;";
$result_replay_new_spare = mysqli_query($conn, $sql_replay_new_spare);

//get total spare replay ends
//get total new sokoni starts
$sql_new_sokoni = " SELECT * FROM tbl_sokoni_fundi WHERE fundi_id != '$fundi_id' AND fundi_id NOT IN(SELECT fundi_id FROM tbl_sokoni_deleted_fundi WHERE fundi_id = '$fundi_id') 
AND fundi_id NOT IN(SELECT fundi_id FROM tbl_sokoni_deleted_fundi WHERE fundi_id != tbl_sokoni_fundi.fundi_id) AND 
sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE fundi_id = '$fundi_id' AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_seen_fundi WHERE fundi_id = '$fundi_id') AND 
professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY sokoni_id ASC;";
$result_new_sokoni = mysqli_query($conn, $sql_new_sokoni);

//get total new sokoni ends
//get total new sokoni hitaji starts
$sql_new_sokoni_hitaji = " SELECT * FROM tbl_sokoni_hitaji_mteja WHERE  sokoni_hitaji_id 
NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_delete_mteja) AND sokoni_hitaji_id NOT 
IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_deleted_fundi WHERE fundi_id = '$fundi_id') AND sokoni_hitaji_id NOT 
IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_seen_hitaji_fundi WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY sokoni_hitaji_id ASC;";
$result_new_sokoni_hitaji = mysqli_query($conn, $sql_new_sokoni_hitaji);

//get total new sokoni hitaji ends

$responseMtejaData = array();
		array_push($responseMtejaData, array("total_new_hitaji_sokoni"=>mysqli_num_rows($result_new_sokoni_hitaji),"total_new_sokoni"=>mysqli_num_rows($result_new_sokoni), "total_replay_new_spare"=>mysqli_num_rows($result_replay_new_spare ), "total_new_spare"=>mysqli_num_rows($result_request_new_spare), "response_fundi_account_top_nav"=>json_encode(array("item_fundi_account_top_nav"=>$response_fundi_account_top_nav)),
		"response_fundi_details_data"=>json_encode(array("item_fundi_details"=>$response_details_fundi)),
		"response_fundi_request_data"=>json_encode(array("itemsFundiData"=>$responseRequestFundiData))));

	echo json_encode(array("itemsFundiData"=>$responseMtejaData));
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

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