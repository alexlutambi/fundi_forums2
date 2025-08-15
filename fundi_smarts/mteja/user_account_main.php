<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['mteja_id']) && isset($_POST['notification_id'])){
	$notification_id = $_POST['notification_id'];
    $mteja_id = $_POST['mteja_id'];
	$results_per_page = $_POST['results_per_page'];
	//MTEJA DETAILS STARTS
$sql_mteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;";


$result_mteja = mysqli_query($conn, $sql_mteja);

$response_details_mteja = array();

while($row_mteja =mysqli_fetch_array($result_mteja)){
//get mteja address data starts
$sqlMtejaAddress = " SELECT * FROM tbl_mteja_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_mteja_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_mteja_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_mteja_address.wilaya_id WHERE mteja_id = '$mteja_id' ORDER BY address_mteja_id  ASC;";
$resultMtejaAddress = mysqli_query($conn, $sqlMtejaAddress);

$responseMtejaAddress = array();

while($row_mteja_address=mysqli_fetch_array($resultMtejaAddress)){ 
$address_mteja_id = $row_mteja_address[0];

	array_push($responseMtejaAddress, array("address_mteja_id"=>$row_mteja_address[0],"mteja_id"=>$row_mteja_address[1],"country_id"=>$row_mteja_address[2],"region_id"=>$row_mteja_address[3],
	"wilaya_id"=>$row_mteja_address[4],"country_name"=>$row_mteja_address[6], "regions"=>$row_mteja_address[11], "wilaya"=>$row_mteja_address[17]));
}
//get mteja address data ends	
		array_push($response_details_mteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],
		"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],
		"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]), "mteja_status"=>$row_mteja[7],  "mteja_phone"=>$row_mteja[8], 
		"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10], "login_status"=>$row_mteja[11], "created"=>$row_mteja[12],"response_mteja_address"=>json_encode(array("item_mteja_address"=>$responseMtejaAddress))));
		
}

//MTEJA DETAILS ENDS
//FUNDI OMBA KAZI STARTS
	$sql_fundi_omba_kazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_omba_kazi WHERE 
	hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id' AND (SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0)) AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id')))  ORDER BY fundi_id DESC;";

$result_fundi_omba_kazi = mysqli_query($conn, $sql_fundi_omba_kazi);


$number_fundi_omba_kazi_of_results = mysqli_num_rows($result_fundi_omba_kazi);

//number of total pages available
$number_fundi_omba_kazi_of_pages = ceil($number_fundi_omba_kazi_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_fundi_omba_kazi = 1;
}else{
	$page_fundi_omba_kazi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_fundi_omba_kazi_page_first_result = ($page_fundi_omba_kazi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_fundi_omba_kazi_pages = $number_fundi_omba_kazi_of_pages - $page_fundi_omba_kazi;

	$response_fundi_omba_kazi_data = array();
	
		$sql_fundi_omba_kazi_requests = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_omba_kazi WHERE 
	hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id' AND (SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0)) AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id')))  ORDER BY fundi_id DESC LIMIT ".$this_fundi_omba_kazi_page_first_result.','.$results_per_page.";";
