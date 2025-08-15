<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['filter_professional'])){
$results_per_page = $_POST['results_per_page'];
	$filter_professional = $_POST['filter_professional'];
 $filter_country = $_POST['filter_country'];
 $filter_region = $_POST['filter_region'];
 $filter_wilaya = $_POST['filter_wilaya'];
 $product_name = strtoupper($_POST['product_name']);
 $mteja_id = $_POST['mteja_id'];
 
 $filter_professional_fundi_array = get_filter_professional_fundi($conn, $filter_professional);
$filter_country_fundi_array = get_filter_country_fundi($conn, $filter_country);
$filter_region_fundi_array = get_filter_region_fundi($conn, $filter_region);
$filter_wilaya_fundi_array = get_filter_wilaya_fundi($conn, $filter_wilaya);



//get sokoni data starts
$sql = " SELECT *, IF(UPPER(bidhaa_name_model) = '$product_name', ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 10), IF(fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 9), ((SELECT MAX(sokoni_id) 
	FROM tbl_sokoni_fundi) + 8)), IF(fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE
region_id IN('$filter_region_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 7), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 6)), IF(fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE
country_id IN('$filter_country_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 5), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 4)), IF(UPPER(bidhaa_name_model) LIKE '%$product_name%', ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 3), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 2), sokoni_id)))))) AS order_sokoni, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_fundi.kifaa_aina_id) AS aina_kifaa, 
((SELECT COUNT(*) FROM tbl_sokoni_seen_fundi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id) + (SELECT COUNT(*) FROM tbl_sokoni_seen_mteja WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id)) AS total_seen FROM tbl_sokoni_fundi WHERE is_active = 1 AND
 sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_deleted_mteja WHERE mteja_id = '$mteja_id') ORDER BY order_sokoni DESC;";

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

$sqlSokoni = " SELECT *, IF(UPPER(bidhaa_name_model) = '$product_name', ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 10), IF(fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 9), ((SELECT MAX(sokoni_id) 
	FROM tbl_sokoni_fundi) + 8)), IF(fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE
region_id IN('$filter_region_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 7), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 6)), IF(fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE
country_id IN('$filter_country_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 5), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 4)), IF(UPPER(bidhaa_name_model) LIKE '%$product_name%', ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 3), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_id) FROM tbl_sokoni_fundi) + 2), sokoni_id)))))) AS order_sokoni, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_fundi.kifaa_aina_id) AS aina_kifaa, 
((SELECT COUNT(*) FROM tbl_sokoni_seen_fundi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id) + (SELECT COUNT(*) FROM tbl_sokoni_seen_mteja WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id)) AS total_seen FROM tbl_sokoni_fundi WHERE is_active = 1 AND
 sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_deleted_mteja WHERE mteja_id = '$mteja_id') ORDER BY order_sokoni DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultSokoni = mysqli_query($conn, $sqlSokoni);

$responseSokoni = array();

while($row_sokoni=mysqli_fetch_array($resultSokoni)){ 
$sokoni_id = $row_sokoni[0];
$fundi_id = $row_sokoni[1];
if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_seen_mteja WHERE sokoni_id = '$sokoni_id' AND mteja_id = '$mteja_id' ORDER BY sokoni_seen_id ASC;")) == 0){
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_seen_mteja(sokoni_id, mteja_id) VALUES('$sokoni_id', '$mteja_id')")){
	
	}
}
//get images data starts
$sqlImages = " SELECT * FROM tbl_product_sokoni_fundi_images WHERE sokoni_id = '$sokoni_id' ORDER BY sokoni_image_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("sokoni_image_id"=>$row_images[0],"sokoni_id"=>$row_images[1],"sokoni_fundi_url"=>$row_images[2],"sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_images[3]),"sokoni_fundi_thumb_color"=>$row_images[4]));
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
	array_push($responseSokoni, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "code"=>"data_available", "message"=>"data available", "sokoni_id"=>$row_sokoni[0],"fundi_id"=>$row_sokoni[1],
	"professional_id"=>$row_sokoni[2],"kifaa_aina_id"=>$row_sokoni[3],"sokoni_maelezo"=>$row_sokoni[4],
	"bidhaa_price"=>$row_sokoni[5],"product_condition"=>$row_sokoni[6],"is_active"=>$row_sokoni[7], "bidhaa_name_model"=>$row_sokoni[8], "created"=>$row_sokoni[9], "order_sokoni"=>$row_sokoni['order_sokoni'], "aina_kifaa"=>$row_sokoni['aina_kifaa'], "total_seen"=>$row_sokoni['total_seen'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//get sokoni data ends	
//SOKONI FUNDI REPLAY STARTS
//get sokoni data starts
$sql_hitaji = "SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_mteja.kifaa_aina_id) AS aina_kifaa,
 IF((SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE mteja_id = '$mteja_id')) > 0, 
((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id' 
AND is_active = 1) + 1), 
sokoni_hitaji_id) AS order_hitaji FROM tbl_sokoni_hitaji_mteja WHERE is_active = 1 AND sokoni_hitaji_id NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_delete_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_id DESC;";

$result_hitaji = mysqli_query($conn, $sql_hitaji);


$number_of_results_hitaji = mysqli_num_rows($result_hitaji);

//number of total pages available
$number_of_pages_hitaji = ceil($number_of_results_hitaji/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_hitaji = 1;
}else{
	$page_hitaji = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_hitaji = ($page_hitaji-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_hitaji = $number_of_pages_hitaji - $page_hitaji;

$sqlSokoni_hitaji = "SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_mteja.kifaa_aina_id) AS aina_kifaa,
 IF((SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE mteja_id = '$mteja_id')) > 0, 
((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id' 
AND is_active = 1) + 1), 
sokoni_hitaji_id) AS order_hitaji, (SELECT COUNT(*) FROM tbl_sokoni_seen_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id) AS total_seen, (SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE mteja_id = '$mteja_id')) AS total_new_replay FROM tbl_sokoni_hitaji_mteja WHERE is_active = 1 AND sokoni_hitaji_id NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_delete_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultSokoni_hitaji = mysqli_query($conn, $sqlSokoni_hitaji);

$responseSokoniHitaji = array();

while($row_sokoni=mysqli_fetch_array($resultSokoni_hitaji)){ 
$sokoni_hitaji_id = $row_sokoni[0];
$mteja_id = $row_sokoni[1];

//get images data starts
$sqlImages = " SELECT * FROM tbl_product_hitaji_sokoni_fundi_images WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' ORDER BY sokoni_hitaji_image_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("sokoni_hitaji_image_id"=>$row_images[0],"sokoni_hitaji_id"=>$row_images[1],"sokoni_fundi_url"=>$row_images[2],"sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_images[3]),"sokoni_fundi_thumb_color"=>$row_images[4]));
}
//get images data ends
$responseWatejaData = array();

		$sqlWateja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;";
