<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id'])){
	$filter_professional = $_POST['filter_professional'];
 $filter_country = $_POST['filter_country'];
 $filter_region = $_POST['filter_region'];
 $filter_wilaya = $_POST['filter_wilaya'];
    $fundi_id = $_POST['fundi_id'];
	$results_per_page = $_POST['results_per_page'];
	$notification_id = 0;
$tatizo_maelezo = "";
 $filter_professional_fundi_array = get_filter_professional_fundi($conn, $filter_professional);
$filter_country_fundi_array = get_filter_country_fundi($conn, $filter_country);
$filter_region_fundi_array = get_filter_region_fundi($conn, $filter_region);
$filter_wilaya_fundi_array = get_filter_wilaya_fundi($conn, $filter_wilaya);



	$sql = "SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status, IF( hitaji_fundi_id = '$notification_id', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id')) + 1), hitaji_fundi_id) AS hot_request_order, IF(UPPER(tatizo_maelezo) = '$tatizo_maelezo', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 10), IF(hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 9), ((SELECT MAX(hitaji_fundi_id) 
	FROM tbl_mteja_hitaji_fundi) + 8)), IF(hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi_address WHERE
region_id IN('$filter_region_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 7), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 6)), IF(hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi_address WHERE
country_id IN('$filter_country_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 5), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 4)), IF(UPPER(tatizo_maelezo) LIKE '%$tatizo_maelezo%', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 3), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 2), hitaji_fundi_id)))))) AS order_wateja_filter FROM tbl_mteja_hitaji_fundi 
	WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY order_wateja_filter DESC;";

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
	
		$sqlRequests = "SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status, IF( hitaji_fundi_id = '$notification_id', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id')) + 1), hitaji_fundi_id) AS hot_request_order, IF(UPPER(tatizo_maelezo) = '$tatizo_maelezo', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 10), IF(hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 9), ((SELECT MAX(hitaji_fundi_id) 
	FROM tbl_mteja_hitaji_fundi) + 8)), IF(hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi_address WHERE
region_id IN('$filter_region_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 7), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 6)), IF(hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi_address WHERE
country_id IN('$filter_country_fundi_array')), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 5), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 4)), IF(UPPER(tatizo_maelezo) LIKE '%$tatizo_maelezo%', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 3), IF(professional_id IN('$filter_professional'), ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi) + 2), hitaji_fundi_id)))))) AS order_wateja_filter FROM tbl_mteja_hitaji_fundi 
	WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id = '$fundi_id') AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY order_wateja_filter DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";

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
//get kazi imechukuliwa data ends	
    //get fundi logo data starts
            $sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
            $resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

            $responseFundiLogo = array();

            while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){
                $fundi_logo_id = $row_fundi_logo[0];

                array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
            }
//get fundi logo data ends

	array_push($responseRequestFundiData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "fundi_id"=>$fundi_id, "hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],
	"created"=>$row_requests[5],"kazi_status"=>$row_requests[6],"order_wateja_filter"=>$row_requests['order_wateja_filter'],
	"response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)), "response_address"=>json_encode(array("item_address"=>$responseAddress)),
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_fundi"=>json_encode(array("item_fundi"=>$responseFundi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),"response_images"=>json_encode(array("item_images"=>$responseImages)), 
	"response_kazi_jumla"=>json_encode(array("item_kazi_jumla"=>$responseFundiKaziJumla))));
}
//get mteja request data ends

	echo json_encode(array("itemsFundiData"=>$responseRequestFundiData));
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}


//seller data ends	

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