<?php
sleep(2);

include_once("../database/connection.php");
$token = $_POST['token'];
$fundi_id = $_POST['fundi_id'];
$professional_id = $_POST['professional_id'];
$kifaa_aina_id = $_POST['kifaa_aina_id'];

	$results_per_page_sub = $_POST['results_per_page_sub'];
	
if(mysqli_query($conn, "UPDATE tbl_mafundi SET token = '$token' WHERE fundi_id = '$fundi_id'")){
	
}

//get aina vifaa data starts

$sql_vifaa = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_miliki_kifaa WHERE kifaa_aina_id = tbl_fundi_vifaa_aina.kifaa_aina_id) AS total_user_kifaa, IF(kifaa_aina_id = '$kifaa_aina_id', 1, 0) AS order_vifaa FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' ORDER BY order_vifaa DESC;";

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

$sqlAinaVifaa = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_miliki_kifaa WHERE kifaa_aina_id = tbl_fundi_vifaa_aina.kifaa_aina_id) AS total_user_kifaa, IF(kifaa_aina_id = '$kifaa_aina_id', 1, 0) AS order_vifaa FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' ORDER BY order_vifaa DESC LIMIT ".$this_page_first_result_vifaa.','.$results_per_page_sub.";";
$resultAinaVifaa = mysqli_query($conn, $sqlAinaVifaa);

$responseAinaVifaa = array();

 
while($row_aina_vifaa=mysqli_fetch_array($resultAinaVifaa)){ 

	array_push($responseAinaVifaa, array("remained_pages"=>$remained_pages_vifaa,"number_of_pages"=>$number_of_pages_vifaa, "kifaa_aina_id"=>$row_aina_vifaa[0],"professional_id"=>$row_aina_vifaa[1],"aina_kifaa"=>$row_aina_vifaa[2],"order_vifaa"=>$row_aina_vifaa['order_vifaa']));
}
	

$sqlFundiProfessional = " SELECT * FROM tbl_fundi_professional WHERE professional_id = '$professional_id' ORDER BY professional_id DESC;";
$resultFundiProfessional = mysqli_query($conn, $sqlFundiProfessional);

$responseFundiProfessional = array();

 
while($row_fundi_professional=mysqli_fetch_array($resultFundiProfessional)){ 

	array_push($responseFundiProfessional, array("professional_id"=>$row_fundi_professional[0],"professional_hint"=>$row_fundi_professional[3],"professional_btn"=>$row_fundi_professional[5]));
}
$responseFundiData = array();

	array_push($responseFundiData, array("response_fundi_professional"=>json_encode(array("item_fundi_professional"=>$responseFundiProfessional)), "response_aina_vifaa"=>json_encode(array("item_aina_vifaa"=>$responseAinaVifaa))));
	
echo json_encode(array("itemsFundiData"=>$responseFundiData));

//seller data ends	


?>