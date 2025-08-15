<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];


$sql_fundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;";


$result_fundi = mysqli_query($conn, $sql_fundi);

$response_fundi = array();

while($row_fundi =mysqli_fetch_array($result_fundi)){
	$fundi_id = $row_fundi[0];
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
//get fundi professional data starts
$sqlFundiProfessional = " SELECT * FROM tbl_fundi_registered_professional INNER JOIN tbl_fundi_professional ON tbl_fundi_professional.professional_id = tbl_fundi_registered_professional.professional_id WHERE fundi_id = '$fundi_id' ORDER BY fundi_reg_pro_id ASC;";
$resultFundiProfessional = mysqli_query($conn, $sqlFundiProfessional);

$responseFundiProfessional = array();

while($row_fundi_professional=mysqli_fetch_array($resultFundiProfessional)){ 
$address_id = $row_fundi_professional[0];

	array_push($responseFundiProfessional, array("fundi_reg_pro_id"=>$row_fundi_professional[0],"fundi_id"=>$row_fundi_professional[1],"professional_id"=>$row_fundi_professional[2], "professional"=>$row_fundi_professional[5]));
}
//get fundi professional data ends	

$responseFundiRatingsData = array();
	
	//Ratings data starts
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
		array_push($response_fundi, array("fundi_id"=>$row_fundi[0],"fundi_full_name"=>$row_fundi[1],
		"fundi_last_name"=>$row_fundi[2],"shop_name"=>$row_fundi[3], "username"=>$row_fundi[4], "fundi_profile"=>$row_fundi[8], 
		"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[9]), "fundi_status"=>$row_fundi[10],  "fundi_email"=>$row_fundi[11], 
		"fund_phone"=>$row_fundi[12], "fundi_thumb_color"=>$row_fundi[13], "token"=>$row_fundi[14], "login_status"=>$row_fundi[15], "fundi_mahali_kazi"=>$row_fundi[16], "created"=>$row_fundi[17], 
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),
		"response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), "responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
		"response_fundi_professional"=>json_encode(array("item_fundi_professional"=>$responseFundiProfessional))));
		
}	


echo json_encode(array( "itemsFundi"=>$response_fundi));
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