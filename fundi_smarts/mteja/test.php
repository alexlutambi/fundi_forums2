<?php
sleep(2);
include_once("../database/connection.php");
require 'image_compressor/vendor/autoload.php';
   
use Intervention\Image\ImageManagerStatic as Image;

$image_save_path = "hitaji_fundi/HFI_168096469212491.JPG";

//$img = Image::make($image_save_path);
//$img->resize(500, null, function ($constraint) {
 //   $constraint->aspectRatio();
//});
//$img->save($image_save_path);

$fundi_password_get = "Rebeccalu92";
$fundi_password = escape($fundi_password_get);
    $fundi_password = password_hash($fundi_password, PASSWORD_BCRYPT, array('cost'=>12));
	$fundi_id = 19;
	
      if(mysqli_query($conn, "UPDATE tbl_mafundi SET fundi_password = '$fundi_password' WHERE fundi_id = '$fundi_id';")){
		 echo "account saved"; 
	  }
     
	function escape($string) {

	global $conn;

	return mysqli_real_escape_string($conn, $string);


}
  ?>