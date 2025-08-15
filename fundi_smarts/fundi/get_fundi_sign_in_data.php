<?php
sleep(2);

include_once("../database/connection.php");
$responseFundiData = array();

if(isset($_POST['val_password']) && isset($_POST['val_password'])){
	$fundi_password = clean($_POST['val_password']);
    $fund_phone = $_POST['val_phone_number'];
	    $token = $_POST['token'];
		 $remember = true;
		 

	        if(login_user($conn, $fundi_password, $fund_phone, $remember)) {
$result_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_mafundi WHERE fund_phone = '$fund_phone' ORDER BY fundi_id DESC;");

					while($row_code=mysqli_fetch_array($result_fundi_data)){ 
$fundi_id = $row_code[0];

if(mysqli_query($conn, " UPDATE tbl_mafundi SET token = '$token', login_status = 'LogIn' WHERE fundi_id = '$fundi_id';")){
		array_push($responseFundiData, array("code"=>"accaount_login_successfully", "message"=>"Fundi Account login successfully", "fundi_id"=>$row_code[0], "fundi_full_name"=>$row_code[1], 
		"fundi_last_name"=>$row_code[2],"shop_name"=>$row_code[3],"fundi_email"=>$row_code[11],"fund_phone"=>$row_code[12]));

}
}

		}else{
	array_push($responseFundiData, array("code"=>"accaount_login_failed", "message"=>"Fundi Account login failed"));
	
}
}else{
	array_push($responseFundiData, array("code"=>"login_data_empty", "message"=>"login data is empty"));
	
}

echo json_encode(array("itemsFundi"=>$responseFundiData));

function login_user($conn, $fundi_password, $fund_phone, $remember) {

    $sql = "SELECT fundi_password, fundi_id FROM tbl_mafundi WHERE fund_phone = '".escape($fund_phone)."' AND fundi_status = 'Enable'";

    $result = query($sql);

    if(row_count($result) == 1) {

        
        $row = fetch_array($result);
        $db_password = $row['fundi_password'];
        $customer_id = $row['fundi_id'];
        
        if(password_verify($fundi_password, $db_password)){
        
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