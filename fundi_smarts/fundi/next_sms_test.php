<?php

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://messaging-service.co.tz/api/sms/v1/test/text/single',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"from":"N-SMS", "to":["255759949100", "255784556022"],  "text": "Your message", "reference": "aswqetgcv"}',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Basic bHV0YW1iaTJhQGdtYWlsLmNvbTpyZWJlY2NhbHU5Mg==',
    'Content-Type: application/json',
    'Accept: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

