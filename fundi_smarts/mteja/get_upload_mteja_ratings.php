<?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id']) && isset($_POST['feedback']) && isset($_POST['mteja_id']) && isset($_POST['total_rating'])){

	$fundi_id = $_POST['fundi_id'];
	$feedback = $_POST['feedback'];
    $mteja_id = $_POST['mteja_id'];
	$total_rating = $_POST['total_rating'];
	$ratings = $_POST['ratings']; 
	;
//get mteja check rating data starts

if(mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' AND mteja_id = '$mteja_id' ORDER BY rating_id DESC;")) > 0){
	//get mteja request data starts

if(mysqli_query($conn, " UPDATE tbl_fundi_ratings SET total_rating = '$total_rating', feedback = '$feedback' WHERE fundi_id = '$fundi_id' AND mteja_id = '$mteja_id';")){
	
	//SHOP RATING DETAILS STARTS
$tamarind_shop_ratings = [];
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating)
 FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id  = '$fundi_id' AND 
 fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id') ORDER BY fundi_id DESC;";		
	

$result_rating_count = mysqli_query($conn, $sql_rating_count);

while($row_rating_count_data=mysqli_fetch_array($result_rating_count)){

  $total_rating = $row_rating_count_data['total_rating'];
  $total_user_rated = $row_rating_count_data['total_user_rated'];
//remainder stars

$full_star = $total_rating / $total_user_rated;

  $tamarind_shop_rating = [
    
    'total_user_rated' => $row_rating_count_data['total_user_rated'],
    'full_star' => ceil($full_star),
    'total_rating' => $row_rating_count_data['total_rating']
  ];
  $tamarind_shop_ratings[] = $tamarind_shop_rating;
}
//SHOP RATING DETAILS ENDS

$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' AND mteja_id = '$mteja_id'  ORDER BY (SELECT COUNT(*) FROM tbl_wateja WHERE mteja_id = tbl_fundi_ratings.mteja_id AND mteja_id = '$mteja_id') DESC ;";


$result_seller_ratings = mysqli_query($conn, $sql_seller_ratings);

$response_ratings_fundi = array();

while($row_rating_seller=mysqli_fetch_array($result_seller_ratings)){
	$mteja_id = $row_rating_seller[2];
//get mteja data starts
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 
$mteja_id = $row_mteja[0];

	array_push($responseMteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]),"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10]));
}
//get mteja data ends	
		array_push($response_ratings_fundi, array("rating_id"=>$row_rating_seller[0],"fundi_id"=>$row_rating_seller[1],
		"mteja_id"=>$row_rating_seller[2],"total_rating"=>$row_rating_seller[3],
		"feedback"=>$row_rating_seller[4], "created"=>$row_rating_seller[5], "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja))));
		
}	


$response_main_compress = array();
	array_push($response_main_compress, array("response_shop_ratings"=>json_encode(array("item_shop_ratings"=>$tamarind_shop_ratings)), "response_rating_fundi"=>json_encode(array("item_fundi_ratings"=>$response_ratings_fundi))));

$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"rating_uploaded_sucessfully","message"=>"Your rating uploaded successfully", "response_main_fundi_ratings"=>json_encode(array("item_main_data"=>$response_main_compress))));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));
	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"rating_upload_failed","message"=>"Your rating upload failed"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}
//get mteja request data ends
}else{
	//RATING NEW
	//get mteja request data starts

if(mysqli_query($conn, " INSERT INTO tbl_fundi_ratings(fundi_id, mteja_id, total_rating, feedback) VALUES('$fundi_id', '$mteja_id', '$total_rating', '$feedback');")){
	
	//SHOP RATING DETAILS STARTS
$tamarind_shop_ratings = [];
$sql_rating_count = "SELECT *, (SELECT COUNT(*) FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_user_rated, (SELECT SUM(total_rating)
 FROM tbl_fundi_ratings WHERE fundi_id = tbl_mafundi.fundi_id) AS total_rating FROM tbl_mafundi WHERE fundi_id  = '$fundi_id' AND 
 fundi_id IN(SELECT fundi_id FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id') ORDER BY fundi_id DESC;";		
	

$result_rating_count = mysqli_query($conn, $sql_rating_count);

while($row_rating_count_data=mysqli_fetch_array($result_rating_count)){

  $total_rating = $row_rating_count_data['total_rating'];
  $total_user_rated = $row_rating_count_data['total_user_rated'];
//remainder stars

$full_star = $total_rating / $total_user_rated;

  $tamarind_shop_rating = [
    
    'total_user_rated' => $row_rating_count_data['total_user_rated'],
    'full_star' => ceil($full_star),
    'total_rating' => $row_rating_count_data['total_rating']
  ];
  $tamarind_shop_ratings[] = $tamarind_shop_rating;
}
//SHOP RATING DETAILS ENDS

$sql_seller_ratings = " SELECT * FROM tbl_fundi_ratings WHERE fundi_id = '$fundi_id' AND mteja_id = '$mteja_id' ORDER BY (SELECT COUNT(*) FROM tbl_wateja WHERE mteja_id = tbl_fundi_ratings.mteja_id AND mteja_id = '$mteja_id') DESC ;";


$result_seller_ratings = mysqli_query($conn, $sql_seller_ratings);

$response_ratings_fundi = array();

while($row_rating_seller=mysqli_fetch_array($result_seller_ratings)){
	$mteja_id = $row_rating_seller[2];
//get mteja data starts
$sqlMteja = " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id ASC;";
$resultMteja = mysqli_query($conn, $sqlMteja);

$responseMteja = array();

while($row_mteja=mysqli_fetch_array($resultMteja)){ 
$mteja_id = $row_mteja[0];

	array_push($responseMteja, array("mteja_id"=>$row_mteja[0],"mteja_full_name"=>$row_mteja[1],"user_email"=>$row_mteja[2],"mteja_profile"=>$row_mteja[5],"mteja_rgb"=>get_decode_color_pass_saved($row_mteja[6]),"mteja_thumb_color"=>$row_mteja[9], "token"=>$row_mteja[10]));
}
//get mteja data ends	
		array_push($response_ratings_fundi, array("rating_id"=>$row_rating_seller[0],"fundi_id"=>$row_rating_seller[1],
		"mteja_id"=>$row_rating_seller[2],"total_rating"=>$row_rating_seller[3],
		"feedback"=>$row_rating_seller[4], "created"=>$row_rating_seller[5], "response_mteja"=>json_encode(array("item_mteja"=>$responseMteja))));
		
}	


$response_main_compress = array();
	array_push($response_main_compress, array("response_shop_ratings"=>json_encode(array("item_shop_ratings"=>$tamarind_shop_ratings)), "response_rating_fundi"=>json_encode(array("item_fundi_ratings"=>$response_ratings_fundi))));

$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"rating_uploaded_sucessfully","message"=>"Your rating uploaded successfully", "response_main_fundi_ratings"=>json_encode(array("item_main_data"=>$response_main_compress))));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));
	
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"rating_upload_failed","message"=>"Your rating upload failed"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

}
//get mteja request data ends
}
 //get mteja check rating data ends
              
			

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiData"=>$responseFundiData));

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