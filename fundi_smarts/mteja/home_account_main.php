<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['token'])){
	$notification_id = 0;
    $token = $_POST['token'];
	$results_per_page = $_POST['results_per_page'];

	//MTEJA DETAILS STARTS
$sql_mteja = " SELECT * FROM tbl_wateja WHERE token = '$token' ORDER BY mteja_id DESC;";


$result_mteja = mysqli_query($conn, $sql_mteja);

$response_details_mteja = array();

while($row_mteja =mysqli_fetch_array($result_mteja)){
//get mteja address data starts
$mteja_id = $row_mteja[0];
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
	hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token'))) AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')))) AND fundi_id NOT IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE 
	hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token'))) ORDER BY fundi_id DESC;";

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
	hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token'))) AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')))) AND fundi_id NOT IN(SELECT fundi_id FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE 
	hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token'))) ORDER BY fundi_id DESC LIMIT ".$this_fundi_omba_kazi_page_first_result.','.$results_per_page.";";
$result_fundi_omba_kazi_requests = mysqli_query($conn, $sql_fundi_omba_kazi_requests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($result_fundi_omba_kazi_requests)){
$fundi_id = $row_requests[0];

//fundi omba kazi maelezo starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id IN(SELECT hitaji_fundi_id FROM tbl_mteja_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY omba_kazi_id ASC;";
$resultOmbaKazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($resultOmbaKazi)){ 
$hitaji_fundi_id = $row_omba_kazi[2];
//KAZI ZINAZOFANANA DETAILS STARTS

	$results_per_page_pager = 10;
$sql_pager = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC;";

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

$sql_kazi_zinazofanana = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC LIMIT ".$this_page_first_result_pager.','.$results_per_page_pager.";";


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
	$fundi_id_pata_kazi = $row_fundi_alie_pata_kazi[1];
	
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
$sqlFundiAddress = " SELECT * FROM tbl_fundi_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_fundi_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_fundi_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_fundi_address.wilaya_id WHERE fundi_id = '$fundi_id' ORDER BY address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("address_id"=>$row_fundi_address[0],"fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get fundi budget data starts
$sqlFundiBudget = " SELECT * FROM tbl_fundi_omba_kazi_budget INNER JOIN tbl_fundi_budget ON tbl_fundi_budget.fundi_budget_id = tbl_fundi_omba_kazi_budget.fundi_budget_id INNER JOIN tbl_price_currency ON tbl_price_currency.price_currency_id = tbl_fundi_budget.price_currency_id WHERE tbl_fundi_omba_kazi_budget.omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ) ORDER BY omba_kazi_budget_id ASC;";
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
$sqlMteja = " SELECT * FROM tbl_wateja WHERE token = '$token' ORDER BY mteja_id ASC;";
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

	
	array_push($response_fundi_omba_kazi_data, array("remained_pages"=>$remained_fundi_omba_kazi_pages,"number_of_pages"=>$number_fundi_omba_kazi_of_pages, "fundi_id"=>$row_requests[0],"shop_name"=>$row_requests[3],"fundi_profile"=>$row_requests[8],"fundi_rgb"=>get_decode_color_pass_saved($row_requests[9]),"fundi_email"=>$row_requests[11],"fund_phone"=>$row_requests[12],"fundi_thumb_color"=>$row_requests[13], 'token'=>$row_requests[14], "fundi_mahali_kazi"=>$row_requests[16], "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
	"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "responseOmbaKazi"=>json_encode(array("item_fundi_omba_kazi"=>$responseOmbaKazi)),
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)), "response_fundi_budget"=>json_encode(array("item_fundi_budget"=>$responseFundiBudget)), "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_mteja_kazi"=>json_encode(array("item_mteja_kazi"=>$responseMtejaKazi))));
}
//FUNDI OMBA KAZI ENDS

//get total new sokoni starts
$sql_new_sokoni = " SELECT * FROM tbl_sokoni_fundi WHERE professional_id IN(SELECT professional_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) AND 
sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_seen_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) AND sokoni_id IN(SELECT sokoni_id  FROM tbl_sokoni_mnunuzi WHERE mnunuzi_mteja = 1) ORDER BY sokoni_id ASC;";
$result_new_sokoni = mysqli_query($conn, $sql_new_sokoni);

//get total new sokoni ends
//get total new sokoni replay starts
$sql_new_sokoni_replay = " SELECT * FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_delete_replay_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) AND sokoni_hitaji_replay_id NOT IN(SELECT sokoni_hitaji_replay_id FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_hitaji_replay_id ASC;";
$result_new_sokoni_replay = mysqli_query($conn, $sql_new_sokoni_replay);

//get total new sokoni replay ends
//FUNDI  HITAJI SOKONI STARTS

$sql_hitaji_sokoni_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, 
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_id DESC;";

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

	$sqlFundiHitajaSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, 
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_fundi.','.$results_per_page.";";

