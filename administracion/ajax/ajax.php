<?php
    if(isset($_POST['funcion']) && !empty($_POST['funcion'])) {
        $funcion = $_POST['funcion'];
        if($funcion=="enviar"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxConfirmarNotiPOST();
            print_r($response);
        }else if($funcion=="n_push"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxNotifiPushPOST();
            print_r($response);
        }else if($funcion=="actualizarEstado"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxActualizarEstadoRepartidor();
            print_r($response);
        }else if($funcion=="actualizarTelefonos"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxActualizarTelefonosRepartidor();
            print_r($response);
        }else if($funcion=="actualizarFoto"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxActualizarFotoRepartidor();
            print_r($response);
        }else if($funcion=="actualizarCancelacionPago"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxActualizarCancelacionPago(); 
            print_r($response);
        }else if($funcion=="denegarSolicitudRepartidor"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxDenegarSolicitudRepartidor();
            print_r($response);
        }else if($funcion=="aceptarSolicitudRepartidor"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxAceptarSolicitudRepartidor();
            print_r($response);
        }else if($funcion=="asignarRepartidor"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxAsignarRepartidor();
            print_r($response);
        }else if($funcion=="atenderSolicitudContacto"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxAtenderSolicitudContacto();
            print_r($response);
        }else if($funcion=="atenderReclamo"){
            $claseAjax = new NewAjax();
            $response = $claseAjax->AjaxAtenderReclamo();
            print_r($response);
        }
    }


    class NewAjax{ 

        //==========================================================================================================================
        //Funciones de Confirmar Notificacion y Notificacion PUSH ----------------------------------------------|
        function DatosPedido(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/admin/notificacionAfiliado/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();
    
            //var_dump($response);
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        }

        function AjaxConfirmarNotiPOST(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $pedido = $_POST['text'];
            $idAfiliado = $_POST['text2'];

            $ArrayCadena["pedido"] = $pedido;
            $ArrayCadena["idAfiliado"] = $idAfiliado;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/afiliado/procesar/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPost($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }

        function AjaxNotifiPushPOST(){

            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $pedido = $_POST['text'];
            $idAfiliado = $_POST['text2'];

            $ArrayCadena["pedido"] = $pedido;
            $ArrayCadena["idAfiliado"] = $idAfiliado;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "http://api.aqupe.com/v1/afiliado/notificar/".$token;
            
            $curl = new newCurl();
            //$solicitudes = $curl->curlPost($url,$header,$ArrayCadena);
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
            return $response;
        }

        //==========================================================================================================================
        //Funciones de LISTA REPARTIDOR (Estado - Foto - CancelacionPago - Telefonos) ----------------------------------------------|
        function DatosListaRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/lista/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();
    
            //var_dump($response);
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        }


        function DatosSolicitudRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/solicitudes/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();
    
            //var_dump($response);
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        }


        function AjaxActualizarEstadoRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
            print($token."Pase por aca");

            $ArrayCadena = array();
            $IDRepartidor = $_POST['text'];
            $Estado = $_POST['text2'];

            $ArrayCadena["idRepartidor"] = $IDRepartidor;
            $ArrayCadena["estado"] = $Estado;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/cambiarEstado/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPut($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }


        function AjaxActualizarTelefonosRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $Telefono1 = $_POST['text'];
            $Telefono2 = $_POST['text2'];
            $IDRepartidor = $_POST['text3'];

            $ArrayCadena["telefono"] = $Telefono1;
            $ArrayCadena["telefono2"] = $Telefono2;
            $ArrayCadena["idRepartidor"] = $IDRepartidor;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/actualizarTelefonos/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPut($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }


        function AjaxActualizarFotoRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $IDRepartidor = $_POST['text'];
            $NombreImagen = $_POST['text2'];
            $ARCHIVO = $_POST['text3'];

            $ArrayCadena["idRepartidor"] = $IDRepartidor;
            $ArrayCadena["nombre"] = $NombreImagen;
            $ArrayCadena["file"] = $ARCHIVO;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/subirFoto/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPost($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }


        function AjaxActualizarCancelacionPago(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $IDRepartidor = $_POST['text'];
            $Fecha = $_POST['text2'];

            $ArrayCadena["idRepartidor"] = $IDRepartidor;
            $ArrayCadena["fecha"] = $Fecha;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/cancelacionPago/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPut($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }

        //==========================================================================================================================
        //FUNCIONES DEL FORMULARIO DE SOLICITUD REPARTIDOR ---------------------------------------------------------------------|
        function AjaxDenegarSolicitudRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $IDRepartidor = $_POST['text'];

            $ArrayCadena["idRepartidor"] = $IDRepartidor;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/denegarSolicitud/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPost($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }

        function AjaxAceptarSolicitudRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();
            $NroDOC = $_POST['text'];
            $EMAIL = $_POST['text2'];

            $ArrayCadena["numeroDoc"] = $NroDOC;
            $ArrayCadena["email"] = $EMAIL;

            print($NroDOC.$EMAIL);

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/aceptarSolicitud/".$token;
            
            $curl = new newCurl();
            $solicitudes = $curl->curlPost($url,$header,$ArrayCadena);
            $response = $solicitudes;
            return $response;
        }


        //==========================================================================================================================
        //FUNCIONES DEL FORMULARIO DE ASIGNAR REPARTIDOR ---------------------------------------------------------------------|
        function DatosPedidosAsignarRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/admin/notificacionRepartidor/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            //var_dump(json_encode($pendienteNotificacion,true));

            return json_encode($pendienteNotificacion);
        }

        function DatosRepartidor(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/lista/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();
    
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        }

        function AjaxAsignarRepartidor(){

            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();

            // pedido, historial, idRepartidor
            $pedido = $_POST['text'];
            $idRepartidor = $_POST['text2'];
            $historial = "Esta asignación fue realizada desde la administración";

            $ArrayCadena["pedido"] = $pedido;
            $ArrayCadena["historial"] = $historial;
            $ArrayCadena["idRepartidor"] = $idRepartidor;
            

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/repartidor/asignarPedido/".$token;
            
            $curl = new newCurl();
            $response = $curl->curlPost($url,$header,$ArrayCadena);
            return ($response);
        }


        //==========================================================================================================================
        //FUNCIONES DEL FORMULARIO DE DATOS DE CONTACTOS ---------------------------------------------------------------------|
        function DatosListaContactos(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/contacto/solicitudes/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();
    
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        } 

        function AjaxAtenderSolicitudContacto(){

            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();

            // pedido, historial, idRepartidor
            $IDContacto = $_POST['text'];
            $Respuesta = $_POST['text2'];

            $ArrayCadena["idContacto"] = $IDContacto;
            $ArrayCadena["respuesta"] = $Respuesta;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/contacto/respuesta/".$token;
            
            $curl = new newCurl();
            $response = $curl->curlPost($url,$header,$ArrayCadena);
            return ($response);
        }

        
        //==========================================================================================================================
        //Funciones de FORMULARIO RECLAMOS ----------------------------------------------|
        function DatosListaReclamos(){
            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];
    
            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/reclamo/lista/".$token;
            $curl = new newCurl();
            $solicitudes = $curl->curlGet($url,$header);
            $response = $solicitudes;
    
            $pendienteNotificacion = array();

            //https://www.aqupe.com/data/doc/reclamos/
    
            //var_dump($response);
            if(!$response["error"]){
                $pendienteNotificacion = $response["data"];
            }

            return $pendienteNotificacion;
        }


        function AjaxAtenderReclamo(){

            require_once("../class/curl.php");
            if (!isset($_SESSION)) {
                session_start();
            }
            $token = $_SESSION["adminToken"];

            $ArrayCadena = array();

            // pedido, historial, idRepartidor
            $IDReclamo = $_POST['text'];
            $Respuesta = $_POST['text2'];

            $ArrayCadena["idReclamo"] = $IDReclamo;
            $ArrayCadena["respuesta"] = $Respuesta;

            $header = array('Content-Type: application/x-www-form-urlencoded');
            $url = "https://api.aqupe.com/v1/reclamo/respuesta/".$token;
            
            $curl = new newCurl();
            $response = $curl->curlPost($url,$header,$ArrayCadena);
            return ($response);
        }
    }

?>
    