<?php
sleep(2);

include_once("../database/connection.php");
$responseFundiData = array();

if(isset($_POST['fundi_id'])){
	
    $fundi_id = $_POST['fundi_id'];
		 $remember = true;
		 
$result_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_mafundi WHERE fundi_id = '$fundi_id' ORDER BY fundi_id DESC;");

					while($row_code=mysqli_fetch_array($result_fundi_data)){ 
$fundi_id = $row_code[0];

if(mysqli_query($conn, " UPDATE tbl_mafundi SET login_status = 'LogOut' WHERE fundi_id = '$fundi_id';")){
		array_push($responseFundiData, array("code"=>"accaount_logout_successfully", "message"=>"Fundi Account logout successfully", "fundi_id"=>$row_code[0],"fundi_email"=>$row_code[11],"fund_phone"=>$row_code[12]));

}
}

	
}else{
	array_push($responseFundiData, array("code"=>"login_data_empty", "message"=>"logout data is empty"));
	
}

echo json_encode(array("itemsFundi"=>$responseFundiData));

function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}
function clean($string) {


    return htmlentities($string);
    
    
    }

    function confirm($result) {

        global $conn;
    
        if(!$result) {
    
            die("QUERY FAILED" . mysqli_error($conn));
    
        }
    
    }
    
    
    
    function query($query) {
    
        global $conn;
    
    
    
    
        $result =  mysqli_query($conn, $query);
    
        confirm($result);
    
        return $result;
    
    
    }
    function row_count($result){


        return mysqli_num_rows($result);
        
        }
        function fetch_array($result) {

            global $conn;
        
        
            return mysqli_fetch_array($result);
        
        
        
        }

        function get_filter_by_logged_in_seller($conn, $uid, $response_saved_seller){

            $statearray[] = mysqli_real_escape_string($conn, $uid);

            for($i = 0; $i < count($response_saved_seller); $i++){
                
                $uid = $response_saved_seller[$i]['uid'];
            
                    $statearray[] = mysqli_real_escape_string($conn, $uid);
              }
            
               
                  return implode ("','", $statearray);   
        }

?>