<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];

$results_per_page = $_POST['results_per_page'];

//CONTACT US STARTS
$response_contact_us = array();

$sqlContactUs = " SELECT * FROM tbl_fundi_wahudumu WHERE is_active = 1 ORDER BY wahudumu_id ASC;";
$resultContactUs = mysqli_query($conn, $sqlContactUs);

while($row_contact_us =mysqli_fetch_array($resultContactUs)){ 

	array_push($response_contact_us, array("wahudumu_id"=>$row_contact_us[0],"wahudumu_first_name"=>$row_contact_us[1],"wahudumu_last_name"=>$row_contact_us[2],
	"wahudumu_profile"=>$row_contact_us[5],"wahudumu_rgb"=>get_decode_color_pass_saved($row_contact_us[6]),"wahudumu_phone"=>$row_contact_us[8],"wahudumu_email"=>$row_contact_us[9],"wahudumu_thumb_color"=>$row_contact_us[10],"wahudumu_position"=>$row_contact_us[13],"contact_status"=>$row_contact_us[14]));
}
//CONTACT US ENDS
	$sql = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi WHERE professional_id = tbl_fundi_professional.professional_id) AS total_wateja, IF((SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) > 0, 'kuna_fundi', 'hamna_fundi') AS pro_status FROM tbl_fundi_professional WHERE is_active = 1 AND professional_id IN(SELECT professional_id  FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY total_wateja DESC;";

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

$sql_fundi = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi WHERE professional_id = tbl_fundi_professional.professional_id) AS total_wateja, IF((SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) > 0, 'kuna_fundi', 'hamna_fundi') AS pro_status FROM tbl_fundi_professional WHERE is_active = 1 AND professional_id IN(SELECT professional_id  FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY total_wateja DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";


$result_fundi = mysqli_query($conn, $sql_fundi);

$response_fundi = array();

while($row_fundi =mysqli_fetch_array($result_fundi)){
	$professional_id = $row_fundi[0];
	
	//get fundi professional more data starts
$sqlFundiProfessionalMore = " SELECT * FROM tbl_fundi_professional_more WHERE professional_id = '$professional_id' ORDER BY professional_more_id ASC;";
$resultFundiProfessionalMore = mysqli_query($conn, $sqlFundiProfessionalMore);

$responseFundiProfessionalMore  = array();

while($row_fundi_professional_more =mysqli_fetch_array($resultFundiProfessionalMore)){ 

	array_push($responseFundiProfessionalMore, array("professional_more_id"=>$row_fundi_professional_more[0],"professional_id"=>$row_fundi_professional_more[1],"professional_icon"=>$row_fundi_professional_more[2]));
}
//get fundi professional more data ends	
		array_push($response_fundi, array( "remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "professional_id"=>$row_fundi[0],"professional"=>$row_fundi[1],
		"is_active"=>$row_fundi[2],"professional_hint"=>$row_fundi[3], "professional_header"=>$row_fundi[4], "professional_btn"=>$row_fundi[5], 
		 "created"=>$row_fundi[6], "total_wateja"=>$row_fundi[7], 'pro_status'=>$row_fundi[8], 
		 "response_fundi_professional_more"=>json_encode(array("item_fundi_professional_more"=>$responseFundiProfessionalMore))));	
}	

//get main address data starts

	$sql_address = "SELECT * FROM tbl_countries ORDER BY country_id DESC ;";

$result_address  = mysqli_query($conn, $sql_address);


$number_address_of_results = mysqli_num_rows($result_address);

//number of total pages available
$number_address_of_pages = ceil($number_address_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_address = 1;
}else{
	$page_address = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_address_page_first_result = ($page_address-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_address_pages = $number_address_of_pages - $page_address;

	// WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id')
	
	$sqlCountries = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi_address WHERE country_id = tbl_countries.country_id) AS 
	total_wateja FROM tbl_countries ORDER BY country_id DESC LIMIT ".$this_address_page_first_result.','.$results_per_page.";";
$resultCountries = mysqli_query($conn, $sqlCountries);

$responseMainAddress = array();
//get country data starts
while($row_countries =mysqli_fetch_array($resultCountries)){
$country_id = $row_countries[0];

//get region data starts
$sql_address_region = " SELECT * FROM tbl_regions WHERE country_id = '$country_id' ORDER BY regions ASC;";

$result_address_region  = mysqli_query($conn, $sql_address_region);


$number_address_region_of_results = mysqli_num_rows($result_address_region);

//number of total pages available
$number_address_region_of_pages = ceil($number_address_region_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_address_region = 1;
}else{
	$page_address_region = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_address_region_page_first_result = ($page_address_region-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_address_region_pages = $number_address_region_of_pages - $page_address_region;

$sqlRegion = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi_address WHERE region_id = tbl_regions.region_id) AS total_wateja FROM tbl_regions WHERE country_id = '$country_id' ORDER BY regions ASC LIMIT ".$this_address_region_page_first_result.','.$results_per_page.";";
$resultRegion = mysqli_query($conn, $sqlRegion);

$responseRegion = array();

while($row_region=mysqli_fetch_array($resultRegion)){ 
$region_id = $row_region[0];

//get wilaya data starts
$sql_address_wilaya = "SELECT * FROM tbl_wilaya WHERE region_id = '$region_id' AND is_mall = 0 ORDER BY wilaya ASC;";

$result_address_wilaya  = mysqli_query($conn, $sql_address_wilaya);


$number_address_wilaya_of_results = mysqli_num_rows($result_address_wilaya);

//number of total pages available
$number_address_wilaya_of_pages = ceil($number_address_wilaya_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_address_wilaya = 1;
}else{
	$page_address_wilaya = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_address_wilaya_page_first_result = ($page_address_wilaya-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_address_wilaya_pages = $number_address_wilaya_of_pages - $page_address_wilaya;

$sqlWilaya = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi_address WHERE wilaya_id = tbl_wilaya.wilaya_id) AS total_wateja FROM tbl_wilaya WHERE region_id = '$region_id' AND is_mall = 0 ORDER BY wilaya ASC LIMIT ".$this_address_wilaya_page_first_result.','.$results_per_page.";";
$resultWilaya = mysqli_query($conn, $sqlWilaya);

$responseWilaya = array();

 
while($row_wilaya=mysqli_fetch_array($resultWilaya)){ 

	array_push($responseWilaya, array("remained_pages"=>$remained_address_wilaya_pages,"number_of_pages"=>$number_address_wilaya_of_pages, "wilaya_id"=>$row_wilaya[0],"region_id"=>$row_wilaya[1],"wilaya"=>$row_wilaya[2],"created"=>$row_wilaya[3],"is_mall"=>$row_wilaya[4],"is_active"=>$row_wilaya[5], "total_wateja"=>$row_wilaya['total_wateja']));
}
//get wilaya data ends
	array_push($responseRegion, array("remained_pages"=>$remained_address_region_pages,"number_of_pages"=>$number_address_region_of_pages, "region_id"=>$row_region[0],"regions"=>$row_region[1],"country_id"=>$row_region[2],"total_shops"=>$row_region[3],"is_active"=>$row_region[4], "total_wateja"=>$row_region['total_wateja'],
	"response_wilaya"=>json_encode(array("item_wilaya"=>$responseWilaya))));
}
//get region data ends	
	array_push($responseMainAddress, array("remained_pages"=>$remained_address_pages,"number_of_pages"=>$number_address_of_pages, "country_id"=>$row_countries[0],"country_name"=>$row_countries[1],"is_active"=>$row_countries[2],"created"=>$row_countries[3],"name_code"=>$row_countries[4], "total_wateja"=>$row_countries['total_wateja'],
	"response_region"=>json_encode(array("item_region"=>$responseRegion))));
}
//get country data ends
$responseHomeData = array();
		array_push($responseHomeData, array("response_contact_us_data"=>json_encode(array("item_contact_us"=>$response_contact_us)),
		"response_fundi_professional_data"=>json_encode(array("itemsFundi"=>$response_fundi)), "response_main_address"=>json_encode(array("itemsMainAddress"=>$responseMainAddress))));

	echo json_encode(array("itemsFundi"=>$responseHomeData));
	
}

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