$result_fundi_omba_kazi_requests = mysqli_query($conn, $sql_fundi_omba_kazi_requests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($result_fundi_omba_kazi_requests)){
$fundi_id_omba_kazi = $row_requests[0];

//fundi omba kazi maelezo starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id_omba_kazi' AND hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id') ORDER BY omba_kazi_id ASC;";
$resultOmbaKazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($resultOmbaKazi)){ 
$hitaji_fundi_id = $row_omba_kazi[2];
//KAZI ZINAZOFANANA DETAILS STARTS

	$results_per_page_pager = 10;
$sql_pager = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id_omba_kazi' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC;";

$result_pager = mysqli_query($conn, $sql_pager);


$number_of_results_pager = mysqli_num_rows($result_pager);

//number of total pages available
$number_of_pages_pager = ceil($number_of_results_pager/$results_per_page_pager);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_pager = 1;
}else{
	$page_pager = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_pager = ($page_pager-1)*$results_per_page_pager;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_pager = $number_of_pages_pager - $page_pager;

$sql_kazi_zinazofanana = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id_omba_kazi' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC LIMIT ".$this_page_first_result_pager.','.$results_per_page_pager.";";


$result_kazi_zinazofanana = mysqli_query($conn, $sql_kazi_zinazofanana);

$response_kazi_zinazofanana = array();

while($row_kazi_zinazofanana =mysqli_fetch_array($result_kazi_zinazofanana)){

		array_push($response_kazi_zinazofanana, array("kazi_omba_zilizopita_images_id"=>$row_kazi_zinazofanana[0],"omba_kazi_id"=>$row_kazi_zinazofanana[1],
		"kazi_omba_zilizopita_url"=>$row_kazi_zinazofanana[2],
		"kazi_omba_zilizopita_rgb"=>get_decode_color_pass_saved($row_kazi_zinazofanana[3]), "kazi_omba_zilizopita_color"=>$row_kazi_zinazofanana[4]));
				
}

//KAZI ZINAZOFANANA DETAILS ENDS

//get mafundi total starts
$sqlMafundiTotal = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id = '$hitaji_fundi_id')) ORDER BY fundi_id ASC;";
$result_mafundi_total = mysqli_query($conn, $sqlMafundiTotal);

//get mafundi total ends
//get kazi walio omba starts
$sqlMafundiWalioOmbaKazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id') AND 
fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id = '$hitaji_fundi_id')) ORDER BY fundi_id ASC;";

$result_mafundi_walio_omba_total = mysqli_query($conn, $sqlMafundiWalioOmbaKazi);

//get kazi walio omba ends
//get kazi imechukuliwa data starts
$sqlKaziImechukuliwa = " SELECT * FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY kazi_imechukuliwa_id ASC;";
$result_kazi_imechukuliwa = mysqli_query($conn, $sqlKaziImechukuliwa);

$responseKaziImechukuliwa = array();

while($row_kazi_imechukuliwa=mysqli_fetch_array($result_kazi_imechukuliwa)){ 
$omba_kazi_id = $row_kazi_imechukuliwa[0];

	array_push($responseKaziImechukuliwa, array("kazi_imechukuliwa_id"=>$row_kazi_imechukuliwa[0],"fundi_id"=>$row_kazi_imechukuliwa[1],"hitaji_fundi_id"=>$row_kazi_imechukuliwa[2],"created"=>$row_kazi_imechukuliwa[3]));
}
//get kazi imechukuliwa data ends

//fundi alie pata kazi starts
	$sql_fundi_alie_pata_kazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY fundi_id DESC;";
$result_fundi_alie_pata_kazi = mysqli_query($conn, $sql_fundi_alie_pata_kazi);

$response_result_fundi_alie_pata_kazi = array();

while($row_fundi_alie_pata_kazi=mysqli_fetch_array($result_fundi_alie_pata_kazi)){
	$fundi_id_pata_kazi = $row_fundi_alie_pata_kazi[0];
	
	//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_pata_kazi' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	array_push($response_result_fundi_alie_pata_kazi, array("fundi_id"=>$row_fundi_alie_pata_kazi[0],"shop_name"=>$row_fundi_alie_pata_kazi[3],"fundi_profile"=>$row_fundi_alie_pata_kazi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi_alie_pata_kazi[9]),"fundi_email"=>$row_fundi_alie_pata_kazi[11],"fund_phone"=>$row_fundi_alie_pata_kazi[12],"fundi_thumb_color"=>$row_fundi_alie_pata_kazi[13], 'token'=>$row_fundi_alie_pata_kazi[14], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo))));

}
//fundi alie pata kazi ends

	array_push($responseOmbaKazi, array("omba_kazi_id"=>$row_omba_kazi[0], "total_alio_omba_mfundi"=> mysqli_num_rows($result_mafundi_walio_omba_total), "total_mfundi"=> mysqli_num_rows($result_mafundi_total), "fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"ombi_maelezo"=>$row_omba_kazi[3],
	"created"=>$row_omba_kazi[4], "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)), 
	"response_fundi_alie_pata_kazi"=>json_encode(array("item_fundi_alie_pata_kazi"=>$response_result_fundi_alie_pata_kazi)),
	"response_kazi_zinazofanana"=>json_encode(array("item_kazi_zinazofanana"=>$response_kazi_zinazofanana))));
}

