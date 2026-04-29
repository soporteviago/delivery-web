<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['adminState']) || $_SESSION["adminState"] === false) return false;
if (isset($_POST['action']) && $_POST['action'] == 'actualizarAfiliado') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    //$usuario = $_SESSION["adminData"][0]["correoElectronico"];
    $body = ['idAfiliado'=>$_POST['idAfiliado'],'ruc'=>$_POST['ruc'],'razonSocial'=>$_POST['razonSocial'],'nombreComercial'=>$_POST['nombreComercial'],'horarioApertura'=>$_POST['horarioApertura'],'horarioCierre'=>$_POST['horarioCierre'],'telefono'=>$_POST['telefono'],'telefono2'=>$_POST['telefono2'],'banco'=>$_POST['banco'],'numeroCuenta'=>$_POST['numeroCuenta']];
    $path = 'https://api.aqupe.com/v1/admin/actualizarAfiliado/'.$_SESSION['adminToken'];
    $curl = new newCurl();
    //function curlPut ($url,$header, $body){
    $response = $curl->curlPut($path,$header,$body);
    
    //return "actuaalizado";
    
    //if (isset($response["token"]) && $response["token"]!='') $_SESSION['adminToken'] = $response['token'];
        //echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
        //echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    return $response;
}


if (isset($_POST['action']) && $_POST['action'] == 'cambiarLogo') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    $body = ['idAfiliado'=>$_POST['idAfiliado'],'afiliado'=>$_POST['afiliado'],'imagen'=>$_POST['imagen'],'extension'=>$_POST['extension']];
    $path = 'https://api.aqupe.com/v1/admin/afiliadoLogo/'.$_SESSION['adminToken'];
    $curl = new newCurl();
    $response = $curl->curlPut($path,$header,$body);
    
    //return "actuaalizado";
    
    //if (isset($response["token"]) && $response["token"]!='') $_SESSION['adminToken'] = $response['token'];
        //echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
        //echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    echo $response;
}

if (isset($_POST['action']) && $_POST['action'] == 'cambiarBanner') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    $body = ['idAfiliado'=>$_POST['idAfiliado'],'afiliado'=>$_POST['afiliado'],'imagen'=>$_POST['imagen'],'extension'=>$_POST['extension']];
    $path = 'https://api.aqupe.com/v1/admin/afiliadoBanner/'.$_SESSION['adminToken'];
    $curl = new newCurl();
    $response = $curl->curlPut($path,$header,$body);
    
    //return "actuaalizado";
    
    //if (isset($response["token"]) && $response["token"]!='') $_SESSION['adminToken'] = $response['token'];
        //echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
        //echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    echo $response;
}

if (isset($_POST['action']) && $_POST['action'] == 'principales' && isset($_POST['data'])) {
    require_once('../class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    //$usuario = $_SESSION["adminData"][0]["correoElectronico"];
    $body = ['data'=>$_POST['data']];
    $path = 'https://api.aqupe.com/v1/admin/setPrincipalesAfiliados/'.$_SESSION['adminToken'];
    $curl = new newCurl();
    $response = $curl->curlPost($path,$header,$body);
    //var_dump($response);
    if (isset($response["error"]) && !$response["error"]) {
        //echo $response;
        if (isset($response["token"]) && strlen($response["token"])>0) $_SESSION['adminToken'] = $response["token"];
        echo json_encode(['error'=>false,'message'=>$response["message"]]);
    }else{
        echo json_encode(['error'=>true,'message'=>'No se puedo actualizar lista']);
    }
}

?>
