<?php
    if(isset($_POST['funcion']) && !empty($_POST['funcion'])) {
        $funcion = $_POST['funcion'];
        // if($funcion=="enviar"){
        //     $claseAjax = new NewAjax();
        //     $response = $claseAjax->AjaxConfirmarNotiPOST();
        //     print_r($response);
        // }
    }


    class NewAjax{ 

        //==========================================================================================================================
        //Funciones de LISTA DE PEDIDOS EN PROCESO ----------------------------------------------|
        function DatosPedidosEnProceso(){
            require_once("curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["token"]; 
            
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "http://api.aqupe.com/v1/usuarios/pedidosEnProceso/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
        
            $pendienteNotificacion = array();
            
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        }


        //==========================================================================================================================
        //Funciones de LISTA DE PEDIDOS ENTREGADOS ----------------------------------------------|
        function DatosPedidosEntregados(){
            require_once("curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["token"]; 

            // echo $token;
            
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "http://api.aqupe.com/v1/usuarios/pedidosEntregados/1/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
                
            $pendienteNotificacion = array();
            
            if(!$response["error"]){
                $pendienteNotificacion[0] = $response["data"];
                $pendienteNotificacion[1] = $response["message"];
            }

            return $pendienteNotificacion;
        }


    }
?>
