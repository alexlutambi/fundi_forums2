        <?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id'])){
	$fundi_id = $_POST['fundi_id'];
    $sokoni_uza_kwa_fundi_id = $_POST['sokoni_uza_kwa_fundi_id'];
 $offer_price = $_POST['offer_price'];
 $offer_maelezo = $_POST['offer_maelezo'];
 
if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' AND fundi_id = '$fundi_id' ORDER BY sokoni_uza_kwa_fundi_offer_id DESC")) > 0){
	//update starts
if(mysqli_query($conn, " UPDATE tbl_sokoni_uza_kwa_fundi_offer_fundi SET offer_maelezo = '$offer_maelezo', offer_price = '$offer_price' WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' AND fundi_id = '$fundi_id';")){
	//TOKEN UPDATE STARTS
	
	$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ;");
	
	while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
	$total_kazi = $row_maombi_yaliyopo[0] - 1;
	if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi' WHERE fundi_id = '$fundi_id';")){
	
	}
	}
	
	//TOKEN UPDATE ENDS
	
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"offer_uploaded_successfully","message"=>"Update offer Successfully..."));

	echo json_encode(array("itemsFundiNewOfferData"=>$responseFundiData));
}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"update_offer_failed","message"=>"Upldate offer failed, Tray again..."));

	echo json_encode(array("itemsFundiNewOfferData"=>$responseFundiData));
}
	//update ends
}else{
	//insert starts
if(mysqli_query($conn, " INSERT INTO tbl_sokoni_uza_kwa_fundi_offer_fundi(sokoni_uza_kwa_fundi_id, fundi_id, offer_maelezo, offer_price) VALUES('$sokoni_uza_kwa_fundi_id', '$fundi_id', '$offer_maelezo', '$offer_price');")){
//TOKEN UPDATE STARTS
	
$result_maombi_yaliyopo = mysqli_query($conn, "SELECT total_kazi FROM tbl_fundi_kazi_jumla WHERE fundi_id = '$fundi_id' ;");
	
while($row_maombi_yaliyopo=mysqli_fetch_array($result_maombi_yaliyopo)){ 
$total_kazi = $row_maombi_yaliyopo[0] - 1;
if(mysqli_query($conn, " UPDATE tbl_fundi_kazi_jumla SET total_kazi = '$total_kazi' WHERE fundi_id = '$fundi_id';")){

}
}

//TOKEN UPDATE ENDS

	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"offer_uploaded_successfully","message"=>"Upload offer Successfully..."));

	echo json_encode(array("itemsFundiNewOfferData"=>$responseFundiData));
}else{
		$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"upload_offer_failed","message"=>"Upload offer failed, Tray again..."));

	echo json_encode(array("itemsFundiNewOfferData"=>$responseFundiData));

}
	//insert ends
}

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiNewOfferData"=>$responseFundiData));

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