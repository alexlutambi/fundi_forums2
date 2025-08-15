<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['user_id']) && isset($_POST['user_status'])){
	$results_renting_pager_per_page = $_POST['result_renting_pagers_per_page'];
    $user_id = $_POST['user_id'];
    $user_status = $_POST['user_status'];
	$results_per_page = $_POST['results_per_page'];

	$sql = " SELECT *, (SELECT COUNT(*) FROM tbl_renting_equipment WHERE user_id = '$user_id' AND user_status = '$user_status' AND professional_id = tbl_renting_equipment_category.professional_id) AS user_total_equipment FROM tbl_renting_equipment_category WHERE professional_id IN(SELECT professional_id FROM tbl_renting_equipment_professionals) ORDER BY user_total_equipment DESC;";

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

	$responseRentingData = array();
	
		$sqlRenting = " SELECT *, (SELECT COUNT(*) FROM tbl_renting_equipment WHERE user_id = '$user_id' AND 
		user_status = '$user_status' AND professional_id = tbl_renting_equipment_category.professional_id) AS 
		user_total_equipment FROM tbl_renting_equipment_category WHERE professional_id IN(SELECT professional_id FROM 
		tbl_renting_equipment_professionals) ORDER BY user_total_equipment DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultRenting = mysqli_query($conn, $sqlRenting);

