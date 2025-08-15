<?php
sleep(2);

include_once("../database/connection.php");

$sokoni_hitaji_fundi_id = $_POST['sokoni_hitaji_fundi_id'];
$fundi_id = $_POST['fundi_id'];

$results_per_page = $_POST['results_per_page'];
	
//FUNDI MY HITAJI SOKONI STARTS

$sql_hitaji_sokoni_my_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_hitaji_mteja_replay_to_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE 
sokoni_hitaji_fundi_id = '$sokoni_hitaji_fundi_id' AND sokoni_hitaji_fundi_mteja_replay_id NOT IN(SELECT sokoni_hitaji_fundi_mteja_replay_id FROM 
tbl_sokoni_hitaji_mteja_replay_to_fundi_fundi_delete WHERE fundi_id = '$fundi_id') ORDER BY sokoni_hitaji_fundi_mteja_replay_id DESC;";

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

	$responseFundiHitajaSokoniData = array();

$sqlMyFundiHitajaSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_hitaji_mteja_replay_to_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE 
sokoni_hitaji_fundi_id = '$sokoni_hitaji_fundi_id' AND sokoni_hitaji_fundi_mteja_replay_id NOT IN(SELECT sokoni_hitaji_fundi_mteja_replay_id FROM 
tbl_sokoni_hitaji_mteja_replay_to_fundi_fundi_delete WHERE fundi_id = '$fundi_id') ORDER BY sokoni_hitaji_fundi_mteja_replay_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_my_fundi.','.$results_per_page.";";

$resultMyFundiHitajaSokoniData = mysqli_query($conn, $sqlMyFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultMyFundiHitajaSokoniData)){
$sokoni_hitaji_fundi_mteja_replay_id = $row_fundi_hitaja_sokoni_mafundi[0];
$mteja_id_list = $row_fundi_hitaja_sokoni_mafundi[2];

$sqlMafundi = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id_list' ORDER BY mteja_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);
$responseMtejaData = array();
//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$mteja_id_address = $row_mafundi[0];

	array_push($responseMtejaData, array("mteja_id"=>$row_mafundi[0],"mteja_full_name"=>$row_mafundi[1], "user_email"=>$row_mafundi[2],
	"mteja_profile"=>$row_mafundi[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mafundi[6]),"mteja_phone"=>$row_mafundi[8],
	"mteja_thumb_color"=>$row_mafundi[9], 'token'=>$row_mafundi[10]));
}
//get fundi data ends

//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_sokoni_fundi_hitaji_mteja_replay_to_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_sokoni_fundi_hitaji_mteja_replay_to_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_sokoni_fundi_hitaji_mteja_replay_to_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_sokoni_fundi_hitaji_mteja_replay_to_address.wilaya_id WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ORDER BY sokoni_fund_hitaji_mteja_replay_address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("sokoni_uza_kwa_fundi_address_id"=>$row_fundi_address[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_product_sokoni_hitaji_fundi_replay_mteja_images WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ORDER BY sokoni_hitaji_fundi_mteja_replay_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_mteja_replay_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_hitaji_fundi_mteja_replay_image_id"=>$row_fundi_hitaji_images[0],"sokoni_hitaji_fundi_mteja_replay_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
	array_push($responseFundiHitajaSokoniData, array("remained_pages"=>$remained_pages_hitaji_sokoni_my_fundi,"number_of_pages"=>$number_of_pages_hitaji_sokoni_my_fundi, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_fundi_mteja_replay_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"sokoni_hitaji_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"mteja_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[4],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[5],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[6], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[7], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[8],"is_seen"=>$row_fundi_hitaja_sokoni_mafundi[9], "created"=>$row_fundi_hitaja_sokoni_mafundi[10], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
	"response_mteja_address_data"=>json_encode(array("item_mteja_address_data"=>$responseFundiAddress)), "response_mteja_data"=>json_encode(array("item_mteja_data"=>$responseMtejaData)), "response_fundi_hitaji_image"=>json_encode(array("item_fundi_hitaji_image"=>$responseFundiHitajiImage))));
}
//FUNDI MY HITAJI SOKONI ENDS



echo json_encode(array("itemsFundiHitajaReplaySokoniData"=>$responseFundiHitajaSokoniData));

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