<?php 

class azampay

{   //Options are sandbox and production
  //private static $environment = "sandbox";
    private static $environment = "production";
	private static $appName = "FundiShop";
	private static $clientId = "20792be3-febe-4ffa-b325-5af68c80edaa";
	private static $clientSecret = "Kv9TPu5xi+G5GLpmDYFYr+iCjKLduGWBGvpLpZf70pcNDRnZmxPZPZnDYKtUgc3bbm5G+vQIw3k70mjXL+S8spe+8HDV8UUqVCHS7+t9tvJkFIbBwgbGGG7FIMSCoVCDHdpEXx2ZNmFd6KChwcxHmA+zhrsfmRdDPkzxJou835tY/kS7PUiHHd741eGMyVV5l8RI07BXoB0yfETmiqeJbTWGbGmGzZ5fosbU/93dTRkadqMXmwXXJ+6Yq41uTPCi/HwXCvSfm06s8dNTJNmTsLuLiun74b/FRbY+iSuj99/d3uFFwiBDIxliWR+NMiarUWQ3Ukj92ACA1qd+932gwjF/F0G7RyKyTpjmbk1W6BoZMhclS4Vdjn3/HRUXd7wUIWrUHm6U1RS0Nnpv15fNpItHlQdujh6ADFIY4hq9ozBsG1J16XDA8qrigmUI5rJAGheiaeSCVetExq83p0guiqMAC7ZXWk/+DdkDjYI2m5P3FSSGqAExXwh2NgoBKsPCI5WdRjf+XiYm3CCJao9paIlzCQNj9wRs3w1OY7yrPk67J+uJ1DJDker1FgViOzj+eVgmXymNZCyReQN2jkNrf5RiGLBoksAe8g1jv+9c/7I8I/iK3ZoPwQ4caPEHJW+Q61Vqyt3zOj3EqN4fySvdGO1PbceKi/lWfIpwsZIeMus=";

	//Environment URLS
	public static function envUrls()
	{
		$auth_url = "https://authenticator-sandbox.azampay.co.tz";
		$checkout_url = "https://sandbox.azampay.co.tz";
        
        //Base URLs for production
		if (AzamPay::$environment == "production") {
			$auth_url = "https://authenticator.azampay.co.tz";
		    $checkout_url = "https://checkout.azampay.co.tz";
			
		}

		return ["auth_url"=>$auth_url, "checkout_url"=>$checkout_url ];

	}
	//Authorisation token
	public static function authtoken()
	{


            $curl = curl_init();

            curl_setopt_array($curl, array(
              CURLOPT_URL => 'https://authenticator.azampay.co.tz/AppRegistration/GenerateToken',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'POST',
              CURLOPT_POSTFIELDS =>'{
              "appName": "'.AzamPay::$appName.'",
              "clientId": "'.AzamPay::$clientId.'",
              "clientSecret": "'.AzamPay::$clientSecret.'"
              }',
                CURLOPT_HTTPHEADER => array(
                  'Content-Type: application/json'
                ),
              ));

              $response = curl_exec($curl);
              $result = json_decode($response);

              curl_close($curl);
              return $result;

	}

	//MNO checkout
	public static function mnocheckout($accountNumber, $amount,  $currency,$provider,  $externalId)
	{         
		      $curl = curl_init();
              curl_setopt_array($curl, array(
                CURLOPT_URL => ''.AzamPay::envUrls()["checkout_url"].'/azampay/mno/checkout',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>'{
                "accountNumber": "'.$accountNumber.'",
                "additionalProperties": {
                  "property1": 878346737777,
                  "property2": 878346737777
                },
                "amount": "'.$amount.'",
                "currency": "'.$currency.'",
                "externalId": "'.$externalId.'",
                "provider": "'.$provider.'"
              }',
                CURLOPT_HTTPHEADER => array(
                  'Authorization: Bearer '.AzamPay::authtoken()->data->accessToken.'',
                  'Content-Type: application/json'
                ),
              ));

              $response = curl_exec($curl);
              $result = json_decode($response);
              curl_close($curl);
              
              //Return checkout link or json data
               return array($result, $externalId);
        }
	}