//get mteja request data starts
while($row_renting =mysqli_fetch_array($resultRenting)){
$professional_id = $row_renting[0];

$sql_renting_pager = "  SELECT *, IF(user_id = '$user_id' AND user_status = '$user_status', 1, 0) AS total_user FROM tbl_renting_equipment WHERE renting_equipment_id IN(SELECT renting_equipment_id FROM tbl_renting_equipment_professionals WHERE professional_id = '$professional_id') ORDER BY total_user DESC;";

$result_renting_pager = mysqli_query($conn, $sql_renting_pager);


$number_of_result_renting_pagers = mysqli_num_rows($result_renting_pager);

//number of total pages available
$number_renting_pager_of_pages = ceil($number_of_result_renting_pagers/$results_renting_pager_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_renting_pager_number'])){
	$page_renting_pager = 1;
}else{
	$page_renting_pager = $_POST['page_renting_pager_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_renting_pager_page_first_result = ($page_renting_pager-1)*$results_renting_pager_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_renting_pager_pages = $number_renting_pager_of_pages - $page_renting_pager;

//get user equipment data starts
$sqlUserEquipment = "  SELECT *, IF(user_id = '$user_id' AND user_status = '$user_status', 1, 0) AS total_user FROM tbl_renting_equipment WHERE renting_equipment_id IN(SELECT renting_equipment_id FROM tbl_renting_equipment_professionals WHERE professional_id = '$professional_id') ORDER BY total_user DESC LIMIT ".$this_renting_pager_page_first_result.','.$results_renting_pager_per_page.";";
$resultUserEquipment = mysqli_query($conn, $sqlUserEquipment);

$responseUserEquipment = array();

while($row_user_equipment=mysqli_fetch_array($resultUserEquipment)){ 
$renting_equipment_id = $row_user_equipment[0];
$user_status = $row_user_equipment[3];
$user_id_sender = $row_user_equipment[1];

$responseSenderData = array();

if($user_status == "fundi"){
	
$sqlSender = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$user_id_sender' ORDER BY fundi_id DESC;";
$resultSender = mysqli_query($conn, $sqlSender);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultSender)){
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


	//Ratings data starts
	$responseFundiRatingsData = array();
	
	$response_ratings_main = array();
	//main starts
	$sql_ratings_home = " SELECT * FROM tbl_ratings_home ORDER BY ratings_home_id DESC;";
$result_ratings_home = mysqli_query($conn, $sql_ratings_home);

$response_ratings_home = array();

while($row_ratings_home=mysqli_fetch_array($result_ratings_home)){
	array_push($response_ratings_home, array("ratings_home_id"=>$row_ratings_home[0],"ratings_name"=>$row_ratings_home[1],"is_active"=>$row_ratings_home[2],"created"=>$row_ratings_home[3]));

}
//main ends

//stars starts
	$sql_rating_start = " SELECT * FROM tbl_rating_start ORDER BY star_id DESC;";
$result_rating_start = mysqli_query($conn, $sql_rating_start);

$response_rating_start = array();

while($row_rating_start=mysqli_fetch_array($result_rating_start)){
	array_push($response_rating_start, array("star_id"=>$row_rating_start[0],"star_text"=>$row_rating_start[1],"txt_hint_input"=>$row_rating_start[2],"created"=>$row_rating_start[3]));
}
//stars ends

//seller ratings starts
	$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' ORDER BY rating_id DESC;";
$result_seller_ratings = mysqli_query($conn, $sql_seller_ratings);

$number_of_rating_rows = mysqli_num_rows($result_seller_ratings);
$rating_count = 0;
while($row_seller_rating=mysqli_fetch_array($result_seller_ratings)){
	$rating_count = ($row_seller_rating[3]/$number_of_rating_rows) + $rating_count;
}

$number_of_average_rating = ceil($rating_count);
//seller ratings ends
//SHOP RATING DETAILS STARTS
$tamarind_shop_ratings = [];
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id = '$fundi_id' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id') ORDER BY fundi_id DESC;";		
	
$result_rating_count = mysqli_query($conn, $sql_rating_count);

while($row_rating_count_data=mysqli_fetch_array($result_rating_count)){

  $total_rating = $row_rating_count_data['total_rating'];
  $total_user_rated = $row_rating_count_data['total_user_rated'];
//remainder stars

$full_star = $total_rating / $total_user_rated;

  $tamarind_shop_rating = [
    
    'total_user_rated' => $row_rating_count_data['total_user_rated'],
    'full_star' => ceil($full_star),
    'total_rating' => $row_rating_count_data['total_rating']
  ];
  $tamarind_shop_ratings[] = $tamarind_shop_rating;
}
//SHOP RATING DETAILS ENDS
array_push($responseFundiRatingsData, array("number_of_average_rating"=>$number_of_average_rating, "response_shop_ratings"=>json_encode(array("item_shop_ratings"=>$tamarind_shop_ratings)), "response_ratings_home"=>$response_ratings_home, "response_rating_start"=>$response_rating_start));

	//Ratings data ends  

//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	array_push($responseSenderData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "fundi_id"=>$row_mafundi[0],"shop_name"=>$row_mafundi[3],
	"fundi_profile"=>$row_mafundi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[9]),"fundi_email"=>$row_mafundi[11],"fund_phone"=>$row_mafundi[12],
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
}else{
    	//MTEJA DETAILS STARTS
$sql_mteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$user_id_sender' ORDER BY mteja_id DESC;";


$result_mteja = mysqli_query($conn, $sql_mteja);

$response_details_mteja = array();

while($row_mteja =mysqli_fetch_array($result_mteja)){
//get mteja address data starts
$sqlMtejaAddress = " SELECT * FROM tbl_mteja_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_mteja_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_mteja_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_mteja_address.wilaya_id WHERE mteja_id = '$user_id_sender' ORDER BY address_mteja_id  ASC;";
$resultMtejaAddress = mysqli_query($conn, $sqlMtejaAddress);

$responseMtejaAddress = array();

while($row_mteja_address=mysqli_fetch_array($resultMtejaAddress)){ 
$address_mteja_id = $row_mteja_address[0];

	array_push($responseMtejaAddress, array("address_mteja_id"=>$row_mteja_address[0],"mteja_id"=>$row_mteja_address[1],"country_id"=>$row_mteja_address[2],"region_id"=>$row_mteja_address[3],
	"wilaya_id"=>$row_mteja_address[4],"country_name"=>$row_mteja_address[6], "regions"=>$row_mteja_address[11], "wilaya"=>$row_mteja_address[17]));
}
//get mteja address data ends	
		array_push($responseSenderData, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],
		"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],
		"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]), "mteja_status"=>$row_mteja[7],  "mteja_phone"=>$row_mteja[8], 
		"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10], "login_status"=>$row_mteja[11], "created"=>$row_mteja[12],"response_mteja_address"=>json_encode(array("item_mteja_address"=>$responseMtejaAddress))));
		
}

//MTEJA DETAILS ENDS
}
//get renting address data starts
$sqlRentingAddress = " SELECT * FROM tbl_renting_equipment_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_renting_equipment_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_renting_equipment_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_renting_equipment_address.wilaya_id WHERE renting_equipment_id = '$renting_equipment_id' ORDER BY renting_equipment_id ASC;";
$resultRentingAddress = mysqli_query($conn, $sqlRentingAddress);

$responseRentingAddress = array();

while($row_renting_address=mysqli_fetch_array($resultRentingAddress)){ 
$address_id = $row_renting_address[0];

	array_push($responseRentingAddress, array("renting_equipment_address_id"=>$row_renting_address[0],"renting_equipment_id"=>$row_renting_address[1],"country_id"=>$row_renting_address[2],"region_id"=>$row_renting_address[3],
	"wilaya_id"=>$row_renting_address[4],"place"=>$row_renting_address[5],"country_name"=>$row_renting_address[7], "regions"=>$row_renting_address[12], "wilaya"=>$row_renting_address[18]));
}
//get renting address data ends
//get renting professional data starts
$sqlRentingProfessional = " SELECT * FROM tbl_renting_equipment_professionals INNER JOIN tbl_renting_equipment_category ON tbl_renting_equipment_category.professional_id = tbl_renting_equipment_professionals.professional_id WHERE renting_equipment_id = '$renting_equipment_id' ORDER BY renting_equipment_id ASC;";
$resultRentingProfessional = mysqli_query($conn, $sqlRentingProfessional);

$responseRentingProfessional = array();

while($row_renting_professional=mysqli_fetch_array($resultRentingProfessional)){ 
$address_id = $row_renting_professional[0];

	array_push($responseRentingProfessional, array("renting_equipment_professional_id"=>$row_renting_professional[0],
    "renting_equipment_id"=>$row_renting_professional[1],"professional_id"=>$row_renting_professional[2],"professional"=>$row_renting_professional[3],
	"is_active"=>$row_renting_professional[4],"professional_hint"=>$row_renting_professional[5],"professional_header"=>$row_renting_professional[6],
	"professional_btn"=>$row_renting_professional[7]));
}
//get renting professional data ends

//get renting images data starts
$sqlRentingImages = " SELECT * FROM tbl_renting_equipment_images WHERE renting_equipment_id = '$renting_equipment_id' ORDER BY renting_equipment_image_id ASC;";
$resultRentingImages = mysqli_query($conn, $sqlRentingImages);

$responseRentingImages = array();

while($row_response_renting_images=mysqli_fetch_array($resultRentingImages)){ 
$renting_image_id = $row_response_renting_images[0];

	array_push($responseRentingImages, array("renting_equipment_image_id"=>$row_response_renting_images[0],
    "renting_equipment_id"=>$row_response_renting_images[1],"renting_equipment_url"=>$row_response_renting_images[2], "renting_equipment_rgb"=>get_decode_color_pass_saved($row_response_renting_images[3]), "renting_equipment_thumb_color"=>$row_response_renting_images[4]));
}
//get renting images data ends
//MAFUNDI STARTS
$responseFundiData = array();
// WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id')

	$sqlMafundi = " SELECT * FROM tbl_renting_equipment_mafundi INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_renting_equipment_mafundi.fundi_id WHERE renting_equipment_id = '$renting_equipment_id' ORDER BY renting_equipment_fundi_id DESC ;";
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


//Ratings data starts
$responseFundiRatingsData = array();

$response_ratings_main = array();
//main starts
$sql_ratings_home = " SELECT * FROM tbl_ratings_home ORDER BY ratings_home_id DESC;";
$result_ratings_home = mysqli_query($conn, $sql_ratings_home);

$response_ratings_home = array();

while($row_ratings_home=mysqli_fetch_array($result_ratings_home)){
array_push($response_ratings_home, array("ratings_home_id"=>$row_ratings_home[0],"ratings_name"=>$row_ratings_home[1],"is_active"=>$row_ratings_home[2],"created"=>$row_ratings_home[3]));

}
//main ends

//stars starts
$sql_rating_start = " SELECT * FROM tbl_rating_start ORDER BY star_id DESC;";
$result_rating_start = mysqli_query($conn, $sql_rating_start);

$response_rating_start = array();

while($row_rating_start=mysqli_fetch_array($result_rating_start)){
array_push($response_rating_start, array("star_id"=>$row_rating_start[0],"star_text"=>$row_rating_start[1],"txt_hint_input"=>$row_rating_start[2],"created"=>$row_rating_start[3]));
}
//stars ends

//seller ratings starts
$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' ORDER BY rating_id DESC;";
$result_seller_ratings = mysqli_query($conn, $sql_seller_ratings);

$number_of_rating_rows = mysqli_num_rows($result_seller_ratings);
$rating_count = 0;
while($row_seller_rating=mysqli_fetch_array($result_seller_ratings)){
$rating_count = ($row_seller_rating[3]/$number_of_rating_rows) + $rating_count;
}

$number_of_average_rating = ceil($rating_count);
//seller ratings ends
//SHOP RATING DETAILS STARTS
$tamarind_shop_ratings = [];
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id = '$fundi_id' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id') ORDER BY fundi_id DESC;";		

$result_rating_count = mysqli_query($conn, $sql_rating_count);

while($row_rating_count_data=mysqli_fetch_array($result_rating_count)){

$total_rating = $row_rating_count_data['total_rating'];
$total_user_rated = $row_rating_count_data['total_user_rated'];
//remainder stars

$full_star = $total_rating / $total_user_rated;

$tamarind_shop_rating = [

'total_user_rated' => $row_rating_count_data['total_user_rated'],
'full_star' => ceil($full_star),
'total_rating' => $row_rating_count_data['total_rating']
];
$tamarind_shop_ratings[] = $tamarind_shop_rating;
}
//SHOP RATING DETAILS ENDS
array_push($responseFundiRatingsData, array("number_of_average_rating"=>$number_of_average_rating, "response_shop_ratings"=>json_encode(array("item_shop_ratings"=>$tamarind_shop_ratings)), "response_ratings_home"=>$response_ratings_home, "response_rating_start"=>$response_rating_start));

//Ratings data ends  

//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

array_push($responseFundiData, array("renting_equipment_fundi_id"=>$row_mafundi[0], "renting_equipment_id"=>$row_mafundi[1], "fundi_id"=>$row_mafundi[2], "fundi_cost"=>$row_mafundi[3], "fundi_full_name"=>$row_mafundi[5],
		"fundi_last_name"=>$row_mafundi[6], "shop_name"=>$row_mafundi[7], "fundi_profile"=>$row_mafundi[12],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[13]), "fundi_email"=>$row_mafundi[15],"fund_phone"=>$row_mafundi[16],
"fundi_thumb_color"=>$row_mafundi[17], 'token'=>$row_mafundi[18], "fundi_mahali_kazi"=>$row_mafundi[20], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
//MAFUNDI ENDS
	array_push($responseUserEquipment, array("remained_pages"=>$remained_renting_pager_pages, "number_of_pages"=>$number_renting_pager_of_pages, "renting_equipment_id"=>$row_user_equipment[0],"user_id"=>$row_user_equipment[1], "equipment_name"=>$row_user_equipment[2], "user_status"=>$row_user_equipment[3],"condition_disc"=>$row_user_equipment[4],
	"condition_option"=>$row_user_equipment[5],"equipment_cost"=>$row_user_equipment[6], "equipment_cost_option"=>$row_user_equipment[7], 
    "phone_number"=>$row_user_equipment[8], "professional_cost_option"=>$row_user_equipment[9], "professional_option"=>$row_user_equipment[10], 
    "supervisor_cost"=>$row_user_equipment[11], "supervisor_option"=>$row_user_equipment[12], "total_user"=>$row_user_equipment['total_user'], "response_renting_sender"=>json_encode(array("item_renting_sender"=>$responseSenderData)),
    "response_renting_sender"=>json_encode(array("item_renting_sender"=>$responseSenderData)),
    "response_renting_mafundi"=>json_encode(array("item_renting_mafundi"=>$responseFundiData)),
    "response_renting_address"=>json_encode(array("item_renting_address"=>$responseRentingAddress)),
     "response_renting_images"=>json_encode(array("item_renting_images"=>$responseRentingImages))));
}
//get user equipment data ends	

	
	array_push($responseRentingData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "professional_id"=>$row_renting[0],"professional"=>$row_renting[1],
	"is_active"=>$row_renting[2],"professional_hint"=>$row_renting[3],"professional_header"=>$row_renting[4],"professional_btn"=>$row_renting[5],
	"created"=>$row_renting[6], "responseUserEquipment"=>json_encode(array("item_response_user_equipment"=>$responseUserEquipment))));
}

echo json_encode(array("itemsRentingData"=>$responseRentingData));

}else{
	$responseRentingData = array();
		array_push($responseRentingData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsRentingData"=>$responseRentingData));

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
function get_decode_mafundi_pass_saved($mafundi_code){
    $tamarind_colors = array();
  
    $color_object = json_decode($mafundi_code, true);
   
    array_push($tamarind_colors , array('fundi_id' => $color_object['fundi_id']));
  
    return json_encode($tamarind_colors);
  }
?>