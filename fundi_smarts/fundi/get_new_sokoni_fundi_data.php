<?php
sleep(2);

include_once("../database/connection.php");
$token = $_POST['token'];
$fundi_id = $_POST['fundi_id'];
	$results_per_page_sub = $_POST['results_per_page_sub'];
	
if(mysqli_query($conn, "UPDATE tbl_mafundi SET token = '$token' WHERE fundi_id = '$fundi_id'")){
	
}

//get professionals data starts
$sql_professionals = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE tbl_fundi_registered_professional.professional_id = tbl_fundi_professional.professional_id) AS total_fundi FROM tbl_fundi_professional WHERE is_active = 1 AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY total_fundi DESC;";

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

$sqlProfessionals = " SELECT *, (SELECT COUNT(*) FROM tbl_fundi_registered_professional WHERE tbl_fundi_registered_professional.professional_id = tbl_fundi_professional.professional_id) AS total_fundi FROM tbl_fundi_professional WHERE is_active = 1 AND professional_id IN(SELECT professional_id FROM tbl_fundi_registered_professional WHERE fundi_id = '$fundi_id') ORDER BY total_fundi DESC LIMIT ".$this_page_first_result_professionals.','.$results_per_page_sub.";";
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
	"professional_btn"=>$row_professionals[5], "created"=>$row_professionals[6],"total_fundi"=>$row_professionals[7], 
		"responseFundiTotalKazis"=>json_encode(array("item_fundi_total_kazi"=>$responseFundiTotalKazis)),
	"response_aina_vifaa"=>json_encode(array("item_aina_vifaa"=>$responseAinaVifaa))));
}
//get professionals data ends	

$responseFundiData = array();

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

	array_push($responseFundiData, array("response_professionals"=>json_encode(array("items_professionals"=>$responseProfessionals)), 
	"responseFundiTotalKazis"=>json_encode(array("item_fundi_total_kazi"=>$responseFundiTotalKazis))));
	
echo json_encode(array("itemsFundiData"=>$responseFundiData));

//seller data ends	


?>