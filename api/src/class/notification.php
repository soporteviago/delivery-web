<?php
require_once("curl.php");
class Notification{
    private $repartidorKey = "key=AAAAkdIKui0:APA91bGhk8Vp2fRVEmECPN6pknRU_59LVoo5ifya7XXXv1KoOJY2qD9w2mQTkuitbjZL6muPpCvKdC3_3GAO5g9Dt1g2HPi5O3iFrD8RTk03U2lNwEaBMX4VQkJwTvndLH13RjOUy1mi";
    private $afiliadoKey = "key=AAAAPqlsLSI:APA91bHyWHcpFKViLXVXgY6cPLwcHK-KSa10sm4tuyLr6ihUlms9JjChYDxRLB1gmQvyB1eYRvZVNaJx4nnZFtMif6GybOPg3prc-PrQeLzrvQlzk7dP1U1vN0IdN0YJQTma72WjZKZf";
    /**
     * to => token firebase     "fM1qGpn-Sqe3K9wfFq2eIe:APA91bEIySlO6zlPLqUH0WNNg2TeZoRJlx7yBVdv8gS-1cPHEpWKrYIT7o_PN2D9NvZ4WmqR0CI6gjwrZNxxXI3et8381nvK8MlPrdFkwjyINH8BYhCy09eWTjnrqnHx0_ZHmJOPp08I"
     * 
     * 
     */
    function pushRepartidor($to, $title, $body, $subtitle){
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://fcm.googleapis.com/fcm/send',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS =>'{
            "to":"'.$to.'",
            "notification": {
                "title": "'.$title.'",
                "body": "'.$body.'",
                "sound": "sound.wav",
                "vibration": true,
                "badge": "5",
                "subtitle": "'.$subtitle.'",
                "color": "#C70039"
            }
        }',
          CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
    'Authorization: key=AAAAkdIKui0:APA91bGhk8Vp2fRVEmECPN6pknRU_59LVoo5ifya7XXXv1KoOJY2qD9w2mQTkuitbjZL6muPpCvKdC3_3GAO5g9Dt1g2HPi5O3iFrD8RTk03U2lNwEaBMX4VQkJwTvndLH13RjOUy1mi '
  ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
    }
    
    function pushAfiliado($to, $title, $body, $subtitle){
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://fcm.googleapis.com/fcm/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
                "to":$to,
                "notification": {
                    "title": $title,
                    "body": $body,
                    "sound": "sound.wav",
                    "vibration": true,
                    "badge": "5",
                    "subtitle": $subtitle,
                    "color": "#C70039"
                }
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: key= AAAAPqlsLSI:APA91bHyWHcpFKViLXVXgY6cPLwcHK-KSa10sm4tuyLr6ihUlms9JjChYDxRLB1gmQvyB1eYRvZVNaJx4nnZFtMif6GybOPg3prc-PrQeLzrvQlzk7dP1U1vN0IdN0YJQTma72WjZKZf '
            ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
    
    }
    
    
    
    function pushUsuario($to, $title, $body, $subtitle){
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://fcm.googleapis.com/fcm/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
                "to":$to,
                "notification": {
                    "title": $title,
                    "body": $body,
                    "sound": "sound.wav",
                    "vibration": true,
                    "badge": "5",
                    "subtitle": $subtitle,
                    "color": "#C70039"
                }
            }',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: key= AAAAPqlsLSI:APA91bHyWHcpFKViLXVXgY6cPLwcHK-KSa10sm4tuyLr6ihUlms9JjChYDxRLB1gmQvyB1eYRvZVNaJx4nnZFtMif6GybOPg3prc-PrQeLzrvQlzk7dP1U1vN0IdN0YJQTma72WjZKZf '
            ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        echo $response;
    
    }
    
    
    /**
     *  Envia notificacion a usuario de aqupe. segun el usuario registrado en el pedido 
     * numero de pedido
     * 
     */
    public function pushByPedidoAqupe($pedido,$title,$body,$subtitle = ""){
        
        $this->pushUsuario($to, $title, $body, $subtitle);
        
    }
}

?>