$resultWateja = mysqli_query($conn, $sqlWateja);

//get mteja request data starts
while($row_wateja =mysqli_fetch_array($resultWateja)){
$mteja_id = $row_wateja[0];


//get fundi address data starts
$sqlWatejaAddress = " SELECT * FROM tbl_sokoni_mteja_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_sokoni_mteja_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_sokoni_mteja_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_sokoni_mteja_address.wilaya_id WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' ORDER BY sokoni_mteja_address_id ASC;";
$resultWatejaAddress = mysqli_query($conn, $sqlWatejaAddress);

$responseWatejaAddress = array();

while($row_wateja_address=mysqli_fetch_array($resultWatejaAddress)){ 
$sokoni_mteja_address_id = $row_wateja_address[0];

	array_push($responseWatejaAddress, array("sokoni_mteja_address_id"=>$row_wateja_address[0],"sokoni_hitaji_id"=>$row_wateja_address[1],"country_id"=>$row_wateja_address[2],"region_id"=>$row_wateja_address[3],
	"wilaya_id"=>$row_wateja_address[4],"country_name"=>$row_wateja_address[6], "regions"=>$row_wateja_address[11], "wilaya"=>$row_wateja_address[17]));
}
//get fundi address data ends	


	array_push($responseWatejaData, array("mteja_id"=>$row_wateja[0],"mteja_full_name"=>$row_wateja[1],"user_email"=>$row_wateja[2],
	"mteja_profile"=>$row_wateja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_wateja[6]),"mteja_phone"=>$row_wateja[8],"mteja_thumb_color"=>$row_wateja[9],
	 'token'=>$row_wateja[10], "response_wateja_address"=>json_encode(array("item_wateja_address"=>$responseWatejaAddress))));
}
//get fundi data ends
	array_push($responseSokoniHitaji, array("remained_pages"=>$remained_pages_hitaji,"number_of_pages"=>$number_of_pages_hitaji, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_id"=>$row_sokoni[0],"mteja_id"=>$row_sokoni[1],
	"professional_id"=>$row_sokoni[2],"kifaa_aina_id"=>$row_sokoni[3],"sokoni_maelezo"=>$row_sokoni[4],
	"bidhaa_price"=>$row_sokoni[5],"product_condition"=>$row_sokoni[6],"is_active"=>$row_sokoni[7], "bidhaa_name_model"=>$row_sokoni[8], "created"=>$row_sokoni[9], "aina_kifaa"=>$row_sokoni['aina_kifaa'], "total_new_replay"=>$row_sokoni['total_new_replay'], "total_seen"=>$row_sokoni['total_seen'], "order_hitaji"=>$row_sokoni['order_hitaji'], 
	"response_wateja_data"=>json_encode(array("item_wateja_data"=>$responseWatejaData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//get sokoni data ends	


//SOKONI FUNDI REPLAY ENDS

echo json_encode(array("itemsSokoniHitajiData"=>$responseSokoniHitaji, "itemsSokoniData"=>$responseSokoni));

//seller data ends	
}
/************************************function***************************/
 function get_filter_professional_fundi($conn, $users_object){
	$fundi_details_array = json_decode($users_object, true);
   
  for($i = 0; $i < count($fundi_details_array); $i++){

    $professional_id = $fundi_details_array[$i]['professional_id'];

        $statearray[] = mysqli_real_escape_string($conn, $professional_id);
  }

    if(count($fundi_details_array) == 0){

      $statearray[] = mysqli_real_escape_string($conn, '');
  
    }
      return implode ("','", $statearray);
 }

 function get_filter_country_fundi($conn, $users_object){
	$fundi_details_array = json_decode($users_object, true);
   
  for($i = 0; $i < count($fundi_details_array); $i++){

    $country_id = $fundi_details_array[$i]['country_id'];

        $statearray[] = mysqli_real_escape_string($conn, $country_id);
  }

    if(count($fundi_details_array) == 0){

      $statearray[] = mysqli_real_escape_string($conn, '');
  
    }
      return implode ("','", $statearray);
 }

 function get_filter_region_fundi($conn, $users_object){
	$fundi_details_array = json_decode($users_object, true);
   
  for($i = 0; $i < count($fundi_details_array); $i++){

    $region_id = $fundi_details_array[$i]['region_id'];

        $statearray[] = mysqli_real_escape_string($conn, $region_id);
  }

    if(count($fundi_details_array) == 0){

      $statearray[] = mysqli_real_escape_string($conn, '');
  
    }
      return implode ("','", $statearray);
 }
 
 function get_filter_wilaya_fundi($conn, $users_object){
	$fundi_details_array = json_decode($users_object, true);
   
  for($i = 0; $i < count($fundi_details_array); $i++){

    $wilaya_id = $fundi_details_array[$i]['wilaya_id'];

        $statearray[] = mysqli_real_escape_string($conn, $wilaya_id);
  }

    if(count($fundi_details_array) == 0){

      $statearray[] = mysqli_real_escape_string($conn, '');
  
    }
      return implode ("','", $statearray);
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