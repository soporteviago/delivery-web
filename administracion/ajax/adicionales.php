<?php
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
session_start();
if (isset($_POST['action']) && $_POST['action'] == 'banner') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    //$usuario = $_SESSION["adminData"][0]["correoElectronico"];
    $body = ['portada'=>$_POST['data']];
    $path = 'https://api.aqupe.com/v1/admin/setBanner/'.$_SESSION['adminToken'];
    $curl = new newCurl();
    //function curlPut ($url,$header, $body){
    $responde = $curl->curlPost($path,$header,$body);
    
    //return "actuaalizado";
    
    //if (isset($response["token"]) && $response["token"]!='') $_SESSION['adminToken'] = $response['token'];
        //echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
        //echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    //echo $path;// $_POST['data'];
    //print_r( $response);
    echo json_encode($responde); 
}


?>