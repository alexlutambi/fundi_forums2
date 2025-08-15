<?php
sleep(2);

include_once("../database/connection.php");
$responseFundiData = array();

if(isset($_POST['val_password']) && isset($_POST['val_password'])){
	$duka_password = clean($_POST['val_password']);
    $duka_phone = $_POST['val_phone_number'];
	    $token = $_POST['token'];
		 $remember = true;
		 

	        if(login_user($conn, $duka_password, $duka_phone, $remember)) {
$result_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_maduka WHERE duka_phone = '$duka_phone' ORDER BY duka_id DESC;");

					while($row_code=mysqli_fetch_array($result_fundi_data)){ 
$duka_id = $row_code[0];

if(mysqli_query($conn, " UPDATE tbl_maduka SET token = '$token', login_status = 'LogIn' WHERE duka_id = '$duka_id';")){
		array_push($responseFundiData, array("code"=>"accaount_login_successfully", "message"=>"Fundi Account login successfully", "duka_id"=>$row_code[0], "duka_full_name"=>$row_code[1], 
		"duka_last_name"=>$row_code[2],"shop_name"=>$row_code[3],"duka_email"=>$row_code[11],"duka_phone"=>$row_code[12]));

}
}

		}else{
	array_push($responseFundiData, array("code"=>"accaount_login_failed", "message"=>"Duka Account login failed"));
	
}
}else{
	array_push($responseFundiData, array("code"=>"login_data_empty", "message"=>"login data is empty"));
	
}

echo json_encode(array("itemsDuka"=>$responseFundiData));

function login_user($conn, $duka_password, $duka_phone, $remember) {

    $sql = "SELECT duka_password, duka_id FROM tbl_maduka WHERE duka_phone = '".escape($duka_phone)."' AND duka_status = 'Enable'";

    $result = query($sql);

    if(row_count($result) == 1) {

        
        $row = fetch_array($result);
        $db_password = $row['duka_password'];
        $customer_id = $row['duka_id'];
        
        if(password_verify($duka_password, $db_password)){
        
            return true;

        }else {


            return false;
        }








        return true;

    } else {


        return false;



    }



} // end of function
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