//fundi omba kazi maelezo ends
//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$fundi_id_omba_kazi' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get fundi budget data starts
$sqlFundiBudget = " SELECT * FROM tbl_fundi_omba_kazi_budget INNER JOIN tbl_fundi_budget ON tbl_fundi_budget.fundi_budget_id = tbl_fundi_omba_kazi_budget.fundi_budget_id INNER JOIN tbl_price_currency ON tbl_price_currency.price_currency_id = tbl_fundi_budget.price_currency_id WHERE tbl_fundi_omba_kazi_budget.omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id_omba_kazi' AND hitaji_fundi_id = '$hitaji_fundi_id' ) ORDER BY omba_kazi_budget_id ASC;";
$resultFundiBudget = mysqli_query($conn, $sqlFundiBudget);

$responseFundiBudget = array();

while($row_fundi_budget=mysqli_fetch_array($resultFundiBudget)){ 

	array_push($responseFundiBudget, array("omba_kazi_budget_id"=>$row_fundi_budget[0],"omba_kazi_id"=>$row_fundi_budget[1],"fundi_budget_id"=>$row_fundi_budget[2],"fundi_budget"=>$row_fundi_budget[4],"price_currency"=>$row_fundi_budget[9]));
}
//get fundi budget data ends	
//get mteja kazi data starts
$sqlMtejaKazi = " SELECT * FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_id DESC;";
$resultMtejaKazi = mysqli_query($conn, $sqlMtejaKazi);

$responseMtejaKazi = array();

while($row_mteja_kazi=mysqli_fetch_array($resultMtejaKazi)){ 
$hitaji_fundi_id = $row_mteja_kazi[0];

	array_push($responseMtejaKazi, array("tatizo_maelezo"=>$row_mteja_kazi[4]));
}
//get mteja kazi data ends	

	//get mteja data starts
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 

	array_push($responseMteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]),"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10]));
}
//get mteja data ends	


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
	$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id_omba_kazi' ORDER BY rating_id DESC;";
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
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id = '$fundi_id_omba_kazi' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id_omba_kazi') ORDER BY fundi_id DESC;";		
	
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
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_omba_kazi' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	
	array_push($response_fundi_omba_kazi_data, array("remained_pages"=>$remained_fundi_omba_kazi_pages,"number_of_pages"=>$number_fundi_omba_kazi_of_pages, "fundi_id"=>$row_requests[0],"shop_name"=>$row_requests[3],"fundi_profile"=>$row_requests[8],"fundi_rgb"=>get_decode_color_pass_saved($row_requests[9]),"fundi_email"=>$row_requests[11],"fund_phone"=>$row_requests[12],"fundi_thumb_color"=>$row_requests[13], 'token'=>$row_requests[14], "fundi_mahali_kazi"=>$row_requests[16], "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
	"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "responseOmbaKazi"=>json_encode(array("item_fundi_omba_kazi"=>$responseOmbaKazi)),
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)), "response_fundi_budget"=>json_encode(array("item_fundi_budget"=>$responseFundiBudget)), "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_mteja_kazi"=>json_encode(array("item_mteja_kazi"=>$responseMtejaKazi))));
}
//FUNDI OMBA KAZI ENDS

