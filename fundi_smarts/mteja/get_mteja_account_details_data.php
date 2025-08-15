<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['mteja_id']) && isset($_POST['token'])){
	$mteja_id = $_POST['mteja_id'];
	$token = $_POST['token'];


$sql_mteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;";


$result_mteja = mysqli_query($conn, $sql_mteja);

$response_mteja = array();

while($row_mteja =mysqli_fetch_array($result_mteja)){
	$mteja_id = $row_mteja[0];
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
//get tokens data starts
$sqlTokens = " SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$mteja_id' ORDER BY mteja_kazi_jumla_id ASC;";
$resultTokens = mysqli_query($conn, $sqlTokens);

$responseTokens = array();

 
while($row_token=mysqli_fetch_array($resultTokens)){ 

	array_push($responseTokens, array("mteja_kazi_jumla_id"=>$row_token[0],"mteja_id"=>$row_token[1],"total_token"=>$row_token[2]));
}
//get tokens data ends
		array_push($response_mteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],
		"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],
		"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]), "mteja_status"=>$row_mteja[7],  "mteja_phone"=>$row_mteja[8], 
		"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10], "login_status"=>$row_mteja[11], "created"=>$row_mteja[12],
	"response_tokens"=>json_encode(array("item_tokens"=>$responseTokens)), "response_mteja_address"=>json_encode(array("item_mteja_address"=>$responseMtejaAddress))));
		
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