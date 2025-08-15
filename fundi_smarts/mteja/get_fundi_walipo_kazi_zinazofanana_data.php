<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	$mteja_id = $_POST['mteja_id'];
	$hitaji_fundi_id = $_POST['hitaji_fundi_id'];


//KAZI ZINAZOFANANA DETAILS STARTS

	$results_per_page_pager = 10;
$sql_pager = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC;";

$result_pager = mysqli_query($conn, $sql_pager);


$number_of_results_pager = mysqli_num_rows($result_pager);

//number of total pages available
$number_of_pages_pager = ceil($number_of_results_pager/$results_per_page_pager);

//determine which page number visitor is currently on
if(!isset($_POST['page_number_zilizopo'])){
	$page_pager = 1;
}else{
	$page_pager = $_POST['page_number_zilizopo'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_pager = ($page_pager-1)*$results_per_page_pager;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_pager = $number_of_pages_pager - $page_pager;

$sql_kazi_zinazofanana = " SELECT * FROM tbl_fundi_omba_kazi_zinazofana WHERE omba_kazi_id IN(SELECT omba_kazi_id FROM tbl_fundi_omba_kazi WHERE fundi_id = '$fundi_id' AND hitaji_fundi_id = '$hitaji_fundi_id') ORDER BY kazi_omba_zilizopita_images_id DESC LIMIT ".$this_page_first_result_pager.','.$results_per_page_pager.";";


$result_kazi_zinazofanana = mysqli_query($conn, $sql_kazi_zinazofanana);

$response_kazi_zinazofanana = array();

while($row_kazi_zinazofanana =mysqli_fetch_array($result_kazi_zinazofanana)){
	$mteja_id = $row_kazi_zinazofanana[0];

		array_push($response_kazi_zinazofanana, array("kazi_omba_zilizopita_images_id"=>$row_kazi_zinazofanana[0],"omba_kazi_id"=>$row_kazi_zinazofanana[1],
		"kazi_omba_zilizopita_url"=>$row_kazi_zinazofanana[2],
		"kazi_omba_zilizopita_rgb"=>get_decode_color_pass_saved($row_kazi_zinazofanana[3]), "kazi_omba_zilizopita_color"=>$row_kazi_zinazofanana[4]));
		
}

//KAZI ZINAZOFANANA DETAILS ENDS

echo json_encode(array( "item_kazi_zinazofanana"=>$response_kazi_zinazofanana));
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