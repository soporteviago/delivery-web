<?php
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]==false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesi贸n");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	//return false;
}


$token = $_SESSION["adminToken"];

//$server = $_SERVER["SERVER_NAME"];
/*
$path = constant("PATHAPI").'v1/admin/getAfiliadosPendientes/'.$token;
//echo ("/////////////////////////////".$path);
$curl = new newCurl();
$resAfiliados = $curl->curlGet($path,false);

$afiliados = array();
if(!$resAfiliados["error"]){
    $afiliados = $resAfiliados["data"];
    $_SESSION["adminToken"] = $resAfiliados["token"];
}
*/

    $solicitudes;
    $response = json_decode(file_get_contents("https://api.aqupe.com/v1/repartidor/solicitudes/".$_SESSION["adminToken"]));// repartidor/solicitudes/
    $solicitudes = $response['data'];
    //print_r($response);
    
    
    $categorias;
	$resCategorias = json_decode(file_get_contents(constant("PATHAPI")."v1/admin/getCategorias"),true);
	if($resCategorias["error"] == false){
		$categorias = $resCategorias["data"];
    }
    


    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afiliados</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
	<script type="text/javascript" src="../public/semantic/semantic.min.js"></script>
	<link rel="stylesheet" type="text/css" href="../public/semantic/semantic.min.css">
	<link rel="stylesheet" type="text/css" href="public/css/style.css">
    <style>
        input{padding:3px 5px; border-radius:0.2rem; border:solid 1px #999;}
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
            <input type="hidden" value="<?php echo $_SESSION["adminToken"];?>" id="token">
            <input type="hidden" value="<?php echo $_SERVER["SERVER_NAME"];?>" id="server">
        <?php  // echo "s-----" . $_SESSION["adminToken"];?>    
            
            <div class="lista row">
                <h3>Solicitudes pendiente de aprobacion</h3>
                <table id="tbAfiliados" class="ui striped table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Empresa</th>
                        <th>Nombre Comercial</th>
                        <th>Usuario</th>
                        <th>Horarios Apertura</th>
                        <th>Horarios Cierre</th>
                        <th>Ubicacion</th>
                        <th>Horarios</th>
                        <th>Categoria</th>
                        <th style='width:250px !important'>Adicionales</th>
                        <th>telefono</th>
                        <th>Logo</th>
                        <th>Banner</th>
                        
                        
                        <th>estado</th>
                        
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                        //print_r($afiliados);
						foreach ($afiliados as $key => $val) {
                            $estado ="";
                            $nuevoEstado ="";
                            //if($val["estado"] == null || $val["estado"] == ""){
                                $estado = '<a class="ui orange button btnConfirmar" href="#cambiar estado">Dar alta</a>';
                            //<input type="hidden" class="idAfiliado" value="'.$val["ruc"].'"><input type="hidden" class="idDireccion" value="'.$val["idDireccion"].'">
                            echo '<tr data-aff="'.$val["ruc"].'" data-add="'.$val["idDireccion"].'">
                                <td>'.$val["idProveedor"].'</td>
                                <td>'.$val["ruc"]."-".$val["razonSocial"].'</td>
                                <td>'.$val["nombreComercial"].'</td>
                                <td>'.$val["usuario"].'</td>
                                <td><input type="text" name="apertura" class="apertura" placeholder="Ejm: 08:30 am" style="width:100px" ></td>
                                <td><input type="text" name="cierre" class="cierre" placeholder="Ejm: 10:00 pm" style="width:100px" ></td>
                                <td><a class="ui button btnUbicacion">Selecione</a><input type="hidden" name="ubicacion" class="ubicacion" readonly></td>
                                <td>'.$val["categoria"].'</td>
                                <td>'.$val["data"].'</td>
                                <td>'.$val["telefono"].'</td>
                                <td><img src="../../data/image/afiliados/'.$val["img"].'" width="80px"></td>
                                <td><img src="../../data/image/afiliados/'.$val["fondo"].'" width="80px"></td>
                                
                                <td>'.$estado.'</td>
                                
                            <tr>';
                            //<td><a href="#verImagen" class="verImgen" title="'.constant("PATH").'data/image/categorias/'.$val["img"].'">'.$val["img"].'</a></td>
                            // <td><a href="adminCategorias.php?id='.$val["idCategoria"].'"><i class="green edit icon"></i></a></td>
                            //<td><a href="adminSubcategorias.php?idCategoria='.$val["idCategoria"].'&categoria='.$val["categoria"].'"><i class="green list icon"></i></a></td>
						}
					?>
                    
                    </tbody>
                    <tr>
                        <td></td>
                    </tr>
                </table>
                <div id="modalImage" class="ui tiny modal imgLiquidFill">
                </div>
            </div>
        </div>
    </div>
    <div class="ui setLocation modal transition hidden">
        <div class="header">
          Marcar direccion
        </div>
        <div class="content">
            <p>
                <i style="color:red">Ubique el marcador sobre la ubicacion</i>
            </p>
			<div class="map" id="map" style="width: 100%; height: 30rem;">
			</div>
        </div>
        <div class="actions">
          <div class="ui negative button">
            Cancelar
          </div>
          <div class="ui positive right labeled icon button">
            Confirmar
            <i class="checkmark icon"></i>
          </div>
        </div>
    </div>
    <script type="text/javascript" src="public/js/admin.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8"></script>
    <script>
        
    </script>
    <script>
        var posicion='';
		var marker;
		var latlng = new google.maps.LatLng(-16.409466224575237, -71.5376489258259);
		var map = new google.maps.Map(document.getElementById('map'), {
		 	center: latlng,
		 	zoom: 14,
		 	mapTypeId: google.maps.MapTypeId.ROADMAP
		});
		google.maps.event.addListener(map, 'click', function(event) {
   			placeMarker(event.latLng);
		});
		function placeMarker(location) {
			if ( marker ) {
    			marker.setPosition(location);
  			} else {
				marker = new google.maps.Marker({
					position: location, 
					map: map
				});
			}
			posicion = location.lat()+','+location.lng();
			//setMap(null);
			//document.getElementById("latbox").value = location.lat();
		 	//document.getElementById("lngbox").value = location.lng();
		}
	</script>
    <script>
        $(document).ready(function(){
            $('.btnConfirmar').click(function(){
                
                if(window.confirm("驴Desea dar de alta al afiliado?")){

                    let token = document.getElementById("token").value;
                    let tr = $(this).closest("tr");
                    let addr = $(tr).attr('data-add');
                    let ruc = $(tr).attr('data-aff');
                    //alert(ruc);
                    //let ruc = $(tr).find(".idAfiliado").val();
                    let apertura = $(tr).find(".apertura").val();
                    apertura = apertura.trim();
                    let cierre = $(tr).find(".cierre").val();
                    cierre = cierre.trim();
                    let ubicacion = $(tr).find(".ubicacion").val();
                    //alert(ruc);
                    //let text = "02:51 pm";
                    let pattern = /(?:0?[1-9]|1[0-2]):[0-5][0-9]\s(?:[aApP](\.?)[mM]\1)?$/;
                    //let result = pattern.test(text);
                    if (apertura == '' || apertura.length != 8 || !pattern.test(apertura) || cierre == '' || cierre.length != 8 || !pattern.test(cierre) || ubicacion == '' ){
                        alert("Complete los datos de Horario de apertura, cierre y ubicacion");
                        return false;
                    }
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/x-www-form-urlencoded");

                    var urlencoded = new URLSearchParams();
                    urlencoded.append("ruc", ruc);
                    urlencoded.append("addr", addr);
                    urlencoded.append("apertura", apertura);
                    urlencoded.append("cierre", cierre);
                    urlencoded.append("ubicacion", ubicacion);

                    var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: urlencoded,
                    redirect: 'follow'
                    };

                    fetch("https://api.aqupe.com/v1/admin/confirmarAfiliado/"+token, requestOptions)
                    .then(response => response.text())
                    .then(function(result){
                        var response = JSON.parse(result);
                        console.log(response)
                        if(response["error"] == false){
                            tr.remove();
                            $(this).html("Activo");
                            $(this).attr("style","background-color:green");
                        }else{
                            alert(response["message"]);
                        }
                    })
                    .catch(error => console.log('error', error));
                }
                
            });
        })
    </script>
	<script>
        $(document).ready(function(){
            $('.btnUbicacion').click(function(){
                let tr = $(this).closest("tr");
                //let ubicacion = $(tr).find(".ubicacion").val();
                $('.setLocation').modal({
                    closable  : false,
                    onDeny    : function(){
                        $('.setLocation').modal('hide');
                        return false;
                    },
                    onApprove : function() {
                        if(posicion!='') {
                            $(tr).find(".ubicacion").val(posicion);
                            $(tr).find(".btnUbicacion").addClass('positive');
                            $(tr).find(".btnUbicacion").val('positive icon');
                            $(tr).find(".btnUbicacion").html('<i class="checkmark icon"></i>');
                            //$(this).addClass('positive');
                        }else return false;
                    }
                  })
                .modal('show');
                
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