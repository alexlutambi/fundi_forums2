<?php 
if (isset($_POST['billing_phone'])) {
include '../classes/db.php';
include '../classes/main.php';
include '../classes/azampay.php';

//Generate unique external id
//UUID ID generator
$externalId = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));

//Call AzamPay

$azampay = new azampay();
$main = new main();

  //Form data
  $first_name = $_POST['billing_firstname'];
  $last_name = $_POST['billing_lastname'];
  $email = $_POST['mechant_email'];
  $amount = $_POST['amount'];
  $payment_method = $_POST['payment_method'];
  $acc_id = $_POST['billing_phone'];
  $user_id = $_POST['user_id'];
  $user_status = $_POST['user_status'];
  $total_kazi = $_POST['total_kazi'];

  $display = "";
  if ($payment_method == "Airtel" || $payment_method == "Tigo" || $payment_method == "Halopesa" || $payment_method == "Azampesa" || $payment_method == "Mpesa") {


   //Insert transaction into table
  $insert = $main->insertTransaction($total_kazi, $user_id, $user_status, $first_name, $last_name, 'Product title here', $amount, "TZS", $externalId, $externalId, $payment_method, $email);
    //Choose from these providers for MNO "Airtel" "Tigo" "Halopesa" "Azampesa"
    
  $pay = $azampay->mnocheckout($acc_id,  $amount, 'TZS', $payment_method, $externalId);
  

  //Display
  $display =  $pay[0]->message;

     
    //header("Location: ".$pay[0]->paymentUrl."");
  }


  //Call AzamPay


$main = new main();


$query = $main->all_query_nolimit_s('transactions', 'ORDER BY 1 DESC LIMIT 1', 'reference', $externalId);

if($query[0] > 0)
{
    foreach($query[1] as $row )
    {
        $status = $row['status'];
        
    }


}
    
	$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "total_kazi"=>$total_kazi, "status"=>$status, "user_id"=>$user_id, 
	"externalId"=>$externalId, "message"=>"data uploaded"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}else{
    	$responseImage = array();
	array_push($responseImage, array("code"=>"azam_pay_payment", "status"=>"no_data"));
echo json_encode(array( "items_azam_pay"=>$responseImage));

}
?>


