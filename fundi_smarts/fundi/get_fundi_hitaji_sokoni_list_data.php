<?php
sleep(2);

include_once("../database/connection.php");
$token = $_POST['token'];
$fundi_id = $_POST['fundi_id'];
$results_per_page = $_POST['results_per_page'];
	
//FUNDI MY HITAJI SOKONI STARTS

$sql_hitaji_sokoni_my_fundi = " SELECT *, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE fundi_id = '$fundi_id' AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS you_offered, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE is_user_seen = 0 
AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_new_offer, (SELECT COUNT(*) 
FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_offer, 
(SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_mteja_uza_kwa_fundi.kifaa_aina_id) AS aina_kifaa, 
 (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_fundi_seen 
 FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND sokoni_uza_kwa_fundi_id NOT IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_uza_kwa_fundi_delete_fundi WHERE fundi_id = '$fundi_id') ORDER BY sokoni_uza_kwa_fundi_id DESC;";

$result_hitaji_sokoni_my_fundi = mysqli_query($conn, $sql_hitaji_sokoni_my_fundi);


$number_of_results_hitaji_sokoni_my_fundi = mysqli_num_rows($result_hitaji_sokoni_my_fundi);

//number of total pages available
$number_of_pages_hitaji_sokoni_my_fundi = ceil($number_of_results_hitaji_sokoni_my_fundi/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_hitaji_sokoni_my_fundi = 1;
}else{
	$page_hitaji_sokoni_my_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_hitaji_sokoni_my_fundi = ($page_hitaji_sokoni_my_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_hitaji_sokoni_my_fundi = $number_of_pages_hitaji_sokoni_my_fundi - $page_hitaji_sokoni_my_fundi;

	$responseMyFundiHitajaSokoniData = array();

$sqlMyFundiHitajaSokoni = " SELECT *, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE fundi_id = '$fundi_id' AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS you_offered, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE is_user_seen = 0 
AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_new_offer, (SELECT COUNT(*) 
FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_offer, 
(SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_mteja_uza_kwa_fundi.kifaa_aina_id) AS aina_kifaa, 
 (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_fundi_seen , (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE fundi_id = '$fundi_id' AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS is_fundi_seen 
 FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND sokoni_uza_kwa_fundi_id NOT IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_uza_kwa_fundi_delete_fundi WHERE fundi_id = '$fundi_id') ORDER BY sokoni_uza_kwa_fundi_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_my_fundi.','.$results_per_page.";";

$resultMyFundiHitajaSokoniData = mysqli_query($conn, $sqlMyFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultMyFundiHitajaSokoniData)){
$sokoni_uza_kwa_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$mteja_id_list = $row_fundi_hitaja_sokoni_mafundi[1];

if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' AND fundi_id = '$fundi_id' ORDER BY sokoni_uza_kwa_fundi_seen_id DESC;")) == 0){
	
	  	if(mysqli_query($conn, "INSERT INTO tbl_sokoni_uza_kwa_fundi_seen_fundi(sokoni_uza_kwa_fundi_id, fundi_id) 
VALUES ('$sokoni_uza_kwa_fundi_id', '$fundi_id')")){
		
	}
}
$responseMtejaData = array();

		$sqlMafundi = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id_list' ORDER BY mteja_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$mteja_id_address = $row_mafundi[0];

	array_push($responseMtejaData, array("mteja_id"=>$row_mafundi[0],"mteja_full_name"=>$row_mafundi[1], "user_email"=>$row_mafundi[2],
	"mteja_profile"=>$row_mafundi[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mafundi[6]),"mteja_phone"=>$row_mafundi[8],
	"mteja_thumb_color"=>$row_mafundi[9], 'token'=>$row_mafundi[10]));
}
//get fundi data ends

//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_product_sokoni_uza_kwa_fundi_images WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' ORDER BY sokoni_uza_kwa_fundi_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_uza_kwa_fundi_image_id"=>$row_fundi_hitaji_images[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_mteja_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_sokoni_uza_kwa_fundi_mteja_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_sokoni_uza_kwa_fundi_mteja_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_sokoni_uza_kwa_fundi_mteja_address.wilaya_id WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' ORDER BY sokoni_uza_kwa_fundi_address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("sokoni_uza_kwa_fundi_address_id"=>$row_fundi_address[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	

	array_push($responseMyFundiHitajaSokoniData, array("remained_pages"=>$remained_pages_hitaji_sokoni_my_fundi,"number_of_pages"=>$number_of_pages_hitaji_sokoni_my_fundi, "code"=>"data_available", "message"=>"data available", "sokoni_uza_kwa_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"mteja_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[4],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[5], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[6],  'is_active'=>$row_fundi_hitaja_sokoni_mafundi[7], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[8],"created"=>$row_fundi_hitaja_sokoni_mafundi[9], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
    "you_offered"=>$row_fundi_hitaja_sokoni_mafundi['you_offered'], "total_offer"=>$row_fundi_hitaja_sokoni_mafundi['total_offer'], "total_new_offer"=>$row_fundi_hitaja_sokoni_mafundi['total_new_offer'], 
	"total_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_seen'], "is_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['is_fundi_seen'], 
	"response_user_address"=>json_encode(array("item_user_address"=>$responseFundiAddress)),"response_mteja_data"=>json_encode(array("item_mteja_data"=>$responseMtejaData)), "response_mteja_uza_kwa_fundi_image"=>json_encode(array("item_mteja_uza_kwa_fundi_image"=>$responseFundiHitajiImage))));
}
//FUNDI MY HITAJI SOKONI ENDS


//FUNDI  HITAJI SOKONI STARTS

$sql_hitaji_sokoni_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_sokoni_hitaji_fundi.professional_id)
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = '$fundi_id') ORDER BY sokoni_hitaji_fundi_id DESC;";

$result_hitaji_sokoni_fundi = mysqli_query($conn, $sql_hitaji_sokoni_fundi);


$number_of_results_hitaji_sokoni_fundi = mysqli_num_rows($result_hitaji_sokoni_fundi);

//number of total pages available
$number_of_pages_hitaji_sokoni_fundi = ceil($number_of_results_hitaji_sokoni_fundi/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_hitaji_sokoni_fundi = 1;
}else{
	$page_hitaji_sokoni_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_hitaji_sokoni_fundi = ($page_hitaji_sokoni_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_hitaji_sokoni_fundi = $number_of_pages_hitaji_sokoni_fundi - $page_hitaji_sokoni_fundi;

	$responseFundiHitajaSokoniData = array();

	$sqlFundiHitajaSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_sokoni_hitaji_fundi.professional_id)
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = '$fundi_id') ORDER BY sokoni_hitaji_fundi_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_fundi.','.$results_per_page.";";

$resultFundiHitajaSokoniData = mysqli_query($conn, $sqlFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultFundiHitajaSokoniData)){
$sokoni_hitaji_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$fundi_id_list = $row_fundi_hitaja_sokoni_mafundi[1];


$responseFundiData = array();

		$sqlMafundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id_list' ORDER BY fundi_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$fundi_id_address = $row_mafundi[0];


//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$fundi_id_address' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_address' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends


	array_push($responseFundiData, array("fundi_id"=>$row_mafundi[0],"shop_name"=>$row_mafundi[3],
	"fundi_profile"=>$row_mafundi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[9]),"fundi_email"=>$row_mafundi[11],"fund_phone"=>$row_mafundi[12],
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
//get fundi data ends

//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_sokoni_fundi_product_hitaji_images WHERE sokoni_hitaji_fundi_id = '$sokoni_hitaji_fundi_id' ORDER BY sokoni_hitaji_fundi_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_hitaji_fundi_image_id"=>$row_fundi_hitaji_images[0],"sokoni_hitaji_fundi_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
	array_push($responseFundiHitajaSokoniData, array("remained_pages"=>$remained_pages_hitaji_sokoni_fundi,"number_of_pages"=>$number_of_pages_hitaji_sokoni_fundi, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[4],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[5], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[6], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[7],"created"=>$row_fundi_hitaja_sokoni_mafundi[8], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
	"total_fundi_new_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_new_replay'], "total_mteja_new_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_new_replay'], "total_fundi_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_replay'], "total_mteja_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_replay'], "total_mteja_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_seen'], "total_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_seen'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_fundi_hitaji_image"=>json_encode(array("item_fundi_hitaji_image"=>$responseFundiHitajiImage))));
}
//FUNDI HITAJI SOKONI ENDS

echo json_encode(array("itemsFundiHitajaSokoniData"=>$responseFundiHitajaSokoniData, "itemsFundiMyHitajaSokoniData"=>$responseMyFundiHitajaSokoniData));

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