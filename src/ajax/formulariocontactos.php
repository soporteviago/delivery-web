<?php

if (!isset($_SESSION)) {
	session_start();
}
require("../class/curl.php");
require_once("../../config/setting.php");
if (isset($_POST['action']) && $_POST['action']=='nuevocontacto2') {

    $captcha=($_POST['g-recaptcha-response']);
    if($captcha==""){
        $rtn = ["error"=>true, 'message'=>'no se valido recaptcha'];
        echo json_encode($rtn);
    }


    $header = array('Content-Type: application/x-www-form-urlencoded');    
    $body = array("nombres" => $_POST["nombres"],"celular" => $_POST["celular"],"email"=> $_POST["email"],"asunto" => $_POST["asunto"],"mensaje" => $_POST["mensaje"]);
 
    $curl = new newCurl();
   
    $response = $curl->curlPost('https://api.aqupe.com/v1/contacto/nuevo', $header, $body);
  
   
    echo json_encode($response);
}
?>