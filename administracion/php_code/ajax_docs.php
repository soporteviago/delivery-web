<?php


if(isset($_POST['funcion']) && !empty($_POST['funcion'])) {
    $funcion = $_POST['funcion'];
    if($funcion=="GenerarDocRepartidor"){
        $claseAjax = new NewAjax();
        $response = $claseAjax->DocumentDatosRepartidor();
        print_r($response);
    }else if($funcion=="GenerarDocAfiliado"){
        $claseAjax = new NewAjax();
        $response = $claseAjax->DocumentDatosAfiliado();
        print_r($response);
    }else if($funcion=="GenerarRecibo"){
        $claseAjax = new NewAjax();
        $response = $claseAjax->GenerarReciboCancelado();
        print_r($response);
    }else if($funcion=="ResetearToken"){
        $claseAjax = new NewAjax();
        $response = $claseAjax->ResetearToken(); 
        print_r($response);
    }else if($funcion=="GuardarPDF"){
        $claseAjax = new NewAjax();
        $response = $claseAjax->AjaxEnviarGuardarRecibo();
        print_r($response);
    }
}



class NewAjax
{
    //==========================================================================================================================
    //Funciones de RECIBO ----------------------------------------------|
    function DocumentDatosRepartidor(){
        require_once("curl.php");
        if (!isset($_SESSION)) {
            session_start();
        }
        $token = $_SESSION["adminToken"];

        //DNI - periodo - TipoPago - NroYape o NroCta

        $ArrayCadena = array();
        $DNI = $_POST['text'];
        $Periodo = $_POST['text2'];

        $ArrayCadena["num_doc"] = $DNI;
        $ArrayCadena["periodo"] = $Periodo;

        $header = array('Content-Type: application/x-www-form-urlencoded');
        $url = "https://api.aqupe.com/v1/recibo/generar/".$token;
        
        $curl = new newCurl();
        $response = $curl->curlPost($url,$header,$ArrayCadena);
        return json_encode($response);
    }


    function DocumentDatosAfiliado(){
        require_once("curl.php");
        if (!isset($_SESSION)) {
            session_start();
        }
        $token = $_SESSION["adminToken"];

        $ArrayCadena = array();
        $RUC = $_POST['text'];

        $ArrayCadena["num_doc"] = $RUC;

        $header = array('Content-Type: application/x-www-form-urlencoded');
        $url = "https://api.aqupe.com/v1/recibo/generar/".$token;
        
        $curl = new newCurl();
        $response = $curl->curlPost($url,$header,$ArrayCadena);
        return json_encode($response);
    }


    function GenerarReciboCancelado(){

        require_once("curl.php");
        if (!isset($_SESSION)) {
            session_start();
        }
        $token = $_SESSION["adminToken"];

        $ArrayCadena = array();
        $NumDoc = $_POST['text'];
        $FechaInicio = $_POST['text2'];
        $FechaFin = $_POST['text3'];
        $Recaudado = $_POST['text4'];
        $Adeudado = $_POST['text5'];
        $ID = $_POST['text6'];
        $NumOperacion = $_POST['text7'];
        $FechaOperacion = $_POST['text8'];
        $AdicionalesOperacion = $_POST['text9'];

        $ArrayCadena["num_doc"] = $NumDoc;
        $ArrayCadena["fechaInicio"] = $FechaInicio;
        $ArrayCadena["fechaFin"] = $FechaFin;
        $ArrayCadena["recaudado"] = $Recaudado;
        $ArrayCadena["adeudado"] = $Adeudado;
        $ArrayCadena["id"] = $ID;
        $ArrayCadena["numero_ope"] = $NumOperacion;
        $ArrayCadena["fecha_ope"] = $FechaOperacion;
        $ArrayCadena["adicionales_ope"] = $AdicionalesOperacion;

        $header = array('Content-Type: application/x-www-form-urlencoded');
        $url = "https://api.aqupe.com/v1/recibo/confirmar/".$token;
        
        $curl = new newCurl();
        $response = $curl->curlPost($url,$header,$ArrayCadena);
        return json_encode($response);
    }


    function AjaxEnviarGuardarRecibo(){

        require_once("curl.php");
        if (!isset($_SESSION)) {
            session_start();
        }
        $token = $_SESSION["adminToken"];

        $ArrayCadena = array();
        $PDF = $_POST['text'];
        $NumRecibo = $_POST['text2'];
        $NumDoc = $_POST['text3'];
        
        $ArrayCadena["pdf"] = $PDF;
        $ArrayCadena["recibo"] = $NumRecibo;
        $ArrayCadena["numero_doc"] = $NumDoc;

        $header = array('Content-Type: application/x-www-form-urlencoded');
        $url = "https://api.aqupe.com/v1/recibo/guardarPdf/".$token;
        
        $curl = new newCurl();
        $response = $curl->curlPost($url,$header,$ArrayCadena);
        return json_encode($response);
    }

    function ResetearToken(){
        if (!isset($_SESSION)) {
            session_start();
        }
    }
}

?>