//get total new sokoni starts
$sql_new_sokoni = " SELECT * FROM tbl_sokoni_fundi WHERE professional_id IN(SELECT professional_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id') AND 
sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_seen_mteja WHERE mteja_id = '$mteja_id') AND sokoni_id IN(SELECT sokoni_id  FROM tbl_sokoni_mnunuzi WHERE mnunuzi_mteja = 1) ORDER BY sokoni_id ASC;";
$result_new_sokoni = mysqli_query($conn, $sql_new_sokoni);

//get total new sokoni ends
//get total new sokoni replay starts
$sql_new_sokoni_replay = " SELECT * FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id') AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_delete_replay_hitaji_fundi WHERE mteja_id = '$mteja_id') AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_replay_id ASC;";
$result_new_sokoni_replay = mysqli_query($conn, $sql_new_sokoni_replay);

//get total new sokoni replay ends
//FUNDI  HITAJI SOKONI STARTS

$sql_hitaji_sokoni_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, 
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_fundi_id DESC;";

$result_hitaji_sokoni_fundi = mysqli_query($conn, $sql_hitaji_sokoni_fundi);


$number_of_results_hitaji_sokoni_fundi = mysqli_num_rows($result_hitaji_sokoni_fundi);

//number of total pages available
$number_of_pages_hitaji_sokoni_fundi = ceil($number_of_results_hitaji_sokoni_fundi/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_hitaji_sokoni_fundi = 1;
}else{
	$page_hitaji_sokoni_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_hitaji_sokoni_fundi = ($page_hitaji_sokoni_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_hitaji_sokoni_fundi = $number_of_pages_hitaji_sokoni_fundi - $page_hitaji_sokoni_fundi;

	$responseFundiHitajaSokoniData = array();

	$sqlFundiHitajaSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, 
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_fundi_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_fundi.','.$results_per_page.";";

$resultFundiHitajaSokoniData = mysqli_query($conn, $sqlFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultFundiHitajaSokoniData)){
$sokoni_hitaji_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$fundi_id_list = $row_fundi_hitaja_sokoni_mafundi[1];


if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = '$sokoni_hitaji_fundi_id' AND mteja_id = '$mteja_id' ORDER BY sokoni_hitaji_fundi_mteja_seen_id DESC;")) == 0){
if(mysqli_query($conn, " INSERT INTO tbl_sokoni_hitaji_fundi_seen_mteja(sokoni_hitaji_fundi_id, mteja_id) VALUES('$sokoni_hitaji_fundi_id', '$mteja_id') ;")){
	
}	
}

$responseFundiData = array();

		$sqlMafundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id_list' ORDER BY fundi_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$fundi_id_address = $row_mafundi[0];


//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$fundi_id_address' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_address' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends


	array_push($responseFundiData, array("fundi_id"=>$row_mafundi[0],"shop_name"=>$row_mafundi[3],
	"fundi_profile"=>$row_mafundi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[9]),"fundi_email"=>$row_mafundi[11],"fund_phone"=>$row_mafundi[12],
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
//get fundi data ends

//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_sokoni_fundi_product_hitaji_images WHERE sokoni_hitaji_fundi_id = '$sokoni_hitaji_fundi_id' ORDER BY sokoni_hitaji_fundi_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_hitaji_fundi_image_id"=>$row_fundi_hitaji_images[0],"sokoni_hitaji_fundi_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
	array_push($responseFundiHitajaSokoniData, array("remained_pages"=>$remained_pages_hitaji_sokoni_fundi,"number_of_pages"=>$number_of_pages_hitaji_sokoni_fundi, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[4],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[5], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[6], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[7],"created"=>$row_fundi_hitaja_sokoni_mafundi[8], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
	"total_fundi_new_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_new_replay'], 
	"total_mteja_new_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_new_replay'], 
	"total_fundi_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_replay'], "total_mteja_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_replay'], "total_mteja_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_seen'], "total_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_seen'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_fundi_hitaji_image"=>json_encode(array("item_fundi_hitaji_image"=>$responseFundiHitajiImage))));
}
//FUNDI HITAJI SOKONI ENDS

