<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];

$results_per_page = $_POST['results_per_page'];

	$sql = " SELECT *, IF((SELECT COUNT(*) FROM tbl_kazi_payment WHERE fundi_id = '$fundi_id' AND is_active = 1 AND payment_mode_id = tbl_kazi_payment_mode.payment_mode_id) > 0, 2, IF((SELECT COUNT(*) FROM tbl_kazi_payment WHERE fundi_id = '$fundi_id' AND payment_mode_id = tbl_kazi_payment_mode.payment_mode_id) > 0, 1, 0)) as_payment_order FROM tbl_kazi_payment_mode WHERE is_active = 1 ORDER BY as_payment_order DESC;";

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

$sql_kazi_payment = "  SELECT *, IF((SELECT COUNT(*) FROM tbl_kazi_payment WHERE fundi_id = '$fundi_id' AND is_active = 1 AND payment_mode_id = tbl_kazi_payment_mode.payment_mode_id) > 0, 2, IF((SELECT COUNT(*) FROM tbl_kazi_payment WHERE fundi_id = '$fundi_id' AND payment_mode_id = tbl_kazi_payment_mode.payment_mode_id) > 0, 1, 0)) as_payment_order FROM tbl_kazi_payment_mode WHERE is_active = 1 ORDER BY as_payment_order DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";


$result_kazi_payment = mysqli_query($conn, $sql_kazi_payment);

$response_mode_payment = array();

while($row_kazi_payment =mysqli_fetch_array($result_kazi_payment)){
	$payment_mode_id = $row_kazi_payment[0];
	//get fundi payments data starts
$sqlFundiPayments = " SELECT * FROM tbl_kazi_payment WHERE payment_mode_id = '$payment_mode_id' AND is_active = 1 ORDER BY kazi_payment_id ASC;";
$resultFundiPayments = mysqli_query($conn, $sqlFundiPayments);

$responseFundiPayments = array();

while($row_fundi_payments=mysqli_fetch_array($resultFundiPayments)){ 
$kazi_payment_id = $row_fundi_payments[0];

	array_push($responseFundiPayments, array("kazi_payment_id"=>$row_fundi_payments[0],"fundi_id"=>$row_fundi_payments[1],"payment_code"=>$row_fundi_payments[2],"payment_mode_id"=>$row_fundi_payments[3],
	"is_active"=>$row_fundi_payments[4],"created"=>$row_fundi_payments[5]));
}
//get fundi payments data ends	


		array_push($response_mode_payment, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages,"payment_mode_id"=>$row_kazi_payment[0],"payment_mode_value"=>$row_kazi_payment[1],
		"payment_mode_name"=>$row_kazi_payment[2],"payment_mode_code"=>$row_kazi_payment[3], "is_active"=>$row_kazi_payment[4], "heading"=>$row_kazi_payment[5], 
		 "description"=>$row_kazi_payment[6], "payment_rgb"=>$row_kazi_payment[7], 'payment_logo'=>$row_kazi_payment[8], 'payment_logo_color_thumb'=>$row_kazi_payment[9],
		 "responseFundiPayments"=>json_encode(array("item_fundi_payments"=>$responseFundiPayments))));	
}	

	//get fundi account data starts
$sqlFundiAccounts = " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id ASC;";
$resultFundiAccounts = mysqli_query($conn, $sqlFundiAccounts);

$responseFundiAccounts = array();

while($row_fundi=mysqli_fetch_array($resultFundiAccounts)){ 
$kazi_payment_id = $row_fundi[0];

	array_push($responseFundiAccounts, array("fundi_id"=>$row_fundi[0],"fundi_full_name"=>$row_fundi[1],
		"fundi_last_name"=>$row_fundi[2],"shop_name"=>$row_fundi[3], "username"=>$row_fundi[4], "fundi_profile"=>$row_fundi[8], 
		"fundi_rgb"=>get_decode_color_pass_saved($row_fundi[9]), "fundi_status"=>$row_fundi[10],  "fundi_email"=>$row_fundi[11], 
		"fund_phone"=>$row_fundi[12], "fundi_thumb_color"=>$row_fundi[13], "token"=>$row_fundi[14], "login_status"=>$row_fundi[15], "fundi_mahali_kazi"=>$row_fundi[16], "created"=>$row_fundi[17]));
}
//get fundi account data ends	

	//get fundi kazi jumla data starts
$sqlFundiTotalKazis = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ORDER BY fundi_kazi_jumla_id ASC;";
$resultFundiTotalKazis = mysqli_query($conn, $sqlFundiTotalKazis);

$responseFundiTotalKazis = array();

while($row_fundi_kazi_jumla=mysqli_fetch_array($resultFundiTotalKazis)){ 
$fundi_kazi_jumla_id = $row_fundi_kazi_jumla[0];

	array_push($responseFundiTotalKazis, array("fundi_kazi_jumla_id"=>$row_fundi_kazi_jumla[0],"fundi_id"=>$row_fundi_kazi_jumla[1],
		"total_kazi"=>$row_fundi_kazi_jumla[2]));
}
//get fundi kazi jumla data ends	
//get fundi calculator data starts
$sqlFundiCalculator = " SELECT * FROM tbl_kazi_payment_mode_calculator WHERE is_active = 1 ORDER BY payment_mode_calculator_id ASC;";
$resultFundiCalculator = mysqli_query($conn, $sqlFundiCalculator);

$responseFundiCalculator = array();

while($row_fundi_calculator=mysqli_fetch_array($resultFundiCalculator)){ 
$fundi_kazi_jumla_id = $row_fundi_calculator[0];

	array_push($responseFundiCalculator, array("payment_mode_calculator_id"=>$row_fundi_calculator[0],"mode_calculator_number"=>$row_fundi_calculator[1],
		"mode_calculator_price"=>$row_fundi_calculator[2], "is_active"=>$row_fundi_calculator[3]));
}
//get fundi calculator data ends	
$response_kazi_payment = array();

	array_push($response_kazi_payment, array( "responseFundiTotalKazis"=>json_encode(array("item_fundi_total_kazi"=>$responseFundiTotalKazis)), 
		 "responseFundiAccounts"=>json_encode(array("item_fundi_accounts"=>$responseFundiAccounts)), 
		 "response_mode_payment"=>json_encode(array("item_mode_payments"=>$response_mode_payment)), 
		 "responseFundiCalculator"=>json_encode(array("item_calculator"=>$responseFundiCalculator))));
		
echo json_encode(array( "itemsKaziPayment"=>$response_kazi_payment));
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