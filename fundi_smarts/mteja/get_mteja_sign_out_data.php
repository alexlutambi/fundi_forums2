<?php
sleep(2);

include_once("../database/connection.php");
$responseMtejaData = array();

if(isset($_POST['mteja_id'])){
	
    $mteja_id = $_POST['mteja_id'];
		 $remember = true;
		 
$result_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_wateja WHERE mteja_id = '$mteja_id' ORDER BY mteja_id DESC;");

					while($row_code=mysqli_fetch_array($result_fundi_data)){ 
$mteja_id = $row_code[0];

if(mysqli_query($conn, " UPDATE tbl_wateja SET login_status = 'LogOut' WHERE mteja_id = '$mteja_id';")){
		array_push($responseMtejaData, array("code"=>"accaount_logout_successfully", "message"=>"Mteja Account logout successfully", "mteja_id"=>$row_code[0],"mteja_full_name"=>$row_code[1],"mteja_phone"=>$row_code[8]));

}
}

	
}else{
	array_push($responseMtejaData, array("code"=>"login_data_empty", "message"=>"logout data is empty"));
	
}

echo json_encode(array("itemsMteja"=>$responseMtejaData));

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