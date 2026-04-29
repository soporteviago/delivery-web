<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
if (!isset($_SESSION)) session_start();
//if (!isset($_SESSION) || !isset($_SESSION['adminState']) || $_SESSION["adminState"] = false) return false;
//include("../config/setting.php");
if (isset($_POST['action']) && $_POST['action'] == 'getItem' && isset($_POST['idProducto'])) {
    require_once('../class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded');
    //$usuario = $_SESSION["adminData"][0]["correoElectronico"];
    //$body = ['id'=>$_POST['pedido'],'usuario'=>$usuario];
    $path = 'https://api.aqupe.com/v1/admin/getItem/'.$_POST['idProducto'];
    $curl = new newCurl();
    $response = $curl->curlGet($path);
    //var_dump($response);
    if (!$response["error"]) {
        $item = $response['data'][0];
        $tr = '<tr>
        <td>'.$item['idProducto'].'</td>
        <td>'.$item['titulo'].'</td>
        <td>'.$item['idProveedor'].'</td>
        <td>'.$item['nombreComercial'].'</td>
        <td>'.$item['precioUnitario'].'</td>
        <td>'.$item['img'].'</td>
        <td onClick="up(this);"><a class="ui blue icon  button up"><i class="angle up icon"></i></a></td>
        <td onCLick="down(this)"><a class="ui blue icon  button down"><i class="angle down icon"></i></td>
        <td><a onCLick="remove(this)" class="ui red icon  button remove-tr"><i class="trash icon remove-tr"></i></a></td>
        </tr>';
        echo $tr;
        //echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
    }else{
        return false;//echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    }
}

if (isset($_POST['action']) && $_POST['action'] == 'mejorValorados' && isset($_POST['data'])) {
    require_once('../class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    //$usuario = $_SESSION["adminData"][0]["correoElectronico"];
    $body = ['data'=>$_POST['data']];
    $path = 'https://api.aqupe.com/v1/admin/setMejorValorados/'.$_SESSION['adminToken'];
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