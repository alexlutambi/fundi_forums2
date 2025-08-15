<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id']) && isset($_POST['hitaji_spare_id']) && isset($_POST['notification_id'])){
	$notification_id = $_POST['notification_id'];
	$hitaji_spare_id = $_POST['hitaji_spare_id'];
	$fundi_id = $_POST['fundi_id'];
	
	$results_per_page = $_POST['results_per_page'];
	
//FUNDI DETAILS STARTS
$sql_fundi = " SELECT * FROM tbl_fundi_hitaji_spare_replay INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare_replay.fundi_id WHERE hitaji_spare_id = '$hitaji_spare_id' AND tbl_fundi_hitaji_spare_replay.fundi_id = '$fundi_id' ORDER BY hitaji_spare_replay_id DESC;";

$result_fundi = mysqli_query($conn, $sql_fundi);

$number_of_results = mysqli_num_rows($result_fundi);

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

	$responseFundiData = array();
	
		$sqlRequestsSpare = " SELECT * FROM tbl_fundi_hitaji_spare_replay INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare_replay.fundi_id WHERE hitaji_spare_id = '$hitaji_spare_id' AND tbl_fundi_hitaji_spare_replay.fundi_id = '$fundi_id' ORDER BY hitaji_spare_replay_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$result_requests_spare = mysqli_query($conn, $sqlRequestsSpare);

$response_details_fundi = array();


while($row_fundi =mysqli_fetch_array($result_requests_spare)){
	$hitaji_spare_replay_id = $row_fundi[0];
	$fundi_id_replay = $row_fundi[2];
	//update seen starts
	if(mysqli_query($conn, " UPDATE tbl_fundi_hitaji_spare_replay SET is_seen = 1 WHERE hitaji_spare_replay_id = '$hitaji_spare_replay_id';")){
		
	}
	//update seen ends
//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$fundi_id_replay' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//nimepata starts
$sqlNimepata = " SELECT * FROM tbl_fundi_hitaji_spare_nimepata WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY hitaji_spare_nimepata_id ASC;";
$resultNimepata = mysqli_query($conn, $sqlNimepata);

//nimepata ends
//get images data starts
$sqlImages = " SELECT * FROM tbl_fundi_hitaji_spare_replay_images WHERE hitaji_spare_replay_id = '$hitaji_spare_replay_id' ORDER BY hitaji_spare_replay_image_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseReplayImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseReplayImages, array("hitaji_spare_replay_image_id"=>$row_images[0],"hitaji_spare_replay_id"=>$row_images[1],"hitaji_spare_replay_url"=>$row_images[2],
	"hitaji_spare_replay_rgb"=>get_decode_color_pass_saved($row_images[3]),"hitaji_spare_thumb_replay_color"=>$row_images[4]));
}
//get images data ends

//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_replay' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

		array_push($response_details_fundi, array("code"=>"data_available","message"=>"data available", "remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "nimepata_check"=>mysqli_num_rows($resultNimepata), "hitaji_spare_replay_id"=>$row_fundi[0],"hitaji_spare_id"=>$row_fundi[1],
		"fundi_id"=>$row_fundi[2],"replay_spare_maelezo"=>$row_fundi[3], "is_seen"=>$row_fundi[4], "created"=>$row_fundi[5], 
		"shop_name"=>$row_fundi[9],"fundi_profile"=>$row_fundi[14],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[15]),"fundi_email"=>$row_fundi[17],"fund_phone"=>$row_fundi[18],"fundi_thumb_color"=>$row_fundi[19],"fundi_mahali_kazi"=>$row_fundi[22],
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),
		"responseReplayImages"=>json_encode(array("item_spare_images"=>$responseReplayImages)), 
		"responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
		
}

//FUNDI DETAILS ENDS

//FUNDI SPARE REQUEST ENDS
	echo json_encode(array("item_fundi_replay_spare_data"=>$response_details_fundi));
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("item_fundi_replay_spare_data"=>$responseFundiData));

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