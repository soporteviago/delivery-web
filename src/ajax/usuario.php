<?php
header('Content-Type: application/json; charset=utf-8');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION)) session_start();
//if (!isset($_SESSION['adminState']) || $_SESSION["adminState"] === false) return false;
if (isset($_POST['action']) && $_POST['action'] == 'actualizarUsuario') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    $body = ['nombres'=>$_POST['nombres'],'apellidos'=>$_POST['apellidos'],'celular'=>$_POST['celular'],'telefono'=>$_POST['telefono'],'idUsuario'=>$_SESSION["idUser"]];
    $path = 'https://api.aqupe.com/v1/usuarios/actualizar/'.$_SESSION['token'];
    
    $curl = new newCurl();
    $response = $curl->curlPut($path,$header,$body);
    $_SESSION['dataUser'][0]['nombres'] = $_POST['nombres'];
    $_SESSION['dataUser'][0]['apellidos'] = $_POST['apellidos'];
    $_SESSION['dataUser'][0]['celular'] = $_POST['celular'];
    $_SESSION['dataUser'][0]['telefono'] = $_POST['telefono'];
    
    $responseJson = json_decode($response,true);
    
    if (isset($responseJson["token"]) && $responseJson["token"]!='') $_SESSION['token'] = $responseJson['token'];
    echo $response;
}
if (isset($_POST['action']) && $_POST['action'] == 'actualizarPassword') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    $body = ['password'=>$_POST['passwordOld'],'passwordNew'=>$_POST['passwordNew'],'passwordNewRepeat'=>$_POST['passwordNewRepeat']];
    $path = 'https://api.aqupe.com/v1/usuarios/cambiar-contrasena/'.$_SESSION['token'];
    
    $curl = new newCurl();
    $response = $curl->curlPut($path,$header,$body);
    $responseJson = json_decode($response,true);
    
    if (isset($responseJson["token"]) && $responseJson["token"]!='') $_SESSION['token'] = $responseJson['token'];
    echo $response;
    
} elseif (isset($_POST['action']) && $_POST['action'] == 'confirmarCuenta') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    $body = ['email'=>$_POST['email'],'codigo'=>$_POST['codigo'],'token'=>$_POST['token']];
    $path = 'https://api.aqupe.com/v1/usuarios/confirmar';
    
    $curl = new newCurl();
    $response = $curl->curlPost($path,$header,$body);
    //$responseJson = json_encode($response,true);
    //var_dump($response);
    $responseJson = json_encode($response);
    echo $responseJson;
    
}






/*if (isset($_GET['action']) && $_GET['action'] == 'actualizarUsuario') {
    require_once('../../src/class/curl.php');
    $header = array('Content-Type: application/x-www-form-urlencoded' );
    //$usuario = $_SESSION["adminData"][0]["correoElectronico"];
    $body = ['nombres'=>$_GET['nombres'],'apellidos'=>$_GET['apellidos'],'celular'=>$_GET['celular'],'telefono'=>$_GET['telefono'],'idUsuario'=>$_SESSION["idUser"]];
    $path = 'https://api.aqupe.com/v1/usuarios/actualizar/'.$_SESSION['token'];
    
    $curl = new newCurl();
    $response = $curl->curlPut($path,$header,$body);
    
    //return "actuaalizado";
    
    //if (isset($response["token"]) && $response["token"]!='') $_SESSION['adminToken'] = $response['token'];
        //echo json_encode(['error'=>false,'message'=>'Pago confirmado']);
        //echo json_encode(['error'=>true,'message'=>'No se puedo confirma pago']);
    var_dump($response);
}*/



//echo "----------------------";
?>
