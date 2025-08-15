<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	$mteja_id = $_POST['mteja_id'];
	$hitaji_fundi_id = $_POST['hitaji_fundi_id'];
//SHOP RATING DETAILS STARTS
$tamarind_shop_ratings = [];
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating)
 FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id  = '$fundi_id' AND 
 fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id') ORDER BY fundi_id DESC;";		
	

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
	$results_per_page = 10;
$sql = "SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' ORDER BY rating_id DESC;";

$result = mysqli_query($conn, $sql);


$number_of_results = mysqli_num_rows($result);

//number of total pages available
$number_of_pages = ceil($number_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number_rating'])){
	$page = 1;
}else{
	$page = $_POST['page_number_rating'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result = ($page-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages = $number_of_pages - $page;

$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' ORDER BY (SELECT COUNT(*) FROM tbl_wateja WHERE mteja_id = tbl_fundi_ratings.mteja_id AND mteja_id = '$mteja_id') DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";


$result_seller_ratings = mysqli_query($conn, $sql_seller_ratings);

$response_ratings_fundi = array();

while($row_rating_seller=mysqli_fetch_array($result_seller_ratings)){
	$mteja_id = $row_rating_seller[2];
//get mteja data starts
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 
$mteja_id = $row_mteja[0];

	array_push($responseMteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]),"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10]));
}
//get mteja data ends	
		array_push($response_ratings_fundi, array("rating_id"=>$row_rating_seller[0],"fundi_id"=>$row_rating_seller[1],
		"mteja_id"=>$row_rating_seller[2],"total_rating"=>$row_rating_seller[3],
		"feedback"=>$row_rating_seller[4], "created"=>$row_rating_seller[5], "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja))));
		
}	

//KAZI ZINAZOFANANA DETAILS STARTS

	$results_per_page_pager = 10;
$sql_pager = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC;";

$result_pager = mysqli_query($conn, $sql_pager);


$number_of_results_pager = mysqli_num_rows($result_pager);

//number of total pages available
$number_of_pages_pager = ceil($number_of_results_pager/$results_per_page_pager);

//determine which page number visitor is currently on
if(!isset($_POST['page_number_zilizopo'])){
	$page_pager = 1;
}else{
	$page_pager = $_POST['page_number_zilizopo'];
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
	$mteja_id = $row_kazi_zinazofanana[0];

		array_push($response_kazi_zinazofanana, array("kazi_omba_zilizopita_images_id"=>$row_kazi_zinazofanana[0],"omba_kazi_id"=>$row_kazi_zinazofanana[1],
		"kazi_omba_zilizopita_url"=>$row_kazi_zinazofanana[2],
		"kazi_omba_zilizopita_rgb"=>get_decode_color_pass_saved($row_kazi_zinazofanana[3]), "kazi_omba_zilizopita_color"=>$row_kazi_zinazofanana[4]));
		
}

//KAZI ZINAZOFANANA DETAILS ENDS

$response_main_compress = array();
	array_push($response_main_compress, array("response_shop_ratings"=>json_encode(array("item_shop_ratings"=>$tamarind_shop_ratings)), 
	"remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages,"remained_pages_zilizopo"=>$remained_pages_pager,"number_of_pages_zilizopo"=>$number_of_pages_pager,
	"response_kazi_zinazofanana"=>json_encode(array("item_kazi_zinazofanana"=>$response_kazi_zinazofanana)),
	"response_rating_fundi"=>json_encode(array("item_fundi_ratings"=>$response_ratings_fundi))));

echo json_encode(array( "item_main_data"=>$response_main_compress));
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