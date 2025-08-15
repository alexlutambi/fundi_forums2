        <?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['filter_professional'])){
	$filter_professional = $_POST['filter_professional'];
 $filter_country = $_POST['filter_country'];
 $filter_region = $_POST['filter_region'];
 $filter_wilaya = $_POST['filter_wilaya'];
 $shop_name = $_POST['shop_name'];
 
 $filter_professional_fundi_array = get_filter_professional_fundi($conn, $filter_professional);
$filter_country_fundi_array = get_filter_country_fundi($conn, $filter_country);
$filter_region_fundi_array = get_filter_region_fundi($conn, $filter_region);
$filter_wilaya_fundi_array = get_filter_wilaya_fundi($conn, $filter_wilaya);
    
	$results_per_page = $_POST['results_per_page'];

	$sql = " SELECT * FROM tbl_mafundi ORDER BY fundi_id DESC ;";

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

		$sqlMafundi = " SELECT *,IF((UPPER(shop_name) = '$shop_name'), 11, IF((SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE fundi_id = tbl_mafundi.fundi_id AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE wilaya_id IN('$filter_wilaya_fundi_array')) AND professional_id IN('$filter_professional_fundi_array')) > 0, 
		10, IF((SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE fundi_id = tbl_mafundi.fundi_id AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE region_id IN('$filter_region_fundi_array')) AND professional_id IN('$filter_professional_fundi_array')) > 0, 9, IF((SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE fundi_id = tbl_mafundi.fundi_id AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_address WHERE country_id IN('$filter_country_fundi_array')) AND professional_id IN('$filter_professional_fundi_array')) > 0, 8, IF((SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE fundi_id = tbl_mafundi.fundi_id AND professional_id IN('$filter_professional_fundi_array')) > 0, 7, 6))))) AS filter_position FROM tbl_mafundi ORDER BY filter_position DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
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


	array_push($responseFundiData, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "fundi_id"=>$row_mafundi[0],"shop_name"=>$row_mafundi[3],
	"fundi_profile"=>$row_mafundi[8],"fundi_rgb"=>get_decode_color_pass_saved($row_mafundi[9]),"fundi_email"=>$row_mafundi[11],"fund_phone"=>$row_mafundi[12],
	"fundi_thumb_color"=>$row_mafundi[13], 'token'=>$row_mafundi[14], "fundi_mahali_kazi"=>$row_mafundi[16], "filter_position"=>$row_mafundi['filter_position'], "response_rating_fundi"=>json_encode(array("item_rating_fundi"=>$responseFundiRatingsData)), 
	"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)), "responseOmbaKazi"=>json_encode(array("item_fundi_omba_kazi"=>$responseOmbaKazi)),
	"response_fundi_address"=>json_encode(array("item_fundi_address"=>$responseFundiAddress))));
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