//FUNDI REPLAY TO USER STARTS
$sql_fundi_replay_to_user = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_replay_id DESC;";

$result_fundi_replay_to_user = mysqli_query($conn, $sql_fundi_replay_to_user);


$number_fundi_replay_to_user_of_results = mysqli_num_rows($result_fundi_replay_to_user);

//number of total pages available
$number_fundi_replay_to_user_of_pages = ceil($number_fundi_replay_to_user_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_fundi_replay_to_user = 1;
}else{
	$page_fundi_replay_to_user = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_fundi_replay_to_user_page_first_result = ($page_fundi_replay_to_user-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_fundi_replay_to_user_pages = $number_fundi_replay_to_user_of_pages - $page_fundi_replay_to_user;

$sql_fundi_replay_to_user_sokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_hitaji_replay_id DESC LIMIT ".$this_fundi_replay_to_user_page_first_result.','.$results_per_page.";";
$result_fundi_replay_to_user_sokoni = mysqli_query($conn, $sql_fundi_replay_to_user_sokoni);

$response_fundi_replay_to_user_sokoni = array();

while($row_sokoni=mysqli_fetch_array($result_fundi_replay_to_user_sokoni)){ 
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
	array_push($response_fundi_replay_to_user_sokoni, array("remained_pages"=>$remained_fundi_replay_to_user_pages,"number_of_pages"=>$number_fundi_replay_to_user_of_pages, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_replay_id"=>$row_sokoni[0],"fundi_id"=>$row_sokoni[1],
	"sokoni_hitaji_id"=>$row_sokoni[2],"professional_id"=>$row_sokoni[3],"kifaa_aina_id"=>$row_sokoni[4],
	"sokoni_maelezo"=>$row_sokoni[5],"bidhaa_price"=>$row_sokoni[6],"product_condition"=>$row_sokoni[7],"is_active"=>$row_sokoni[8],"bidhaa_name_model"=>$row_sokoni[9], "created"=>$row_sokoni[10], "aina_kifaa"=>$row_sokoni['aina_kifaa'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//FUNDI REPLAY TO USER ENDS


//SOKONI NEW PRODUCTS STARTS
$sql_sokoni_new_products = "  SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_fundi WHERE is_active = 1 AND 
sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_deleted_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_id DESC;";

$result_sokoni_new_products = mysqli_query($conn, $sql_sokoni_new_products);


$number_sokoni_new_products_of_results = mysqli_num_rows($result_sokoni_new_products);

//number of total pages available
$number_sokoni_new_products_of_pages = ceil($number_sokoni_new_products_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_sokoni_new_products = 1;
}else{
	$page_sokoni_new_products = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_sokoni_new_products_page_first_result = ($page_sokoni_new_products-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_sokoni_new_products_pages = $number_sokoni_new_products_of_pages - $page_sokoni_new_products;

$sql_fundi_sokoni_new_products = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_fundi.kifaa_aina_id) AS aina_kifaa, 
((SELECT COUNT(*) FROM tbl_sokoni_seen_fundi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id) + (SELECT COUNT(*) FROM tbl_sokoni_seen_mteja WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id)) AS total_seen FROM tbl_sokoni_fundi WHERE is_active = 1 AND
 sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_deleted_mteja WHERE mteja_id = '$mteja_id') ORDER BY sokoni_id DESC LIMIT ".$this_sokoni_new_products_page_first_result.','.$results_per_page.";";
$result_fundi_sokoni_new_products = mysqli_query($conn, $sql_fundi_sokoni_new_products);

$response_fundi_sokoni_new_products = array();

while($row_sokoni=mysqli_fetch_array($result_fundi_sokoni_new_products)){ 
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
	array_push($response_fundi_sokoni_new_products, array("remained_pages"=>$remained_sokoni_new_products_pages,"number_of_pages"=>$number_sokoni_new_products_of_pages, "code"=>"data_available", "message"=>"data available", "sokoni_id"=>$row_sokoni[0],"fundi_id"=>$row_sokoni[1],
	"professional_id"=>$row_sokoni[2],"kifaa_aina_id"=>$row_sokoni[3],"sokoni_maelezo"=>$row_sokoni[4],
	"bidhaa_price"=>$row_sokoni[5],"product_condition"=>$row_sokoni[6],"is_active"=>$row_sokoni[7], "bidhaa_name_model"=>$row_sokoni[8],"created"=>$row_sokoni[9], "aina_kifaa"=>$row_sokoni['aina_kifaa'], "total_seen"=>$row_sokoni['total_seen'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//SOKONI NEW PRODUCTS ENDS

//FUNDI NUNUA OFFER STARS
$sql_fundi_nunua_offer = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_offer_fundi INNER JOIN tbl_mafundi ON tbl_sokoni_uza_kwa_fundi_offer_fundi.fundi_id = tbl_mafundi.fundi_id WHERE sokoni_uza_kwa_fundi_id IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE mteja_id = '$mteja_id') ORDER BY sokoni_uza_kwa_fundi_offer_id DESC;";

$result_fundi_nunua_offer = mysqli_query($conn, $sql_fundi_nunua_offer);


$number_fundi_nunua_offer_of_results = mysqli_num_rows($result_fundi_nunua_offer);

//number of total pages available
$number_fundi_nunua_offer_of_pages = ceil($number_fundi_nunua_offer_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_fundi_nunua_offer = 1;
}else{
	$page_fundi_nunua_offer = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_fundi_nunua_offer_page_first_result = ($page_fundi_nunua_offer-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_fundi_nunua_offer_pages = $number_fundi_nunua_offer_of_pages - $page_fundi_nunua_offer;

		$sql_fundi_nunua_offer_mafundi = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_offer_fundi INNER JOIN tbl_mafundi ON tbl_sokoni_uza_kwa_fundi_offer_fundi.fundi_id = tbl_mafundi.fundi_id WHERE sokoni_uza_kwa_fundi_id IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE mteja_id = '$mteja_id') ORDER BY sokoni_uza_kwa_fundi_offer_id DESC LIMIT ".$this_fundi_nunua_offer_page_first_result.','.$results_per_page.";";
$result_fundi_nunua_offer_mafundi = mysqli_query($conn, $sql_fundi_nunua_offer_mafundi);

	$response_fundi_nunua_offer_data = array();
	
//get mteja request data starts
while($row_fundi_offer =mysqli_fetch_array($result_fundi_nunua_offer_mafundi)){
	$sokoni_uza_kwa_fundi_offer_id = $row_fundi_offer[0];
	$sokoni_uza_kwa_fundi_id = $row_fundi_offer[1];
$fundi_id = $row_fundi_offer[7];
 
//get fundi offer data ends	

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
//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_product_sokoni_uza_kwa_fundi_images WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' ORDER BY sokoni_uza_kwa_fundi_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_uza_kwa_fundi_image_id"=>$row_fundi_hitaji_images[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
	array_push($response_fundi_nunua_offer_data, array("remained_pages"=>$remained_fundi_nunua_offer_pages,"number_of_pages"=>$number_fundi_nunua_offer_of_pages,"sokoni_uza_kwa_fundi_offer_id"=>$row_fundi_offer[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_offer[1],"fundi_id"=>$row_fundi_offer[2],"offer_maelezo"=>$row_fundi_offer[3],
	"offer_price"=>$row_fundi_offer[4],"is_user_seen"=>$row_fundi_offer[5], 
	"created"=>$row_fundi_offer[6],"shop_name"=>$row_fundi_offer[10],
	"fundi_profile"=>$row_fundi_offer[15],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi_offer[16]),"fundi_email"=>$row_fundi_offer[18],"fund_phone"=>$row_fundi_offer[19],
	"fundi_thumb_color"=>$row_fundi_offer[20], 'token'=>$row_fundi_offer[21], "fundi_mahali_kazi"=>$row_fundi_offer[23], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)), 
	"response_mteja_uza_kwa_fundi_image"=>json_encode(array("item_mteja_uza_kwa_fundi_image"=>$responseFundiHitajiImage))));
}
//FUNDI NUNUA OFFER ENDS
//USER HITAJI FUNDI STARTS
$sql_user_hitaji_fundi = " SELECT * FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id' ORDER BY hitaji_fundi_id DESC ;";

$result_user_hitaji_fundi = mysqli_query($conn, $sql_user_hitaji_fundi);


$number_user_hitaji_fundi_of_results = mysqli_num_rows($result_user_hitaji_fundi);

//number of total pages available
$number_user_hitaji_fundi_of_pages = ceil($number_user_hitaji_fundi_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_user_hitaji_fundi = 1;
}else{
	$page_user_hitaji_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_user_hitaji_fundi_page_first_result = ($page_user_hitaji_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_user_hitaji_fundi_pages = $number_user_hitaji_fundi_of_pages - $page_user_hitaji_fundi;

	$response_user_hitaji_fundi_data = array();
	
		$sqlUserHitajiFundiRequests = " SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umepata_Fundi', 'Fundi Hajapatikana') AS kazi_status FROM tbl_mteja_hitaji_fundi WHERE mteja_id = '$mteja_id' ORDER BY hitaji_fundi_id DESC LIMIT ".$this_user_hitaji_fundi_page_first_result.','.$results_per_page.";";
$resultUserHitajiFundiRequests = mysqli_query($conn, $sqlUserHitajiFundiRequests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($resultUserHitajiFundiRequests)){
$hitaji_fundi_id = $row_requests[0];
$mteja_id = $row_requests[1];
$kifaa_aina_id = $row_requests[3];
$professional_id = $row_requests[2];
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

//get images data starts
$sqlImages = " SELECT * FROM tbl_mteja_hitaji_fundi_images WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY hitaji_fundi_images_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("hitaji_fundi_images_id"=>$row_images[0],"hitaji_fundi_id"=>$row_images[1],"hitaji_fundi_url"=>$row_images[2],
	"hitaji_fundi_rgb"=>get_decode_color_pass_saved($row_images[3]),"hitaji_fundi_thumb_color"=>$row_images[4]));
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

//get omba kazi data starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id ASC;";
$result_omba_kazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($result_omba_kazi)){ 
$omba_kazi_id = $row_omba_kazi[0];

	array_push($responseOmbaKazi, array("omba_kazi_id"=>$row_omba_kazi[0],"fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"created"=>$row_omba_kazi[3]));
}
//get omba kazi data ends	
//get mafundi total starts
$sqlMafundiTotal = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id') ORDER BY fundi_id ASC;";
$result_mafundi_total = mysqli_query($conn, $sqlMafundiTotal);

//get mafundi total ends
//get kazi walio omba starts
$sqlMafundiWalioOmbaKazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_omba_kazi WHERE hitaji_fundi_id = '$hitaji_fundi_id') AND 
fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id') ORDER BY fundi_id ASC;";

$result_mafundi_walio_omba_total = mysqli_query($conn, $sqlMafundiWalioOmbaKazi);

//get kazi walio omba ends
//get kazi imechukuliwa data starts
$sqlKaziImechukuliwa = " SELECT * FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY kazi_imechukuliwa_id ASC;";
$result_kazi_imechukuliwa = mysqli_query($conn, $sqlKaziImechukuliwa);

$responseKaziImechukuliwa = array();

while($row_kazi_imechukuliwa=mysqli_fetch_array($result_kazi_imechukuliwa)){ 
$omba_kazi_id = $row_kazi_imechukuliwa[0];

	array_push($responseKaziImechukuliwa, array("kazi_imechukuliwa_id"=>$row_kazi_imechukuliwa[0],"fundi_id"=>$row_kazi_imechukuliwa[1],"hitaji_fundi_id"=>$row_kazi_imechukuliwa[2],"created"=>$row_kazi_imechukuliwa[3]));
}
//get kazi imechukuliwa data ends	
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
	$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY rating_id DESC;";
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
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id')) ORDER BY fundi_id DESC;";		
	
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
	
	//fundi alie pata kazi starts
	$sql_fundi_alie_pata_kazi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY fundi_id DESC;";
$result_fundi_alie_pata_kazi = mysqli_query($conn, $sql_fundi_alie_pata_kazi);

$response_result_fundi_alie_pata_kazi_2 = array();

while($row_fundi_alie_pata_kazi=mysqli_fetch_array($result_fundi_alie_pata_kazi)){
	$fundi_id_alie_pata_kazi = $row_fundi_alie_pata_kazi[0];
	
	//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id_alie_pata_kazi' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	array_push($response_result_fundi_alie_pata_kazi_2, array("fundi_id"=>$row_fundi_alie_pata_kazi[0],"shop_name"=>$row_fundi_alie_pata_kazi[3],"fundi_profile"=>$row_fundi_alie_pata_kazi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi_alie_pata_kazi[9]),"fundi_email"=>$row_fundi_alie_pata_kazi[11],"fund_phone"=>$row_fundi_alie_pata_kazi[12],"fundi_thumb_color"=>$row_fundi_alie_pata_kazi[13], 'token'=>$row_fundi_alie_pata_kazi[14], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo))));

}
//fundi alie pata kazi ends

	array_push($response_user_hitaji_fundi_data, array("remained_pages"=>$remained_user_hitaji_fundi_pages,"number_of_pages"=>$number_user_hitaji_fundi_of_pages, "total_alio_omba_mfundi"=> mysqli_num_rows($result_mafundi_walio_omba_total), "total_mfundi"=> mysqli_num_rows($result_mafundi_total), "hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],"created"=>$row_requests[5],"kazi_status"=>$row_requests[6],
	"response_fundi_alie_pata_kazi"=>json_encode(array("item_fundi_alie_pata_kazi"=>$response_result_fundi_alie_pata_kazi_2)), 
	"response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)), "response_address"=>json_encode(array("item_address"=>$responseAddress)),
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),"response_images"=>json_encode(array("item_images"=>$responseImages))));
}

//USER HITAJI FUNDI ENDS
$responseMtejaData = array();
		array_push($responseMtejaData, array("total_new_replay_sokoni"=>mysqli_num_rows($result_new_sokoni_replay),"total_new_sokoni"=>mysqli_num_rows($result_new_sokoni),
		"response_mteja_details_data"=>json_encode(array("item_mteja_details"=>$response_details_mteja)),
		"response_user_hitaji_fundi_data"=>json_encode(array("itemsUserHitajiFundiData"=>$response_user_hitaji_fundi_data)),
		"response_fundi_omba_kazi_data"=>json_encode(array("itemsFundiOmbaKaziData"=>$response_fundi_omba_kazi_data)),
		"response_fundi_hitaja_sokoni_data"=>json_encode(array("itemsFundiHitajaSokoniData"=>$responseFundiHitajaSokoniData)),
		"response_fundi_replay_to_user_sokoni_data"=>json_encode(array("itemsFundiReplayToUserSokoniData"=>$response_fundi_replay_to_user_sokoni)),
		"response_fundi_sokoni_new_products"=>json_encode(array("itemsFundiSokoniNewProductsData"=>$response_fundi_sokoni_new_products)),
		"response_fundi_nunua_offer_data"=>json_encode(array("itemsFundiNunuaOfferData"=>$response_fundi_nunua_offer_data))));

	echo json_encode(array("itemsMtejaData"=>$responseMtejaData));
	
}else{
	$responseMtejaData = array();
		array_push($responseMtejaData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsMtejaData"=>$responseMtejaData));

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