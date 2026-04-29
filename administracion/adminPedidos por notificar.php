<?php
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");

//$token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJleHAiOjE2NDM3NjU4MTksImF1ZCI6IjZhZWZmY2UyZWI0YjdlMGY3YThhMGQzNzI0MmUyYmFiOWU5MmY1OWUiLCJkYXRhIjp7ImlkVXN1YXJpbyI6IjEiLCJ1c3VhcmlvIjoibWFyQGdtYWlsLmNvbSIsInNlcnZlciI6ImxvY2FsaG9zdCJ9fQ.HI6ieZwq4MGyj0KJro2Sati0oQkoWWZo5DlGgqU0gt0';//$_SESSION["adminToken"];
$token = $_SESSION["adminToken"];


$response = json_decode(file_get_contents("https://api.aqupe.com/v1/pedidos/pendientesNotificacion/".$token),true);
//echo "res afiliados";
//print_r($resAfiliados);
$pendienteNotificacion = array();

if(!$response["error"]){
    $pendienteNotificacion = $response["data"];
    $_SESSION["adminToken"] = $response["token"];
}


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos por confirmar pago</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">
    <style>
        .tiempoTranscurrido{color: #fb0006;}

        .pusher{min-height: 100% !important}
        .contenedor{width: 100%; min-height: 100% !important; padding: 1rem !important; margin-top: 20px !important;}
        .contenedor>div{background-color: #fff; border-radius: 0.5rem; padding: 0.5rem;margin:0.3rem }
        #tbAfiliados{font-size: 0.9rem !important; padding-left: 1rem;width: 100%;}
            #tbAfiliados th,#tbAfiliados td{padding: 5px !important}
            a.button{font-size: 0.8rem !important;}
    </style>
</head>
<body>
    <?php
		include_once("header.php");
	?>
	<div class="pusher">
    <?php if(isset($_GET["res"])) echo '<div id="respuesta" class="respuesta">'. "<i>".$_GET["res"]. "</i></div>"; ?>
        

        <div class="contenedor ui row centered grid">
            <?php //echo $_SESSION["adminToken"];?>
            <input type="text" value="<?php echo $_SESSION["adminToken"];?>" id="token">
            
        <?php    //var_dump($_SESSION);?>    
            
            <div class="lista row">
                <h3>Pedidos por confirmar de pago</h3>
                <table id="tbAfiliados" class="ui striped table">
                    <thead>
                    <tr>
                        <th rowspan="2"># Pedido</th>
                        <th rowspan="2">Fecha Conf.</th>
                        <th rowspan="2">Tiempo</th>
                        <th colspan="4">Afiliados</th>
                        <th rowspan="2">Repartidor</th>
                        <th rowspan="2">Historial</th>
                        
                    </tr>
                    <tr>
                        <th>Afiliado</th>
                        <th>Contacto</th>
                        <th>detalle</th>
                        <th>Notificacion</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                        //print_r($afiliados);
						foreach ($pendienteNotificacion as $key => $val) {
						    $afiliados;
						    for($i;$i<count($val["afiliados"]);$i++){
						        $afiliados = '<div></div>';
						    }
                            echo '<tr id="tr'.$val["pedido"].'" class="pedido">
                            <td>'.$val["pedido"].'</td>
                            <td>'.$val["fechaConfirmacion"].'</td>
                            <td class="tiempoTranscurrido"></td>
                            <td>
                            
                                '.$val["afiliados"][0]['nombreComercial'].'<br>Telefonos: '.$val["afiliados"][0]['telefono'].' - '.$val["afiliados"][0]['telefono2'].'
                            </td>
                            <td>'.$val["afiliados"][0]['notificado'].'</td>
                            <td><button style="width:10rem" class="ui green icon button btnConfirmar" id="'.$val["idPedido"].'">Confirmar pago<i class="check circle icon"></i></button></td>
                            <td>'.$val["nombres"]." ".$val["apellidos"].'</td>
                            <td></td>
                            <td>'.nl2br($val["historial"]).'</td>
                            <tr>
                            ';
                            
                            //<td><a href="#verImagen" class="verImgen" title="'.constant("PATH").'data/image/categorias/'.$val["img"].'">'.$val["img"].'</a></td>
                            // <td><a href="adminCategorias.php?id='.$val["idCategoria"].'"><i class="green edit icon"></i></a></td>
                            //<td><a href="adminSubcategorias.php?idCategoria='.$val["idCategoria"].'&categoria='.$val["categoria"].'"><i class="green list icon"></i></a></td>
						}
					?>
                    
                    </tbody>
                </table>
                <div id="modalImage" class="ui tiny modal imgLiquidFill">
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="public/js/admin.js"></script>
    <script type="text/javascript" src="public/js/date.js"></script>
    <script>
    setInterval(timeElapsed, 1000); 
    function timeElapsed(){
        var pedidos = $(".pedido");
        pedidos.each(function() {
            let time = $(this).find("td:eq(2)").text();
            let date = $(this).find("td:eq(1)").text();
            let time_elapsed = difference(date+' '+time);
            $(this).find("td:eq(7)").text(time_elapsed);
        });
    }

    </script>
	<script>
        $(document).ready(function(){
            $('.btnConfirmar').click(function(){
                if(window.confirm("多Desea confirma pago?")){
                    let pedido = $(this).attr('id');
                    //alert(pedido);
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/x-www-form-urlencoded");

                    var urlencoded = new URLSearchParams();
                    urlencoded.append("pedido", pedido);
                    urlencoded.append("action", "confirmar_pedido");

                    var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: urlencoded,
                    redirect: 'follow'
                    };

                    fetch("./ajax/pedidos.php", requestOptions)
                    .then(response => response.text())
                    .then(function(result){
                        console.log(result);
                        var response = JSON.parse(result);
                        console.log(response)
                        if(response["error"] == false){
                            //let tr = $(this).closest('.pedido');
                            
                            $('#tr'+pedido).remove();
                            //document.querySelector
                            this.remove();
                            
                           // alert(tr);
                            $(tr).fadeOut(500,function(){
                                tr.remove(); 
                            });
                            
                        }else{
                            alert("No se pudo confirmar el pago");
                        }
                    })
                    .catch(error => console.log('error', error));
                }
                
            });
        })
    </script>

    <script>
		setTimeout(function(){ 
			document.getElementById("respuesta").style.display = "none";
		 }, 4000);

	</script>
</body>
</html>