$resultFundiHitajaSokoniData = mysqli_query($conn, $sqlFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultFundiHitajaSokoniData)){
$sokoni_hitaji_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$fundi_id_list = $row_fundi_hitaja_sokoni_mafundi[1];


if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = '$sokoni_hitaji_fundi_id' AND mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token') ORDER BY sokoni_hitaji_fundi_mteja_seen_id DESC;")) == 0){

//get mteja request data starts
while($row_update_mafundi =mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_wateja WHERE token = '$token';"))){
$mteja_id = $row_update_mafundi[0];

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
tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_hitaji_replay_id DESC;";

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
tbl_sokoni_replay_hitaji_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_hitaji_replay_id DESC LIMIT ".$this_fundi_replay_to_user_page_first_result.','.$results_per_page.";";
$result_fundi_replay_to_user_sokoni = mysqli_query($conn, $sql_fundi_replay_to_user_sokoni);

$response_fundi_replay_to_user_sokoni = array();

while($row_sokoni=mysqli_fetch_array($result_fundi_replay_to_user_sokoni)){ 
$sokoni_hitaji_replay_id = $row_sokoni[0];
$fundi_id = $row_sokoni[1];
if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_replay_seen_hitaji_fundi WHERE sokoni_hitaji_replay_id = '$sokoni_hitaji_replay_id' ORDER BY sokoni_seen_hitaji_replay_id ASC;")) == 0){
		while($row_update_mafundi =mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_wateja WHERE token = '$token';"))){
$mteja_id = $row_update_mafundi[0];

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
sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_deleted_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_id DESC;";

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
 sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE sokoni_id = tbl_sokoni_fundi.sokoni_id AND mnunuzi_fundi = 1) AND sokoni_id NOT IN(SELECT sokoni_id FROM tbl_sokoni_deleted_mteja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_id DESC LIMIT ".$this_sokoni_new_products_page_first_result.','.$results_per_page.";";
$result_fundi_sokoni_new_products = mysqli_query($conn, $sql_fundi_sokoni_new_products);

$response_fundi_sokoni_new_products = array();

while($row_sokoni=mysqli_fetch_array($result_fundi_sokoni_new_products)){ 
$sokoni_id = $row_sokoni[0];
$fundi_id = $row_sokoni[1];
if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_seen_mteja WHERE sokoni_id = '$sokoni_id' AND mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token') ORDER BY sokoni_seen_id ASC;")) == 0){
		while($row_update_mafundi =mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM tbl_wateja WHERE token = '$token';"))){
$mteja_id = $row_update_mafundi[0];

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
$sql_fundi_nunua_offer = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_offer_fundi INNER JOIN tbl_mafundi ON tbl_sokoni_uza_kwa_fundi_offer_fundi.fundi_id = tbl_mafundi.fundi_id WHERE sokoni_uza_kwa_fundi_id IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_uza_kwa_fundi_offer_id DESC;";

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

		$sql_fundi_nunua_offer_mafundi = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_offer_fundi INNER JOIN tbl_mafundi ON tbl_sokoni_uza_kwa_fundi_offer_fundi.fundi_id = tbl_mafundi.fundi_id WHERE sokoni_uza_kwa_fundi_id IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token')) ORDER BY sokoni_uza_kwa_fundi_offer_id DESC LIMIT ".$this_fundi_nunua_offer_page_first_result.','.$results_per_page.";";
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


//FUNDI ACCOUNT DETAILS STARTS
//FUNDI NAVIGATION STARTS
$sql_fundi_account_top_nav = " SELECT *, IF(account_top_nav_code = 1, 'spare', IF(account_top_nav_code = 2, 'Material', 'Other')) AS 
nav_title, IF(account_top_nav_code = 1, (SELECT COUNT(*) FROM tbl_fundi_professional_nav WHERE professional_id 
IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token'))) , 0) AS 
display_check FROM tbl_fundi_account_top_nav WHERE is_active = 1 HAVING display_check > 0 ORDER BY account_top_nav_id DESC;";

$result_fundi_account_top_nav = mysqli_query($conn, $sql_fundi_account_top_nav);

$response_fundi_account_top_nav = array();

while($row_fundi_account_top_nav =mysqli_fetch_array($result_fundi_account_top_nav)){

		array_push($response_fundi_account_top_nav, array("account_top_nav_id"=>$row_fundi_account_top_nav[0],"account_top_nav_code"=>$row_fundi_account_top_nav[1],
		"is_active"=>$row_fundi_account_top_nav[2],"created"=>$row_fundi_account_top_nav[3], "nav_title"=>$row_fundi_account_top_nav[4], "display_check"=>$row_fundi_account_top_nav[5]));
		
}

//FUNDI NAVIGATION ENDS

//FUNDI DETAILS STARTS
$sql_fundi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY fundi_id DESC;";


$result_fundi = mysqli_query($conn, $sql_fundi);

$response_details_fundi = array();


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
	//get fundi kazi jumla data starts
$sqlFundiTotalKazis = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY fundi_kazi_jumla_id ASC;";
$resultFundiTotalKazis = mysqli_query($conn, $sqlFundiTotalKazis);

$responseFundiTotalKazis = array();

while($row_fundi_kazi_jumla=mysqli_fetch_array($resultFundiTotalKazis)){ 
$mteja_kazi_jumla_id = $row_fundi_kazi_jumla[0];

	array_push($responseFundiTotalKazis, array("mteja_kazi_jumla_id"=>$row_fundi_kazi_jumla[0],"fundi_id"=>$row_fundi_kazi_jumla[1],
		"total_kazi"=>$row_fundi_kazi_jumla[2]));
}
//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends
//get fundi kazi jumla data ends
		array_push($response_details_fundi, array("fundi_id"=>$row_fundi[0],"fundi_full_name"=>$row_fundi[1],
		"fundi_last_name"=>$row_fundi[2],"shop_name"=>$row_fundi[3], "username"=>$row_fundi[4], "fundi_profile"=>$row_fundi[8], 
		"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[9]), "fundi_status"=>$row_fundi[10],  "fundi_email"=>$row_fundi[11], 
		"fund_phone"=>$row_fundi[12], "fundi_thumb_color"=>$row_fundi[13], "token"=>$row_fundi[14], "login_status"=>$row_fundi[15], "fundi_mahali_kazi"=>$row_fundi[16], "created"=>$row_fundi[17],
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "responseFundiTotalKazis"=>json_encode(array("item_fundi_total_kazi"=>$responseFundiTotalKazis)), "responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
		"response_fundi_professional"=>json_encode(array("item_fundi_professional"=>$responseFundiProfessional))));
		
}

//FUNDI DETAILS ENDS

	$sql = "SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status, IF( hitaji_fundi_id = '$notification_id', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token'))
			AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token'))) + 1), hitaji_fundi_id) AS hot_request_order FROM tbl_mteja_hitaji_fundi 
	WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY hot_request_order DESC;";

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
	
		$sqlRequests = "SELECT *, IF((SELECT COUNT(*) FROM tbl_hitaji_fundi_kazi_imechukuliwa WHERE hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Imechukuliwa', IF((SELECT COUNT(*) FROM tbl_fundi_omba_kazi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND hitaji_fundi_id  = tbl_mteja_hitaji_fundi.hitaji_fundi_id) > 0, 'Umesha Omba', 'Omba Kazi')) AS kazi_status, IF( hitaji_fundi_id = '$notification_id', ((SELECT MAX(hitaji_fundi_id) FROM tbl_mteja_hitaji_fundi WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token'))
			AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token'))) + 1), hitaji_fundi_id) AS hot_request_order FROM tbl_mteja_hitaji_fundi 
	WHERE hitaji_fundi_id NOT IN(SELECT hitaji_fundi_id FROM tbl_fundi_delete_mteja_request WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY hot_request_order DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";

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
$sqlFundiKaziJumla = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY fundi_kazi_jumla_id ASC;";
$resultFundiKaziJumla = mysqli_query($conn, $sqlFundiKaziJumla);

$responseFundiKaziJumla = array();

 
while($row_fundi_kazi_jumla=mysqli_fetch_array($resultFundiKaziJumla)){ 

	array_push($responseFundiKaziJumla, array("mteja_kazi_jumla_id"=>$row_fundi_kazi_jumla[0],"fundi_id"=>$row_fundi_kazi_jumla[1],"total_kazi"=>$row_fundi_kazi_jumla[2]));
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
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id IN(SELECT mteja_id FROM tbl_wateja WHERE token = '$token') ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 
$mteja_id = $row_mteja[0];

	array_push($responseMteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]),"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10]));
}
//get mteja data ends	
//get fundi data starts
$sqlFundi = " SELECT * FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY fundi_id ASC;";
$resultFundi = mysqli_query($conn, $sqlFundi);

$responseFundi = array();

while($row_fundi=mysqli_fetch_array($resultFundi)){ 
$mteja_id = $row_fundi[0];

	array_push($responseFundi, array("fundi_id"=>$row_fundi[0],"shop_name"=>$row_fundi[3],"fundi_profile"=>$row_fundi[8]));
}
//get fundi data ends
//get omba kazi data starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id ASC;";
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
            $sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY fundi_logo_id ASC;";
            $resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

            $responseFundiLogo = array();

            while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){
                $fundi_logo_id = $row_fundi_logo[0];

                array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
            }
//get fundi logo data ends
	array_push($responseRequestFundiData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "fundi_id"=>0, "hitaji_fundi_id"=>$row_requests[0],"mteja_id"=>$row_requests[1],"professional_id"=>$row_requests[2],"kifaa_aina_id"=>$row_requests[3],"tatizo_maelezo"=>$row_requests[4],"created"=>$row_requests[5],"kazi_status"=>$row_requests[6],
	"response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_aina_kifaa"=>json_encode(array("item_aina_kifaa"=>$responseAinaKifaa)), "response_address"=>json_encode(array("item_address"=>$responseAddress)),
	"response_omba_kazi"=>json_encode(array("item_omba_kazi"=>$responseOmbaKazi)), "response_fundi"=>json_encode(array("item_fundi"=>$responseFundi)), "response_kazi_imechukuliwa"=>json_encode(array("item_kazi_imechukuliwa"=>$responseKaziImechukuliwa)),"response_images"=>json_encode(array("item_images"=>$responseImages)), 
	"response_kazi_jumla"=>json_encode(array("item_kazi_jumla"=>$responseFundiKaziJumla))));
}
//get mteja request data ends

//get total new spare request starts
$sql_request_new_spare = " SELECT * FROM tbl_fundi_hitaji_spare WHERE fundi_id NOT IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM 
tbl_fundi_hitaji_spare_delete WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM 
tbl_fundi_hitaji_spare_delete WHERE fundi_id = tbl_fundi_hitaji_spare.fundi_id) AND hitaji_spare_id NOT IN(SELECT hitaji_spare_id FROM 
tbl_fundi_hitaji_spare_seen WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY hitaji_spare_id ASC;";
$result_request_new_spare = mysqli_query($conn, $sql_request_new_spare);

//get total spare request ends
//get total new spare replay starts
$sql_replay_new_spare = " SELECT * FROM tbl_fundi_hitaji_spare_replay WHERE fundi_id NOT IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND hitaji_spare_id IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AND is_seen = 0 AND 
hitaji_spare_replay_id NOT IN(SELECT hitaji_spare_replay_id FROM tbl_fundi_hitaji_spare_replay_delete WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY hitaji_spare_replay_id ASC;";
$result_replay_new_spare = mysqli_query($conn, $sql_replay_new_spare);

//get total spare replay ends
//get total new sokoni starts
$sql_fundi_new_sokoni = " SELECT * FROM tbl_sokoni_fundi WHERE fundi_id NOT IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND fundi_id NOT IN(SELECT fundi_id FROM tbl_sokoni_deleted_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) 
AND fundi_id NOT IN(SELECT fundi_id FROM tbl_sokoni_deleted_fundi WHERE fundi_id != tbl_sokoni_fundi.fundi_id) AND 
sokoni_id IN(SELECT sokoni_id FROM tbl_sokoni_mnunuzi WHERE mnunuzi_fundi = 1) ORDER BY sokoni_id ASC;";
$result_fundi_new_sokoni = mysqli_query($conn, $sql_fundi_new_sokoni);

//get total new sokoni ends
//get total new sokoni hitaji starts
$sql_new_sokoni_hitaji = " SELECT * FROM tbl_sokoni_hitaji_mteja WHERE  sokoni_hitaji_id 
NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_delete_mteja) AND sokoni_hitaji_id NOT 
IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_deleted_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AND sokoni_hitaji_id NOT 
IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_seen_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AND 
professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_id ASC;";
$result_new_sokoni_hitaji = mysqli_query($conn, $sql_new_sokoni_hitaji);

//get total new sokoni hitaji ends

//FUNDI SPARE REPLAY STARTS
$sql_spare_replay_fundi = " SELECT * FROM tbl_fundi_hitaji_spare_replay INNER 
JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare_replay.fundi_id 
WHERE hitaji_spare_id IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY hitaji_spare_replay_id DESC;";

$result_spare_replay_fundi = mysqli_query($conn, $sql_spare_replay_fundi);

$number_of_spare_replay_results = mysqli_num_rows($result_spare_replay_fundi);

//number of total pages available
$number_of_spare_replay_pages = ceil($number_of_spare_replay_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$spare_replay_page = 1;
}else{
	$spare_replay_page = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_spare_replay_result = ($spare_replay_page-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_spare_replay_pages = $number_of_spare_replay_pages - $spare_replay_page;

	$responseSpareReplayFundiData = array();
	
		$sqlRequestsSpareReplayFundi = " SELECT * FROM tbl_fundi_hitaji_spare_replay INNER 
JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_hitaji_spare_replay.fundi_id 
WHERE hitaji_spare_id IN(SELECT hitaji_spare_id FROM tbl_fundi_hitaji_spare WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY hitaji_spare_replay_id DESC LIMIT ".$this_page_first_spare_replay_result.','.$results_per_page.";";
$result_requests_spare_replay = mysqli_query($conn, $sqlRequestsSpareReplayFundi);

$response_spare_replay_fundi = array();


while($row_fundi =mysqli_fetch_array($result_requests_spare_replay)){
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

		array_push($response_spare_replay_fundi, array("code"=>"data_available","message"=>"data available", "remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "nimepata_check"=>mysqli_num_rows($resultNimepata), "hitaji_spare_replay_id"=>$row_fundi[0],"hitaji_spare_id"=>$row_fundi[1],
		"fundi_id"=>$row_fundi[2],"replay_spare_maelezo"=>$row_fundi[3], "is_seen"=>$row_fundi[4], "created"=>$row_fundi[5], 
		"shop_name"=>$row_fundi[9],"fundi_profile"=>$row_fundi[14],"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[15]),"fundi_email"=>$row_fundi[17],"fund_phone"=>$row_fundi[18],"fundi_thumb_color"=>$row_fundi[19],"fundi_mahali_kazi"=>$row_fundi[22],
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),
		"responseReplayImages"=>json_encode(array("item_spare_images"=>$responseReplayImages)), 
		"responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
		
}
//FUNDI SPARE REPLAY ENDS


//MTEJA SOKONI REPLAY STARTS
$sql_hitaji_sokoni_my_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_hitaji_mteja_replay_to_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE 
sokoni_hitaji_fundi_id IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AND sokoni_hitaji_fundi_mteja_replay_id NOT IN(SELECT sokoni_hitaji_fundi_mteja_replay_id FROM 
tbl_sokoni_hitaji_mteja_replay_to_fundi_fundi_delete WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_mteja_replay_id DESC;";

$result_hitaji_sokoni_my_fundi = mysqli_query($conn, $sql_hitaji_sokoni_my_fundi);


$number_of_results_hitaji_sokoni_my_fundi = mysqli_num_rows($result_hitaji_sokoni_my_fundi);

//number of total pages available
$number_of_pages_hitaji_sokoni_my_fundi = ceil($number_of_results_hitaji_sokoni_my_fundi/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_hitaji_sokoni_my_fundi = 1;
}else{
	$page_hitaji_sokoni_my_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_hitaji_sokoni_my_fundi = ($page_hitaji_sokoni_my_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_hitaji_sokoni_my_fundi = $number_of_pages_hitaji_sokoni_my_fundi - $page_hitaji_sokoni_my_fundi;

	$responseMtejaFundiHitajaReplaySokoniData = array();

$sqlMyFundiHitajaSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = 
tbl_sokoni_hitaji_mteja_replay_to_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE 
sokoni_hitaji_fundi_id IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AND sokoni_hitaji_fundi_mteja_replay_id NOT IN(SELECT sokoni_hitaji_fundi_mteja_replay_id FROM 
tbl_sokoni_hitaji_mteja_replay_to_fundi_fundi_delete WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_mteja_replay_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_my_fundi.','.$results_per_page.";";

$resultMyFundiHitajaSokoniData = mysqli_query($conn, $sqlMyFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultMyFundiHitajaSokoniData)){
$sokoni_hitaji_fundi_mteja_replay_id = $row_fundi_hitaja_sokoni_mafundi[0];
$mteja_id_list = $row_fundi_hitaja_sokoni_mafundi[2];

$sqlMafundi = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id_list' ORDER BY mteja_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);
$responseMtejaData = array();
//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$mteja_id_address = $row_mafundi[0];

	array_push($responseMtejaData, array("mteja_id"=>$row_mafundi[0],"mteja_full_name"=>$row_mafundi[1], "user_email"=>$row_mafundi[2],
	"mteja_profile"=>$row_mafundi[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mafundi[6]),"mteja_phone"=>$row_mafundi[8],
	"mteja_thumb_color"=>$row_mafundi[9], 'token'=>$row_mafundi[10]));
}
//get fundi data ends

//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_sokoni_fundi_hitaji_mteja_replay_to_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_sokoni_fundi_hitaji_mteja_replay_to_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_sokoni_fundi_hitaji_mteja_replay_to_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_sokoni_fundi_hitaji_mteja_replay_to_address.wilaya_id WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ORDER BY sokoni_fund_hitaji_mteja_replay_address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("sokoni_uza_kwa_fundi_address_id"=>$row_fundi_address[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	
//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_product_sokoni_hitaji_fundi_replay_mteja_images WHERE sokoni_hitaji_fundi_mteja_replay_id = '$sokoni_hitaji_fundi_mteja_replay_id' ORDER BY sokoni_hitaji_fundi_mteja_replay_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_mteja_replay_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_hitaji_fundi_mteja_replay_image_id"=>$row_fundi_hitaji_images[0],"sokoni_hitaji_fundi_mteja_replay_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
	array_push($responseMtejaFundiHitajaReplaySokoniData, array("remained_pages"=>$remained_pages_hitaji_sokoni_my_fundi,"number_of_pages"=>$number_of_pages_hitaji_sokoni_my_fundi, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_fundi_mteja_replay_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"sokoni_hitaji_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"mteja_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[4],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[5],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[6], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[7], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[8],"is_seen"=>$row_fundi_hitaja_sokoni_mafundi[9], "created"=>$row_fundi_hitaja_sokoni_mafundi[10], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
	"response_mteja_address_data"=>json_encode(array("item_mteja_address_data"=>$responseFundiAddress)), "response_mteja_data"=>json_encode(array("item_mteja_data"=>$responseMtejaData)), "response_fundi_hitaji_image"=>json_encode(array("item_fundi_hitaji_image"=>$responseFundiHitajiImage))));
}

//MTEJA SOKONI REPLAY ENDS


//FUNDI SOKONI REPLAY STARTS
$sql_hitaji_sokoni_replay_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi_replay_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id IN (SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_replay_fundi_id DESC;";

$result_hitaji_sokoni_replay_fundi = mysqli_query($conn, $sql_hitaji_sokoni_replay_fundi);


$number_of_results_hitaji_sokoni_replay_fundi = mysqli_num_rows($result_hitaji_sokoni_replay_fundi);

//number of total pages available
$number_of_pages_hitaji_sokoni_replay_fundi = ceil($number_of_results_hitaji_sokoni_replay_fundi/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_hitaji_sokoni_replay_fundi = 1;
}else{
	$page_hitaji_sokoni_replay_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_hitaji_sokoni_replay_fundi = ($page_hitaji_sokoni_replay_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_hitaji_sokoni_replay_fundi = $number_of_pages_hitaji_sokoni_replay_fundi - $page_hitaji_sokoni_replay_fundi;

	$responseFundiReplayHitajaSokoniData = array();

$sqlReplayFundiHitajaSokoni = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi_replay_fundi.kifaa_aina_id) AS aina_kifaa FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id IN (SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_replay_fundi_id DESC LIMIT ".$this_page_first_result_hitaji_sokoni_replay_fundi.','.$results_per_page.";";

$resultReplayFundiHitajaSokoniData = mysqli_query($conn, $sqlReplayFundiHitajaSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultReplayFundiHitajaSokoniData)){
$sokoni_hitaji_fundi_replay_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$fundi_id = $row_fundi_hitaja_sokoni_mafundi[1];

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
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
//get fundi data ends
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

//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_sokoni_fundi_product_hitaji_replay_fundi_images WHERE sokoni_hitaji_fundi_replay_fundi_id = '$sokoni_hitaji_fundi_replay_fundi_id' ORDER BY sokoni_hitaji_fundi_replay_fundi_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_replay_fundi_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_hitaji_fundi_replay_fundi_image_id"=>$row_fundi_hitaji_images[0],"sokoni_hitaji_fundi_replay_fundi_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
	array_push($responseFundiReplayHitajaSokoniData, array("remained_pages"=>$remained_pages_hitaji_sokoni_my_fundi,"number_of_pages"=>$number_of_pages_hitaji_sokoni_my_fundi, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_fundi_replay_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"sokoni_hitaji_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[4],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[5],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[6], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[7], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[8],"is_seen"=>$row_fundi_hitaja_sokoni_mafundi[9], "created"=>$row_fundi_hitaja_sokoni_mafundi[10], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_fundi_hitaji_image"=>json_encode(array("item_fundi_hitaji_image"=>$responseFundiHitajiImage))));
}

//FUNDI SOKONI REPLAY ENDS

//MTEJA HITAJI SOKONI STARTS
$sql_mteja_hitaji = "SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_mteja.kifaa_aina_id) AS aina_kifaa, 
(SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id) AS is_replayed, (SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id AND fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AS total_new_replay, 
(SELECT COUNT(*) FROM tbl_sokoni_seen_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AS is_seen FROM tbl_sokoni_hitaji_mteja WHERE sokoni_hitaji_id NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja_delete_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_id DESC;";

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

$sqlSokoni_mteja_hitaji = "SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_mteja.kifaa_aina_id) AS aina_kifaa, 
(SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id) AS is_replayed, (SELECT COUNT(*) FROM tbl_sokoni_replay_hitaji_fundi WHERE sokoni_hitaji_id = tbl_sokoni_hitaji_mteja.sokoni_hitaji_id AND fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AS total_new_replay, 
(SELECT COUNT(*) FROM tbl_sokoni_seen_hitaji_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) AS is_seen FROM tbl_sokoni_hitaji_mteja WHERE sokoni_hitaji_id NOT IN(SELECT sokoni_hitaji_id FROM tbl_sokoni_hitaji_mteja_delete_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_id DESC LIMIT ".$this_page_first_result_mteja_hitaji.','.$results_per_page.";";
$resultSokoni_mteja_hitaji = mysqli_query($conn, $sqlSokoni_mteja_hitaji);

$responseMtejaSokoni = array();

while($row_mteja_hitaji_sokoni=mysqli_fetch_array($resultSokoni_mteja_hitaji)){ 

$sokoni_hitaji_id = $row_mteja_hitaji_sokoni[0];
$mteja_id = $row_mteja_hitaji_sokoni[1];
  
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
	"bidhaa_price"=>$row_mteja_hitaji_sokoni[5],"product_condition"=>$row_mteja_hitaji_sokoni[6],"is_active"=>$row_mteja_hitaji_sokoni[7], "bidhaa_name_model"=>$row_mteja_hitaji_sokoni[8], "created"=>$row_mteja_hitaji_sokoni[9], "aina_kifaa"=>$row_mteja_hitaji_sokoni['aina_kifaa'], "is_replayed"=>$row_mteja_hitaji_sokoni['is_replayed'],
	"is_seen"=>$row_mteja_hitaji_sokoni['is_seen'], "total_new_replay"=>$row_mteja_hitaji_sokoni['total_new_replay'], 
	"response_wateja_data"=>json_encode(array("item_wateja_data"=>$responseWatejaData)), "response_images_data"=>json_encode(array("item_images_data"=>$responseImages))));
}
//MTEJA HITAJI SOKONI ENDS

//MTEJA UZA KWA FUNDI SOKONI STARTS
$sql_mteja_uza_kwa_fundi = " SELECT *, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS you_offered, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE is_user_seen = 0 
AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_new_offer, (SELECT COUNT(*) 
FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_offer, 
(SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_mteja_uza_kwa_fundi.kifaa_aina_id) AS aina_kifaa, 
 (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_fundi_seen 
 FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE sokoni_uza_kwa_fundi_id NOT IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_uza_kwa_fundi_delete_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_uza_kwa_fundi_id DESC;";

$result_mteja_uza_kwa_fundi = mysqli_query($conn, $sql_mteja_uza_kwa_fundi);


$number_mteja_uza_kwa_fundi_of_results = mysqli_num_rows($result_mteja_uza_kwa_fundi);

//number of total pages available
$number_mteja_uza_kwa_fundi_of_pages = ceil($number_mteja_uza_kwa_fundi_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_mteja_uza_kwa_fundi = 1;
}else{
	$page_mteja_uza_kwa_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_mteja_uza_kwa_fundi_page_first_result = ($page_mteja_uza_kwa_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_mteja_uza_kwa_fundi_pages = $number_mteja_uza_kwa_fundi_of_pages - $page_mteja_uza_kwa_fundi;

	$responseMyFundiHitajaSokoniData = array();

$sqlMtejaUzaKwaFundiSokoni = " SELECT *, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS you_offered, (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE is_user_seen = 0 
AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_new_offer, (SELECT COUNT(*) 
FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_offer, 
(SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_mteja_uza_kwa_fundi.kifaa_aina_id) AS aina_kifaa, 
 (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS is_fundi_seen, 
 (SELECT COUNT(*) FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE sokoni_uza_kwa_fundi_id = tbl_sokoni_mteja_uza_kwa_fundi.sokoni_uza_kwa_fundi_id) AS total_fundi_seen 
 FROM tbl_sokoni_mteja_uza_kwa_fundi WHERE sokoni_uza_kwa_fundi_id NOT IN(SELECT sokoni_uza_kwa_fundi_id FROM tbl_sokoni_uza_kwa_fundi_delete_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_uza_kwa_fundi_id DESC LIMIT ".$this_mteja_uza_kwa_fundi_page_first_result.','.$results_per_page.";";

$resultMtejaUzaKwaFundiData = mysqli_query($conn, $sqlMtejaUzaKwaFundiSokoni);

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultMtejaUzaKwaFundiData)){
$sokoni_uza_kwa_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$mteja_id_list = $row_fundi_hitaja_sokoni_mafundi[1];

if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_uza_kwa_fundi_seen_fundi WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' AND fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') ORDER BY sokoni_uza_kwa_fundi_seen_id DESC;")) == 0){
	
//get mteja request data starts
while($row_seen_mafundi =mysqli_fetch_array(mysqli_query($conn, " SELECT * FROM tbl_mafundi WHERE token = '$token';"))){
$fundi_id_seen = $row_seen_mafundi[0];

}
	  
}
$responseMtejaData = array();

		$sqlMafundi = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id_list' ORDER BY mteja_id DESC;";
$resultMafundi = mysqli_query($conn, $sqlMafundi);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultMafundi)){
$mteja_id_address = $row_mafundi[0];

	array_push($responseMtejaData, array("mteja_id"=>$row_mafundi[0],"mteja_full_name"=>$row_mafundi[1], "user_email"=>$row_mafundi[2],
	"mteja_profile"=>$row_mafundi[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mafundi[6]),"mteja_phone"=>$row_mafundi[8],
	"mteja_thumb_color"=>$row_mafundi[9], 'token'=>$row_mafundi[10]));
}
//get fundi data ends

//get hitaji images data starts
$sqlFundiHitajiImage = " SELECT * FROM tbl_product_sokoni_uza_kwa_fundi_images WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' ORDER BY sokoni_uza_kwa_fundi_image_id ASC;";
$resultFundiHitajiImage = mysqli_query($conn, $sqlFundiHitajiImage);

$responseFundiHitajiImage = array();

while($row_fundi_hitaji_images=mysqli_fetch_array($resultFundiHitajiImage)){ 
$sokoni_hitaji_fundi_image_id = $row_fundi_hitaji_images[0];

	array_push($responseFundiHitajiImage, array("sokoni_uza_kwa_fundi_image_id"=>$row_fundi_hitaji_images[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_hitaji_images[1],"sokoni_fundi_url"=>$row_fundi_hitaji_images[2], "sokoni_fundi_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "sokoni_fundi_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get hitaji images data ends
//get fundi address data starts
$sqlFundiAddress = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_mteja_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_sokoni_uza_kwa_fundi_mteja_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_sokoni_uza_kwa_fundi_mteja_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_sokoni_uza_kwa_fundi_mteja_address.wilaya_id WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' ORDER BY sokoni_uza_kwa_fundi_address_id ASC;";
$resultFundiAddress = mysqli_query($conn, $sqlFundiAddress);

$responseFundiAddress = array();

while($row_fundi_address=mysqli_fetch_array($resultFundiAddress)){ 
$address_id = $row_fundi_address[0];

	array_push($responseFundiAddress, array("sokoni_uza_kwa_fundi_address_id"=>$row_fundi_address[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get fundi address data ends	

	array_push($responseMyFundiHitajaSokoniData, array("remained_pages"=>$remained_mteja_uza_kwa_fundi_pages,"number_of_pages"=>$number_mteja_uza_kwa_fundi_of_pages, "code"=>"data_available", "message"=>"data available", "sokoni_uza_kwa_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"mteja_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[4],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[5], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[6],  'is_active'=>$row_fundi_hitaja_sokoni_mafundi[7], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[8],"created"=>$row_fundi_hitaja_sokoni_mafundi[9], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
    "you_offered"=>$row_fundi_hitaja_sokoni_mafundi['you_offered'], "total_offer"=>$row_fundi_hitaja_sokoni_mafundi['total_offer'], "total_new_offer"=>$row_fundi_hitaja_sokoni_mafundi['total_new_offer'], 
	"total_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_seen'], "is_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['is_fundi_seen'], 
	"response_user_address"=>json_encode(array("item_user_address"=>$responseFundiAddress)),"response_mteja_data"=>json_encode(array("item_mteja_data"=>$responseMtejaData)), "response_mteja_uza_kwa_fundi_image"=>json_encode(array("item_mteja_uza_kwa_fundi_image"=>$responseFundiHitajiImage))));
}
//MTEJA UZA KWA FUNDI SOKONI ENDS

//FUNDI HITAJI SOKONI STARTS
$sql_fundi_hitaji_sokoni_fundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE fundi_id NOT IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_id DESC;";

$result_fundi_hitaji_sokoni_fundi = mysqli_query($conn, $sql_fundi_hitaji_sokoni_fundi);


$number_fundi_hitaji_sokoni_fundi_of_results = mysqli_num_rows($result_fundi_hitaji_sokoni_fundi);

//number of total pages available
$number_fundi_hitaji_sokoni_fundi_of_pages = ceil($number_fundi_hitaji_sokoni_fundi_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_fundi_hitaji_sokoni_fundi = 1;
}else{
	$page_fundi_hitaji_sokoni_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_fundi_hitaji_sokoni_fundi_page_first_result = ($page_fundi_hitaji_sokoni_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_fundi_hitaji_sokoni_fundi_pages = $number_fundi_hitaji_sokoni_fundi_of_pages - $page_fundi_hitaji_sokoni_fundi;

	$sqlFundiHitajiSokoniFundi = " SELECT *, (SELECT aina_kifaa FROM tbl_fundi_vifaa_aina WHERE kifaa_aina_id = tbl_sokoni_hitaji_fundi.kifaa_aina_id) AS aina_kifaa, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_new_replay,
 (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE is_seen = 0 AND sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_new_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_mteja_replay_to_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_replay_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_replay, (SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_mteja WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_mteja_seen, 
	(SELECT COUNT(*) FROM tbl_sokoni_hitaji_fundi_seen_fundi WHERE sokoni_hitaji_fundi_id = tbl_sokoni_hitaji_fundi.sokoni_hitaji_fundi_id) AS total_fundi_seen FROM tbl_sokoni_hitaji_fundi WHERE fundi_id NOT IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token') AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id = tbl_sokoni_hitaji_fundi.fundi_id) 
	AND sokoni_hitaji_fundi_id NOT IN(SELECT sokoni_hitaji_fundi_id FROM tbl_sokoni_hitaji_fundi_delete_fundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_mafundi WHERE token = '$token')) ORDER BY sokoni_hitaji_fundi_id DESC LIMIT ".$this_fundi_hitaji_sokoni_fundi_page_first_result.','.$results_per_page.";";

$resultFundiHitajiSokoniFundiData = mysqli_query($conn, $sqlFundiHitajiSokoniFundi);

$responseFundiHitajiSokoniFundiData = array();

//get mteja request data starts
while($row_fundi_hitaja_sokoni_mafundi =mysqli_fetch_array($resultFundiHitajiSokoniFundiData)){
$sokoni_hitaji_fundi_id = $row_fundi_hitaja_sokoni_mafundi[0];
$fundi_id_list = $row_fundi_hitaja_sokoni_mafundi[1];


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
	array_push($responseFundiHitajiSokoniFundiData, array("remained_pages"=>$remained_fundi_hitaji_sokoni_fundi_pages,"number_of_pages"=>$number_fundi_hitaji_sokoni_fundi_of_pages, "code"=>"data_available", "message"=>"data available", "sokoni_hitaji_fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"fundi_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"kifaa_aina_id"=>$row_fundi_hitaja_sokoni_mafundi[3],"sokoni_maelezo"=>$row_fundi_hitaja_sokoni_mafundi[4],
	"bidhaa_price"=>$row_fundi_hitaja_sokoni_mafundi[5], 'product_condition'=>$row_fundi_hitaja_sokoni_mafundi[6], 
	"bidhaa_name_model"=>$row_fundi_hitaja_sokoni_mafundi[7],"created"=>$row_fundi_hitaja_sokoni_mafundi[8], "aina_kifaa"=>$row_fundi_hitaja_sokoni_mafundi['aina_kifaa'],
	"total_fundi_new_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_new_replay'], "total_mteja_new_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_new_replay'], "total_fundi_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_replay'], "total_mteja_replay"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_replay'], "total_mteja_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_mteja_seen'], "total_fundi_seen"=>$row_fundi_hitaja_sokoni_mafundi['total_fundi_seen'], 
	"response_fundi_data"=>json_encode(array("item_fundi_data"=>$responseFundiData)), "response_fundi_hitaji_image"=>json_encode(array("item_fundi_hitaji_image"=>$responseFundiHitajiImage))));
}
//FUNDI HITAJI SOKONI ENDS

//REGISTERED FUNDI STARTS
$sql_registed_fundi = " SELECT * FROM tbl_mafundi ORDER BY fundi_id DESC ;";

$result_registed_fundi = mysqli_query($conn, $sql_registed_fundi);


$number_registed_fundi_of_results = mysqli_num_rows($result_registed_fundi);

//number of total pages available
$number_registed_fundi_of_pages = ceil($number_registed_fundi_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_registed_fundi = 1;
}else{
	$page_registed_fundi = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_registed_fundi_page_first_result = ($page_registed_fundi-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_registed_fundi_pages = $number_registed_fundi_of_pages - $page_registed_fundi;

	$responseRegisteredFundiData = array();
	// WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id')
	
		$sqlRegisteredMafundi = " SELECT * FROM tbl_mafundi ORDER BY fundi_id DESC LIMIT ".$this_registed_fundi_page_first_result.','.$results_per_page.";";
$resultRegisteredMafundi = mysqli_query($conn, $sqlRegisteredMafundi);

//get mteja request data starts
while($row_mafundi =mysqli_fetch_array($resultRegisteredMafundi)){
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
	//get omba kazi data starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' ORDER BY omba_kazi_id ASC;";
$result_omba_kazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($result_omba_kazi)){ 
$omba_kazi_id = $row_omba_kazi[0];

	array_push($responseOmbaKazi, array("omba_kazi_id"=>$row_omba_kazi[0],"fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"created"=>$row_omba_kazi[3]));
}
//get omba kazi data ends
//get fundi logo data starts
$sqlFundiLogo = " SELECT * FROM tbl_mafundi_logo WHERE fundi_id = '$fundi_id' ORDER BY fundi_logo_id ASC;";
$resultFundiLogo = mysqli_query($conn, $sqlFundiLogo);

$responseFundiLogo = array();

while($row_fundi_logo=mysqli_fetch_array($resultFundiLogo)){ 
$fundi_logo_id = $row_fundi_logo[0];

	array_push($responseFundiLogo, array("fundi_logo_id"=>$row_fundi_logo[0],"fundi_id"=>$row_fundi_logo[1],"fundi_logo"=>$row_fundi_logo[2], "fundi_logo_rgb"=>get_decode_color_pass_saved($row_fundi_logo[3]), "fundi_logo_thumb_color"=>$row_fundi_logo[4]));
}
//get fundi logo data ends

	array_push($responseRegisteredFundiData, array("remained_pages"=>$remained_registed_fundi_pages,"number_of_pages"=>$number_registed_fundi_of_pages, "fundi_id"=>$row_mafundi[0],"shop_name"=>$row_mafundi[3],
	"fundi_profile"=>$row_mafundi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[9]),"fundi_email"=>$row_mafundi[11],"fund_phone"=>$row_mafundi[12],
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
	"responseOmbaKazi"=>json_encode(array("item_fundi_omba_kazi"=>$responseOmbaKazi)),
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
}
//get mteja request data ends

//REGISTERED FUNDI ENDS

//FUNDI ACCOUNT DETAILS ENDS
//get app new apk update data starts
$sqlNewApkUpdateNow = " SELECT * FROM tbl_apk_version ORDER BY apk_version_id ASC;";
$resultNewApkUpdateNow = mysqli_query($conn, $sqlNewApkUpdateNow);

$responseNewApkUpdateNow = array();

while($row_apk_version=mysqli_fetch_array($resultNewApkUpdateNow)){ 
$apk_version_id = $row_apk_version[0];

	array_push($responseNewApkUpdateNow, array("apk_version_id"=>$row_apk_version[0],"google_play_url"=>$row_apk_version[1],"new_version_code"=>$row_apk_version[2],"new_version_name"=>$row_apk_version[3],"google_play_logo"=>$row_apk_version[4]));
}
//get app new apk update data ends	
//CONTACT US STARTS
$response_contact_us = array();

$sqlContactUs = " SELECT * FROM tbl_fundi_wahudumu WHERE is_active = 1 ORDER BY wahudumu_id ASC;";
$resultContactUs = mysqli_query($conn, $sqlContactUs);

while($row_contact_us =mysqli_fetch_array($resultContactUs)){ 

	array_push($response_contact_us, array("wahudumu_id"=>$row_contact_us[0],"wahudumu_first_name"=>$row_contact_us[1],"wahudumu_last_name"=>$row_contact_us[2],
	"wahudumu_profile"=>$row_contact_us[5],"wahudumu_rgb"=>get_decode_color_pass_saved($row_contact_us[6]),"wahudumu_phone"=>$row_contact_us[8],"wahudumu_email"=>$row_contact_us[9],"wahudumu_thumb_color"=>$row_contact_us[10],"wahudumu_position"=>$row_contact_us[13],"contact_status"=>$row_contact_us[14]));
}
//CONTACT US ENDS
	$sql_professional = " SELECT *, (SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) AS total_fundi FROM tbl_fundi_professional WHERE is_active = 1 ORDER BY total_fundi DESC;";

$result_professional = mysqli_query($conn, $sql_professional);


$number_professional_of_results = mysqli_num_rows($result_professional);

//number of total pages available
$number_professional_of_pages = ceil($number_professional_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_professional = 1;
}else{
	$page_professional = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_professional_page_first_result = ($page_professional-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_professional_pages = $number_of_pages - $page_professional;

$sql_professional_fundi = " SELECT *, (SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) AS total_fundi, IF((SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) > 0, 'kuna_fundi', 'hamna_fundi') AS pro_status FROM tbl_fundi_professional WHERE is_active = 1 ORDER BY total_fundi DESC LIMIT ".$this_professional_page_first_result.','.$results_per_page.";";


$result_professional_fundi = mysqli_query($conn, $sql_professional_fundi);

$response_professional_fundi = array();

while($row_fundi =mysqli_fetch_array($result_professional_fundi)){
	$professional_id = $row_fundi[0];
	
	//get fundi professional more data starts
$sqlFundiProfessionalMore = " SELECT * FROM tbl_fundi_professional_more WHERE professional_id = '$professional_id' ORDER BY professional_more_id ASC;";
$resultFundiProfessionalMore = mysqli_query($conn, $sqlFundiProfessionalMore);

$responseFundiProfessionalMore  = array();

while($row_fundi_professional_more =mysqli_fetch_array($resultFundiProfessionalMore)){ 

	array_push($responseFundiProfessionalMore, array("professional_more_id"=>$row_fundi_professional_more[0],"professional_id"=>$row_fundi_professional_more[1],"professional_icon"=>$row_fundi_professional_more[2]));
}
//get fundi professional more data ends	
		array_push($response_professional_fundi, array( "remained_pages"=>$remained_professional_pages,"number_of_pages"=>$number_professional_of_pages, "professional_id"=>$row_fundi[0],"professional"=>$row_fundi[1],
		"is_active"=>$row_fundi[2],"professional_hint"=>$row_fundi[3], "professional_header"=>$row_fundi[4], "professional_btn"=>$row_fundi[5], 
		 "created"=>$row_fundi[6], "total_fundi"=>$row_fundi[7], 'pro_status'=>$row_fundi[8], 
		 "response_fundi_professional_more"=>json_encode(array("item_fundi_professional_more"=>$responseFundiProfessionalMore))));	
}	

//get main address data starts

	$sql_main_address = "SELECT * FROM tbl_countries ORDER BY country_id DESC ;";

$result_main_address  = mysqli_query($conn, $sql_main_address);


$number_main_address_of_results = mysqli_num_rows($result_main_address);

//number of total pages available
$number_main_address_of_pages = ceil($number_main_address_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_main_address = 1;
}else{
	$page_main_address = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_address_main_page_first_result = ($page_main_address-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_address_main_pages = $number_main_address_of_pages - $page_main_address;

	// WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = '$professional_id')
	
	$sqlMainCountries = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_address WHERE country_id = tbl_countries.country_id) AS total_fundi FROM tbl_countries ORDER BY country_id DESC LIMIT ".$this_address_main_page_first_result.','.$results_per_page.";";
$resultMainCountries = mysqli_query($conn, $sqlMainCountries);

$responseMainAddress = array();
//get country data starts
while($row_countries =mysqli_fetch_array($resultMainCountries)){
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

$sqlRegion = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_address WHERE region_id = tbl_regions.region_id) AS total_fundi FROM tbl_regions WHERE country_id = '$country_id' ORDER BY regions ASC LIMIT ".$this_address_region_page_first_result.','.$results_per_page.";";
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

$sqlWilaya = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_address WHERE wilaya_id = tbl_wilaya.wilaya_id) AS total_fundi FROM tbl_wilaya WHERE region_id = '$region_id' AND is_mall = 0 ORDER BY wilaya ASC LIMIT ".$this_address_wilaya_page_first_result.','.$results_per_page.";";
$resultWilaya = mysqli_query($conn, $sqlWilaya);

$responseWilaya = array();

 
while($row_wilaya=mysqli_fetch_array($resultWilaya)){ 

	array_push($responseWilaya, array("remained_pages"=>$remained_address_wilaya_pages,"number_of_pages"=>$number_address_wilaya_of_pages, "wilaya_id"=>$row_wilaya[0],"region_id"=>$row_wilaya[1],"wilaya"=>$row_wilaya[2],"created"=>$row_wilaya[3],"is_mall"=>$row_wilaya[4],"is_active"=>$row_wilaya[5], "total_fundi"=>$row_wilaya['total_fundi']));
}
//get wilaya data ends
	array_push($responseRegion, array("remained_pages"=>$remained_address_region_pages,"number_of_pages"=>$number_address_region_of_pages, "region_id"=>$row_region[0],"regions"=>$row_region[1],"country_id"=>$row_region[2],"total_shops"=>$row_region[3],"is_active"=>$row_region[4], "total_fundi"=>$row_region['total_fundi'],
	"response_wilaya"=>json_encode(array("item_wilaya"=>$responseWilaya))));
}
//get region data ends	
	array_push($responseMainAddress, array("remained_pages"=>$remained_address_main_pages,"number_of_pages"=>$number_main_address_of_pages, "country_id"=>$row_countries[0],"country_name"=>$row_countries[1],"is_active"=>$row_countries[2],"created"=>$row_countries[3],"name_code"=>$row_countries[4], "total_fundi"=>$row_countries['total_fundi'],
	"response_region"=>json_encode(array("item_region"=>$responseRegion))));
}
//get country data ends
$responseMtejaData = array();
		array_push($responseMtejaData, array("total_new_replay_sokoni"=>mysqli_num_rows($result_new_sokoni_replay),"total_new_sokoni"=>mysqli_num_rows($result_new_sokoni),
		"response_mteja_details_data"=>json_encode(array("item_mteja_details"=>$response_details_mteja)),
		"response_new_apk_update_now_data"=>json_encode(array("itemsNewApkUpdateNowData"=>$responseNewApkUpdateNow)),
		"response_registered_fundi_data"=>json_encode(array("item_registered_fundi"=>$responseRegisteredFundiData)),
		"response_fundi_omba_kazi_data"=>json_encode(array("itemsFundiOmbaKaziData"=>$response_fundi_omba_kazi_data)),
		"response_fundi_hitaja_sokoni_data"=>json_encode(array("itemsFundiHitajaSokoniData"=>$responseFundiHitajaSokoniData)),
		"response_fundi_replay_to_user_sokoni_data"=>json_encode(array("itemsFundiReplayToUserSokoniData"=>$response_fundi_replay_to_user_sokoni)),
		"response_fundi_sokoni_new_products"=>json_encode(array("itemsFundiSokoniNewProductsData"=>$response_fundi_sokoni_new_products)),
		"response_fundi_nunua_offer_data"=>json_encode(array("itemsFundiNunuaOfferData"=>$response_fundi_nunua_offer_data)),
	    "total_new_hitaji_sokoni"=>mysqli_num_rows($result_new_sokoni_hitaji),"total_new_sokoni"=>mysqli_num_rows($result_fundi_new_sokoni), "total_replay_new_spare"=>mysqli_num_rows($result_replay_new_spare ), "total_new_spare"=>mysqli_num_rows($result_request_new_spare), "response_fundi_account_top_nav"=>json_encode(array("item_fundi_account_top_nav"=>$response_fundi_account_top_nav)),
		"response_fundi_details_data"=>json_encode(array("item_fundi_details"=>$response_details_fundi)),
		"response_fundi_request_data"=>json_encode(array("itemsFundiData"=>$responseRequestFundiData)),
		"response_spare_replay_fundi"=>json_encode(array("itemsSpareReplayFundiData"=>$response_spare_replay_fundi)),
		"response_mteja_fundi_hitaja_replay_sokoni_data"=>json_encode(array("itemsMtejaFundiHitajaReplaySokoniData"=>$responseMtejaFundiHitajaReplaySokoniData)),
		"response_fundi_fundi_hitaja_replay_sokoni_data"=>json_encode(array("itemsFundiFundiHitajaReplaySokoniData"=>$responseFundiReplayHitajaSokoniData)),
		"response_new_mteja_request_sokoni"=>json_encode(array("itemsMtejaRequestSokoniData"=>$responseMtejaSokoni)),
		"response_mteja_uza_kwa_fundi"=>json_encode(array("itemsMyFundiHitajaSokoniData"=>$responseMyFundiHitajaSokoniData)),
		"response_fundi_hitaji_sokoni_fundi"=>json_encode(array("itemsFundiHitajiSokoniFundiData"=>$responseFundiHitajiSokoniFundiData)),"response_contact_us_data"=>json_encode(array("item_contact_us"=>$response_contact_us)),
		"response_professional_fundi"=>json_encode(array("itemsFundi"=>$response_professional_fundi)), "response_main_address"=>json_encode(array("itemsMainAddress"=>$responseMainAddress))));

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