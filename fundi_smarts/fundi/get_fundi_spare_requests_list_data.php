<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id']) && isset($_POST['notification_id'])){
	$notification_id = $_POST['notification_id'];
    $fundi_id = $_POST['fundi_id'];
	 $token = $_POST['token'];
	$results_per_page = $_POST['results_per_page'];

//FUNDI DETAILS STARTS
$sql_fundi = " SELECT * FROM tbl_fundi_hitaji_spare WHERE fundi_id = '$fundi_id' ORDER BY hitaji_spare_id DESC;";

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
	
		$sqlRequestsSpare = " SELECT * FROM tbl_fundi_hitaji_spare WHERE fundi_id = '$fundi_id' ORDER BY hitaji_spare_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$result_requests_spare = mysqli_query($conn, $sqlRequestsSpare);

$response_details_fundi = array();


while($row_fundi =mysqli_fetch_array($result_requests_spare)){
	$hitaji_spare_id = $row_fundi[0];
	$professional_id = $row_fundi[2];
	$kifaa_aina_id = $row_fundi[3];
	//fundi spare replay starts
$sqlFundiSpareMeReplay = " SELECT * FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY hitaji_spare_replay_id DESC;";
$resultFundiSpareMeReplay = mysqli_query($conn, $sqlFundiSpareMeReplay);

	//fund spare replay ends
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

//get images data starts
$sqlImages = " SELECT * FROM tbl_fundi_hitaji_spare_images WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY spare_fundi_images_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("spare_fundi_images_id"=>$row_images[0],"hitaji_spare_id"=>$row_images[1],"hitaji_spare_url"=>$row_images[2],
	"hitaji_spare_rgb"=>get_decode_color_pass_saved($row_images[3]),"hitaji_spare_thumb_color"=>$row_images[4]));
}
//get images data ends
//get fundi professional data starts
$sqlFundiProfessional = " SELECT * FROM tbl_fundi_registered_professional INNER JOIN tbl_fundi_professional ON tbl_fundi_professional.professional_id = tbl_fundi_registered_professional.professional_id WHERE fundi_id = '$fundi_id' ORDER BY fundi_reg_pro_id ASC;";
$resultFundiProfessional = mysqli_query($conn, $sqlFundiProfessional);

$responseFundiProfessional = array();

while($row_fundi_professional=mysqli_fetch_array($resultFundiProfessional)){ 
$address_id = $row_fundi_professional[0];

	array_push($responseFundiProfessional, array("fundi_reg_pro_id"=>$row_fundi_professional[0],"fundi_id"=>$row_fundi_professional[1],"professional_id"=>$row_fundi_professional[2], "professional"=>$row_fundi_professional[5]));
}
//get fundi professional data ends	
//get aina kifaa data starts
$sqlAinaKifaa = " SELECT * FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = '$kifaa_aina_id' ORDER BY kifaa_aina_id ASC;";
$resultAinaKifaa = mysqli_query($conn, $sqlAinaKifaa);

$responseAinaKifaa = array();

 
while($row_aina_kifaa=mysqli_fetch_array($resultAinaKifaa)){ 

	array_push($responseAinaKifaa, array("kifaa_aina_id"=>$row_aina_kifaa[0],"professional_id"=>$row_aina_kifaa[1],"aina_kifaa"=>$row_aina_kifaa[2],"is_active"=>$row_aina_kifaa[3]));
}
//get aina kifaa data ends
//get spare replay data starts
$sqlSpareReplay = " SELECT * FROM tbl_fundi_hitaji_spare_replay INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare_replay.fundi_id WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY hitaji_spare_replay_id ASC;";
$resultSpareReplay = mysqli_query($conn, $sqlSpareReplay);

