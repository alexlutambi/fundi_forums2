<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['professional_id'])){
	$results_per_page = $_POST['results_per_page'];

	$professional_id = $_POST['professional_id'];
 
 
	$sql = " SELECT *, (SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) AS total_fundi FROM tbl_fundi_professional WHERE is_active = 1 ORDER BY total_fundi DESC;";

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

$sql_fundi = " SELECT *, (SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) AS total_fundi, IF((SELECT COUNT(*) FROM tbl_mafundi WHERE fundi_status = 'Enable' AND fundi_id IN(SELECT fundi_id FROM tbl_fundi_registered_professional WHERE professional_id = tbl_fundi_professional.professional_id)) > 0, 'kuna_fundi', 'hamna_fundi') AS pro_status FROM tbl_fundi_professional WHERE is_active = 1 ORDER BY total_fundi DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";


$result_fundi = mysqli_query($conn, $sql_fundi);

$response_fundi = array();

while($row_fundi =mysqli_fetch_array($result_fundi)){
	$professional_id = $row_fundi[0];
	
	//get fundi professional more data starts
$sqlFundiProfessionalMore = " SELECT * FROM tbl_fundi_professional_more WHERE professional_id = '$professional_id' ORDER BY professional_more_id ASC;";
$resultFundiProfessionalMore = mysqli_query($conn, $sqlFundiProfessionalMore);

$responseFundiProfessionalMore  = array();

while($row_fundi_professional_more =mysqli_fetch_array($resultFundiProfessionalMore)){ 

	array_push($responseFundiProfessionalMore, array("professional_more_id"=>$row_fundi_professional_more[0],"professional_id"=>$row_fundi_professional_more[1],"professional_icon"=>$row_fundi_professional_more[2]));
}
//get fundi professional more data ends	
		array_push($response_fundi, array( "remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "professional_id"=>$row_fundi[0],"professional"=>$row_fundi[1],
		"is_active"=>$row_fundi[2],"professional_hint"=>$row_fundi[3], "professional_header"=>$row_fundi[4], "professional_btn"=>$row_fundi[5], 
		 "created"=>$row_fundi[6], "total_fundi"=>$row_fundi[7], 'pro_status'=>$row_fundi[8], 
		 "response_fundi_professional_more"=>json_encode(array("item_fundi_professional_more"=>$responseFundiProfessionalMore))));	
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