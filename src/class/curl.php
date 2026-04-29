<?php
class newCurl {

    /**
	 * [CURL description]
	 * @param  [string]     $method     [POST,GET,PUT,DELETE]
     * @param  [string]     $url        [url del servicio]
     * @param  [array]      $header      [ejm: array('token: asdasdasdasdasdasd','server: asdas')]
     * @param  [array]      $body        [ejm:("server"=> $server,"token"=> $token)]
	 * @return [text]          [json con respuesta si solicitud fue correcta]
	 * 
	 * 
	 * CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'
  ),
	 */
    function curlPost($url,$header,$body){
		try{
			$curl = curl_init();
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url, //https://api.aqupe.com/v1/public/categorias
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => http_build_query($body),
				CURLOPT_HTTPHEADER => $header,
			));
			$response = curl_exec($curl);
			if ($response === false){
				throw new Exception(curl_error($curl), curl_errno($curl));
			}else{
				//$response = curl_exec($curl);
				//return $response;
				return json_decode($response,true);
			}
			
		}catch(Exception $e) {
			//trigger_error(sprintf('Curl failed with error #%d: %s',$e->getCode(), $e->getMessage()),E_USER_ERROR);
			return array('success' => false,"error-codes"=> array("Error curl"));
		} finally {
			if (is_resource($curl)) {
				curl_close($curl);
			}
		}
        
        //return json_decode($response,true);
	}


	function post($url, $header='',$ssl=true){
		try {
			$curl = curl_init();
			if ($curl === false) {
				throw new Exception('failed to initialize');
			}
			//$url = 'https://www.google.com/recaptcha/api/siteverify?secret='.$recaptcha_secret.'&response='.$recaptcha_response;
			if ($header=='') {
				$header = array(
					"cache-control: no-cache",
					"content-type: application/x-www-form-urlencoded",
					"accept: *",
					"accept-encoding: gzip, deflate",
					"Content-Length: 0"
				);
			}
			curl_setopt_array($curl, array(
				CURLOPT_URL => $url,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_SSL_VERIFYHOST=> $ssl,
				CURLOPT_SSL_VERIFYPEER=> $ssl,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_HTTPHEADER => $header
			));

			$response = curl_exec($curl);
			//curl_close($curl);
			return json_decode($response,TRUE);
			//return json_decode(json_encode($response, JSON_PRETTY_PRINT),true);
			if ($response === false) {
				throw new Exception(curl_error($curl), curl_errno($curl));
			}	
		}catch(Exception $e) {
			//trigger_error(sprintf('Curl failed with error #%d: %s',$e->getCode(), $e->getMessage()),E_USER_ERROR);
			return array('success' => false,"error-codes"=> array("Error curl"));
		} finally {
			if (is_resource($curl)) {
				curl_close($curl);
			}
		}

	}
	
	function curlPut ($url,$header, $body){
	    $response = ['error'=>true];
	    try{
    		$curl = curl_init();
    		curl_setopt_array($curl, array(
    			CURLOPT_URL => $url,
    			CURLOPT_RETURNTRANSFER => true,
    			CURLOPT_ENCODING => '',
    			CURLOPT_MAXREDIRS => 10,
    			CURLOPT_TIMEOUT => 0,
    			CURLOPT_FOLLOWLOCATION => true,
    			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    			CURLOPT_CUSTOMREQUEST => 'PUT',
    			CURLOPT_POSTFIELDS => http_build_query($body),
    			CURLOPT_HTTPHEADER => $header
    		));
    		$response = curl_exec($curl);
            if ($response === false) throw new Exception(curl_error($curl), curl_errno($curl));
			return json_decode($response,true);
			
    		//return json_decode($response,true);
	    }catch(Exception $e) {
			return json_encode(array('error' => true,"message"=> array("Error curl"),'token' => null,));
		}finally {
			if (is_resource($curl)) {
				curl_close($curl);
			}
			
		}
	}
	
	
	function curlPut2 ($url,$header, $body){
	    try{
    		$curl = curl_init();
    		curl_setopt_array($curl, array(
    			CURLOPT_URL => $url,
    			CURLOPT_RETURNTRANSFER => true,
    			CURLOPT_ENCODING => '',
    			CURLOPT_MAXREDIRS => 10,
    			CURLOPT_TIMEOUT => 0,
    			CURLOPT_FOLLOWLOCATION => true,
    			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    			CURLOPT_CUSTOMREQUEST => 'PUT',
    			CURLOPT_POSTFIELDS => http_build_query($body),
    			CURLOPT_HTTPHEADER => $header
    		));
    		$response = curl_exec($curl);
            if ($response === false) throw new Exception(curl_error($curl), curl_errno($curl));
			return $response;
			
    		//return json_decode($response,true);
	    }catch(Exception $e) {
			return array('success' => false,"error-codes"=> array("Error curl"));
		} finally {
			if (is_resource($curl)) {
				curl_close($curl);
			}
		}
	}

	function curlGet($url){
        $curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => $url,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => 'GET',
            
        ));
        $response = curl_exec($curl);
		curl_close($curl);
        return json_decode($response,true);
	}
}


?>