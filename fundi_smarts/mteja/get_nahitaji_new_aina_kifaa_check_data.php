<?php
sleep(2);

include_once("../database/connection.php");
$professional_id = $_POST['professional_id'];
$aina_ya_kifaa = $_POST['aina_ya_kifaa'];

$response_new_kifaa = array();
//get new kifaa data starts
  if(mysqli_num_rows(mysqli_query($conn, " SELECT * FROM tbl_fundi_vifaa_aina WHERE professional_id = '$professional_id' AND aina_kifaa = '$aina_ya_kifaa' ORDER BY kifaa_aina_id ASC;")) == 0){
          array_push($response_new_kifaa, array("code"=>"kifaa_hakipo","message"=>"kifaa hakipo","aina_ya_kifaa"=>$aina_ya_kifaa));            
   } else{
	    array_push($response_new_kifaa, array("code"=>"kifaa_kipo","message"=>"kifaa kipo chagua kwenye orodha")); 
   }

//get new kifaa data ends

echo json_encode(array("items_new_kifaa_data"=>$response_new_kifaa));

//seller data ends	


?>