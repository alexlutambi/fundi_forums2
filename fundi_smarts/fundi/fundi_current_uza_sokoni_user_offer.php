        <?php
sleep(2);

include_once("../database/connection.php");
if(isset($_POST['fundi_id'])){
	$fundi_id = $_POST['fundi_id'];
    $sokoni_uza_kwa_fundi_id = $_POST['sokoni_uza_kwa_fundi_id'];
 
 //get fundi offer data starts
$sqlFundiOffer = " SELECT * FROM tbl_sokoni_uza_kwa_fundi_offer_fundi WHERE sokoni_uza_kwa_fundi_id = '$sokoni_uza_kwa_fundi_id' AND fundi_id = '$fundi_id' ORDER BY sokoni_uza_kwa_fundi_offer_id DESC;";
$resultFundiOffer = mysqli_query($conn, $sqlFundiOffer);

$responseFundiOffer = array();

while($row_fundi_offer=mysqli_fetch_array($resultFundiOffer)){ 
$address_id = $row_fundi_offer[0];

	array_push($responseFundiOffer, array("sokoni_uza_kwa_fundi_offer_id"=>$row_fundi_offer[0],"sokoni_uza_kwa_fundi_id"=>$row_fundi_offer[1],"fundi_id"=>$row_fundi_offer[2],"offer_maelezo"=>$row_fundi_offer[3],
	"offer_price"=>$row_fundi_offer[4],"is_user_seen"=>$row_fundi_offer[5], "created"=>$row_fundi_offer[6]));
}
//get fundi offer data ends	


echo json_encode(array("itemsFundiCurrentOfferData"=>$responseFundiOffer));

}else{
	$responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsFundiCurrentOfferData"=>$responseFundiData));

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