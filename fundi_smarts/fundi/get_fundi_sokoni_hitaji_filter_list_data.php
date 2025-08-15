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
$fundi_id = $_POST['fundi_id'];
	

 $filter_professional_fundi_array = get_filter_professional_fundi($conn, $filter_professional);
$filter_country_fundi_array = get_filter_country_fundi($conn, $filter_country);
$filter_region_fundi_array = get_filter_region_fundi($conn, $filter_region);
$filter_wilaya_fundi_array = get_filter_wilaya_fundi($conn, $filter_wilaya);

//MTEJA HITAJI STARTS
//get sokoni data starts
$sql_mteja_hitaji = "SELECT *, IF(UPPER(bidhaa_name_model) = '$product_name', ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 10), IF(sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_mteja_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 9), ((SELECT MAX(sokoni_hitaji_id) 
	FROM tbl_sokoni_hitaji_mteja) + 8)), IF(sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_mteja_address WHERE
region_id IN('$filter_region_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 7), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 6)), IF(sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_mteja_address WHERE
country_id IN('$filter_country_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 5), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 4)), IF(UPPER(bidhaa_name_model) LIKE '%$product_name%', ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 3), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 2), sokoni_hitaji_id)))))) AS order_hitaji_sokoni, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_mteja.kifaa_aina_id) AS aina_kifaa, 
(SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id) AS is_replayed, (SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi)) AS total_new_replay, 
(SELECT COUNT(*) FROM tbl_sokoni_seen_hitaji_fundi WHERE fundi_id = '$fundi_id') AS is_seen FROM tbl_sokoni_hitaji_mteja WHERE is_active = 1 AND
 professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND sokoni_hitaji_id NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_deleted_fundi WHERE fundi_id = '$fundi_id') ORDER BY order_hitaji_sokoni DESC;";

$result_mteja_hitaji = mysqli_query($conn, $sql_mteja_hitaji);


$number_of_results_mteja_hitaji = mysqli_num_rows($result_mteja_hitaji);

//number of total pages available
$number_of_pages_mteja_hitaji = ceil($number_of_results_mteja_hitaji/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_mteja_hitaji = 1;
}else{
	$page_mteja_hitaji = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_mteja_hitaji = ($page_mteja_hitaji-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_mteja_hitaji = $number_of_pages_mteja_hitaji - $page_mteja_hitaji;

$sqlSokoni_mteja_hitaji = "SELECT *, IF(UPPER(bidhaa_name_model) = '$product_name', ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 10), IF(sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_mteja_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 9), ((SELECT MAX(sokoni_hitaji_id) 
	FROM tbl_sokoni_hitaji_mteja) + 8)), IF(sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_mteja_address WHERE
region_id IN('$filter_region_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 7), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 6)), IF(sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_mteja_address WHERE
country_id IN('$filter_country_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 5), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 4)), IF(UPPER(bidhaa_name_model) LIKE '%$product_name%', ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 3), IF(professional_id IN('$filter_professional'), ((SELECT MAX(sokoni_hitaji_id) FROM tbl_sokoni_hitaji_mteja) + 2), sokoni_hitaji_id)))))) AS order_hitaji_sokoni, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_mteja.kifaa_aina_id) AS aina_kifaa, 
(SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id) AS is_replayed, (SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi)) AS total_new_replay, 
(SELECT COUNT(*) FROM tbl_sokoni_seen_hitaji_fundi WHERE fundi_id = '$fundi_id') AS is_seen FROM tbl_sokoni_hitaji_mteja WHERE is_active = 1 AND
 professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') AND sokoni_hitaji_id NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_deleted_fundi WHERE fundi_id = '$fundi_id') ORDER BY order_hitaji_sokoni DESC LIMIT ".$this_page_first_result_mteja_hitaji.','.$results_per_page.";";
$resultSokoni_mteja_hitaji = mysqli_query($conn, $sqlSokoni_mteja_hitaji);

$responseMtejaSokoni = array();

while($row_mteja_hitaji_sokoni=mysqli_fetch_array($resultSokoni_mteja_hitaji)){ 
$sokoni_hitaji_id = $row_mteja_hitaji_sokoni[0];
$mteja_id = $row_mteja_hitaji_sokoni[1];
if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_seen_hitaji_fundi WHERE sokoni_hitaji_id = '$sokoni_hitaji_id' AND fundi_id = '$fundi_id' ORDER BY sokoni_seen_hitaji_id ASC;")) == 0){
		if(mysqli_query($conn, "INSERT INTO tbl_sokoni_seen_hitaji_fundi(sokoni_hitaji_id, fundi_id) VALUES('$sokoni_hitaji_id', '$fundi_id')")){
	
	}
}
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
	array_push($responseMtejaSokoni, array("remained_pages"=>$remained_pages_mteja_hitaji,"number_of_pages"=>$number_of_pages_mteja_hitaji, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_id"=>$row_mteja_hitaji_sokoni[0],"mteja_id"=>$row_mteja_hitaji_sokoni[1],
	"professional_id"=>$row_mteja_hitaji_sokoni[2],"kifaa_aina_id"=>$row_mteja_hitaji_sokoni[3],"sokoni_maelezo"=>$row_mteja_hitaji_sokoni[4],
	"bidhaa_price"=>$row_mteja_hitaji_sokoni[5],"product_condition"=>$row_mteja_hitaji_sokoni[6],"is_active"=>$row_mteja_hitaji_sokoni[7], "bidhaa_name_model"=>$row_mteja_hitaji_sokoni[8], "created"=>$row_mteja_hitaji_sokoni[9], "aina_kifaa"=>$row_mteja_hitaji_sokoni['aina_kifaa'], "order_hitaji_sokoni"=>$row_mteja_hitaji_sokoni['order_hitaji_sokoni'], "is_replayed"=>$row_mteja_hitaji_sokoni['is_replayed'],
	"is_seen"=>$row_mteja_hitaji_sokoni['is_seen'], "total_new_replay"=>$row_mteja_hitaji_sokoni['total_new_replay'], 
	"response_wateja_data"=>json_encode(array("item_wateja_data"=>$responseWatejaData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//get sokoni data ends	
//MTEJA HITAJI ENDStotal_new_replay, is_replayed, is_seen
echo json_encode(array("itemsSokoniMtejaData"=>$responseMtejaSokoni));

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