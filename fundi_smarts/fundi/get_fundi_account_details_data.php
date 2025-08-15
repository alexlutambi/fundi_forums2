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
		"responseFundiTotalKazis"=>json_encode(array("item_fundi_total_kazi"=>$responseFundiTotalKazis)), "responseFundiAddress"=>json_encode(array("item_fundi_address"=>$responseFundiAddress)),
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