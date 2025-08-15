<?php
sleep(2);

include_once("../database/connection.php");
$token = $_POST['token'];
$duka_id = $_POST['duka_id'];
$results_per_page = $_POST['results_per_page'];
	
//FUNDI MY HITAJI SOKONI STARTS

$sql_maduka_products = " SELECT * FROM tbl_maduka_products WHERE duka_id = '$duka_id' ORDER BY maduka_product_id DESC;";

$result_maduka_products = mysqli_query($conn, $sql_maduka_products);


$number_of_results_maduka_products = mysqli_num_rows($result_maduka_products);

//number of total pages available
$number_of_pages_maduka_products = ceil($number_of_results_maduka_products/$results_per_page);

//determine which page number visitor is currently on
if(!isset($_POST['page_number'])){
	$page_maduka_products = 1;
}else{
	$page_maduka_products = $_POST['page_number'];
}

//determine the sql LIMIT starting number for the results on the displaying page
$this_page_first_result_maduka_products = ($page_maduka_products-1)*$results_per_page;
//retrieve selected results from database and display them on page

//check remaining pages
$remained_pages_maduka_products = $number_of_pages_maduka_products - $page_maduka_products;

	$responseMadukaProductsData = array();

$sqlMadukaProducts = " SELECT * FROM tbl_maduka_products WHERE duka_id = '$duka_id' ORDER BY maduka_product_id DESC LIMIT ".$this_page_first_result_maduka_products.','.$results_per_page.";";

$resultMadukaProductsData = mysqli_query($conn, $sqlMadukaProducts);

//get mteja request data starts
while($row_maduka_products =mysqli_fetch_array($resultMadukaProductsData)){
$maduka_product_id = $row_maduka_products[0];
$duka_id_list = $row_maduka_products[1];

//get duka data starts

$responseMadukaData = array();

		$sqlMaduka = " SELECT * FROM tbl_maduka INNER JOIN tbl_maduka_logo ON tbl_maduka_logo.duka_id = tbl_maduka.duka_id WHERE tbl_maduka.duka_id = '$duka_id_list' ORDER BY created DESC;";
$resultMaduka = mysqli_query($conn, $sqlMaduka);

while($row_madukai =mysqli_fetch_array($resultMaduka)){

	array_push($responseMadukaData, array("duka_id"=>$row_mafundi[0],"duka_full_name"=>$row_mafundi[1], "shop_name"=>$row_mafundi[3], "duka_mahali_kazi"=>$row_mafundi[16],
	"duka_logo"=>$row_mafundi[20],"duka_logo_rgb"=>get_decode_color_pass_saved($row_mafundi[21]),"mteja_phone"=>$row_mafundi[12],
	"duka_logo_thumb_color"=>$row_mafundi[22], 'token'=>$row_mafundi[14]));
}
//get duka data ends

//get maduka product images data starts
$sqlMadukaProductImage = " SELECT * FROM tbl_maduka_product_image WHERE maduka_product_id = '$maduka_product_id' ORDER BY maduka_product_image_id ASC;";
$resultMadukaProductImage = mysqli_query($conn, $sqlMadukaProductImage);

$responseMadukaProductImage = array();

while($row_maduka_product_image=mysqli_fetch_array($resultMadukaProductImage)){ 
$sokoni_hitaji_fundi_image_id = $row_maduka_product_image[0];

	array_push($responseMadukaProductImage, array("maduka_product_image_id"=>$row_fundi_hitaji_images[0],"maduka_product_id"=>$row_fundi_hitaji_images[1],"maduka_product_url"=>$row_fundi_hitaji_images[2], "maduka_product_rgb"=>get_decode_color_pass_saved($row_fundi_hitaji_images[3]), "maduka_product_thumb_color"=>$row_fundi_hitaji_images[4]));
}
//get maduka product images data ends
//get maduka address data starts
$sqlMadukaAddress = " SELECT * FROM tbl_maduka_address INNER JOIN tbl_countries ON tbl_countries.country_id = tbl_maduka_address.country_id INNER JOIN tbl_regions ON tbl_regions.region_id = tbl_maduka_address.region_id INNER JOIN tbl_wilaya ON tbl_wilaya.wilaya_id = tbl_maduka_address.wilaya_id WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' ORDER BY address_duka_id ASC;";
$resultMadukaAddress = mysqli_query($conn, $sqlMadukaAddress);

$responseMadukaAddress = array();

while($row_maduka_address=mysqli_fetch_array($resultMadukaAddress)){ 
$address_id = $row_maduka_address[0];

	array_push($responseMadukaAddress, array("address_duka_id"=>$row_fundi_address[0],"duka_id"=>$row_fundi_address[1],"country_id"=>$row_fundi_address[2],"region_id"=>$row_fundi_address[3],
	"wilaya_id"=>$row_fundi_address[4],"country_name"=>$row_fundi_address[6], "regions"=>$row_fundi_address[11], "wilaya"=>$row_fundi_address[17]));
}
//get maduka address data ends	


	array_push($responseMadukaProductsData, array("remained_pages"=>$remained_pages_maduka_products,"number_of_pages"=>$number_of_pages_maduka_products, "code"=>"data_available", "message"=>"data available", "maduka_product_id"=>$row_fundi_hitaja_sokoni_mafundi[0],"duka_id"=>$row_fundi_hitaja_sokoni_mafundi[1],
	"professional_id"=>$row_fundi_hitaja_sokoni_mafundi[2],"name"=>$row_fundi_hitaja_sokoni_mafundi[3],"price"=>$row_fundi_hitaja_sokoni_mafundi[4],
	"created"=>$row_fundi_hitaja_sokoni_mafundi[5], "response_maduka_address"=>json_encode(array("item_maduka_address"=>$responseMadukaAddress)),"response_maduka_data"=>json_encode(array("item_maduka_data"=>$responseMadukaData)), "response_maduka_product_image"=>json_encode(array("item_maduka_product_image"=>$responseMadukaProductImage))));
}
//FUNDI MY HITAJI SOKONI ENDS


//get maduka professional data starts
$sqlMadukaProfessional = " SELECT *, (SELECT COUNT(*) FROM tbl_maduka_products WHERE professional_id = tbl_maduka_registered_professional.professional_id AND duka_id = '$duka_id') AS total_product FROM tbl_maduka_registered_professional INNER JOIN tbl_fundi_professional ON tbl_fundi_professional.professional_id = tbl_maduka_registered_professional.professional_id WHERE duka_id = '$duka_id' ORDER BY duka_id ASC;";
$resultMadukaProfessional = mysqli_query($conn, $sqlMadukaProfessional);

$responseMadukaProfessional = array();

	array_push($responseMadukaProfessional, array("maduka_registered_professional_id"=>0,"duka_id"=>$duka_id,"professional_id"=>0,"professional"=>"All(".$number_of_results_maduka_products.")",
	"total_product"=>$number_of_results_maduka_products));
	
while($row_maduka_professional=mysqli_fetch_array($resultMadukaProfessional)){ 
$address_id = $row_maduka_professional[0];

	array_push($responseMadukaProfessional, array("maduka_registered_professional_id"=>$row_maduka_professional[0],"duka_id"=>$row_maduka_professional[1],"professional_id"=>$row_maduka_professional[2],"professional"=>$row_maduka_professional[4]."(".$row_maduka_professional['total_product'].")",
	"total_product"=>$row_maduka_professional['total_product']));
}
//get maduka professional data ends
echo json_encode(array("itemsMadukaProfessionalData"=>$responseMadukaProfessional, "itemsMadukaProductsData"=>$responseMadukaProductsData));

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