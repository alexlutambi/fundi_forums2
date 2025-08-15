<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	$results_per_page = $_POST['results_per_page'];


$sql_fundi = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;";


$result_fundi = mysqli_query($conn, $sql_fundi);

$response_fundi = array();

while($row_fundi =mysqli_fetch_array($result_fundi)){
	$fundi_id = $row_fundi[0];
//get fundi currency data starts
$sqlFundiCurrency = " SELECT * FROM tbl_price_currency WHERE country_code IN (SELECT country_code FROM tbl_mafundi_contacts WHERE fundi_id = '$fundi_id') ORDER BY price_currency_id ASC;";
$resultFundiCurrency = mysqli_query($conn, $sqlFundiCurrency);

$responseFundiCurrency = array();

while($row_fundi_currency=mysqli_fetch_array($resultFundiCurrency)){ 

	array_push($responseFundiCurrency, array("price_currency_id"=>$row_fundi_currency[0],"price_currency"=>$row_fundi_currency[1]));
}
//get fundi currency data ends	
//get fundi budget data starts
$sqlFundiBudget = " SELECT * FROM tbl_fundi_budget WHERE is_active = 1 AND price_currency_id IN(SELECT price_currency_id FROM tbl_price_currency WHERE country_code IN (SELECT country_code FROM tbl_mafundi_contacts WHERE fundi_id = '$fundi_id')) ORDER BY fundi_budget_id ASC;";
$resultFundiBudget = mysqli_query($conn, $sqlFundiBudget);

$responseFundiBudget = array();

while($row_fundi_budget=mysqli_fetch_array($resultFundiBudget)){ 

	array_push($responseFundiBudget, array("fundi_budget_id"=>$row_fundi_budget[0],"fundi_budget"=>$row_fundi_budget[1]));
}
//get fundi budget data ends	
//get fundi kazi za nyuma data starts
//get images data starts
	$sql_imagez = "SELECT * FROM tbl_fundi_kazi_zilizopita_images WHERE fundi_id = '$fundi_id' ORDER BY kazi_zilizopita_images_id DESC;";

$result_imagez = mysqli_query($conn, $sql_imagez);


$number_of_results = mysqli_num_rows($result_imagez);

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

$sqlKaziNyumaImages = " SELECT * FROM tbl_fundi_kazi_zilizopita_images WHERE fundi_id = '$fundi_id' ORDER BY kazi_zilizopita_images_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultKaziNyumaImages = mysqli_query($conn, $sqlKaziNyumaImages);

$responseKaziZilizopitaImages = array();

 
while($row_kazi_zilizopita_images=mysqli_fetch_array($resultKaziNyumaImages)){ 

	array_push($responseKaziZilizopitaImages, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "kazi_zilizopita_images_id"=>$row_kazi_zilizopita_images[0],"fundi_id"=>$row_kazi_zilizopita_images[1],"kazi_zilizopita_url"=>$row_kazi_zilizopita_images[2],"kazi_zilizopita_rgb"=>get_decode_color_pass_saved($row_kazi_zilizopita_images[3]),"kazi_zilizopita_thumb_color"=>$row_kazi_zilizopita_images[4]));
}
//get images data ends

		array_push($response_fundi, array("fundi_id"=>$row_fundi[0],"fundi_full_name"=>$row_fundi[1],
		"fundi_last_name"=>$row_fundi[2],"shop_name"=>$row_fundi[3], "username"=>$row_fundi[4], "fundi_profile"=>$row_fundi[8], 
		"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[9]), "fundi_status"=>$row_fundi[10],  "fundi_email"=>$row_fundi[11], 
		"fund_phone"=>$row_fundi[12], "fundi_thumb_color"=>$row_fundi[13], "token"=>$row_fundi[14], "login_status"=>$row_fundi[15], "fundi_mahali_kazi"=>$row_fundi[16], "created"=>$row_fundi[17],
		"responseFundiCurrency"=>json_encode(array("item_fundi_currency"=>$responseFundiCurrency)), "responseFundiBudget"=>json_encode(array("item_fundi_budget"=>$responseFundiBudget)),
		"response_fundi_kazi_nyuma"=>json_encode(array("item_fundi_kazi_nyuma"=>$responseKaziZilizopitaImages))));
		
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