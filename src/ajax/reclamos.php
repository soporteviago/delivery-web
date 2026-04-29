
<?php
if (!isset($_SESSION)) {
	session_start();
}
require("../class/curl.php");
require_once("../../config/setting.php");
if (isset($_POST['action']) && $_POST['action']=='registrarReclamo') {

    $captcha=($_POST['g-recaptcha-response']);
    if($captcha==""){
        $rtn = ["error"=>true, 'message'=>'no se valido recaptcha'];
        echo json_encode($rtn);
    }
   $header = array('Content-Type: application/x-www-form-urlencoded');    
   $body = array("nombres" => $_POST["nombres"],"apellidos" => $_POST["apellidos"],"tipoDocumento" => $_POST["tipoDocumento"],"numeroDocumento" => $_POST["numeroDocumento"],"telefono" => $_POST["telefono"],
   "email" => $_POST["email"],"direccion" => $_POST["direccion"],"detalle" => $_POST["detalle"],"bien" => $_POST["bien"],"doc1" => $_POST["doc1"],"doc2" => $_POST["doc2"],"doc3" => $_POST["doc3"], "file1" => $_POST["file1"],"file2" => $_POST["file2"],"file3" => $_POST["file3"],"tipoReclamo" => $_POST["tipoReclamo"]);
    //require("./src/class/curl.php");
    $curl = new newCurl();
    $response = $curl->curlPost('https://api.aqupe.com/v1/reclamo/nuevo', $header, $body);

    return json_encode($response);


    /*

        nombres:juaniot
apellidos:peres
tipoDocumento:dni
numeroDocumento:15632145
telefono:987654886
email:asdad@asda.asd
direccion:av asdas 45
detalle:aaspdñlas da
bien:bien
doc1:doc.asdasdasd.pdf
doc2:
doc3:
tipoReclamo:queja

    */
}
?>
