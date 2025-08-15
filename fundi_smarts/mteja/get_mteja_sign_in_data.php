<?php
sleep(2);

include_once("../database/connection.php");
$responseMtejaData = array();

if(isset($_POST['val_password']) && isset($_POST['val_password'])){
	$mteja_password = clean($_POST['val_password']);
    $mteja_phone = $_POST['val_phone_number'];
	    $token = $_POST['token'];
		 $remember = true;
		 

	        if(login_user($conn, $mteja_password, $mteja_phone, $remember)) {
$result_fundi_data = mysqli_query($conn, " SELECT * FROM tbl_wateja WHERE mteja_phone = '$mteja_phone' ORDER BY mteja_id DESC;");

					while($row_code=mysqli_fetch_array($result_fundi_data)){ 
$mteja_id = $row_code[0];

if(mysqli_query($conn, " UPDATE tbl_wateja SET token = '$token', login_status = 'LogIn' WHERE mteja_id = '$mteja_id';")){
		
array_push($responseMtejaData, array("code"=>"accaount_login_successfully", "message"=>"Mteja Account login successfully", 
"mteja_id"=>$row_code[0], "mteja_full_name"=>$row_code[1], "user_email"=>$row_code[2],"shop_name"=>"User","mteja_phone"=>$row_code[8],"mteja_email"=>"Your Email"));

}
}

		}else{
	array_push($responseMtejaData, array("code"=>"accaount_login_failed", "message"=>"Mteja Account login failed"));
	
}
}else{
	array_push($responseMtejaData, array("code"=>"login_data_empty", "message"=>"login data is empty"));
	
}

echo json_encode(array("itemsMteja"=>$responseMtejaData));

function login_user($conn, $mteja_password, $mteja_phone, $remember) {

    $sql = "SELECT mteja_password, mteja_id FROM tbl_wateja WHERE mteja_phone = '".escape($mteja_phone)."' AND mteja_status = 'Enable'";

    $result = query($sql);

    if(row_count($result) == 1) {

        
        $row = fetch_array($result);
        $db_password = $row['mteja_password'];
        $mteja_id = $row['mteja_id'];
        
        if(password_verify($mteja_password, $db_password)){
        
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