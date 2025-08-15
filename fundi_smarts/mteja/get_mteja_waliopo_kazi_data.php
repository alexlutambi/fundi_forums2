        <?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['mteja_id']) && isset($_POST['hitaji_fundi_id'])){
	$mteja_id = $_POST['mteja_id'];
    $hitaji_fundi_id = $_POST['hitaji_fundi_id'];
	$token = $_POST['token'];
	
	$results_per_page = $_POST['results_per_page'];

	$sql = " SELECT *, IF((SELECT COUNT(*) FROM tbl_fundi_address WHERE wilaya_id IN(SELECT wilaya_id FROM 
		tbl_mteja_hitaji_fundi_address WHERE hitaji_fundi_id = '$hitaji_fundi_id')) > 0, 3, IF((SELECT COUNT(*) FROM tbl_fundi_address 
		WHERE region_id IN(SELECT region_id FROM tbl_mteja_hitaji_fundi_address WHERE hitaji_fundi_id = '$hitaji_fundi_id')) > 0, 2, 
		IF((SELECT COUNT(*) FROM tbl_fundi_address WHERE country_id IN(SELECT country_id FROM tbl_mteja_hitaji_fundi_address WHERE 
		hitaji_fundi_id = '$hitaji_fundi_id')) > 0, 1, 0))) AS mafundi_near_by FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE  hitaji_fundi_id = '$hitaji_fundi_id')) ORDER BY mafundi_near_by DESC;";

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

	$responseFundiData = array();
	
		$sqlRequests = " SELECT *, IF((SELECT COUNT(*) FROM tbl_fundi_address WHERE wilaya_id IN(SELECT wilaya_id FROM 
		tbl_mteja_hitaji_fundi_address WHERE hitaji_fundi_id = '$hitaji_fundi_id')) > 0, 3, IF((SELECT COUNT(*) FROM tbl_fundi_address 
		WHERE region_id IN(SELECT region_id FROM tbl_mteja_hitaji_fundi_address WHERE hitaji_fundi_id = '$hitaji_fundi_id')) > 0, 2, 
		IF((SELECT COUNT(*) FROM tbl_fundi_address WHERE country_id IN(SELECT country_id FROM tbl_mteja_hitaji_fundi_address WHERE 
		hitaji_fundi_id = '$hitaji_fundi_id')) > 0, 1, 0))) AS mafundi_near_by FROM tbl_mafundi WHERE fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id IN(SELECT professional_id FROM tbl_mteja_hitaji_fundi WHERE  hitaji_fundi_id = '$hitaji_fundi_id')) ORDER BY mafundi_near_by DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultRequests = mysqli_query($conn, $sqlRequests);

//get mteja request data starts
while($row_requests =mysqli_fetch_array($resultRequests)){
$fundi_id = $row_requests[0];

//fundi omba kazi maelezo starts
$sqlOmbaKazi = " SELECT * FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id ASC;";
$resultOmbaKazi = mysqli_query($conn, $sqlOmbaKazi);

$responseOmbaKazi = array();

while($row_omba_kazi=mysqli_fetch_array($resultOmbaKazi)){ 

	array_push($responseOmbaKazi, array("omba_kazi_id"=>$row_omba_kazi[0],"fundi_id"=>$row_omba_kazi[1],"hitaji_fundi_id"=>$row_omba_kazi[2],"ombi_maelezo"=>$row_omba_kazi[3],
	"created"=>$row_omba_kazi[4]));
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
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 
$mteja_id = $row_mteja[0];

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

	array_push($responseFundiData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "fundi_id"=>$row_requests[0],"shop_name"=>$row_requests[3],"fundi_profile"=>$row_requests[8],"fundi_rgb"=>get_decode_color_pass_saved($row_requests[9]),"fundi_email"=>$row_requests[11],"fund_phone"=>$row_requests[12],"fundi_thumb_color"=>$row_requests[13], 'token'=>$row_requests[14], "fundi_mahali_kazi"=>$row_requests[16], "mafundi_near_by"=>$row_requests[18], "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "responseOmbaKazi"=>json_encode(array("item_fundi_omba_kazi"=>$responseOmbaKazi)),
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)), "response_fundi_budget"=>json_encode(array("item_fundi_budget"=>$responseFundiBudget)), "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja)), "response_mteja_kazi"=>json_encode(array("item_mteja_kazi"=>$responseMtejaKazi))));
}
//get mteja request data ends
echo json_encode(array("itemsFundiData"=>$responseFundiData));

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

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