$responseSpareReplay = array();

 
while($row_spare_replay=mysqli_fetch_array($resultSpareReplay)){ 
$hitaji_spare_replay_id = $row_spare_replay[0];
$fundi_id_replay = $row_spare_replay[1];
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

//get replay images data starts
$sqlReplayImages = " SELECT * FROM tbl_fundi_hitaji_spare_replay_images WHERE hitaji_spare_replay_id = '$hitaji_spare_replay_id' ORDER BY hitaji_spare_replay_image_id ASC;";
$resultReplayImages = mysqli_query($conn, $sqlReplayImages);

$responseReplayImages = array();

 
while($row_replay_images=mysqli_fetch_array($resultReplayImages)){ 

	array_push($responseReplayImages, array("hitaji_spare_replay_image_id"=>$row_replay_images[0],"hitaji_spare_replay_id"=>$row_replay_images[1],"hitaji_spare_replay_url"=>$row_replay_images[2],
	"hitaji_spare_replay_rgb"=>get_decode_color_pass_saved($row_replay_images[3]),"hitaji_spare_thumb_replay_color"=>$row_replay_images[4]));
}
//get replay images data ends

	array_push($responseSpareReplay, array("hitaji_spare_replay_id"=>$row_spare_replay[0],"fundi_id"=>$row_spare_replay[1],
	"hitaji_spare_id"=>$row_spare_replay[2],"spare_maelezo"=>$row_spare_replay[3], "is_seen"=>$row_spare_replay[4],"created"=>$row_spare_replay[5], "shop_name"=>$row_spare_replay[9],
		"fundi_profile"=>$row_spare_replay[14], "fundi_rgb"=>get_decode_color_pass_saved($row_spare_replay[15]), "fundi_thumb_color"=>$row_spare_replay[19], 
		"responseReplayImages"=>json_encode(array("item_spare_images"=>$responseReplayImages))));
}
//get spare replay data ends
		array_push($response_details_fundi, array("code"=>"data_available","message"=>"data available", "remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "hitaji_spare_id"=>$row_fundi[0],"fundi_id"=>$row_fundi[1],
		"professional_id"=>$row_fundi[2],"kifaa_aina_id"=>$row_fundi[3], "tatizo_maelezo"=>$row_fundi[4], "created"=>$row_fundi[5], "total_spare_replay"=>mysqli_num_rows($resultFundiSpareMeReplay), 
		"responseImages"=>json_encode(array("item_spare_images"=>$responseImages)), 
		"responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
		"response_fundi_professional"=>json_encode(array("item_fundi_professional"=>$responseFundiProfessional)),
		"response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)),
		"response_spare_replay"=>json_encode(array("item_spare_replay"=>$responseSpareReplay))));
		
}

//FUNDI DETAILS ENDS

//FUNDI SPARE REQUEST STARTS
$sql_fundi_request = " SELECT *, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_seen WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') = 0, 3, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') > 0, 2, 1)) AS ordering_spare, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_seen WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') = 0, 3, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') > 0, 2, 1)) AS condition_spare, (SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_nimepata WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id) AS nimepata FROM tbl_fundi_hitaji_spare INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare.fundi_id WHERE professional_id 
IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare_deleted) AND hitaji_spare_id 
NOT IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare_nimepata) AND tbl_fundi_hitaji_spare.fundi_id != '$fundi_id' AND 
hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare_delete WHERE 
hitaji_spare_id = tbl_fundi_hitaji_spare.hitaji_spare_id AND fundi_id = '$fundi_id') ORDER BY hitaji_spare_id DESC;";

$result_fundi_request = mysqli_query($conn, $sql_fundi_request);

$number_of_results_request = mysqli_num_rows($result_fundi_request);

//number of total pages available
$number_of_pages_request = ceil($number_of_results_request/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_request = 1;
}else{
	$page_request = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_request = ($page_request-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_request = $number_of_pages_request - $page_request;

	$responseFundiDataRequest = array();
	 
$sqlRequestsSpareRequest = " SELECT *, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_seen WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') = 0, 3, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') > 0, 2, 1)) AS ordering_spare, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_seen WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') = 0, 3, IF((SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id AND 
		fundi_id = '$fundi_id') > 0, 2, 1)) AS condition_spare, (SELECT COUNT(*) FROM tbl_fundi_hitaji_spare_nimepata WHERE hitaji_spare_id = 
		tbl_fundi_hitaji_spare.hitaji_spare_id) AS nimepata FROM tbl_fundi_hitaji_spare INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare.fundi_id WHERE professional_id 
IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare_deleted) AND hitaji_spare_id 
NOT IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare_nimepata) AND tbl_fundi_hitaji_spare.fundi_id != '$fundi_id' AND 
hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare_delete WHERE 
hitaji_spare_id = tbl_fundi_hitaji_spare.hitaji_spare_id AND fundi_id = '$fundi_id') ORDER BY hitaji_spare_id DESC LIMIT ".$this_page_first_result_request.','.$results_per_page.";";
$result_requests_spare_request = mysqli_query($conn, $sqlRequestsSpareRequest);
$response_details_fundi_request = array();


while($row_fundi =mysqli_fetch_array($result_requests_spare_request)){
	$hitaji_spare_id = $row_fundi[0];
	$professional_id = $row_fundi[2];
	$kifaa_aina_id = $row_fundi[3];
	$other_fundi_id =  $row_fundi[1];
	//get your spare replay starts
	$sqlFundiSpareReplay = " SELECT * FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = '$hitaji_spare_id' AND fundi_id = '$fundi_id' ORDER BY hitaji_spare_replay_id DESC;";
$resultFundiSpareReplay = mysqli_query($conn, $sqlFundiSpareReplay);

$responseFundiSpareReplay = array();

while($row_fundi_spare_replay=mysqli_fetch_array($resultFundiSpareReplay)){ 
$hitaji_spare_replay_id = $row_fundi_spare_replay[0];

//get replay images data starts
$sqlReplayImages = " SELECT * FROM tbl_fundi_hitaji_spare_replay_images WHERE hitaji_spare_replay_id = '$hitaji_spare_replay_id' ORDER BY hitaji_spare_replay_image_id ASC;";
$resultReplayImages = mysqli_query($conn, $sqlReplayImages);

$responseReplayImages = array();

 
while($row_replay_images=mysqli_fetch_array($resultReplayImages)){ 

	array_push($responseReplayImages, array("hitaji_spare_replay_image_id"=>$row_replay_images[0],"hitaji_spare_replay_id"=>$row_replay_images[1],"hitaji_spare_replay_url"=>$row_replay_images[2],
	"hitaji_spare_replay_rgb"=>get_decode_color_pass_saved($row_replay_images[3]),"hitaji_spare_thumb_replay_color"=>$row_replay_images[4]));
}
//get replay images data ends
	array_push($responseFundiSpareReplay, array("hitaji_spare_replay_id"=>$row_fundi_spare_replay[0],"hitaji_spare_id"=>$row_fundi_spare_replay[1],"fundi_id"=>$row_fundi_spare_replay[2],"replay_spare_maelezo"=>$row_fundi_spare_replay[3],
	"created"=>$row_fundi_spare_replay[4], "response_fundi_spare_image_replay"=>json_encode(array("item_fundi_spare_image_replay"=>$responseReplayImages))));
}
	//get your spare replay ends
	//get update seen spare starts
	if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_fundi_hitaji_spare_seen WHERE hitaji_spare_id = '$hitaji_spare_id' AND fundi_id = '$fundi_id';")) == 0){
		if(mysqli_query($conn, "INSERT INTO tbl_fundi_hitaji_spare_seen(hitaji_spare_id, fundi_id) VALUES ('$hitaji_spare_id', '$fundi_id')")){
	}
	}
	
	//get update seen spare ends
	
//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$other_fundi_id' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	

//get images data starts
$sqlImages = " SELECT * FROM tbl_fundi_hitaji_spare_images WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY spare_fundi_images_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("spare_fundi_images_id"=>$row_images[0],"hitaji_spare_id"=>$row_images[1],"hitaji_spare_url"=>$row_images[2],
	"hitaji_spare_rgb"=>get_decode_color_pass_saved($row_images[3]),"hitaji_spare_thumb_color"=>$row_images[4]));
}
//get images data ends
//get fundi professional data starts
$sqlFundiProfessional = " SELECT * FROM tbl_fundi_registered_professional INNER JOIN tbl_fundi_professional ON tbl_fundi_professional.professional_id = tbl_fundi_registered_professional.professional_id WHERE fundi_id = '$fundi_id' ORDER BY fundi_reg_pro_id ASC;";
$resultFundiProfessional = mysqli_query($conn, $sqlFundiProfessional);

