<?php
if (!isset($_SESSION)) {
	session_start();
}
include("../config/setting.php");
require("./class/curl.php");
require("./class/image.php");
if(!isset($_SESSION["adminState"]) || $_SESSION["adminState"]===false ||  $_SESSION["adminState"]==null){
	session_destroy();
	header("location: sign.php?res=No tiene los privilegios, inicie sesión");
}
if(!isset($_SESSION["adminRol"]) || $_SESSION["adminRol"] != "1"){
	echo "tipo usuario" .$_SESSION["adminRol"];
	echo "<h3>Acceso denegado</h3>"; 
	return false;
}


$token = $_SESSION["adminToken"];
$server = $_SERVER["SERVER_NAME"];
$header = array();

$path = constant("PATHAPI").'v1/admin/getAfiliados/'.$token;
$curl = new newCurl();
$resAfiliados = $curl->curlGet($path,false);
//var_dump($_SESSION);
//echo "res afiliados:".$token;
//print_r($resAfiliados);
$afiliados = array();
if(isset($resAfiliados["error"]) && $resAfiliados["error"]===false){
    $afiliados = $resAfiliados["data"];
    //$_SESSION["adminToken"] = $resAfiliados["token"];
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
        label{font-weight:bold; padding-top:1rem !important;}
        .pusher{min-height: 100% !important}
        .contenedor{width: 100%; min-height: 100% !important; padding: 1rem !important; /*margin-top: 20px !important;*/}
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
            <?php //echo 'token:'. $_SESSION["adminToken"];
			    //print_r($_SESSION);
			?>

        <div class="contenedor ui row centered grid">
            <input type="hidden" value="<?php echo $_SESSION["adminToken"];?>" id="token">
            <input type="hidden" value="<?php echo $_SERVER["SERVER_NAME"];?>" id="server">
        <?php //   echo $_SESSION["adminToken"];?>    
            
            <div class="lista row">
                <h3>Lista de Afiliados</h3>
                <table id="tbAfiliados" class="ui striped table">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Empresa</th>
                        <th>Nombre Comercial</th>
                        <th>Usuario</th>
                        <th>Horarios</th>
                        <th>Categoria</th>
                    
                        <th>telefono</th>
                        <th>Cuenta Banc.</th>
                        <th>Calificacion</th>
                        <th>Direccion</th>
                        <th>Logo</th>
                        <th>Banner</th>
                        <th>estado</th>
                        
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php 
                        //print_r($afiliados);
						foreach ($afiliados as $key => $val) {
                            $estado ="";
                            $nuevoEstado ="";
                            if($val["estado"] == null || $val["estado"] == ""){
                                //$estado = '<a class="ui orange button btnConfirmar" href="#cambiar estado">Dar alta</a>';
                            }elseif($val["estado"] == 1){
                                $estado = '<i class="green large toggle on icon btnBaja"></i>';
                                //$nuevoEstado = '<a class="ui icon button btnBaja" href="#cambiar estado">Dar baja <i class="red chevron circle down icon"></i></a>';
                            }elseif($val["estado"] == 0){
                                $estado = '<i class=" horizontally flipped red large toggle on icon btnAlta"></i>';
                                //$nuevoEstado = '<a class="ui icon button btnActivo btnAlta" href="#cambiar estado">Dar Alta <i class="green chevron circle up icon"></i></a>';
                            }
                            echo '<tr>
                                <td>'.$val["idProveedor"].'<input type="hidden" class="idAfiliado" value="'.$val["idProveedor"].'"></td>
                                <td>'.$val["ruc"]."-".$val["razonSocial"].'</td>
                                <td>'.$val["nombreComercial"].'</td>
                                <td>'.$val["usuario"].'</td>
                                <td>'.$val["horarioApertura"]." - ".$val["horarioCierre"].'</td>
                                <td>'.$val["categoria"].'</td>
                                
                                <td>'.$val["telefono"].'</td>
                                <td>'.$val["banco"]."<br>".$val["numeroCuenta"].'</td>

                                <td>'.$val["calificacion"].'</td>
                                <td><a href="#Ver-direccion" class="ver-direccion" onclick="mostrarDireccion(\''.$val["idProveedor"].'\');">Ver direccion</a></td>
                                <td><a href="#mostrar logo" class="mostrar-logo" data-logo="'.$val["img"].'" data-id="'.$val["idProveedor"].'" data-afiliado="'.$val["nombreComercial"].'" onClick="verLogo(this);">Ver logo</a></td>
                                <td><a href="#mostrar banner" class="mostrar-banner" data-banner="'.$val["fondo"].'"data-id="'.$val["idProveedor"].'" data-afiliado="'.$val["nombreComercial"].'" onClick="verBanner(this);">Ver banner</a></td>
                                <td>'.$estado.'</td>
                                <td><a class="ui icon yellow button btnEditAff" onclick="viewAff(\''.$val["idProveedor"].'\')">Editar <i class=" edit icon"></i> </a> '.$nuevoEstado.'</td>
                            <tr>';
                            //<td style="15rem">'.$val["data"].'</td>
                            //<td><a href="#verImagen" class="verImgen" title="'.constant("PATH").'data/image/categorias/'.$val["img"].'">'.$val["img"].'</a></td>
                            //<td><a href="adminCategorias.php?id='.$val["idCategoria"].'"><i class="green edit icon"></i></a></td>
                            //<td><a href="adminSubcategorias.php?idCategoria='.$val["idCategoria"].'&categoria='.$val["categoria"].'"><i class="green list icon"></i></a></td>
						}
					?>
                    
                    </tbody>
                    <tr>
                        <td></td>
                    </tr>
                </table>
                <div id="modalDireccion" class="ui tiny modal direccion">
                    <div class="header">
                        Direccion
                    </div>
                    <div class="content">
                        <div class="ui form">
                            <input type="hidden" name="idDireccion" id="idDireccion" >
                            <div class="item">
                                <label for="">Ubigeo</label>
                                <input type="text" name="ubigeo" id="ubigeo" >
                            </div>
                            <div class="item">
                                <label for="">Direccion</label>
                                <input type="text" name="direccion" id="direccion" >
                            </div>
                            <div class="item">
                                <label for="">Referencia</label>
                                <input type="text" name="referencia" id="referencia" >
                            </div>
                            <div class="item">
                                <label for="">Coordenadas</label>
                                <input type="text" name="coordenadas" id="coordenadas" readonly>
                                
                            </div>
                            
                            <div class="item">
                                <!--<iframe scrolling="no" id=="iframeDir" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=100%25&amp;height=300&amp;hl=es&amp;q=-16.429783,-71.526721(Mi%20nombre%20de%20egocios)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed" width="100%" height="300" frameborder="0"></iframe>-->
                            </div>
                            <div class="item direccionActual">
                                
                                <!-- https://maps.google.com/maps?width=100%25&amp;height=300&amp;hl=es&amp;q=-16.413878,-071.5566+(Mi%20nombre%20de%20egocios)&amp;t=&amp;z=14&amp;ie=UTF8&amp;iwloc=B&amp;output=embed -->
                            </div>
                            <!--<div class="item">
                                <a class="cambiar_direccion"  href="#cambiar_direccion">Modificar direccion</a>
                            </div>-->
                            <div class="items nuevaDireccion" >
                                <h4>Seleccion ubicacion</h4>
                                <div class="map" id="map" style="width: 100%; height: 250px;">
                                </div>
                                <label>Nueva Ubicacion</label><input type="text" name="newCoor" id="newCoor">
                                <a id="btnUpdateAddress" class="ui green icon button ">Modificar direccion <i class="sync alternate icon"></i></a>
                                <input type="hidden" name="latbox" id="latbox" required>
                    			<input type="hidden" name="lngbox" id="lngbox">
                            </div>
                            
                            
                            <script>
                                /*$(document).ready(function(){
                                    document.querySelector('.nuevaDireccion').style.display = 'none';
                                    $('.cambiar_direccion').click(function(){
                                        document.querySelector('.nuevaDireccion').style.display = 'block';
                                        //document.querySelector('iframe').style.display = 'none';
                                    })
                                })*/
                                
                            </script>
                        </div>
                    </div>
                    <div class="actions">
                        <!--<div class="ui negative button">
                            No
                        </div>-->
                        <div class="ui negative right labeled icon button">
                            Cerrar
                            <i class="close icon"></i>
                        </div>
                    </div>
                    
                </div>
                <div id="modalImage" class="ui tiny modal imgLiquidFill">
                </div>

                <div class="ui tiny modal modal-edit">
                    <i class="close icon"></i>
                    <div class="header">
                        Editar Afiliado
                    </div>
                    <div class="image content">
                        <div class="ui stackable form" style="width:100% !important">
            				<div class="fields">
            					<div class="five wide field">
            						<label>RUC</label>
            						<input type="number" name="ruc" id="ruc" class="clear" min="10000000000" max="20999999999" required>
            					</div>
            					<div class="eleven wide field">
            						<label>Razon Social</label>
            						<input type="text" name="razonSocial" id="razonSocial" class="clear" maxlength="30" required>
            					</div>
            				</div>
            				<div class="field">
            					<label>Nombre Comercial</label>
            					<input type="text" name="nombreComercial" id="nombreComercial" class="clear" maxlength="30" required>
            				</div>
            				
            				<div class="fields">
            					<div class="eight wide field">
            						<label>Horario apertura</label>
            						<input type="text" name="apertura" id="apertura" class="clear" maxlength="10"  required placeholder="08:00 am">
            					</div>
            					<div class="eight wide field">
            						<label>Horario cierre</label>
            						<input type="text" name="cierre" id="cierre" class="clear" maxlength="10"  required placeholder="09:00 am">
            					</div>
            				</div>
            				<div class="fields">
            					<div class="eight wide field">
            						<label>Celular / Telefono</label>
            						<input type="text" name="celular" id="celular" maxlength="12" class="clear" required>
            					</div>
            					<div class="eight wide field">
            						<label>Celular / Telefono 2</label>
            						<input type="text" name="celular2" id="celular2" maxlength="12" class="clear">
            					</div>
            				</div>
            				<div class="fields">
            					<div class="eight wide field">
            						<label>Banco</label>
            						<select name="banco" id="banco" maxlength="12" class="clear">
                                        <option value="Banco de la nacion">Banco de la nacion</option>
                                        <option value="BCP">BCP</option>
                                        <option value="Interbank">Interbank</option>
                                        <option value="Scotiabank">Scotiabank</option>
                                        <option value="BBVA">BBVA</option>
                                        
                                    </select>
            					</div>
            					<div class="eight wide field">
            						<label>Numero de cuenta</label>
            						<input type="text" name="numeroCuenta" id="numeroCuenta" maxlength="20" class="clear">
            					</div>
            				</div>
            			</div>
                    </div>
                    <div class="actions">
                        <div class="ui red basic cancel button">
                            Cancelar
                        </div>
                        <div class="ui red positive right labeled icon button " onclick="actualizarAfiliado()">
                            Modificar
                            <i class="checkmark icon"></i>
                        </div>
                    </div>
                </div>
                
                
                <div class="ui tiny modal modal-logo">
                    <i class="close icon"></i>
                    <div class="header" id="afiliado-name">
                        Editar Afiliado
                    </div>
                    <div class="ui form image content ">
        				<div class="field" style="min-height: 10rem;">
                            <div id="viewImg" class="imgLiquidFill" style="border-radius: 100%; width: 150px; height: 150px;overflow: hidden; margin: 0 auto; border: solid 1px #c0c0c0">
                                <img id="asddsa">
                            </div>
                        </div>
            			<div class="field">
        					<label>Subir nuevo logo</label>
        					<input type="file" name="logo" id="logo" >
        					<input type="hidden" name="afiliado-id" id="afiliado-id" >
        					<input type="hidden" name="logo64" id="logo64" >
        				</div>
            			
                    </div>
                    <div class="actions">
                        <div class="ui positive  button btn-change-logo" onclick="cambiarLogo()">
                            Cambiar logo
                        </div>
                        <div class="ui basic cancel button">
                            Cerrar
                        </div>
                    </div>
                </div>
                
                
                
                <div class="ui tiny modal modal-banner">
                    <i class="close icon"></i>
                    <div class="header" id="afiliado-name-b">
                        Editar Afiliado
                    </div>
                    <div class="ui form image content ">
        				<div class="field" style="min-height: 10rem;">
                            <div id="viewImg-b" class="imgLiquidFill" style="border-radius: 0.3rem; width: 20rem; height: 12rem;overflow: hidden; margin: 0 auto; border: solid 1px #c0c0c0">
                                <img id="imagen-banner">
                            </div>
                        </div>
            			<div class="field">
        					<label>Subir nuevo logo</label>
        					<input type="file" name="banner" id="banner" >
        					<input type="hidden" name="afiliado-id-b" id="afiliado-id-b" >
        					<input type="hidden" name="logo64-b" id="logo64-b" >
        				</div>
            			
                    </div>
                    <div class="actions">
                        <div class="ui positive  button btn-change-banner" onclick="cambiarBanner()">
                            Cambiar logo
                        </div>
                        <div class="ui basic cancel button">
                            Cerrar
                        </div>
                    </div>
                </div>
                
                
                
            </div>
        </div>
    </div>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCb1ZcOVurhP3JrQCIz6_tcW_nxDonRGR8"></script>
    <script type="text/javascript" src="public/js/admin.js"></script>
    <script type="text/javascript" src="<?php echo constant("PATH");?>public/js/imgLiquid-min.js"></script>
    
    
    <script>
        function verBanner(obj){
            let banner = obj.dataset.banner;
            let afiliado = obj.dataset.afiliado;
            let id = obj.dataset.id;
            document.getElementById("afiliado-name-b").innerText = afiliado;
            document.getElementById("afiliado-id-b").value = id;
    		document.getElementById('imagen-banner').src = 'https://www.aqupe.com/servicios/consultaimg.php?tipo=afiliado&imagen='+banner;
    		document.querySelector('.btn-change-banner').classList.add("disabled");
            $(".imgLiquidFill").imgLiquid();
            //console.log(afiliado+logo);
            $(".modal-banner").modal({
                onHide: function(){
                    document.getElementById('banner').value = "";
                    document.getElementById("logo64-b").value = "";
                }
            }).modal('show');
        }
        
        
        document.getElementById("banner").addEventListener("change", function({target}){
    		let img = target.files[0];
    	 	if (target.files && target.files.length) {
    	 		if(img.size > 800000){
    				alert('El archivo supera los 800kb.');
    				target.value="";
    				return false;
    			}
    			if (!(/\.(jpg|png)$/i).test(img.name)) {
    	        	alert('El archivo a adjuntar no es un formato valido de imagen');
    	        	target.value="";
    	        	return false;
    	    	}
    	    	document.querySelector('.btn-change-banner').classList.remove("disabled");
    	      	const objectURL = URL.createObjectURL(target.files[0]);
    	      	//console.log(objectURL);
    	  		document.getElementById('imagen-banner').src = objectURL;
    	        const uploadedImageBase64 = convertFileToBase64(img)
    	        uploadedImageBase64.then(
    	  			function(value) {
    	  				document.getElementById("logo64-b").value = value;
    	  				//console.log(value);
    	  				
    	  			},
    	  			function(error) { console.log(error) }
    			);
    	    }
    	})
    </script>
    <script>
		function cambiarBanner(){
		    let afiliado = document.getElementById("afiliado-name-b").innerText;
		    let idAfiliado = document.getElementById("afiliado-id-b").value;
		    let imagen64 = document.getElementById("logo64-b").value;
		    let imagen = document.getElementById("banner").value;
		    let extension = imagen.substr(imagen.lastIndexOf('.')+1,imagen.length);
		    //alert(extension);
		    const data = new FormData();
            data.append('action', 'cambiarBanner');
            data.append('afiliado', afiliado);
            data.append('idAfiliado', idAfiliado);
            data.append('imagen', imagen64);
            data.append('extension', extension);

            
            fetch('./ajax/afiliados.php', {
              method: 'POST',
              body: data
            })
            .then(response => response.text())
            .then(function(texto) {
                console.log(texto);
                //const res = JSON.parse(texto);
                //if(!res['error']){
                    /*$('#modalRespuesta').text(res['message']);
                    $('.modalInfo').modal('show');*/
                //}
                //$('.mini.modal').modal('show');
                //console.log(res['token']);
            })
            .catch(function(err) {
               console.log(err);
            });
		    
		}
    </script>
    
    
    
    <script>
        function verLogo(obj){
            let logo = obj.dataset.logo;
            let afiliado = obj.dataset.afiliado;
            let id = obj.dataset.id;
            document.getElementById("afiliado-name").innerText = afiliado;
            document.getElementById("afiliado-id").value = id;
    		document.getElementById('asddsa').src = 'https://www.aqupe.com/servicios/consultaimg.php?tipo=afiliado&imagen='+logo;
    		document.querySelector('.btn-change-logo').classList.add("disabled");
            $(".imgLiquidFill").imgLiquid();
            console.log(afiliado+logo);
            $(".modal-logo").modal({
                onHide: function(){
                    document.getElementById('logo').value = "";
                    document.getElementById("logo64").value = "";
                }
            }).modal('show');
        }
    </script>
    
    
    <script>
        document.getElementById("logo").addEventListener("change", function({target}){
    		let img = target.files[0];
    	 	if (target.files && target.files.length) {
    	 		if(img.size > 300000){
    				alert('El archivo supera los 300kb.');
    				target.value="";
    				return false;
    			}
    			if (!(/\.(jpg|png)$/i).test(img.name)) {
    	        	alert('El archivo a adjuntar no es un formato valido de imagen');
    	        	target.value="";
    	        	return false;
    	    	}
    	    	document.querySelector('.btn-change-logo').classList.remove("disabled");
    	      	const objectURL = URL.createObjectURL(target.files[0]);
    	      	console.log(objectURL);
    	  		document.getElementById('asddsa').src = objectURL;
    	        const uploadedImageBase64 = convertFileToBase64(img)
    	        uploadedImageBase64.then(
    	  			function(value) {
    	  				document.getElementById("logo64").value = value;
    	  				console.log(value);
    	  				
    	  			},
    	  			function(error) { console.log(error) }
    			);
    	    }
    	})
    	
    	/**
    	 *  convierte archivo en base64
    	 */
        function convertFileToBase64(file) {
        	return new Promise((resolve, reject) => {
        		const reader = new FileReader();
        		reader.readAsDataURL(file);
        		reader.onload = () => resolve(reader.result);
        		reader.onerror = reject;
        	});
        }
    </script>
    <script>
		function cambiarLogo(){
		    let afiliado = document.getElementById("afiliado-name").innerText;
		    let idAfiliado = document.getElementById("afiliado-id").value;
		    let imagen64 = document.getElementById("logo64").value;
		    let imagen = document.getElementById("logo").value;
		    let extension = imagen.substr(imagen.lastIndexOf('.')+1,imagen.length);
		    //alert(extension);
		    const data = new FormData();
            data.append('action', 'cambiarLogo');
            data.append('afiliado', afiliado);
            data.append('idAfiliado', idAfiliado);
            data.append('imagen', imagen64);
            data.append('extension', extension);

            
            fetch('./ajax/afiliados.php', {
              method: 'POST',
              body: data
            })
            .then(response => response.text())
            .then(function(texto) {
                console.log(texto);
                //const res = JSON.parse(texto);
                //if(!res['error']){
                    /*$('#modalRespuesta').text(res['message']);
                    $('.modalInfo').modal('show');*/
                //}
                //$('.mini.modal').modal('show');
                //console.log(res['token']);
            })
            .catch(function(err) {
               console.log(err);
            });
		    
		}
    </script>
    <script>
        var aff = '';
        function viewAff(afiliado){
            let token = $("#token").val();
            const url = 'https://api.aqupe.com/v1/admin/afiliado/'+afiliado+'/'+token;
            var settings = {
              "url": url,
              "method": "GET",
            };
            $.ajax(settings).done(function (response) {

                //console.log(response);
                if(response['error']){
                    limpiar();
                    alert('No se encontro afiliado');
                    //$('#iframeDir').css('display','none');
                }else{
                    limpiar();
                    document.querySelector('#ruc').value = response['data'][0]['ruc'];
                    document.querySelector('#razonSocial').value = response['data'][0]['razonSocial'];
                    document.querySelector('#nombreComercial').value = response['data'][0]['nombreComercial'];
                    document.querySelector('#apertura').value = response['data'][0]['horarioApertura'];
                    document.querySelector('#cierre').value = response['data'][0]['horarioCierre'];
                    document.querySelector('#celular').value = response['data'][0]['telefono'];
                    document.querySelector('#celular2').value = response['data'][0]['telefono2'];
                    
                    document.querySelector('#banco').value = response['data'][0]['banco'];
                    document.querySelector('#numeroCuenta').value = response['data'][0]['numeroCuenta'];
                    $('.modal-edit').modal('show');
                    aff = afiliado;
                }
                
            });
            
            
        }
        function limpiar(){
            $(".clear").val("");
        }
        
        function actualizarAfiliado(){
            if(aff=='') return false;
            let ruc = document.querySelector('#ruc').value;
            let razonSocial = document.querySelector('#razonSocial').value;
            let nombreComercial = document.querySelector('#nombreComercial').value;
            let apertura = document.querySelector('#apertura').value;
            let cierre = document.querySelector('#cierre').value;
            let celular = document.querySelector('#celular').value;
            let telefono = document.querySelector('#celular2').value;
            let banco = document.querySelector('#banco').value;
            let cuenta = document.querySelector('#numeroCuenta').value;
            apertura = apertura.trim();
            cierre = cierre.trim();
            let pattern = /(?:0?[1-9]|1[0-2]):[0-5][0-9]\s(?:[aApP](\.?)[mM]\1)?$/;
            if (apertura.length != 8 || !pattern.test(apertura) || cierre.length != 8 || !pattern.test(cierre)){
                alert("Complete los datos de Horario de apertura y cierre");
                return false;
            }
            var settings = {
                "url": './ajax/afiliados.php',
                "method": "POST",
                "data": {
                    "action": "actualizarAfiliado",
                    "idAfiliado": aff,
                    "horarioApertura": apertura,
                    "horarioCierre": cierre,
                    "telefono": celular,
                    "telefono2": telefono,
                    "banco": banco,
                    "numeroCuenta": cuenta,
                    "ruc": ruc,
                    "razonSocial": razonSocial,
                    "nombreComercial": nombreComercial
                }
            };
                
            $.ajax(settings).done(function (response) {
                console.log(aff);
                console.log(response);
                location.reload();
            });
            //limpiar();
            //aff=='';
            //console.log(settings);
        }
                            
    </script>
    <script>
        $(document).ready(function(){
            $('#btnUpdateAddress').click(function(){
                let token = $("#token").val();
                let idDireccion = $("#idDireccion").val();
                let ubigeo = $("#ubigeo").val();
                let direccion = $("#direccion").val();
                let referencia = $("#referencia").val();
                let coordenadas = $("#coordenadas").val();
                let newCoor = $("#newCoor").val();
                newCoor = (newCoor =='')?coordenadas:newCoor;
                
                
                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/x-www-form-urlencoded");
                var urlencoded = new URLSearchParams();
                urlencoded.append("ubigeo", ubigeo);
                urlencoded.append("direccion", direccion);
                urlencoded.append("referencia", referencia);
                urlencoded.append("coordenadas", newCoor);
                urlencoded.append("idDireccion", idDireccion);

                var requestOptions = {
                method: 'PUT',
                headers: myHeaders,
                body: urlencoded,
                redirect: 'follow'
                };

                fetch("https://api.aqupe.com/v1/admin/actualizarDireccion/"+token, requestOptions)
                .then(response => response.text())
                .then(function(result){
                    var response = JSON.parse(result);
                    console.log(response)
                    if(response["error"] === false){
                        //$(this).html('Dar baja <i class="red chevron circle down icon">');
                        location.reload();
                    }else{
                        alert("No se pudo modificar direccion");
                    }
                })
                .catch(error => console.log('error', error));

            
            });
        })
    </script>
    
    <script>
        var verDireccion = $('.ver-direccion');
		var marker;
		var latlng = new google.maps.LatLng(-16.409466224575237, -71.5376489258259);
		var map = new google.maps.Map(document.getElementById('map'), {
		 	center: latlng,
		 	zoom: 15,
		 	mapTypeId: google.maps.MapTypeId.ROADMAP
		});
		google.maps.event.addListener(map, 'click', function(event) {
   			placeMarker(event.latLng);
		});
		google.maps.event.addListener(verDireccion, 'click', function(event) {
		    removeMarker(event)
   			//placeMarker(event.latLng);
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
			document.getElementById("newCoor").value = location.lat() + ',' +location.lng();
			document.getElementById("latbox").value = location.lat();
		 	document.getElementById("lngbox").value = location.lng();
		}
		function removeMarker(location) {
			marker.setMap(null);
		}
	</script>
	<script>
        function mostrarDireccion(afiliado){
            //var marker;
    		//var latlng = new google.maps.LatLng(-16.409466224575237, -71.5376489258259);
    		
    		
    		
    		
    		
            const url = 'https://api.aqupe.com/v1/afiliado/direccion/'+afiliado;
            var settings = {
              "url": url,
              "method": "GET",
            };
            $.ajax(settings).done(function (response) {
                //document.querySelector('.nuevaDireccion').style.display = 'none';
                //marker.setMap(null);
                document.querySelector('#newCoor').value = '';
                if(response['error']){
                    document.querySelector('#idDireccion').value = '';
                    document.querySelector('#ubigeo').value = '';
                    document.querySelector('#direccion').value = '';
                    document.querySelector('#referencia').value = '';
                    document.querySelector('#coordenadas').value = '';
                    document.querySelector('#newCoor').value = '';
                    alert('No se encontro direccion');
                    //$('#iframeDir').css('display','none');
                }else{
                    
                    document.querySelector('#idDireccion').value = response['data'][0]['idDireccion'];
                    document.querySelector('#ubigeo').value = response['data'][0]['ubigeo'];
                    document.querySelector('#direccion').value = response['data'][0]['direccion'];
                    document.querySelector('#referencia').value = response['data'][0]['referencia'];
                    document.querySelector('#coordenadas').value = response['data'][0]['coordenadas'];
                    $('#modalDireccion').modal('show');
                }
                
            });
            
        }
        
    </script>
	<script>
        $(document).ready(function(){
            $('.btnAlta').click(function(){
                if(window.confirm("¿Desea dar de ALTA al afiliado?")){
                    let token = document.getElementById("token").value;
                    let server = document.getElementById("server").value;
                    let tr = $(this).closest("tr");
                    let idAfiliado = $(tr).find("input").val();
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/x-www-form-urlencoded");

                    var urlencoded = new URLSearchParams();
                    urlencoded.append("idAfiliado", idAfiliado);
                    urlencoded.append("estado", 1);

                    var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: urlencoded,
                    redirect: 'follow'
                    };

                    fetch("https://api.aqupe.com/v1/admin/cambiarEstadoAfiliado/"+token, requestOptions)
                    .then(response => response.text())
                    .then(function(result){
                        var response = JSON.parse(result);
                        console.log(response)
                        if(response["error"] == false){
                            //$(this).html('Dar baja <i class="red chevron circle down icon">');
                            location.reload();
                        }else{
                            alert("No se pudo modificar estado");
                        }
                    })
                    .catch(error => console.log('error', error));

                }
                
            });
        })
    </script>
    
    
    <script>
        $(document).ready(function(){
            $('.btnBaja').click(function(){
                if(window.confirm("¿Confirmar baja?")){
                    let token = document.getElementById("token").value;
                    let server = document.getElementById("server").value;
                    let tr = $(this).closest("tr");
                    let idAfiliado = $(tr).find("input").val();
                    //alert(idAfiliado);
                    var myHeaders = new Headers();
                    myHeaders.append("Content-Type", "application/x-www-form-urlencoded");

                    var urlencoded = new URLSearchParams();
                    urlencoded.append("idAfiliado", idAfiliado);
                    urlencoded.append("estado", 0);

                    var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: urlencoded,
                    redirect: 'follow'
                    };

                    fetch("https://api.aqupe.com/v1/admin/cambiarEstadoAfiliado/"+token, requestOptions)
                    .then(response => response.text())
                    .then(function(result){
                        var response = JSON.parse(result);
                        console.log(response)
                        if(response["error"] == false){
                            location.reload();
                            //$(this).html('Dar alta <i class="green chevron circle up icon">');
                        }else{
                            alert("No se pudo modificar estado");
                        }
                    })
                    .catch(error => console.log('error', error));

                }
                
            });
        })
    </script>
    <script>
        $(".verImgen").click(function(){
            let title = $(this).attr('title');
            var img = document.createElement('img');
            img.src = title;
            img.style.width = "100%";
            //$("#image").attr('src',title);

            //$("#descripcion").html(title);
            $("#modalImage").html(img);
            $('#modalImage')
                .modal('show')
            ;
        })
    </script>
    <script>
		setTimeout(function(){ 
			document.getElementById("respuesta").style.display = "none";
		}, 4000);
	</script>
</body>
</html>