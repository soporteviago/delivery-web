<?php
if (!isset($_SESSION)) {
	session_start();
}
require_once("../../src/class/curl.php");
require_once("../../config/setting.php");
if (isset($_POST['nueva']) && $_POST['nueva']=='direccion') {
    //https://api.aqupe.com/v1/usuarios/nuevaDireccion/asdasdadasd
    $idUsuario = $_SESSION["dataUser"][0]['idUsuario'];
    $header = array('Content-Type: application/x-www-form-urlencoded');    
    $body = array("nombre" => $_POST['nombre'],"ubigeo" => $_POST['ubigeo'],"direccion" => $_POST['direccion'],"referencia" => $_POST['referencia'],"coordenadas" => $_POST['coordenadas'],"idUsuario" => $idUsuario);
        //require("./src/class/curl.php");
    $curl = new newCurl();
    $response = $curl->curlPost(constant("PATHAPI") . 'v1/usuarios/nuevaDireccion/'.$_SESSION["token"], $header, $body);
    echo json_encode($response);
}


?>