$responseFundiProfessional = array();

while($row_fundi_professional=mysqli_fetch_array($resultFundiProfessional)){ 
$address_id = $row_fundi_professional[0];

	array_push($responseFundiProfessional, array("fundi_reg_pro_id"=>$row_fundi_professional[0],"fundi_id"=>$row_fundi_professional[1],"professional_id"=>$row_fundi_professional[2], "professional"=>$row_fundi_professional[5]));
}
//get fundi professional data ends	
//get aina kifaa data starts
$sqlAinaKifaa = " SELECT * FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = '$kifaa_aina_id' ORDER BY kifaa_aina_id ASC;";
$resultAinaKifaa = mysqli_query($conn, $sqlAinaKifaa);

$responseAinaKifaa = array();

 
while($row_aina_kifaa=mysqli_fetch_array($resultAinaKifaa)){ 

	array_push($responseAinaKifaa, array("kifaa_aina_id"=>$row_aina_kifaa[0],"professional_id"=>$row_aina_kifaa[1],"aina_kifaa"=>$row_aina_kifaa[2],"is_active"=>$row_aina_kifaa[3]));
}
//get aina kifaa data ends
//get spare replay data starts
$sqlSpareReplay = " SELECT * FROM tbl_fundi_hitaji_spare_replay WHERE hitaji_spare_id = '$hitaji_spare_id' ORDER BY hitaji_spare_replay_id ASC;";
$resultSpareReplay = mysqli_query($conn, $sqlSpareReplay);

$responseSpareReplay = array();

 
while($row_spare_replay=mysqli_fetch_array($resultSpareReplay)){ 

	array_push($responseSpareReplay, array("hitaji_spare_replay_id"=>$row_spare_replay[0],"fundi_id"=>$row_spare_replay[1],
	"hitaji_spare_id"=>$row_spare_replay[2],"spare_maelezo"=>$row_spare_replay[3],"created"=>$row_spare_replay[4]));
}
//get spare replay data ends
//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$other_fundi_id' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends
		array_push($response_details_fundi_request, array("code"=>"data_available","message"=>"data available", "remained_pages"=>$remained_pages_request,
		"number_of_pages"=>$number_of_pages_request, "hitaji_spare_id"=>$row_fundi[0],"fundi_id"=>$row_fundi[1],
		"professional_id"=>$row_fundi[2],"kifaa_aina_id"=>$row_fundi[3], "tatizo_maelezo"=>$row_fundi[4], "created"=>$row_fundi[5], "shop_name"=>$row_fundi[9],
		"fundi_profile"=>$row_fundi[14], "fundi_rgb"=>get_decode_color_pass_saved($row_fundi[15]), "fundi_thumb_color"=>$row_fundi[19], 
		"total_spare_replay"=>mysqli_num_rows($resultFundiSpareReplay), "ordering_spare"=>$row_fundi['ordering_spare'], "condition_spare"=>$row_fundi['condition_spare'], "nimepata"=>$row_fundi['nimepata'],
		"response_fundi_spare_replay"=>json_encode(array("item_fundi_spare_replay"=>$responseFundiSpareReplay)),
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),
		"responseImages"=>json_encode(array("item_spare_images"=>$responseImages)), 
		"responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
		"response_fundi_professional"=>json_encode(array("item_fundi_professional"=>$responseFundiProfessional)),
		"response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)),
		"response_spare_replay"=>json_encode(array("item_spare_replay"=>$responseSpareReplay))));
		
}

//FUNDI DETAILS ENDS
//FUNDI SPARE REQUEST ENDS
	echo json_encode(array("item_fundi_spare_request_data"=>$response_details_fundi_request, "item_fundi_my_spare_data"=>$response_details_fundi));
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("item_fundi_spare_main_data"=>$responseFundiData));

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