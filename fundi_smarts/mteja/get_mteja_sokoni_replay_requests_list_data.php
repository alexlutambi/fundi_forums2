<?php
sleep(2);

include_once("../database/connection.php");
$sokoni_hitaji_id = $_POST['sokoni_hitaji_id'];
$mteja_id = $_POST['mteja_id'];

	$results_per_page = $_POST['results_per_page'];
	

//get sokoni data starts
$sql = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' 
AND is_active = 1 ORDER BY sokoni_hitaji_replay_id DESC;";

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

$sqlSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' 
AND is_active = 1 ORDER BY sokoni_hitaji_replay_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultSokoni = mysqli_query($conn, $sqlSokoni);

$responseSokoni = array();

while($row_sokoni=mysqli_fetch_array($resultSokoni)){ 
$sokoni_hitaji_replay_id = $row_sokoni[0];
$fundi_id = $row_sokoni[1];
if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE sokoni_hitaji_replay_id = '$sokoni_hitaji_replay_id' ORDER BY sokoni_seen_hitaji_replay_id ASC;")) == 0){
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_replay_seen_hitaji_fundi(sokoni_hitaji_replay_id, mteja_id) VALUES('$sokoni_hitaji_replay_id', '$mteja_id')")){
	
	}
}
//get images data starts
$sqlImages = " SELECT * FROM tbl_product_sokoni_hitaji_replay_fundi_images WHERE sokoni_hitaji_replay_id = '$sokoni_hitaji_replay_id' ORDER BY sokoni_hitaji_replay_image_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("sokoni_hitaji_replay_image_id"=>$row_images[0],"sokoni_hitaji_replay_id"=>$row_images[1],"sokoni_fundi_url"=>$row_images[2],"sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_images[3]),"sokoni_fundi_thumb_color"=>$row_images[4]));
}
//get images data ends
$responseFundiData = array();

		$sqlMafundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$fundi_id = $row_mafundi[0];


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

//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	array_push($responseFundiData, array("fundi_id"=>$row_mafundi[0],"shop_name"=>$row_mafundi[3],
	"fundi_profile"=>$row_mafundi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[9]),"fundi_email"=>$row_mafundi[11],"fund_phone"=>$row_mafundi[12],
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
//get fundi data ends
	array_push($responseSokoni, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_replay_id"=>$row_sokoni[0],"fundi_id"=>$row_sokoni[1],
	"sokoni_hitaji_id"=>$row_sokoni[2],"professional_id"=>$row_sokoni[3],"kifaa_aina_id"=>$row_sokoni[4],
	"sokoni_maelezo"=>$row_sokoni[5],"bidhaa_price"=>$row_sokoni[6],"product_condition"=>$row_sokoni[7],"is_active"=>$row_sokoni[8],"bidhaa_name_model"=>$row_sokoni[9], "created"=>$row_sokoni[10], "aina_kifaa"=>$row_sokoni['aina_kifaa'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//get sokoni data ends	

echo json_encode(array("itemsSokoniMtejaData"=>$responseSokoni));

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