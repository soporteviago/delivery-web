<?php
    if(isset($_POST['funcion']) && !empty($_POST['funcion'])) {
        // $funcion = $_POST['funcion'];
        // if($funcion=="enviar"){
        //     $claseAjax = new NewAjax();
        //     $response = $claseAjax->AjaxConfirmarNotiPOST();
        //     print_r($response);
        // }else if($funcion=="n_push"){
        //     $claseAjax = new NewAjax();
        //     $response = $claseAjax->AjaxNotifiPushPOST();
        //     print_r($response);
        // }
    }


    class NewAjax{ 
        
        //==========================================================================================================================
        //Funciones de GRAFICA - RESUMEN DE LOS PEDIDOS ----------------------------------------------|
        function DatosGrafica(){
            require_once("curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/admin/resumen/".$token;
            $curl = new newCurl();
            $response = $curl->curlGet($url,$header);
    
            $data_graphics = array();
    
            if(!$response["error"]){
                $data_graphics = $response["data"];
            }
            
            return $data_graphics;
        }


        // function AjaxAtenderReclamo(){

        //     require_once("curl.php");
        //     if (!isset($_SESSION)) {
        //         session_start();
        //     }
        //     $token = $_SESSION["adminToken"];

        //     $ArrayCadena = array();

        //     // pedido, historial, idRepartidor
        //     $IDReclamo = $_POST['text'];
        //     $Respuesta = $_POST['text2'];

        //     $ArrayCadena["idReclamo"] = $IDReclamo;
        //     $ArrayCadena["respuesta"] = $Respuesta;

        //     $header = array('Content-Type: application/x-www-form-urlencoded');
        //     $url = "https://api.aqupe.com/v1/reclamo/respuesta/".$token;
            
        //     $curl = new newCurl();
        //     $response = $curl->curlPost($url,$header,$ArrayCadena);
        //     return ($response);
        // }
    }

?>
    