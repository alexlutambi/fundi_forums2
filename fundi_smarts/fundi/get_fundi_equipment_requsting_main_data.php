<?php

include_once("../database/connection.php");
$user_id = $_POST['user_id'];
$user_status = $_POST['user_status'];

$responseUserToken = array();
if($user_status == "fundi"){
    //get user token data starts
$sqUserToken = " SELECT * FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$user_id' ORDER BY fundi_kazi_jumla_id ASC;";
$resultUserToken = mysqli_query($conn, $sqUserToken);

while($row_user_token=mysqli_fetch_array($resultUserToken)){ 

	array_push($responseUserToken, array("kazi_jumla_id"=>$row_user_token[0],"user_id"=>$row_user_token[1],"total_kazi"=>$row_user_token[2]));
}
//get user token data ends
}

if($user_status == "mteja"){
     //get user token data starts
$sqUserToken = " SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$user_id' ORDER BY mteja_kazi_jumla_id ASC;";
$resultUserToken = mysqli_query($conn, $sqUserToken);

while($row_user_token=mysqli_fetch_array($resultUserToken)){ 

	array_push($responseUserToken, array("kazi_jumla_id"=>$row_user_token[0],"user_id"=>$row_user_token[1],"total_kazi"=>$row_user_token[2]));
}
//get user token data ends 
}
	$sqlCountries = " SELECT * FROM tbl_countries ORDER BY country_id DESC;";
$resultCountries = mysqli_query($conn, $sqlCountries);

$responseCountries = array();
//get country data starts
while($row_countries =mysqli_fetch_array($resultCountries)){
$country_id = $row_countries[0];

//get region data starts
$sqlRegion = " SELECT * FROM tbl_regions WHERE country_id = '$country_id' ORDER BY regions ASC;";
$resultRegion = mysqli_query($conn, $sqlRegion);

$responseRegion = array();

while($row_region=mysqli_fetch_array($resultRegion)){ 
$region_id = $row_region[0];

//get wilaya data starts
$sqlWilaya = " SELECT * FROM tbl_wilaya WHERE region_id = '$region_id' AND is_mall = 0 ORDER BY wilaya ASC;";
$resultWilaya = mysqli_query($conn, $sqlWilaya);

$responseWilaya = array();

 
while($row_wilaya=mysqli_fetch_array($resultWilaya)){ 

	array_push($responseWilaya, array("wilaya_id"=>$row_wilaya[0],"region_id"=>$row_wilaya[1],"wilaya"=>$row_wilaya[2],"created"=>$row_wilaya[3],"is_mall"=>$row_wilaya[4],"is_active"=>$row_wilaya[5]));
}
//get wilaya data ends
	array_push($responseRegion, array("region_id"=>$row_region[0],"regions"=>$row_region[1],"country_id"=>$row_region[2],"total_shops"=>$row_region[3],"is_active"=>$row_region[4],
	"response_wilaya"=>json_encode(array("item_wilaya"=>$responseWilaya))));
}
//get region data ends	
	array_push($responseCountries, array("country_id"=>$row_countries[0],"country_name"=>$row_countries[1],"is_active"=>$row_countries[2],"created"=>$row_countries[3],"name_code"=>$row_countries[4],
	"response_region"=>json_encode(array("item_region"=>$responseRegion))));
}
//get country data ends

//get professionals data starts
$sqlProfessionals = " SELECT * FROM tbl_renting_equipment_category WHERE is_active = 1 ORDER BY professional_id DESC;";
$resultProfessionals = mysqli_query($conn, $sqlProfessionals);

$responseProfessionals = array();

while($row_professionals=mysqli_fetch_array($resultProfessionals)){ 
$professional_id = $row_professionals[0];

//get aina vifaa data starts
$sqlAinaVifaa = " SELECT * FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' ORDER BY kifaa_aina_id ASC;";
$resultAinaVifaa = mysqli_query($conn, $sqlAinaVifaa);

$responseAinaVifaa = array();

 
while($row_aina_vifaa=mysqli_fetch_array($resultAinaVifaa)){ 

	array_push($responseAinaVifaa, array("kifaa_aina_id"=>$row_aina_vifaa[0],"professional_id"=>$row_aina_vifaa[1],"aina_kifaa"=>$row_aina_vifaa[2]));
}
//get aina vifaa data ends
	array_push($responseProfessionals, array("professional_id"=>$row_professionals[0],"professional"=>$row_professionals[1],
	"is_active"=>$row_professionals[2],"professional_hint"=>$row_professionals[3],"professional_header"=>$row_professionals[4],
	"professional_btn"=>$row_professionals[5],"created"=>$row_professionals[6],"total_fundi"=>0, 
	"response_aina_vifaa"=>json_encode(array("item_aina_vifaa"=>$responseAinaVifaa))));
}
//get professionals data ends	

$responseFundiData = array();

	array_push($responseFundiData, array("response_user_token"=>json_encode(array("items_user_token"=>$responseUserToken)), "response_professionals"=>json_encode(array("items_professionals"=>$responseProfessionals)),
	"response_countries"=>json_encode(array("item_countries"=>$responseCountries))));
	
echo json_encode(array("itemsFundiData"=>$responseFundiData));

//seller data ends	


?>