<?php 

class azampay

{   //Options are sandbox and production
  //private static $environment = "sandbox";
  private static $environment = "production";
	private static $appName = "FundiShop";
	private static $clientId = "18e26261-f2be-4133-a7f0-4b7177bfa452";
	private static $clientSecret = "MCO2MHEo3Pesidhe1E1l0ql/fx02vRLnTeFZn/F8NAJHuIQ78KiX+kAv+1HMByxambPgSjohah97KOo6N5IKVChcGI7+ZdGnJguSxCs/27xh4+wLD2tDHknITA5bA5vTTxg0pNUrNI51vM+e3OclenC2WN9njOvGK5fMwGdWHjxa+G9ogZX/ku54TndRwmmbacIYkoJft1lE7dbHYxR54c8wqYmGWL+h8tr0/r6dzrAVQYQBgLa2H+ULNsQDl4mu9Jhl3wKHPYSm/CwcXalCuWjdKF9Vuxbgbl204Fd/5W0vvqMjvsRh+XLuNOm2Kd/jIojJpe+uS0UBidB8bjyYswgjERTDCiukNtKRoeRxmJYi1esVUmUzO5CzV+QKPsEzrk4z+TmVOumZKZRpVr8dpOyOCcuizBZ7dkG2fa3ClrzMkvYXm2CJCmlEwWfMZyrkeK/Xxb9K0IijKsfEmwItADN740bl3g1dIPNTcusIQMIfWqQBOWyDwyChLFNp2sshnpzm+zNZNolt/b2x9neMLtu7J+rU9HQjIULGoBv7r7ceGkxxarbXEJ4R0HcDkEFet/VjEsim/a8QBPyivxONU9UHXVbRCAu8S/c/GN6b/MMs6NeEapPZZ8YBELVtGq2txq7r8qzt0kwUNmtfJh9EhIH7uQ2pWA1srSRvX73ovNo=";

	//Environment URLS
	public static function envUrls()
	{
		$auth_url = "https://authenticator-sandbox.azampay.co.tz";
		$checkout_url = "https://sandbox.azampay.co.tz";
        
        //Base URLs for production
		if (azampay::$environment == "production") {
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
              "appName": "'.azampay::$appName.'",
              "clientId": "'.azampay::$clientId.'",
              "clientSecret": "'.azampay::$clientSecret.'"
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
	public static function mnocheckout($accountNumber, $amount,  $currency,$provider)
	{         //UUID ID generator
             $externalId = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex(random_bytes(16)), 4));
		      $curl = curl_init();
              curl_setopt_array($curl, array(
                CURLOPT_URL => ''.azampay::envUrls()["checkout_url"].'/azampay/mno/checkout',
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
                  'Authorization: Bearer '.azampay::authtoken()->data->accessToken.'',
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

