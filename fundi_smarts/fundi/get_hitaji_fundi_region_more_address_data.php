        <?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['country_id'])){
	$country_id = $_POST['country_id'];
 
	$results_per_page = $_POST['results_per_page'];

//get region data starts
$sql_address_region = " SELECT * FROM tbl_regions WHERE country_id = '$country_id' ORDER BY regions ASC;";

$result_address_region  = mysqli_query($conn, $sql_address_region);


$number_address_region_of_results = mysqli_num_rows($result_address_region);

//number of total pages available
$number_address_region_of_pages = ceil($number_address_region_of_results/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_address_region = 1;
}else{
	$page_address_region = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_address_region_page_first_result = ($page_address_region-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_address_region_pages = $number_address_region_of_pages - $page_address_region;

$sqlRegion = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi_address WHERE region_id = tbl_regions.region_id) AS total_wateja FROM tbl_regions WHERE country_id = '$country_id' ORDER BY regions ASC LIMIT ".$this_address_region_page_first_result.','.$results_per_page.";";
$resultRegion = mysqli_query($conn, $sqlRegion);

$responseRegion = array();

while($row_region=mysqli_fetch_array($resultRegion)){ 
$region_id = $row_region[0];

//get wilaya data starts
$sql_address_wilaya = "SELECT * FROM tbl_wilaya WHERE region_id = '$region_id' AND is_mall = 0 ORDER BY wilaya ASC;";

$result_address_wilaya  = mysqli_query($conn, $sql_address_wilaya);


$number_address_wilaya_of_results = mysqli_num_rows($result_address_wilaya);

//number of total pages available
$number_address_wilaya_of_pages = ceil($number_address_wilaya_of_results/$results_per_page);

//determine which page number visitor is currently on
	$page_address_wilaya = 1;

//determine the sql LIMIT starting number for the results on the displaying page
$this_address_wilaya_page_first_result = ($page_address_wilaya-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_address_wilaya_pages = $number_address_wilaya_of_pages - $page_address_wilaya;

$sqlWilaya = " SELECT *, (SELECT COUNT(*) FROM tbl_mteja_hitaji_fundi_address WHERE wilaya_id = tbl_wilaya.wilaya_id) AS total_wateja FROM tbl_wilaya WHERE region_id = '$region_id' AND is_mall = 0 ORDER BY wilaya ASC LIMIT ".$this_address_wilaya_page_first_result.','.$results_per_page.";";
$resultWilaya = mysqli_query($conn, $sqlWilaya);

$responseWilaya = array();

 
while($row_wilaya=mysqli_fetch_array($resultWilaya)){ 

	array_push($responseWilaya, array("remained_pages"=>$remained_address_wilaya_pages, "number_of_pages"=>$number_address_wilaya_of_pages, "wilaya_id"=>$row_wilaya[0],"region_id"=>$row_wilaya[1],"wilaya"=>$row_wilaya[2],"created"=>$row_wilaya[3],"is_mall"=>$row_wilaya[4],"is_active"=>$row_wilaya[5], "total_wateja"=>$row_wilaya['total_wateja']));
}
//get wilaya data ends
	array_push($responseRegion, array("remained_pages"=>$remained_address_region_pages,"number_of_pages"=>$number_address_region_of_pages, "region_id"=>$row_region[0],"regions"=>$row_region[1],"country_id"=>$row_region[2],"total_shops"=>$row_region[3],"is_active"=>$row_region[4], "total_wateja"=>$row_region['total_wateja'],
	"response_wilaya"=>json_encode(array("item_wilaya"=>$responseWilaya))));
}
//get region data ends	

//get main address data ends

echo json_encode(array("item_region"=>$responseRegion));

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("item_region"=>$responseFundiData));

}


//seller data ends	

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