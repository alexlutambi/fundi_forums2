<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token']) && isset($_POST['hitaji_fundi_id'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
$hitaji_fundi_id = $_POST['hitaji_fundi_id'];


$sql_mteja = " SELECT * FROM tbl_fundi_omba_kazi INNER JOIN tbl_mafundi ON tbl_mafundi.fundi_id = tbl_fundi_omba_kazi.fundi_id WHERE tbl_fundi_omba_kazi.fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id' ORDER BY omba_kazi_id DESC;";


$result_mteja = mysqli_query($conn, $sql_mteja);

$response_mteja = array();

while($row_fundi =mysqli_fetch_array($result_mteja)){
	$omba_kazi_id = $row_fundi[0];
//get fundi budget data starts
$sqlFundiBudget = " SELECT * FROM tbl_fundi_omba_kazi_budget INNER JOIN tbl_fundi_budget ON tbl_fundi_budget.fundi_budget_id = tbl_fundi_omba_kazi_budget.fundi_budget_id INNER JOIN tbl_price_currency ON tbl_price_currency.price_currency_id = tbl_fundi_budget.price_currency_id WHERE omba_kazi_id = '$omba_kazi_id' ORDER BY omba_kazi_budget_id ASC;";
$resultFundiBudget = mysqli_query($conn, $sqlFundiBudget);

$responseFundiBudget = array();

while($row_fundi_budget=mysqli_fetch_array($resultFundiBudget)){ 

	array_push($responseFundiBudget, array("omba_kazi_budget_id"=>$row_fundi_budget[0],"omba_kazi_id"=>$row_fundi_budget[1],"fundi_budget_id"=>$row_fundi_budget[2], "fundi_budget"=>$row_fundi_budget[4], "price_currency"=>$row_fundi_budget[9]));
}

//get fundi budget data ends
//get images data starts
$sqlImages = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id = '$omba_kazi_id' ORDER BY kazi_omba_zilizopita_images_id ASC;";
$resultImages = mysqli_query($conn, $sqlImages);

$responseImages = array();

 
while($row_images=mysqli_fetch_array($resultImages)){ 

	array_push($responseImages, array("kazi_omba_zilizopita_images_id"=>$row_images[0],"omba_kazi_id"=>$row_images[1],"kazi_omba_zilizopita_url"=>$row_images[2],
	"kazi_omba_zilizopita_rgb"=>get_decode_color_pass_saved($row_images[3]),"kazi_omba_zilizopita_color"=>$row_images[4]));
}
//get images data ends	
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


		array_push($response_mteja, array("omba_kazi_id"=>$row_fundi[0],"fundi_id"=>$row_fundi[1],
		"hitaji_fundi_id"=>$row_fundi[2],"ombi_maelezo"=>$row_fundi[3],
		 "created"=>$row_fundi[4], "shop_name"=>$row_fundi[8],
		"responseFundiLogo"=>json_encode(array("item_fundi_logo"=>$responseFundiLogo)),
		"fundi_profile"=>$row_fundi[13], "fundi_rgb"=>get_decode_color_pass_saved($row_fundi[14]), "fundi_email"=>$row_fundi[16],
		"responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
		"fund_phone"=>$row_fundi[17], "fundi_thumb_color"=>$row_fundi[18], "fundi_mahali_kazi"=>$row_fundi[21],"response_fundi_budget"=>json_encode(array("item_fundi_budget"=>$responseFundiBudget)),
		 "response_related_images"=>json_encode(array("item_request_fundi_images"=>$responseImages))));
		
}	


echo json_encode(array( "itemsMteja"=>$response_mteja));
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