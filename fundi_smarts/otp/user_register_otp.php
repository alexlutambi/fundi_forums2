<?php
if(isset($_POST['dest_addr'])){
	$dest_addr = $_POST['dest_addr'];
 
$api_key='88d067b4d4bb4f3f';
$secret_key = 'YmQyNjUyZWM3YzNmMTRhNzM4NzY2NjEwZDNkMDFiMWU4ZjkyYWJjM2M3NzZkODJjY2E0OTlmZTEwYjkxZjUyYg==';

$postData = array(
    'source_addr' => 'INFO',
    'encoding'=>0,
    'schedule_time' => '',
    'message' => 'Fundikiganjani OTP',
    'recipients' => [array('recipient_id' => '1','dest_addr'=>$dest_addr)]
);

$Url ='https://apisms.beem.africa/v1/send';

$ch = curl_init($Url);
error_reporting(E_ALL);
ini_set('display_errors', 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt_array($ch, array(
    CURLOPT_POST => TRUE,
    CURLOPT_RETURNTRANSFER => TRUE,
    CURLOPT_HTTPHEADER => array(
        'Authorization:Basic ' . base64_encode("$api_key:$secret_key"),
        'Content-Type: application/json'
    ),
    CURLOPT_POSTFIELDS => json_encode($postData)
));

$response = curl_exec($ch);

if($response === FALSE){
        echo $response;

    die(curl_error($ch));
}
//var_dump($response);

echo $response;
}else{
    $responseFundiData = array();
		array_push($responseFundiData, array("code"=>"no_data_available","message"=>"no data available"));

	echo json_encode(array("itemsOTPData"=>$responseFundiData));
}
?>