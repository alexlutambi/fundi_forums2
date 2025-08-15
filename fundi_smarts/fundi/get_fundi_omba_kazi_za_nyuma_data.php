<?php
sleep(2);

include_once("../database/connection.php");

if(isset($_POST['fundi_id']) && isset($_POST['token'])){
	$fundi_id = $_POST['fundi_id'];
	$token = $_POST['token'];
	$results_per_page = $_POST['results_per_page'];
	
	$sql_imagez = "SELECT * FROM tbl_fundi_kazi_zilizopita_images WHERE fundi_id = '$fundi_id' ORDER BY kazi_zilizopita_images_id DESC;";

$result_imagez = mysqli_query($conn, $sql_imagez);


$number_of_results = mysqli_num_rows($result_imagez);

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

$sqlKaziNyumaImages = " SELECT * FROM tbl_fundi_kazi_zilizopita_images WHERE fundi_id = '$fundi_id' ORDER BY kazi_zilizopita_images_id DESC LIMIT ".$this_page_first_result.','.$results_per_page.";";
$resultKaziNyumaImages = mysqli_query($conn, $sqlKaziNyumaImages);

$responseKaziZilizopitaImages = array();

 
while($row_kazi_zilizopita_images=mysqli_fetch_array($resultKaziNyumaImages)){ 

	array_push($responseKaziZilizopitaImages, array("remained_pages"=>$remained_pages,"number_of_pages"=>$number_of_pages, "kazi_zilizopita_images_id"=>$row_kazi_zilizopita_images[0],"fundi_id"=>$row_kazi_zilizopita_images[1],"kazi_zilizopita_url"=>$row_kazi_zilizopita_images[2],"kazi_zilizopita_rgb"=>get_decode_color_pass_saved($row_kazi_zilizopita_images[3]),"kazi_zilizopita_thumb_color"=>$row_kazi_zilizopita_images[4]));
}

echo json_encode(array( "item_fundi_kazi_nyuma"=>$responseKaziZilizopitaImages));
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