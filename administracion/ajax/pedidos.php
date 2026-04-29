<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION) || !isset($_SESSION['adminState']) || $_SESSION["adminState"] = false) return false;
//include("../config/setting.php");
if (isset($_POST['action']) && $_POST['action'] == 'confirmar_pedido' && isset($_POST['pedido'])) {
    require_once('../class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    $usuario = $_SESSION["adminData"][0]["correoElectronico"];
    $body = ['idPedido'=>$_POST['pedido'],'usuario'=>$usuario];
    $path = 'https://api.aqupe.com/v1/pedidos/confirmacionPago/'.$_SESSION['adminToken'];
    $curl = new newCurl();
    $response = $curl->curlPost($path,$header,$body);
    if (!$response["error"]) {
        $_SESSION['adminToken'] = $response['token'];
        echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
    }else{
        echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    }
}



?>
