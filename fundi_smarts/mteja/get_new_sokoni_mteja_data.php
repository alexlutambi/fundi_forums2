<?php
sleep(2);

include_once("../database/connection.php");
$token = $_POST['token'];
$mteja_id = $_POST['mteja_id'];
	$results_per_page_sub = $_POST['results_per_page_sub'];
	
if(mysqli_query($conn, "UPDATE tbl_wateja SET token = '$token' WHERE mteja_id = '$mteja_id'")){
	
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
$sql_professionals = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE tbl_fundi_registered_professional.professional_id = tbl_fundi_professional.professional_id) AS total_fundi FROM tbl_fundi_professional WHERE is_active = 1 ORDER BY total_fundi DESC;";

$result_professionals = mysqli_query($conn, $sql_professionals);


$number_of_results_professionals = mysqli_num_rows($result_professionals);

//number of total pages available
$number_of_pages_professionals = ceil($number_of_results_professionals/$results_per_page_sub);

//determine which page number visitor is currently on
if(!isset($_POST['page_number_sub'])){
	$page_professionals = 1;
}else{
	$page_professionals = $_POST['page_number_sub'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_professionals = ($page_professionals-1)*$results_per_page_sub;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_professionals = $number_of_pages_professionals - $page_professionals;

$sqlProfessionals = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE tbl_fundi_registered_professional.professional_id = tbl_fundi_professional.professional_id) AS total_fundi FROM tbl_fundi_professional WHERE is_active = 1 ORDER BY total_fundi DESC LIMIT ".$this_page_first_result_professionals.','.$results_per_page_sub.";";
$resultProfessionals = mysqli_query($conn, $sqlProfessionals);

$responseProfessionals = array();

while($row_professionals=mysqli_fetch_array($resultProfessionals)){ 
$professional_id = $row_professionals[0];

//get aina vifaa data starts

$sql_vifaa = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_miliki_kifaa WHERE kifaa_aina_id = tbl_fundi_vifaa_aina.kifaa_aina_id) AS total_user_kifaa FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' ORDER BY total_user_kifaa DESC;";

$result_vifaa = mysqli_query($conn, $sql_vifaa);


$number_of_results_vifaa = mysqli_num_rows($result_vifaa);

//number of total pages available
$number_of_pages_vifaa = ceil($number_of_results_vifaa/$results_per_page_sub);

//determine which page number visitor is currently on
if(!isset($_POST['page_number_sub'])){
	$page_vifaa = 1;
}else{
	$page_vifaa = $_POST['page_number_sub'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_vifaa = ($page_vifaa-1)*$results_per_page_sub;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_vifaa = $number_of_pages_vifaa - $page_vifaa;

$sqlAinaVifaa = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_miliki_kifaa WHERE kifaa_aina_id = tbl_fundi_vifaa_aina.kifaa_aina_id) AS total_user_kifaa FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' ORDER BY total_user_kifaa DESC LIMIT ".$this_page_first_result_vifaa.','.$results_per_page_sub.";";
$resultAinaVifaa = mysqli_query($conn, $sqlAinaVifaa);

$responseAinaVifaa = array();

 
while($row_aina_vifaa=mysqli_fetch_array($resultAinaVifaa)){ 

	array_push($responseAinaVifaa, array("remained_pages"=>$remained_pages_vifaa,"number_of_pages"=>$number_of_pages_vifaa, "kifaa_aina_id"=>$row_aina_vifaa[0],"professional_id"=>$row_aina_vifaa[1],"aina_kifaa"=>$row_aina_vifaa[2]));
}
//get aina vifaa data ends
	array_push($responseProfessionals, array("remained_pages"=>$remained_pages_professionals,"number_of_pages"=>$number_of_pages_professionals, "professional_id"=>$row_professionals[0],"professional"=>$row_professionals[1],
	"is_active"=>$row_professionals[2],"professional_hint"=>$row_professionals[3],"professional_header"=>$row_professionals[4],
	"professional_btn"=>$row_professionals[5],"created"=>$row_professionals[6],"total_fundi"=>$row_professionals[7], 
	"response_aina_vifaa"=>json_encode(array("item_aina_vifaa"=>$responseAinaVifaa))));
}
//get professionals data ends	
//get tokens data starts
$sqlTokens = " SELECT * FROM tbl_mteja_kazi_jumla WHERE mteja_id = '$mteja_id' ORDER BY mteja_kazi_jumla_id ASC;";
$resultTokens = mysqli_query($conn, $sqlTokens);

$responseTokens = array();

 
while($row_token=mysqli_fetch_array($resultTokens)){ 

	array_push($responseTokens, array("mteja_kazi_jumla_id"=>$row_token[0],"mteja_id"=>$row_token[1],"total_token"=>$row_token[2]));
}
//get tokens data ends
$responseFundiData = array();

	array_push($responseFundiData, array("response_professionals"=>json_encode(array("items_professionals"=>$responseProfessionals)),
	"response_countries"=>json_encode(array("item_countries"=>$responseCountries)),
	"response_tokens"=>json_encode(array("item_tokens"=>$responseTokens))));
	
echo json_encode(array("itemsFundiData"=>$responseFundiData));

//seller data ends	


?>